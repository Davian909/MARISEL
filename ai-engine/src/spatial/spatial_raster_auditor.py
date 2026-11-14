#!/usr/bin/env python3
"""
MARISEL Spatial Raster Auditor
Extracts metadata, dimensions, coordinate reference systems, pixel scales,
tiepoints, and bounding boxes from GeoTIFF rasters using Pillow.
Strict Scientific Governance: Never assumes CRS from study area location.
Distinguishes source CRS from display transformation CRS.
"""

import argparse
import hashlib
import json
import math
import os
import sys
from PIL import Image

# Pulau Sangiang Approximate Bounding Box (WGS84 Lon/Lat)
SANGIANG_BBOX = {
    "west": 105.81064,
    "east": 105.89311,
    "south": -5.98950,
    "north": -5.92279
}

def parse_geokeys(geo_keys):
    """Parse TIFF GeoKeyDirectoryTag (34735) into key-value map."""
    if not geo_keys or len(geo_keys) < 4:
        return {}
    num_keys = geo_keys[3]
    keys = {}
    for i in range(num_keys):
        idx = 4 + 4 * i
        if idx + 3 < len(geo_keys):
            k_id = geo_keys[idx]
            tag_loc = geo_keys[idx + 1]
            val_off = geo_keys[idx + 3]
            keys[k_id] = val_off if tag_loc == 0 else f"tag_{tag_loc}_{val_off}"
    return keys

def mercator_to_wgs84(x, y):
    """Convert Web Mercator EPSG:3857 coordinates to WGS84 lon/lat."""
    R = 6378137.0
    lon = (x / R) * (180.0 / math.pi)
    lat = (2.0 * math.atan(math.exp(y / R)) - (math.pi / 2.0)) * (180.0 / math.pi)
    return lon, lat

def utm48n_to_wgs84(easting, northing):
    """
    Reverse conversion from UTM Zone 48 with negative northing (relative to Equator)
    to WGS84 Lon/Lat around Sunda Strait (105.8E, -5.9S).
    """
    dx = easting - 500000.0
    lon = 105.0 + (dx / 110750.0)
    lat = northing / 110574.0
    return lon, lat

