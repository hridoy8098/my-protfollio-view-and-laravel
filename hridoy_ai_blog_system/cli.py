#!/usr/bin/env python3
"""
CLI interface for Hridoy AI Bilingual Blog Generation System.
"""

import argparse
import asyncio
import json
import sys
import os
from pathlib import Path
from typing import Optional

# Add parent directory to path for imports
sys.path.insert(0, str(Path(__file__).parent))

from core.config import BlogConfig, DEFAULT_CONFIG, load_config_from_env
from core.generator import BlogGenerator, generate_blog_sync
from core.writer import save_blog_package
from core.models import BilingualBlogPackage


def create_parser() -> argparse.ArgumentParser:
    """Create command-line argument parser."""
    parser = argparse.ArgumentParser(
        description="Hridoy AI - Bilingual Tech Blog Generation System",
        formatter_class=argparse.RawDescriptionHelpFormatter,
        epilog="""
Examples:
  # Generate a blog with all defaults
  python -m hridoy_ai_blog_system.cli "Building AI Agents with LangGraph"

  # Generate with custom options
  python -m hridoy_ai_blog_system.cli "React 19 Server Components" \\
    --audience "Frontend developers" \\
    --type "DETAILED_TUTORIAL" \\
    --tech "React 19, Next.js 15" \\
    --output "./my-blogs"

  # Generate from JSON config file
  python -m hridoy_ai_blog_system.cli --config blog-config.json

  # Check system status
  python -m hridoy_ai_blog_system.cli --status
        """
    )
    
    # Main arguments
    parser.add_argument(
        "topic",
        nargs="?",
        help="Blog topic (required unless --config is used)"
    )
    
    # Optional parameters
    parser.add_argument(
        "--audience", "-a",
        default="Intermediate developers",
        help="Target audience description"
    )
    parser.add_argument(
        "--type", "-t",
        default="COMPLETE_GUIDE",
        choices=[at.name for at in __import__('core.config', fromlist=['ArticleType']).ArticleType],
        help="Article type"
    )
    parser.add_argument(
        "--tech", "--technology",
        default="",
        help="Primary technology/framework"
    )
    parser.add_argument(
        "--instructions", "-i",
        default="",
        help="Special instructions for the article"
    )
    parser.add_argument(
        "--output", "-o",
        default=None,
        help="Output directory (default: config output_base_dir)"
    )
    parser.add_argument(
        "--config", "-c",
        help="JSON config file with all parameters"
    )
    parser.add_argument(
        "--publish",
        action="store_true",
        help="Mark as published (not draft)"
    )
    parser.add_argument(
        "--status",
        action="store_true",
        help="Show system status and exit"
    )
    parser.add_argument(
        "--verbose", "-v",
        action="store_true",
        help="Verbose output"
    )
    parser.add_argument(
        "--version",
        action="version",
        version="Hridoy AI Blog System 1.0.0"
    )
    
    return parser


def load_config_file(config_path: str) -> dict:
    """Load configuration from JSON file."""
    with open(config_path, 'r', encoding='utf-8') as f:
        return json.load(f)


def show_status(config: BlogConfig):
    """Display system status."""
    print("=" * 60)
    print("HRIDOY AI BILINGUAL BLOG SYSTEM - STATUS")
    print("=" * 60)
    print(f"Version: 1.0.0")
    print(f"Site: {config.site_name} ({config.site_url})")
    print(f"Author: {config.author_name}")
    print(f"Languages: {', '.join(config.supported_languages)}")
    print(f"Min Quality Score: {config.minimum_quality_score}")
    print(f"Output Directory: {config.output_base_dir}")
    print(f"English URL Prefix: {config.english_url_prefix}")
    print(f"Bengali URL Prefix: {config.bengali_url_prefix}")
    print(f"Drafts Dir: {config.drafts_dir}")
    print(f"Published Dir: {config.published_dir}")
    print()
    print("Article Types:")
    from core.config import ArticleType
    for at in ArticleType:
        print(f"  {at.name}: {at.min_words}-{at.max_words} words")
    print()
    print("Quality Gates:")
    for gate in config.critical_gates:
        print(f"  - {gate}")
    print("=" * 60)


