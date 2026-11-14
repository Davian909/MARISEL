#!/usr/bin/env python3
"""
MARISEL Raster Pixel Sampler
Reads georeferenced raster values at given (lat, lon) coordinates for Pulau Sangiang.
Supports both WGS84 UTM Zone 48N (EPSG:32648) and Web Mercator (EPSG:3857).
"""

import argparse
import json
import math
import os
import sys
from PIL import Image

def forward_utm48n(lon_deg, lat_deg):
    """Convert WGS84 (lon, lat) to UTM Zone 48N coordinates."""
    a = 6378137.0
    f = 1 / 298.257223563
    e2 = 2*f - f**2
    e_prime2 = e2 / (1 - e2)
    k0 = 0.9996

    lat_rad = math.radians(lat_deg)
    lon_rad = math.radians(lon_deg)
    lon0_rad = math.radians(105.0) # Zone 48 central meridian

    dlon = lon_rad - lon0_rad
    N = a / math.sqrt(1 - e2 * math.sin(lat_rad)**2)
    T = math.tan(lat_rad)**2
    C = e_prime2 * math.cos(lat_rad)**2
    A = math.cos(lat_rad) * dlon

    M = a * ((1 - e2/4 - 3*e2**2/64 - 5*e2**3/256)*lat_rad
             - (3*e2/8 + 3*e2**2/32 + 45*e2**3/1024)*math.sin(2*lat_rad)
             + (15*e2**2/256 + 45*e2**3/1024)*math.sin(4*lat_rad)
             - (35*e2**3/3072)*math.sin(6*lat_rad))

    easting = 500000.0 + k0 * N * (A + (1 - T + C)*A**3/6 + (5 - 18*T + T**2 + 72*C - 58*e_prime2)*A**5/120)
    northing = k0 * (M + N * math.tan(lat_rad) * (A**2/2 + (5 - T + 9*C + 4*C**2)*A**4/24 + (61 - 58*T + T**2 + 600*C - 330*e_prime2)*A**6/720))
    return easting, northing

def forward_mercator(lon_deg, lat_deg):
    """Convert WGS84 (lon, lat) to Web Mercator EPSG:3857 coordinates."""
    R = 6378137.0
    x = R * math.radians(lon_deg)
    lat_rad = math.radians(lat_deg)
    # Clip latitude to valid Mercator range
    lat_rad = max(min(lat_rad, math.radians(85.0511)), math.radians(-85.0511))
    y = R * math.log(math.tan(math.pi / 4.0 + lat_rad / 2.0))
    return x, y

def sample_point(file_path, lat, lon):
    if not os.path.exists(file_path):
        return {
            "success": False,
            "status": "file_not_found",
            "message": f"Raster file not found: {file_path}"
        }

    try:
        with Image.open(file_path) as im:
            tags = getattr(im, 'tag_v2', {})
            scale = tags.get(33550, (6.28418, 6.28418, 0.0))
            ps_x = float(scale[0])
            ps_y = float(scale[1])

            tiepoint = tags.get(33922, (0.0, 0.0, 0.0, 589948.125, -655162.5, 0.0))
            tp_x = float(tiepoint[3]) if len(tiepoint) >= 4 else 589948.125
            tp_y = float(tiepoint[4]) if len(tiepoint) >= 5 else -655162.500

            # Detect CRS
            is_mercator = (abs(tp_x) > 1000000 or abs(tp_y) > 1000000)

            if is_mercator:
                x, y = forward_mercator(lon, lat)
                epsg = 3857
                crs_name = "WGS 84 / Pseudo-Mercator"
            else:
                x, y = forward_utm48n(lon, lat)
                epsg = 32648
                crs_name = "WGS 1984 UTM Zone 48N"

            px = int((x - tp_x) / ps_x)
            py = int((tp_y - y) / ps_y)

            width, height = im.size

            if px < 0 or px >= width or py < 0 or py >= height:
                return {
                    "success": True,
                    "status": "outside_coverage",
                    "lat": lat,
                    "lon": lon,
                    "px": px,
                    "py": py,
                    "raster_width": width,
                    "raster_height": height,
                    "crs_name": crs_name,
                    "epsg": epsg,
                    "value": None,
                    "message": "Koordinat berada di luar cakupan raster"
                }

            pixel = im.getpixel((px, py))
            mode = im.mode

            # NoData check (transparent or uniform background)
            is_nodata = False
            if mode == 'RGBA':
                r, g, b, a = pixel
                if a == 0 or (r >= 250 and g >= 250 and b >= 250) or (r == 0 and g == 0 and b == 0):
                    is_nodata = True
            elif mode == 'RGB':
                r, g, b = pixel
                if (r >= 250 and g >= 250 and b >= 250) or (r == 0 and g == 0 and b == 0):
                    is_nodata = True

            return {
                "success": True,
                "status": "no_data" if is_nodata else "valid",
                "lat": lat,
                "lon": lon,
                "pixel_coord": {"x": px, "y": py},
                "raster_dimensions": {"width": width, "height": height},
                "epsg": epsg,
                "crs_name": crs_name,
                "raw_channels": pixel if isinstance(pixel, (list, tuple)) else [pixel],
                "is_nodata": is_nodata,
                "message": "NO DATA FOR SELECTED LOCATION" if is_nodata else "Piksel berhasil disampel presisi"
            }
    except Exception as e:
        return {
            "success": False,
            "status": "error",
            "message": str(e)
        }

def main():
    parser = argparse.ArgumentParser(description="MARISEL Raster Pixel Sampler")
    parser.add_argument("--file", required=True, help="Path to GeoTIFF raster")
    parser.add_argument("--lat", type=float, required=True, help="Latitude")
    parser.add_argument("--lon", type=float, required=True, help="Longitude")

    args = parser.parse_args()
    result = sample_point(args.file, args.lat, args.lon)
    print(json.dumps(result))

if __name__ == "__main__":
    main()
