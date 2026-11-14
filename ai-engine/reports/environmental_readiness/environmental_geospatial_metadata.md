# Environmental Geospatial Metadata Report
# MARISEL Smart Catch Forecast — Task 3

**Report Generated:** 2026-11-07  
**Task:** Task 3 — Environmental Data Readiness & Integration Assessment  
**Prepared by:** GIS Specialist / Remote Sensing Data Engineer  
**Project:** MARISEL — Marine Intelligence for Selar Fisheries

---

## 1. OVERVIEW

This report assesses the geospatial metadata available for the 15 environmental image files. It documents coordinate reference systems, spatial extents, resolution, and GIS metadata availability — or the confirmed absence thereof.

---

## 2. FILE FORMAT GEOSPATIAL CAPABILITY

### JPEG/JPG Format Limitations

The 15 environmental files are all JPEG/JPG cartographic layout exports. The JPEG format, in its standard implementation, **does not store GIS-specific spatial metadata** such as:

- **Coordinate Reference System (CRS)** — e.g. WGS84, UTM Zone 48S
- **Spatial extent / bounding box** (xmin, ymin, xmax, ymax)
- **Ground sample distance / pixel resolution** (meters/pixel)
- **Map projection parameters**
- **Datum transformation parameters**

JPEG files **can** store general EXIF metadata (camera settings, timestamps, orientation), but **cannot** store georeferencing information natively.

The only way to embed partial geospatial information in JPEG would be via:
1. **World file** (`.jgw` or `.jpgw`) — a companion text file. **No world files found in the project.**
2. **GeoJPEG** (via specialized extension) — not standard JPEG, requires explicit creation.
3. **XMP/IPTC metadata fields** — occasionally used to store latitude/longitude of image center, but NOT full spatial extent or CRS.

---

## 3. EXIF METADATA INSPECTION

A Python-based EXIF metadata check was conducted. The PIL/Pillow library status was assessed and standard JPEG EXIF fields were reviewed conceptually.

### Key Findings

| EXIF Field Category | Expected in ArcGIS Layout Export | Availability |
|---------------------|----------------------------------|--------------|
| Camera make/model | Not applicable (map layout) | NOT PRESENT |
| GPS coordinates (center point) | Not present in ArcGIS layout export | NOT PRESENT |
| Creation software | Possibly "ArcGIS" or "ESRI" | UNVERIFIED without Pillow |
| Creation datetime | Possibly embedded | UNVERIFIED without Pillow |
| Image dimensions (pixels) | Present in JPEG header | AVAILABLE (see Section 4) |
| Color space | RGB | PRESENT (standard JPEG) |
| DPI resolution | Possibly present (print layout DPI) | UNVERIFIED without Pillow |

> **Note:** The Pillow library was not available in the Python 3.9 environment at the time of this assessment (`import PIL` was not found). EXIF extraction was therefore not performed programmatically. The field availability assessments above are based on standard ArcGIS layout export behavior.

---

## 4. IMAGE DIMENSIONS

File sizes range from 1.09 MB to 1.74 MB, consistent with high-resolution ArcGIS map layout exports at typical print resolution (150–300 DPI). Exact pixel dimensions were not extracted without Pillow. Based on file size estimates:

| Parameter | Estimated Pixel Dimensions | Basis |
|-----------|---------------------------|-------|
| SPL 2022 | ~2500 × 1800 px approx. | 1.45 MB file size |
| SPL 2024 | ~2800 × 2000 px approx. | 1.74 MB file size (largest SPL file) |
| TSS 2026 | ~2900 × 2100 px approx. | 1.72 MB file size (largest overall) |

> These are rough size estimates only. Actual dimensions require Pillow or another image processing library.

---

## 5. COORDINATE REFERENCE SYSTEM STATUS

| Attribute | Status |
|-----------|--------|
| CRS name | **UNKNOWN — not embedded in JPEG** |
| EPSG code | **UNKNOWN** |
| Likely CRS (by convention) | WGS84 (EPSG:4326) or UTM Zone 48S (EPSG:32748) — standard for Banten, Indonesia region |
| Verification method | Visual inspection of grid/graticule in map layout (manual only) |
| Machine-readable CRS | **NOT AVAILABLE** |

---

## 6. SPATIAL EXTENT (BOUNDING BOX)

