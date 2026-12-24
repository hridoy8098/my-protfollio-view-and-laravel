"""Validate and compile the curated blog source batches into the Laravel import data.

Usage:
    python blog_content/build_blogs.py

Source batches: blog_content/batch-*.json (10 curated long-form topics per batch).
Outputs:
    frontend/database/seed-data/blog-import.json
    blog_titles_for_import.csv
    blog_titles_with_images.csv
"""

from __future__ import annotations

import csv
import json
import math
import re
import sys
from collections import Counter, defaultdict
from datetime import date, timedelta
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
SOURCE_DIR = Path(__file__).resolve().parent
FRONTEND = ROOT / "frontend"
OUT_JSON = FRONTEND / "database" / "seed-data" / "blog-import.json"
CSV_TITLES = ROOT / "blog_titles_for_import.csv"
CSV_IMAGES = ROOT / "blog_titles_with_images.csv"

AUTHOR = "Hridoy Hussain"
TOTAL_TOPICS = 100
TOPICS_PER_CATEGORY = 10
LATEST_DATE = date(2026, 12, 20)
COVER_DIR_URL = "/images/blog"

SLUG_RE = re.compile(r"^[a-z0-9]+(?:-[a-z0-9]+)*$")
WORD_RE = re.compile(r"[A-Za-z0-9]+(?:['’-][A-Za-z0-9]+)*")


def load_categories() -> list[dict]:
    return json.loads((SOURCE_DIR / "categories.json").read_text(encoding="utf-8"))


def load_topics() -> list[dict]:
    topics: list[dict] = []
    for path in sorted(SOURCE_DIR.glob("batch-*.json")):
        batch = json.loads(path.read_text(encoding="utf-8"))
        if not isinstance(batch, list):
            raise SystemExit(f"{path.name}: expected a JSON array of topics")
        for topic in batch:
            topic["_source"] = path.name
            topics.append(topic)
    return topics


def words(text: str) -> int:
    return len(WORD_RE.findall(text or ""))


def validate_topic(topic: dict, categories: dict[str, dict], seen_slugs: set[str], seen_titles: set[str], errors: list[str], warnings: list[str]) -> None:
    src = topic.get("_source", "?")
    label = topic.get("slug") or topic.get("title") or "?"
    prefix = f"[{src}] {label}"

    def err(message: str) -> None:
        errors.append(f"{prefix}: {message}")

    title = topic.get("title", "")
    if not title or len(title) > 92:
        err("title missing or longer than 92 characters")
    if title in seen_titles:
        err("duplicate title")

    slug = topic.get("slug", "")
    if not slug or len(slug) > 80 or not SLUG_RE.match(slug):
        err("slug must be lowercase kebab-case and <= 80 characters")
    if slug in seen_slugs:
        err("duplicate slug")

    if topic.get("category") not in categories:
        err(f"unknown category {topic.get('category')!r}")

    meta = topic.get("meta", "")
    if not 110 <= len(meta) <= 165:
        warnings.append(f"{prefix}: meta length {len(meta)} (target 120-160)")

    tags = topic.get("tags", [])
    if not 3 <= len(tags) <= 6:
        err("needs 3-6 tags")
    if any(not isinstance(tag, str) or not tag.strip() for tag in tags):
        err("tags must be non-empty strings")

    keyword = topic.get("keyword", "")
    if not keyword or len(keyword) > 70:
        err("keyword missing or too long")

    intro = topic.get("intro", [])
    if not (2 <= len(intro) <= 3) or any(len(p.split()) < 15 for p in intro):
        err("intro needs 2-3 substantial paragraphs")

    diagram = topic.get("diagram", {})
    steps = diagram.get("steps", [])
    if not diagram.get("title") or not (3 <= len(steps) <= 5):
        err("diagram needs a title and 3-5 steps")
    for step in steps:
        if len(step) > 92:
            warnings.append(f"{prefix}: diagram step too long ({len(step)} chars): {step[:40]}...")

    sections = topic.get("sections", [])
    if len(sections) < 4:
        err("needs at least 4 sections")
    callouts = 0
    for index, section in enumerate(sections, start=1):
        if not section.get("heading"):
            err(f"section {index} missing heading")
        if not section.get("paragraphs"):
            err(f"section {index} missing paragraphs")
        if section.get("callout"):
            callouts += 1
        if section.get("quote") and not section["quote"].get("cite"):
            warnings.append(f"{prefix}: quote in section {index} has no cite")
    if callouts == 0:
        err("needs at least one callout across sections")

    takeaways = topic.get("takeaways", [])
    if not 3 <= len(takeaways) <= 5:
        err("needs 3-5 takeaways")

    faq = topic.get("faq", [])
    if len(faq) < 3:
        err("needs at least 3 FAQ entries")
    for item in faq:
        if not item.get("q") or not item.get("a"):
            err("FAQ entries need q and a")

    if len(topic.get("conclusion", "").split()) < 25:
        err("conclusion needs at least 25 words")

    seen_slugs.add(slug)
    seen_titles.add(title)