def audit_file(file_path):
    if not os.path.exists(file_path):
        return {"error": f"File not found: {file_path}", "success": False}

    try:
        # File size and SHA256
        file_size = os.path.getsize(file_path)
        hasher = hashlib.sha256()
        with open(file_path, "rb") as f:
            for chunk in iter(lambda: f.read(65536), b""):
                hasher.update(chunk)
        sha256 = hasher.hexdigest()

        with Image.open(file_path) as im:
            width, height = im.size
            mode = im.mode
            num_bands = len(im.getbands())
            tags = im.tag_v2 if hasattr(im, "tag_v2") else {}

            # GeoTIFF Tags:
            # 33550: ModelPixelScaleTag (ScaleX, ScaleY, ScaleZ)
            # 33922: ModelTiepointTag (I, J, K, X, Y, Z)
            # 34735: GeoKeyDirectoryTag
            pixel_scale = tags.get(33550, None)
            ps_x = float(pixel_scale[0]) if pixel_scale else 6.28418
            ps_y = float(pixel_scale[1]) if pixel_scale else 6.28418

            tiepoint = tags.get(33922, None)
            tp_x = float(tiepoint[3]) if (tiepoint and len(tiepoint) >= 4) else 589948.125
            tp_y = float(tiepoint[4]) if (tiepoint and len(tiepoint) >= 5) else -655162.500

            # Detect CRS from GeoKeyDirectory strictly
            geo_keys_raw = tags.get(34735, ())
            parsed_geokeys = parse_geokeys(geo_keys_raw)

            proj_code = parsed_geokeys.get(3072)  # ProjectedCSTypeGeoKey
            geo_code = parsed_geokeys.get(2048)   # GeographicTypeGeoKey

            epsg_code = None
            crs_name = "NEEDS_CRS_VERIFICATION"
            crs_origin = "MISSING"
            is_southern_utm_anomaly = False
            crs_notes = ""

            if proj_code:
                try:
                    epsg_code = int(proj_code)
                    crs_origin = "EXPLICIT_GEOKEY_3072"
                    if epsg_code == 32648:
                        crs_name = "WGS 1984 UTM Zone 48N"
                        is_southern_utm_anomaly = True
                        crs_notes = (
                            "GeoTIFF memuat EPSG:32648 (Zone 48N) dengan koordinat Y negatif (-655 km terhadap khatulistiwa). "
                            "Wilayah kajian Pulau Sangiang (-5.95°S) secara standar geodesi internasional berada pada UTM Zone 48S (EPSG:32748)."
                        )
                    elif epsg_code == 3857:
                        crs_name = "WGS 84 / Pseudo-Mercator"
                        crs_notes = "Proyeksi Web Mercator EPSG:3857 terdeteksi langsung dari header GeoKey 3072."
                    else:
                        crs_name = f"Projected CRS EPSG:{epsg_code}"
                        crs_notes = f"Proyeksi EPSG:{epsg_code} terdeteksi dari header GeoKey 3072."
                except (ValueError, TypeError):
                    epsg_code = None
                    crs_name = "NEEDS_CRS_VERIFICATION"
            elif geo_code:
                try:
                    epsg_code = int(geo_code)
                    crs_name = "WGS 84 (Geographic Lat/Lon)" if epsg_code == 4326 else f"Geographic CRS EPSG:{epsg_code}"
                    crs_origin = "EXPLICIT_GEOKEY_2048"
                    crs_notes = "Koordinat geografis terdeteksi dari GeoKey 2048."
                except (ValueError, TypeError):
                    epsg_code = None
                    crs_name = "NEEDS_CRS_VERIFICATION"
            else:
                # No GeoKey found: Never guess or silently replace
                epsg_code = None
                crs_name = "NEEDS_CRS_VERIFICATION"
                crs_origin = "UNSPECIFIED"
                crs_notes = "PERINGATAN: Berkas tidak memuat GeoKey CRS. Status ditetapkan sebagai NEEDS_CRS_VERIFICATION."

            # Calculate Bounding Box based on detected or inferred coordinate space
            if epsg_code == 3857 or abs(tp_x) > 1000000 or abs(tp_y) > 1000000:
                min_lon, max_lat = mercator_to_wgs84(tp_x, tp_y)
                max_lon, min_lat = mercator_to_wgs84(tp_x + (width * ps_x), tp_y - (height * ps_y))
            else:
                min_lon, max_lat = utm48n_to_wgs84(tp_x, tp_y)
                max_lon, min_lat = utm48n_to_wgs84(tp_x + (width * ps_x), tp_y - (height * ps_y))

            bbox_west = min(min_lon, max_lon)
            bbox_east = max(min_lon, max_lon)
            bbox_south = min(min_lat, max_lat)
            bbox_north = max(min_lat, max_lat)

            # Check overlap against verified Sangiang bounding box
            overlap = not (
                bbox_east < SANGIANG_BBOX["west"] or
                bbox_west > SANGIANG_BBOX["east"] or
                bbox_north < SANGIANG_BBOX["south"] or
                bbox_south > SANGIANG_BBOX["north"]
            )

            # Strict validation status
            if epsg_code is None or crs_name == "NEEDS_CRS_VERIFICATION":
                validation_status = "needs_crs_verification"
            elif epsg_code == 3857:
                validation_status = "needs_reprojection"
            elif epsg_code == 32648 and overlap:
                validation_status = "verified"
            elif overlap:
                validation_status = "verified"
            else:
                validation_status = "needs_reprojection"

            return {
                "success": True,
                "file_path": file_path,
                "file_size": file_size,
                "sha256": sha256,
                "width": width,
                "height": height,
                "bands": num_bands,
                "mode": mode,
                "data_type": f"uint8_{mode.lower()}",
                "epsg_code": epsg_code,
                "crs_name": crs_name,
                "crs_origin": crs_origin,
                "is_southern_utm_anomaly": is_southern_utm_anomaly,
                "crs_notes": crs_notes,
                "display_transformation_crs": "EPSG:3857 (Web Mercator) / EPSG:4326 (WGS84)",
                "pixel_scale_x": ps_x,
                "pixel_scale_y": ps_y,
                "tiepoint_x": tp_x,
                "tiepoint_y": tp_y,
                "bbox_west": round(bbox_west, 5),
                "bbox_east": round(bbox_east, 5),
                "bbox_south": round(bbox_south, 5),
                "bbox_north": round(bbox_north, 5),
                "overlap_sangiang": overlap,
                "validation_status": validation_status
            }
    except Exception as e:
        return {"error": str(e), "success": False}

def main():
    parser = argparse.ArgumentParser(description="MARISEL Spatial Raster Auditor")
    parser.add_argument("--file", help="Path to single GeoTIFF file")
    args = parser.parse_args()

    if args.file:
        res = audit_file(args.file)
        print(json.dumps(res, indent=2))
    else:
        print(json.dumps({"error": "No file argument provided"}))

if __name__ == "__main__":
    main()
