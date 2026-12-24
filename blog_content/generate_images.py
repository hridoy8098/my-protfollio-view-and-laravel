"""Generate cover, workflow diagram, and cheat-sheet images for imported blog posts.

Usage:
    python blog_content/generate_images.py                 # all posts
    python blog_content/generate_images.py --match langgraph
    python blog_content/generate_images.py --missing-only

Reads:  frontend/database/seed-data/blog-import.json
Writes: frontend/public/images/blog/{slug}-featured.jpg
        frontend/public/images/blog/{slug}-diagram.jpg
        frontend/public/images/blog/{slug}-cheatsheet.jpg
"""

from __future__ import annotations

import argparse
import hashlib
import json
import math
import random
import sys
import time
from concurrent.futures import ThreadPoolExecutor
from functools import lru_cache
from pathlib import Path

from PIL import Image, ImageDraw, ImageFilter, ImageFont

ROOT = Path(__file__).resolve().parent.parent
SOURCE_DIR = Path(__file__).resolve().parent
DATA_FILE = ROOT / "frontend" / "database" / "seed-data" / "blog-import.json"
OUT_DIR = ROOT / "frontend" / "public" / "images" / "blog"
FONT_DIR = Path("C:/Windows/Fonts")

HEAD_FONT = "bahnschrift.ttf"
BODY_FONT = "segoeui.ttf"
BODY_SEMIBOLD = "seguisb.ttf"
BODY_BOLD = "segoeuib.ttf"
MONO_FONT = "consola.ttf"

COVER_SIZE = (1200, 630)
DIAGRAM_SIZE = (1200, 675)
CHEAT_SIZE = (1200, 900)


def hex_rgb(value: str) -> tuple[int, int, int]:
    value = value.lstrip("#")
    return tuple(int(value[i:i + 2], 16) for i in (0, 2, 4))  # type: ignore[return-value]


def rgba(color: tuple[int, int, int], alpha: int) -> tuple[int, int, int, int]:
    return color[0], color[1], color[2], alpha


@lru_cache(maxsize=None)
def font(name: str, size: int, variation: str = "") -> ImageFont.FreeTypeFont:
    face = ImageFont.truetype(str(FONT_DIR / name), size)
    if variation:
        try:
            face.set_variation_by_name(variation)
        except Exception:
            pass
    return face


def head(size: int) -> ImageFont.FreeTypeFont:
    return font(HEAD_FONT, size, "Bold")


def head_semi(size: int) -> ImageFont.FreeTypeFont:
    return font(HEAD_FONT, size, "SemiBold")


def body(size: int) -> ImageFont.FreeTypeFont:
    return font(BODY_FONT, size)


def body_bold(size: int) -> ImageFont.FreeTypeFont:
    return font(BODY_BOLD, size)


def body_semi(size: int) -> ImageFont.FreeTypeFont:
    return font(BODY_SEMIBOLD, size)


def mono(size: int) -> ImageFont.FreeTypeFont:
    return font(MONO_FONT, size)


def wrap_text(draw: ImageDraw.ImageDraw, text: str, face: ImageFont.FreeTypeFont, max_width: int) -> list[str]:
    text = " ".join((text or "").split())
    if not text:
        return []
    words = text.split(" ")
    lines: list[str] = []
    current = ""
    for word in words:
        candidate = word if not current else f"{current} {word}"
        if draw.textlength(candidate, font=face) <= max_width:
            current = candidate
            continue
        if current:
            lines.append(current)
        current = word
        # Break a single impossible long token so it never overflows a card.
        while draw.textlength(current, font=face) > max_width and len(current) > 1:
            cut = len(current) - 1
            while cut > 1 and draw.textlength(current[:cut], font=face) > max_width:
                cut -= 1
            lines.append(current[:cut])
            current = current[cut:]
    if current:
        lines.append(current)
    return lines or [text]


def seed_for(text: str) -> int:
    return int(hashlib.md5(text.encode("utf-8")).hexdigest()[:8], 16)


def vertical_gradient(size: tuple[int, int], top: tuple[int, int, int], bottom: tuple[int, int, int]) -> Image.Image:
    width, height = size
    strip = Image.new("RGB", (1, height))
    px = strip.load()
    for y in range(height):
        ratio = y / max(1, height - 1)
        px[0, y] = (
            int(top[0] + (bottom[0] - top[0]) * ratio),
            int(top[1] + (bottom[1] - top[1]) * ratio),
            int(top[2] + (bottom[2] - top[2]) * ratio),
        )
    return strip.resize(size, Image.Resampling.BILINEAR)