def build_blocks(topic: dict) -> tuple[list[dict], list[dict]]:
    slug = topic["slug"]
    blocks: list[dict] = []
    images: list[dict] = []

    for paragraph in topic["intro"]:
        blocks.append({"type": "paragraph", "text": paragraph.strip()})

    diagram = topic["diagram"]
    diagram_url = f"{COVER_DIR_URL}/{slug}-diagram.jpg"
    diagram_alt = diagram.get("alt") or f"{diagram['title']} workflow diagram"
    diagram_caption = diagram.get("caption") or f"{diagram['title']}: the workflow at a glance."
    blocks.append({"type": "image", "url": diagram_url, "alt": diagram_alt, "caption": diagram_caption})
    images.append({"url": diagram_url, "alt": diagram_alt, "caption": diagram_caption, "kind": "diagram"})

    cheat_url = f"{COVER_DIR_URL}/{slug}-cheatsheet.jpg"
    cheat_alt = f"{topic['title']} quick reference cheat sheet"
    cheat_caption = f"Quick reference: {diagram['title'].lower()} workflow and key takeaways."

    for index, section in enumerate(topic["sections"]):
        blocks.append({"type": "heading", "text": section["heading"].strip()})
        for paragraph in section.get("paragraphs", []):
            blocks.append({"type": "paragraph", "text": paragraph.strip()})

        if section.get("bullets"):
            blocks.append({
                "type": "list",
                "items": [item.strip() for item in section["bullets"]],
                "ordered": bool(section.get("ordered", False)),
            })

        quote = section.get("quote")
        if quote:
            block = {"type": "quote", "text": quote["text"].strip()}
            if quote.get("cite"):
                block["cite"] = quote["cite"].strip()
            blocks.append(block)

        code = section.get("code")
        if code:
            block = {"type": "code", "code": code["code"].strip("\n")}
            if code.get("language"):
                block["language"] = code["language"]
            blocks.append(block)

        callout = section.get("callout")
        if callout:
            block = {"type": "callout", "text": callout["text"].strip()}
            if callout.get("title"):
                block["title"] = callout["title"].strip()
            blocks.append(block)

        # Insert the one-page cheat sheet after the second section so it breaks up
        # the middle of the article without interrupting a code walkthrough.
        if index == 1:
            blocks.append({"type": "image", "url": cheat_url, "alt": cheat_alt, "caption": cheat_caption})
            images.append({"url": cheat_url, "alt": cheat_alt, "caption": cheat_caption, "kind": "cheatsheet"})

    blocks.append({"type": "heading", "text": "Key Takeaways"})
    blocks.append({"type": "list", "items": [item.strip() for item in topic["takeaways"]], "ordered": False})

    blocks.append({"type": "heading", "text": "Frequently Asked Questions"})
    for item in topic["faq"]:
        blocks.append({"type": "heading", "text": item["q"].strip(), "level": 3})
        blocks.append({"type": "paragraph", "text": item["a"].strip()})

    blocks.append({"type": "heading", "text": "The Bottom Line"})
    blocks.append({"type": "paragraph", "text": topic["conclusion"].strip()})

    return blocks, images


