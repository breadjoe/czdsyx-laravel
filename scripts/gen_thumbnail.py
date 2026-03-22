#!/usr/bin/env python3
"""
VLOG-style thumbnail generator for car audio upgrade articles.
Usage:
    python3 gen_thumbnail.py \
        --source /path/to/car.jpg \
        --output /path/to/thumb.jpg \
        --car-model "传祺 GS8" \
        --brand "ALPINE" \
        --tagline "日系无损升级" \
        --tag "音响改装案例"
"""
import argparse, os, sys, glob, urllib.request, ssl
from PIL import Image, ImageDraw, ImageFont

W, H = 600, 450

def find_font():
    paths = [
        '/usr/share/fonts/opentype/noto/NotoSansCJK-Bold.ttc',
        '/usr/share/fonts/opentype/noto/NotoSansCJK-Black.ttc',
        '/usr/share/fonts/truetype/noto/NotoSansCJK-Bold.ttc',
        '/usr/share/fonts/noto-cjk/NotoSansCJK-Bold.ttc',
    ]
    for fp in paths:
        if os.path.exists(fp):
            return fp
    hits = glob.glob('/usr/share/fonts/**/NotoSans*CJK*Bold*', recursive=True)
    if hits:
        return hits[0]
    hits = glob.glob('/usr/share/fonts/**/NotoSans*CJK*', recursive=True)
    if hits:
        return hits[0]
    return None

def load_source(source):
    """Load source image from local path or URL."""
    if source.startswith('http://') or source.startswith('https://'):
        ctx = ssl.create_default_context()
        ctx.check_hostname = False
        ctx.verify_mode = ssl.CERT_NONE
        req = urllib.request.Request(source, headers={
            'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
        })
        tmp = '/tmp/_thumb_source.jpg'
        with urllib.request.urlopen(req, context=ctx, timeout=15) as resp:
            with open(tmp, 'wb') as f:
                f.write(resp.read())
        return Image.open(tmp)
    else:
        return Image.open(source)

def auto_font_size(draw, text, font_path, max_width, start_size, min_size=20):
    """Find largest font size that fits within max_width."""
    for size in range(start_size, min_size - 1, -2):
        font = ImageFont.truetype(font_path, size)
        bbox = draw.textbbox((0, 0), text, font=font)
        if bbox[2] - bbox[0] <= max_width:
            return font, size
    return ImageFont.truetype(font_path, min_size), min_size

def generate(source, output, car_model, brand='', tagline='', tag='音响改装案例'):
    font_path = find_font()
    if not font_path:
        print("ERROR: No CJK font found", file=sys.stderr)
        sys.exit(1)

    # Load and crop to 4:3
    img = load_source(source)
    sw, sh = img.size
    target_ratio = W / H
    src_ratio = sw / sh
    if src_ratio > target_ratio:
        new_w = int(sh * target_ratio)
        left = (sw - new_w) // 2
        img = img.crop((left, 0, left + new_w, sh))
    else:
        new_h = int(sw / target_ratio)
        top = (sh - new_h) // 2
        img = img.crop((0, top, sw, top + new_h))
    img = img.resize((W, H), Image.LANCZOS)

    # Bottom gradient overlay
    overlay = Image.new('RGBA', (W, H), (0, 0, 0, 0))
    od = ImageDraw.Draw(overlay)
    grad_start = 220
    for y in range(grad_start, H):
        alpha = min(220, int((y - grad_start) / (H - grad_start) * 220))
        od.line([(0, y), (W, y)], fill=(0, 0, 0, alpha))

    img = img.convert('RGBA')
    img = Image.alpha_composite(img, overlay)
    draw = ImageDraw.Draw(img)

    max_text_w = W - 40  # 20px padding each side

    # === Main title: car model ===
    font_main, sz_main = auto_font_size(draw, car_model, font_path, max_text_w, 72)
    bbox = draw.textbbox((0, 0), car_model, font=font_main)
    tw, th = bbox[2] - bbox[0], bbox[3] - bbox[1]
    tx = (W - tw) // 2
    ty = 280

    # Shadow
    for dx in range(-3, 4):
        for dy in range(-3, 4):
            draw.text((tx + dx, ty + dy), car_model, fill=(0, 0, 0, 200), font=font_main)
    draw.text((tx, ty), car_model, fill=(255, 255, 80), font=font_main)

    # === Subtitle: brand + tagline ===
    sub_text = ''
    if brand and tagline:
        sub_text = f'{brand} {tagline}'
    elif brand:
        sub_text = brand
    elif tagline:
        sub_text = tagline

    if sub_text:
        font_sub, _ = auto_font_size(draw, sub_text, font_path, max_text_w, 36)
        bbox2 = draw.textbbox((0, 0), sub_text, font=font_sub)
        tw2 = bbox2[2] - bbox2[0]
        tx2 = (W - tw2) // 2
        ty2 = ty + th + 12

        for dx in range(-2, 3):
            for dy in range(-2, 3):
                draw.text((tx2 + dx, ty2 + dy), sub_text, fill=(0, 0, 0, 180), font=font_sub)
        draw.text((tx2, ty2), sub_text, fill=(255, 255, 255), font=font_sub)

    # === Red tag (top-left) ===
    if tag:
        tag_display = f' {tag} '
        font_tag = ImageFont.truetype(font_path, 22)
        bbox_tag = draw.textbbox((0, 0), tag_display, font=font_tag)
        tag_w = bbox_tag[2] - bbox_tag[0]
        tag_h = bbox_tag[3] - bbox_tag[1]
        draw.rounded_rectangle(
            [(15, 15), (15 + tag_w + 10, 15 + tag_h + 10)],
            radius=6, fill=(220, 30, 30, 230)
        )
        draw.text((20, 20), tag_display, fill=(255, 255, 255), font=font_tag)

    # === Store name (bottom-right) ===
    font_sm = ImageFont.truetype(font_path, 16)
    store = '常州道声'
    bbox_s = draw.textbbox((0, 0), store, font=font_sm)
    draw.text((W - (bbox_s[2] - bbox_s[0]) - 15, H - 30), store,
              fill=(255, 255, 255, 180), font=font_sm)

    # Save
    os.makedirs(os.path.dirname(output), exist_ok=True)
    img.convert('RGB').save(output, 'JPEG', quality=90)
    sz = os.path.getsize(output)
    print(f'OK {output} {img.size[0]}x{img.size[1]} {sz}')

if __name__ == '__main__':
    ap = argparse.ArgumentParser(description='Generate VLOG-style car thumbnail')
    ap.add_argument('--source', required=True, help='Source image path or URL')
    ap.add_argument('--output', required=True, help='Output path')
    ap.add_argument('--car-model', required=True, help='Car model name')
    ap.add_argument('--brand', default='', help='Audio brand')
    ap.add_argument('--tagline', default='', help='Tagline text')
    ap.add_argument('--tag', default='音响改装案例', help='Top-left tag')
    args = ap.parse_args()
    generate(args.source, args.output, args.car_model, args.brand, args.tagline, args.tag)