def paste_glow(base: Image.Image, center: tuple[int, int], radius: int, color: tuple[int, int, int], alpha: int) -> None:
    size = radius * 2
    layer = Image.new("RGBA", (size, size), (0, 0, 0, 0))
    draw = ImageDraw.Draw(layer)
    draw.ellipse((0, 0, size - 1, size - 1), fill=rgba(color, alpha))
    layer = layer.filter(ImageFilter.GaussianBlur(radius * 0.42))
    base.alpha_composite(layer, (center[0] - radius, center[1] - radius))


@lru_cache(maxsize=96)
def background(size: tuple[int, int], accent_hex: str, accent2_hex: str, variant: int) -> Image.Image:
    width, height = size
    accent = hex_rgb(accent_hex)
    accent2 = hex_rgb(accent2_hex)
    rng = random.Random(variant * 7919 + width + height)

    top = (4, 9, 20)
    bottom = (9, 21, 39)
    base = vertical_gradient(size, top, bottom).convert("RGBA")

    if variant % 2 == 0:
        paste_glow(base, (width - 100, 30), 330, accent, 72)
        paste_glow(base, (width - 260, height - 30), 250, accent2, 42)
        paste_glow(base, (40, height - 80), 230, (30, 120, 220), 34)
    else:
        paste_glow(base, (width - 160, height - 40), 340, accent, 70)
        paste_glow(base, (width - 360, 10), 240, accent2, 42)
        paste_glow(base, (0, 20), 210, (30, 120, 220), 34)

    overlay = Image.new("RGBA", size, (0, 0, 0, 0))
    draw = ImageDraw.Draw(overlay)

    # Technical grid.
    step = 48
    for x in range(0, width + 1, step):
        draw.line((x, 0, x, height), fill=(148, 180, 220, 14), width=1)
    for y in range(0, height + 1, step):
        draw.line((0, y, width, y), fill=(148, 180, 220, 14), width=1)

    # Orbit rings and scattered nodes on the right edge.
    cx = width - 120 + rng.randint(-30, 30)
    cy = int(height * 0.34) + rng.randint(-24, 24)
    for radius, alpha in ((130, 50), (210, 38), (300, 28), (400, 20)):
        draw.ellipse((cx - radius, cy - radius, cx + radius, cy + radius), outline=rgba(accent, alpha), width=2)
    for _ in range(16):
        angle = rng.uniform(0, math.tau)
        radius = rng.choice((130, 210, 300, 400))
        px = int(cx + math.cos(angle) * radius)
        py = int(cy + math.sin(angle) * radius)
        dot = 3 if rng.random() > 0.3 else 5
        color = accent if rng.random() > 0.35 else accent2
        draw.ellipse((px - dot, py - dot, px + dot, py + dot), fill=rgba(color, 140))

    # Diagonal light streaks.
    for offset, alpha in ((0, 26), (70, 16), (170, 10)):
        draw.line((width - 460 + offset, height + 30, width + 30, 170 + offset), fill=rgba(accent2, alpha), width=2)

    # Bottom-right corner bracket.
    draw.line((width - 78, height - 30, width - 30, height - 30), fill=rgba(accent, 110), width=3)
    draw.line((width - 30, height - 78, width - 30, height - 30), fill=rgba(accent, 110), width=3)

    base.alpha_composite(overlay)
    return base


def draw_pill(draw: ImageDraw.ImageDraw, right: int, top: int, label: str, accent: tuple[int, int, int], text_color: tuple[int, int, int, int] = (240, 249, 255, 255)) -> int:
    face = body_bold(16)
    text = label.upper()
    pad_x = 18
    height = 36
    width = int(draw.textlength(text, font=face)) + pad_x * 2 + 16
    left = right - width
    draw.rounded_rectangle((left, top, right, top + height), radius=18, fill=rgba(accent, 42), outline=rgba(accent, 150), width=1)
    # small beacon dot
    draw.ellipse((left + 14, top + 14, left + 22, top + 22), fill=rgba(accent, 255))
    draw.text((left + 30, top + 8), text, font=face, fill=text_color)
    return left


def draw_kicker(draw: ImageDraw.ImageDraw, x: int, y: int, accent: tuple[int, int, int], label: str = "HRIDOY HUSSAIN  //  ENGINEERING JOURNAL") -> None:
    draw.rounded_rectangle((x, y + 4, x + 5, y + 22), radius=2, fill=rgba(accent, 255))
    draw.text((x + 16, y + 1), label, font=mono(15), fill=(203, 220, 240, 225))