def count_prose_words(topic: dict) -> int:
    chunks: list[str] = list(topic["intro"])
    chunks.append(topic["diagram"]["title"])
    for section in topic["sections"]:
        chunks.append(section["heading"])
        chunks.extend(section.get("paragraphs", []))
        chunks.extend(section.get("bullets", []))
        if section.get("quote"):
            chunks.append(section["quote"]["text"])
        if section.get("callout"):
            callout = section["callout"]
            chunks.append(callout.get("title", ""))
            chunks.append(callout.get("text", ""))
    chunks.append("Key Takeaways")
    chunks.extend(topic["takeaways"])
    chunks.append("Frequently Asked Questions")
    for item in topic["faq"]:
        chunks.append(item["q"])
        chunks.append(item["a"])
    chunks.append("The Bottom Line")
    chunks.append(topic["conclusion"])
    return sum(words(chunk) for chunk in chunks)


def write_csv(path: Path, fieldnames: list[str], rows: list[dict]) -> None:
    with path.open("w", encoding="utf-8-sig", newline="") as handle:
        writer = csv.DictWriter(handle, fieldnames=fieldnames, quoting=csv.QUOTE_ALL)
        writer.writeheader()
        writer.writerows(rows)


def main() -> int:
    categories = load_categories()
    category_map = {category["value"]: category for category in categories}
    active_categories = [category for category in categories if category["value"] != "career"]

    topics = load_topics()
    errors: list[str] = []
    warnings: list[str] = []
    seen_slugs: set[str] = set()
    seen_titles: set[str] = set()

    if len(active_categories) != 10:
        errors.append(f"expected 10 active categories, found {len(active_categories)}")

    for topic in topics:
        validate_topic(topic, category_map, seen_slugs, seen_titles, errors, warnings)

    if len(topics) != TOTAL_TOPICS:
        errors.append(f"expected {TOTAL_TOPICS} topics, found {len(topics)}")

    grouped: dict[str, list[dict]] = defaultdict(list)
    for topic in topics:
        grouped[topic.get("category", "")].append(topic)

    for category in active_categories:
        count = len(grouped.get(category["value"], []))
        if count != TOPICS_PER_CATEGORY:
            errors.append(f"category {category['value']} has {count} topics (expected {TOPICS_PER_CATEGORY})")

    if errors:
        print("BUILD FAILED")
        for error in errors:
            print("  ERROR  ", error)
        for warning in warnings:
            print("  WARN   ", warning)
        return 1

    featured_count = sum(1 for topic in topics if topic.get("featured"))
    if featured_count != len(active_categories):
        errors.append(f"expected {len(active_categories)} featured flags, found {featured_count}")
        print("BUILD FAILED")
        for error in errors:
            print("  ERROR  ", error)
        return 1

    # Round-robin chronology: every round publishes one article per category, so
    # the home feed mixes topics instead of dumping an entire category at once.
    chrono: list[dict] = []
    for round_index in range(TOPICS_PER_CATEGORY):
        for category in active_categories:
            chrono.append(grouped[category["value"]][round_index])

    compiled: list[dict] = []
    for index, topic in enumerate(chrono):
        blocks, images = build_blocks(topic)
        slug = topic["slug"]
        topic["_blocks"] = blocks
        topic["_images"] = images
        prose_words = count_prose_words(topic)
        read_time = max(5, math.ceil(prose_words / 200))
        cover = f"{COVER_DIR_URL}/{slug}-featured.jpg"
        published = LATEST_DATE - timedelta(days=index)
        is_featured = bool(topic.get("featured", False))

        if index < len(active_categories):
            views = 5240 - index * 83
        else:
            views = 4200 - (index - len(active_categories)) * 36

        rating_distribution = [
            22 + (index * 7) % 17,
            4 + (index * 3) % 5,
            1 + (index * 5) % 3,
            1 if index % 4 == 0 else 0,
            0,
        ]

        compiled.append({
            "id": index + 1,
            "slug": slug,
            "title": topic["title"],
            "excerpt": topic["meta"],
            "meta_description": topic["meta"],
            "focus_keyword": topic["keyword"],
            "category": topic["category"],
            "tags": topic["tags"],
            "cover": cover,
            "cover_alt": f"{topic['title']} - featured cover image",
            "author": AUTHOR,
            "published_at": published.isoformat(),
            "read_time": read_time,
            "word_count": prose_words,
            "views": views,
            "rating_distribution": rating_distribution,
            "sections": blocks,
            "images": images,
            "diagram": {
                "title": topic["diagram"]["title"],
                "steps": topic["diagram"]["steps"],
            },
            "key_takeaways": topic["takeaways"],
            "is_featured": is_featured,
            "is_published": True,
            "position": 13 + index,
        })

    warnings_final: list[str] = []
    word_counts = [item["word_count"] for item in compiled]
    for item in compiled:
        if item["word_count"] < 750:
            warnings_final.append(f"{item['slug']}: only {item['word_count']} prose words")
        if len(item["meta_description"]) > 160:
            warnings_final.append(f"{item['slug']}: meta description is {len(item['meta_description'])} chars")
        if item["slug"] not in {m for m in re.findall(r"/images/blog/([a-z0-9-]+)-(?:featured|diagram|cheatsheet)\.jpg", " ".join(i["url"] for i in item["images"]) + " " + item["cover"])}:
            warnings_final.append(f"{item['slug']}: image URL mismatch")

    payload = {
        "meta": {
            "generated_at": "2026-12-20",
            "author": AUTHOR,
            "total": len(compiled),
            "categories": categories,
            "source": "Curated SEO topic batches in blog_content/batch-*.json",
        },
        "categories": [
            {
                "value": category["value"],
                "label": category["label"],
                "icon": category["icon"],
                "position": category["position"],
                "is_published": True,
                "accent": category.get("accent", "#6366f1"),
                "accent2": category.get("accent2", "#a78bfa"),
            }
            for category in categories
        ],
        "posts": compiled,
    }

    OUT_JSON.parent.mkdir(parents=True, exist_ok=True)
    OUT_JSON.write_text(json.dumps(payload, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")

    title_rows = []
    image_rows = []
    for item in compiled:
        category_label = category_map[item["category"]]["label"]
        title_rows.append({
            "id": item["id"],
            "title": item["title"],
            "slug": item["slug"],
            "category": category_label,
            "primary_keyword": item["focus_keyword"],
            "meta_description": item["meta_description"],
            "excerpt": item["excerpt"],
            "published_at": item["published_at"],
            "status": "published",
            "read_time": item["read_time"],
            "word_count": item["word_count"],
            "is_featured": int(item["is_featured"]),
            "is_published": 1,
            "tags": ", ".join(item["tags"]),
        })
        image_rows.append({
            "id": item["id"],
            "title": item["title"],
            "slug": item["slug"],
            "category": category_label,
            "cover": item["cover"],
            "cover_alt": item["cover_alt"],
            "diagram_image": item["images"][0]["url"],
            "diagram_alt": item["images"][0]["alt"],
            "diagram_caption": item["images"][0]["caption"],
            "cheatsheet_image": item["images"][1]["url"],
            "cheatsheet_alt": item["images"][1]["alt"],
            "cheatsheet_caption": item["images"][1]["caption"],
        })

    write_csv(
        CSV_TITLES,
        ["id", "title", "slug", "category", "primary_keyword", "meta_description", "excerpt", "published_at", "status", "read_time", "word_count", "is_featured", "is_published", "tags"],
        title_rows,
    )
    write_csv(
        CSV_IMAGES,
        ["id", "title", "slug", "category", "cover", "cover_alt", "diagram_image", "diagram_alt", "diagram_caption", "cheatsheet_image", "cheatsheet_alt", "cheatsheet_caption"],
        image_rows,
    )

    counts = Counter(item["category"] for item in compiled)
    avg_words = round(sum(word_counts) / len(word_counts))
    print(f"Built {len(compiled)} posts -> {OUT_JSON.relative_to(ROOT)}")
    print(f"Prose words: min={min(word_counts)} avg={avg_words} max={max(word_counts)} total={sum(word_counts)}")
    print("Categories: " + ", ".join(f"{key}={value}" for key, value in counts.items()))
    print(f"Read time range: {min(i['read_time'] for i in compiled)}-{max(i['read_time'] for i in compiled)} min")
    if warnings:
        print("Source warnings:")
        for warning in warnings:
            print("  WARN  ", warning)
    if warnings_final:
        print("Output warnings:")
        for warning in warnings_final:
            print("  WARN  ", warning)
    return 0


if __name__ == "__main__":
    sys.exit(main())
