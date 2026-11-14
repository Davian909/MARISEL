#!/usr/bin/env python3
"""
Generate transparent display-ready PNG overlays from GeoTIFF rasters for Leaflet WebGIS.
Preserves transparency and ensures fast client-side rendering.
"""

import glob
import os
import sys
from PIL import Image

def generate_overlays(base_dir, out_dir):
    os.makedirs(out_dir, exist_ok=True)
    rasters = glob.glob(os.path.join(base_dir, '**/*.tif'), recursive=True)
    print(f"Found {len(rasters)} GeoTIFF rasters.")

    for r in rasters:
        # Determine param and year
        basename = os.path.basename(r)
        parent = os.path.basename(os.path.dirname(r))

        param = parent
        if param == 'klorofil':
            param = 'chlorophyll_a'

        # Extract year
        year = None
        for y in ['2022', '2023', '2024', '2025', '2026', '22', '23', '24', '25', '26']:
            if y in basename:
                year = 2000 + int(y[-2:])
                break

        if not year:
            continue

        out_name = f"{param}_{year}.png"
        out_path = os.path.join(out_dir, out_name)

        with Image.open(r) as im:
            # Convert to RGBA
            if im.mode != 'RGBA':
                rgba_im = im.convert('RGBA')
            else:
                rgba_im = im.copy()

            # Set pure white background pixels (255, 255, 255) to transparent if needed
            data = rgba_im.getdata()
            new_data = []
            for item in data:
                # White background mask to transparent
                if item[0] >= 252 and item[1] >= 252 and item[2] >= 252:
                    new_data.append((255, 255, 255, 0))
                else:
                    new_data.append(item)
            rgba_im.putdata(new_data)

            rgba_im.save(out_path, format='PNG', optimize=True)
            print(f"Generated {out_name} ({os.path.getsize(out_path)} bytes)")

if __name__ == '__main__':
    base_dir = 'ai-engine/data/environmental/rasters'
    out_dir = 'public/storage/spatial_overlays'
    generate_overlays(base_dir, out_dir)
