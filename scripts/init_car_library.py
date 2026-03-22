#!/usr/bin/env python3
"""
初始化车型图库 — 从百度图片搜索并下载各车型的官方照片。

用法:
    python3 init_car_library.py --config car_library.json --output /path/to/uploads/car-library
    python3 init_car_library.py --config car_library.json --output /path/to/uploads/car-library --brands toyota honda
    python3 init_car_library.py --config car_library.json --output /path/to/uploads/car-library --skip-existing
"""
import argparse, json, os, sys, time, re, urllib.request, ssl
from urllib.parse import quote

# Disable SSL verification for image downloads
CTX = ssl.create_default_context()
CTX.check_hostname = False
CTX.verify_mode = ssl.CERT_NONE

HEADERS = {
    'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 '
                  '(KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
    'Accept': 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
    'Accept-Language': 'zh-CN,zh;q=0.9,en;q=0.8',
}

def search_bing_image(query, retries=2):
    """Search Bing Images and return the URL of the first result."""
    encoded = quote(query)
    url = (
        f'https://cn.bing.com/images/search'
        f'?q={encoded}&first=1&count=10&qft=+filterui:photo-photo'
    )
    for attempt in range(retries + 1):
        try:
            req = urllib.request.Request(url, headers=HEADERS)
            with urllib.request.urlopen(req, context=CTX, timeout=10) as resp:
                html = resp.read().decode('utf-8', errors='replace')
            # Extract murl (media URL) from Bing's HTML
            murls = re.findall(r'murl&quot;:&quot;(https?://[^&]+?)&quot;', html)
            if murls:
                return murls[0]
        except Exception as e:
            if attempt < retries:
                time.sleep(2)
            else:
                print(f'  Search failed: {e}', file=sys.stderr)
    return None

def download_image(url, output_path, target_size=(800, 600)):
    """Download and resize image to standard size."""
    try:
        req = urllib.request.Request(url, headers=HEADERS)
        with urllib.request.urlopen(req, context=CTX, timeout=15) as resp:
            data = resp.read()

        # Save to temp, then resize with PIL
        tmp = output_path + '.tmp'
        with open(tmp, 'wb') as f:
            f.write(data)

        try:
            from PIL import Image
            img = Image.open(tmp)
            img = img.convert('RGB')

            # Crop to 4:3 ratio
            sw, sh = img.size
            target_ratio = 4 / 3
            src_ratio = sw / sh
            if src_ratio > target_ratio:
                new_w = int(sh * target_ratio)
                left = (sw - new_w) // 2
                img = img.crop((left, 0, left + new_w, sh))
            else:
                new_h = int(sw / target_ratio)
                top = (sh - new_h) // 2
                img = img.crop((0, top, sw, top + new_h))

            img = img.resize(target_size, Image.LANCZOS)
            img.save(output_path, 'JPEG', quality=85)
            os.remove(tmp)
            return True
        except Exception:
            # If PIL fails, just keep the original
            os.rename(tmp, output_path)
            return True

    except Exception as e:
        print(f'  Download failed: {e}', file=sys.stderr)
        return False

def main():
    ap = argparse.ArgumentParser(description='Initialize car image library')
    ap.add_argument('--config', required=True, help='Path to car_library.json')
    ap.add_argument('--output', required=True, help='Output directory for images')
    ap.add_argument('--brands', nargs='*', help='Only process these brands')
    ap.add_argument('--skip-existing', action='store_true', help='Skip if image exists')
    ap.add_argument('--delay', type=float, default=1.0, help='Delay between downloads')
    args = ap.parse_args()

    with open(args.config, 'r', encoding='utf-8') as f:
        library = json.load(f)

    total = 0
    success = 0
    skipped = 0

    for brand_key, brand_info in library.items():
        if args.brands and brand_key not in args.brands:
            continue

        brand_label = brand_info['label']
        brand_dir = os.path.join(args.output, brand_key)
        os.makedirs(brand_dir, exist_ok=True)

        print(f'\n=== {brand_label} ({brand_key}) ===')

        for model_key, model_label in brand_info['models'].items():
            total += 1
            output_path = os.path.join(brand_dir, f'{model_key}.jpg')

            if args.skip_existing and os.path.exists(output_path):
                print(f'  [{model_label}] SKIP (exists)')
                skipped += 1
                continue

            # Search query: brand + model for car exterior photos
            query = f'{brand_label} {model_label} 汽车 外观'
            print(f'  [{model_label}] Searching...', end=' ', flush=True)

            img_url = search_bing_image(query)
            if not img_url:
                # Fallback: try simpler query
                query = f'{brand_label} {model_label}'
                img_url = search_bing_image(query)

            if img_url:
                if download_image(img_url, output_path):
                    fsize = os.path.getsize(output_path) // 1024
                    print(f'OK ({fsize}KB)')
                    success += 1
                else:
                    print(f'DOWNLOAD FAILED')
            else:
                print(f'NO IMAGE FOUND')

            time.sleep(args.delay)

    print(f'\n=== Done: {success}/{total} downloaded, {skipped} skipped ===')

if __name__ == '__main__':
    main()