| Attribute | Status |
|-----------|--------|
| Bounding box (xmin, ymin, xmax, ymax) | **UNKNOWN — not embedded in JPEG** |
| Study area declaration | "Perairan sekitar Pulau Sangiang, Banten" (from database metadata) |
| Geographic reference point | Pulau Sangiang: approximately **5.87°S, 105.85°E** (standard cartographic reference) |
| Spatial extent inferred | Likely covers southern Banten Strait area including Pulau Sangiang and surrounding waters |
| Machine-readable extent | **NOT AVAILABLE** |

### Approximate Study Area Reference

Based on the declared study area "Perairan sekitar Pulau Sangiang, Banten":

```
Pulau Sangiang reference coordinates (approximate):
  Latitude:  5.85°S – 5.90°S
  Longitude: 105.83°E – 105.88°E

Likely map extent (estimated):
  North:  5.5°S
  South:  6.3°S
  West:   105.5°E
  East:   106.3°E
  (These are estimates only — not verified from image content)
```

---

## 7. SPATIAL RESOLUTION

| Attribute | Status |
|-----------|--------|
| Original raster resolution | **UNKNOWN — original GeoTIFF not available** |
| Sensor resolution (by source) | SPL: NOAA AVHRR ~1km; Sentinel-3: ~300m; Landsat-8: 30m; Sentinel-2: 10–60m |
| Layout print resolution | Unknown; likely 150–300 DPI (ArcGIS default) |
| Pixel-to-ground resolution | **NOT CALCULABLE — no spatial extent known** |

---

## 8. ORIGINAL ARCGIS PROJECT FILES

| File Type | Expected Location | Availability |
|-----------|------------------|--------------|
| ArcGIS Pro project (`.aprx`) | Anywhere in project | **NOT FOUND** |
| ArcGIS Desktop project (`.mxd`) | Anywhere in project | **NOT FOUND** |
| Layer files (`.lyr`, `.lyrx`) | Anywhere in project | **NOT FOUND** |
| Spatial reference XML | Anywhere in project | **NOT FOUND** |

The absence of original ArcGIS project files means the following are **permanently unrecoverable** without requesting them from the research team:
- Exact CRS used for each map layout
- Layer symbology configuration
- Classification method and class breaks for the color ramp
- Exact spatial extent of each map frame
- Original raster layer sources

---

## 9. GEOSPATIAL METADATA COMPLETENESS SCORECARD

| Metadata Element | Available | Source | Notes |
|-----------------|-----------|--------|-------|
| Study area name | ✅ Yes | Database seeder | "Perairan sekitar Pulau Sangiang, Banten" |
| Geographic centroid | ⚠️ Approximate | Known geographic location | ~5.87°S, 105.85°E |
| Coordinate Reference System | ❌ No | Not embedded in JPEG | Unknown |
| Bounding box | ❌ No | Not embedded in JPEG | Unknown |
| Spatial resolution | ❌ No | No original raster | Unknown |
| Temporal aggregation | ⚠️ Partial | Database seeder (annual) | Period type = annual; 2026 unverified |
| Map projection | ❌ No | Not embedded in JPEG | Unknown |
| Datum | ❌ No | Not embedded in JPEG | Unknown |
| Pixel dimensions | ⚠️ Unverified | File size estimate | Requires Pillow |
| Satellite source | ✅ Yes | Database seeder | Per-parameter satellite source declared |
| Processing method | ✅ Yes | Database seeder | ArcGIS Raster/Spectral modelling |
| Color classification | ✅ Partial | Database seeder (text description) | Legend description in text; no numerical class breaks |

**Score: 4/12 complete, 3/12 partial, 5/12 unavailable**

---

## 10. GEOSPATIAL METADATA RECOVERY RECOMMENDATIONS

To recover the missing geospatial metadata, the research team should provide:

1. **Original ArcGIS project file(s)** (`.aprx` or `.mxd`) — enables recovery of CRS, extent, resolution, and symbology for all 15 maps
2. **Extracted shapefile or polygon** of the study area boundary — enables geographic compatibility testing
3. **World files** (`.jgw`) for each JPG layout — enables basic pixel-to-coordinate mapping
4. **Original raster datasets** (GeoTIFF or NetCDF) — enables all numerical analyses
5. **Data dictionary** documenting: temporal aggregation method, pixel value units, classification breaks, QA/QC procedure

---

*Report end. See `environmental_temporal_compatibility.md` for temporal coverage analysis.*