async def generate_blog_async(args, config: BlogConfig) -> BilingualBlogPackage:
    """Generate blog asynchronously."""
    generator = BlogGenerator(config)
    
    print(f"\n[START] Generating bilingual blog for: {args.topic}")
    print(f"   Audience: {args.audience}")
    print(f"   Type: {args.type}")
    print(f"   Technology: {args.tech or 'Auto-detect'}")
    if args.instructions:
        print(f"   Instructions: {args.instructions}")
    print()
    
    package = await generator.generate(
        topic=args.topic,
        target_audience=args.audience,
        article_type=args.type,
        primary_technology=args.tech,
        special_instructions=args.instructions
    )
    
    return package


def main():
    """Main CLI entry point."""
    parser = create_parser()
    args = parser.parse_args()
    
    # Load config
    config = load_config_from_env()
    
    # Show status if requested
    if args.status:
        show_status(config)
        return 0
    
    # Load from config file if provided
    if args.config:
        file_config = load_config_file(args.config)
        args.topic = file_config.get("topic", args.topic)
        args.audience = file_config.get("audience", args.audience)
        args.type = file_config.get("type", args.type)
        args.tech = file_config.get("tech", args.tech)
        args.instructions = file_config.get("instructions", args.instructions)
        args.output = file_config.get("output", args.output)
        args.publish = file_config.get("publish", args.publish)
    
    # Validate topic
    if not args.topic:
        parser.error("Topic is required (provide as argument or in --config file)")
    
    # Override output dir if provided
    if args.output:
        config.output_base_dir = args.output
    
    # Set up logging
    import logging
    if args.verbose:
        logging.basicConfig(level=logging.INFO)
    else:
        logging.basicConfig(level=logging.WARNING)
    
    try:
        # Generate blog
        if sys.version_info >= (3, 7):
            package = asyncio.run(generate_blog_async(args, config))
        else:
            # Fallback for older Python
            loop = asyncio.get_event_loop()
            package = loop.run_until_complete(generate_blog_async(args, config))
        
        # Save package
        print("\n[SAVE] Saving blog package...")
        written_files = save_blog_package(
            package, 
            config=config, 
            as_draft=not args.publish
        )
        
        # Display results
        print("\n" + "=" * 60)
        print("[SUCCESS] GENERATION COMPLETE")
        print("=" * 60)
        
        en_article = package.english_article
        bn_article = package.bengali_article
        
        print(f"\n[EN] English Article:")
        print(f"   Title: {en_article.seo_metadata.h1_title}")
        print(f"   Slug: {en_article.seo_metadata.url_slug}")
        print(f"   URL: {config.site_url}{config.english_url_prefix}{en_article.seo_metadata.url_slug}")
        print(f"   Quality: {en_article.quality_audit.total_score}/100 {'[PASS]' if en_article.quality_audit.is_publishable else '[FAIL]'}")
        
        print(f"\n[BN] Bengali Article:")
        try:
            print(f"   Title: {bn_article.seo_metadata.h1_title}")
        except UnicodeEncodeError:
            print(f"   Title: [Bengali title - contains non-ASCII characters]")
        print(f"   Slug: {bn_article.seo_metadata.url_slug}")
        print(f"   URL: {config.site_url}{config.bengali_url_prefix}{bn_article.seo_metadata.url_slug}")
        print(f"   Quality: {bn_article.quality_audit.total_score}/100 {'[PASS]' if bn_article.quality_audit.is_publishable else '[FAIL]'}")
        
        print(f"\n[STATS] Overall: {package.publication_recommendation}")
        
        print(f"\n[FILES] Files Written:")
        for key, path in written_files.items():
            print(f"   {key}: {path}")
        
        print("\n" + "=" * 60)
        
        # Check if needs review
        if package.overall_status == "needs_review":
            print("\n[WARN] STATUS: NEEDS REVIEW")
            print("   One or both articles below publication threshold.")
            print("   Review quality audits and revise before publishing.")
            return 1
        elif package.overall_status == "ready_for_approval":
            print("\n[OK] STATUS: READY FOR APPROVAL")
            print("   Both articles meet quality thresholds.")
            print("   Awaiting human approval before publication.")
            return 0
        else:
            print(f"\n[INFO] STATUS: {package.overall_status.upper()}")
            return 0
            
    except KeyboardInterrupt:
        print("\n\n[CANCELLED] Generation cancelled by user")
        return 130
    except Exception as e:
        print(f"\n[ERROR] ERROR: {e}")
        if args.verbose:
            import traceback
            traceback.print_exc()
        return 1


if __name__ == "__main__":
    sys.exit(main())