def draw_footer(draw: ImageDraw.ImageDraw, width: int, height: int, left: str, right: str, accent: tuple[int, int, int]) -> None:
    line_y = height - 78
    draw.line((70, line_y, width - 70, line_y), fill=(255, 255, 255, 26), width=1)
    draw.text((70, line_y + 18), left, font=body_semi(18), fill=(226, 236, 248, 220))
    tw = draw.textlength(right, font=mono(15))
    draw.text((width - 70 - tw, line_y + 22), right, font=mono(15), fill=rgba(accent, 230))


def draw_cover(item: dict, cat: dict) -> Image.Image:
    width, height = COVER_SIZE
    accent = hex_rgb(cat["accent"])
    accent2 = hex_rgb(cat["accent2"])
    seed = seed_for(item["slug"])
    image = background(COVER_SIZE, cat["accent"], cat["accent2"], seed % 3).copy()
    draw = ImageDraw.Draw(image, "RGBA")

    draw_kicker(draw, 70, 44, accent)
    draw_pill(draw, width - 70, 38, cat["label"], accent)

    title = item["title"]
    usable = width - 140
    length = len(title)
    if length <= 46:
        size = 68
    elif length <= 60:
        size = 62
    elif length <= 76:
        size = 56
    elif length <= 92:
        size = 50
    else:
        size = 45

    lines: list[str] = []
    while True:
        face = head(size)
        lines = wrap_text(draw, title, face, usable)
        line_height = int(size * 1.1)
        block_height = len(lines) * line_height
        widest = max(draw.textlength(line, font=face) for line in lines) if lines else 0
        if (len(lines) <= 4 and block_height <= 305 and widest <= usable) or size <= 36:
            break
        size -= 3

    block_height = len(lines) * line_height
    start_y = 132 + max(0, (300 - block_height) // 2)
    text_y = start_y
    for line in lines:
        # Soft drop shadow keeps the headline legible over orbit decoration.
        draw.text((73, text_y + 3), line, font=face, fill=(0, 0, 0, 130))
        draw.text((70, text_y), line, font=face, fill=(248, 250, 252, 255))
        text_y += line_height

    underline_y = min(text_y + 24, height - 118)
    draw.rounded_rectangle((70, underline_y, 178, underline_y + 5), radius=2, fill=rgba(accent, 255))
    draw.rounded_rectangle((186, underline_y, 238, underline_y + 5), radius=2, fill=rgba(accent2, 220))
    draw.rounded_rectangle((246, underline_y, 270, underline_y + 5), radius=2, fill=rgba(accent, 150))

    left = f"By {item['author']}   |   {item['read_time']} min read   |   {item['word_count']:,} words"
    draw_footer(draw, width, height, left, "2026  //  ENGINEERING JOURNAL", accent)
    return image


def draw_diagram(item: dict, cat: dict) -> Image.Image:
    width, height = DIAGRAM_SIZE
    accent = hex_rgb(cat["accent"])
    accent2 = hex_rgb(cat["accent2"])
    seed = seed_for(item["slug"] + "diagram")
    image = background(DIAGRAM_SIZE, cat["accent"], cat["accent2"], seed % 3).copy()
    draw = ImageDraw.Draw(image, "RGBA")

    draw_kicker(draw, 70, 40, accent, "WORKFLOW DIAGRAM  //  STEP BY STEP")
    draw_pill(draw, width - 70, 36, cat["label"], accent)

    diagram = item["images"][0]
    diagram_title = item["diagram"]["title"]
    title_face = head(40)
    title_lines = wrap_text(draw, diagram_title, title_face, width - 140)
    if len(title_lines) > 2:
        title_face = head(34)
        title_lines = wrap_text(draw, diagram_title, title_face, width - 140)[:3]
    line_h = 46 if title_face.size >= 40 else 40
    title_y = 92
    for line in title_lines:
        draw.text((70, title_y), line, font=title_face, fill=(248, 250, 252, 255))
        title_y += line_h

    steps: list[str] = item["diagram"]["steps"]
    count = len(steps)
    top = title_y + 26
    bottom_limit = height - 86
    gap = 12
    available = bottom_limit - top
    row_h = min(78, int((available - gap * (count - 1)) / count))

    size = 24 if row_h >= 68 else 22
    face = body_semi(size)
    line_height = int(size * 1.28)
    wrapped = [wrap_text(draw, step, face, 900) for step in steps]
    if any(len(lines) > 2 for lines in wrapped) or max(len(lines) for lines in wrapped) * line_height + 18 > row_h:
        size = 20
        face = body_semi(size)
        line_height = int(size * 1.28)
        wrapped = [wrap_text(draw, step, face, 900) for step in steps]

    node_x = 106
    first_center = top + row_h // 2
    last_center = top + (count - 1) * (row_h + gap) + row_h // 2
    draw.line((node_x, first_center, node_x, last_center), fill=rgba(accent, 80), width=2)

    for index, lines in enumerate(wrapped):
        y = top + index * (row_h + gap)
        card_left = 144
        card_right = width - 70
        draw.rounded_rectangle((card_left, y, card_right, y + row_h), radius=16, fill=(255, 255, 255, 16), outline=rgba(accent, 86), width=1)
        # node circle
        radius = 21
        cy = y + row_h // 2
        draw.ellipse((node_x - radius, cy - radius, node_x + radius, cy + radius), fill=(8, 18, 34, 255), outline=rgba(accent, 235), width=2)
        number = f"{index + 1:02d}"
        nw = draw.textlength(number, font=mono(15))
        draw.text((node_x - nw / 2, cy - 9), number, font=mono(15), fill=rgba(accent, 255))
        # text block vertically centered
        text_h = len(lines) * line_height
        ty = cy - text_h / 2 - 1
        for line in lines:
            draw.text((174, ty), line, font=face, fill=(236, 244, 255, 240))
            ty += line_height
        # tiny arrow marker on the right except the last step
        if index < count - 1:
            ax = card_right - 28
            draw.line((ax, y + row_h + 1, ax, y + row_h + gap - 1), fill=rgba(accent2, 120), width=2)

    draw_footer(draw, width, height, f"{item['author']}   |   {cat['label']}", "WORKFLOW  //  2026", accent)
    return image


def draw_check(draw: ImageDraw.ImageDraw, x: int, y: int, color: tuple[int, int, int, int]) -> None:
    draw.line((x, y + 7, x + 5, y + 12), fill=color, width=3)
    draw.line((x + 5, y + 12, x + 13, y + 2), fill=color, width=3)


def draw_cheatsheet(item: dict, cat: dict) -> Image.Image:
    width, height = CHEAT_SIZE
    accent = hex_rgb(cat["accent"])
    accent2 = hex_rgb(cat["accent2"])
    seed = seed_for(item["slug"] + "cheat")
    image = background(CHEAT_SIZE, cat["accent"], cat["accent2"], seed % 3).copy()
    draw = ImageDraw.Draw(image, "RGBA")

    draw_kicker(draw, 64, 36, accent, "QUICK REFERENCE  //  CHEAT SHEET")
    draw_pill(draw, width - 64, 32, cat["label"], accent)

    diagram = item["images"][0]
    diagram_title = item["diagram"]["title"]
    heading = f"Quick Reference: {diagram_title}"
    title_face = head(38)
    title_lines = wrap_text(draw, heading, title_face, width - 128)
    if len(title_lines) > 2:
        title_face = head(32)
        title_lines = wrap_text(draw, heading, title_face, width - 128)[:3]
    line_h = 44 if title_face.size >= 38 else 38
    ty = 84
    for line in title_lines:
        draw.text((64, ty), line, font=title_face, fill=(248, 250, 252, 255))
        ty += line_h

    column_top = ty + 20
    draw.line((64, column_top, width - 64, column_top), fill=(255, 255, 255, 28), width=1)
    columns_y = column_top + 24
    footer_line = height - 74
    available_h = footer_line - columns_y - 16

    left_x, left_w = 64, 500
    right_x, right_w = 626, 510

    def draw_column_header(x: int, label: str, color: tuple[int, int, int], width_limit: int) -> None:
        draw.rounded_rectangle((x, columns_y + 2, x + 5, columns_y + 26), radius=2, fill=rgba(color, 255))
        draw.text((x + 16, columns_y + 1), label.upper(), font=body_bold(18), fill=rgba(color, 255))

    draw_column_header(left_x, "Workflow", accent, left_w)
    draw_column_header(right_x, "Key Takeaways", accent2, right_w)
    body_top = columns_y + 46

    steps: list[str] = item["diagram"]["steps"]
    takeaways: list[str] = item["key_takeaways"]

    # Pick a body size that fits both columns inside the available height.
    chosen = None
    for size in (22, 21, 20, 19, 18, 17, 16):
        face = body(size)
        line_height = int(size * 1.34)
        step_lines = [wrap_text(draw, step, face, left_w - 52) for step in steps]
        take_lines = [wrap_text(draw, take, face, right_w - 42) for take in takeaways]
        step_gap = 13
        need_left = sum(len(lines) * line_height + 18 for lines in step_lines) + step_gap * (len(step_lines) - 1)
        need_right = sum(len(lines) * line_height + 18 for lines in take_lines) + step_gap * (len(take_lines) - 1)
        if max(need_left, need_right) <= available_h:
            chosen = (size, face, line_height, step_lines, take_lines, step_gap)
            break
    if chosen is None:
        face = body(15)
        line_height = 20
        step_lines = [wrap_text(draw, step, face, left_w - 52) for step in steps]
        take_lines = [wrap_text(draw, take, face, right_w - 42) for take in takeaways]
        chosen = (15, face, line_height, step_lines, take_lines, 8)

    size, face, line_height, step_lines, take_lines, gap = chosen

    # Left: numbered workflow steps.
    y = body_top
    node_x = left_x + 17
    centers: list[int] = []
    for index, lines in enumerate(step_lines):
        row_h = len(lines) * line_height + 18
        cy = y + 16
        centers.append(cy)
        draw.ellipse((node_x - 15, cy - 15, node_x + 15, cy + 15), fill=(8, 18, 34, 255), outline=rgba(accent, 230), width=2)
        num = f"{index + 1:02d}" if index < 99 else str(index + 1)
        num_face = mono(11 if len(num) > 2 else 12)
        nw = draw.textlength(num, font=num_face)
        draw.text((node_x - nw / 2, cy - 8), num, font=num_face, fill=rgba(accent, 255))
        line_y = y + 2
        for line in lines:
            draw.text((left_x + 44, line_y), line, font=face, fill=(230, 239, 250, 238))
            line_y += line_height
        y += row_h + gap
    if len(centers) > 1:
        draw.line((node_x, centers[0] + 16, node_x, centers[-1] - 16), fill=rgba(accent, 70), width=2)

    # Right: checked takeaways with subtle row separators.
    y = body_top
    for index, lines in enumerate(take_lines):
        row_h = len(lines) * line_height + 18
        box = 24
        by = y + 1
        draw.rounded_rectangle((right_x, by, right_x + box, by + box), radius=7, fill=rgba(accent2, 34), outline=rgba(accent2, 130), width=1)
        draw_check(draw, right_x + 5, by + 4, rgba(accent2, 255))
        line_y = y + 2
        for line in lines:
            draw.text((right_x + 38, line_y), line, font=face, fill=(230, 239, 250, 238))
            line_y += line_height
        y += row_h + gap
        if index < len(take_lines) - 1:
            draw.line((right_x, y - gap // 2 - 1, right_x + right_w, y - gap // 2 - 1), fill=(255, 255, 255, 22), width=1)

    draw_footer(draw, width, height, f"{item['author']}   |   {cat['label']}", "QUICK REFERENCE  //  2026", accent)
    return image


def save_jpeg(image: Image.Image, path: Path) -> None:
    image.convert("RGB").save(path, "JPEG", quality=89, optimize=True, progressive=True)


def process_item(item: dict, category_map: dict[str, dict], missing_only: bool) -> int:
    cat = category_map[item["category"]]
    slug = item["slug"]
    out = []
    out.append((OUT_DIR / f"{slug}-featured.jpg", draw_cover))
    out.append((OUT_DIR / f"{slug}-diagram.jpg", draw_diagram))
    out.append((OUT_DIR / f"{slug}-cheatsheet.jpg", draw_cheatsheet))
    written = 0
    for path, renderer in out:
        if missing_only and path.exists():
            continue
        save_jpeg(renderer(item, cat), path)
        written += 1
    return written


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("--match", default="", help="only generate posts whose slug/title contains this text")
    parser.add_argument("--missing-only", action="store_true", help="skip files that already exist")
    parser.add_argument("--workers", type=int, default=4)
    args = parser.parse_args()

    if not DATA_FILE.exists():
        print(f"Missing {DATA_FILE}. Run build_blogs.py first.")
        return 1

    payload = json.loads(DATA_FILE.read_text(encoding="utf-8"))
    category_map = {category["value"]: category for category in payload["categories"]}
    posts = payload["posts"]
    if args.match:
        needle = args.match.lower()
        posts = [post for post in posts if needle in post["slug"].lower() or needle in post["title"].lower()]

    if not posts:
        print("No posts matched.")
        return 1

    OUT_DIR.mkdir(parents=True, exist_ok=True)
    started = time.time()
    total = 0
    with ThreadPoolExecutor(max_workers=max(1, args.workers)) as pool:
        futures = []
        for post in posts:
            futures.append((post, pool.submit(process_item, post, category_map, args.missing_only)))
        for post, future in futures:
            total += future.result()
            print(f"  generated {post['slug']}")
    elapsed = time.time() - started
    print(f"Done: {len(posts)} posts, {total} images written in {elapsed:.1f}s -> {OUT_DIR}")
    return 0


if __name__ == "__main__":
    sys.exit(main())
