"""
Configuration settings for the Bilingual Blog Generation System.
"""

from dataclasses import dataclass, field
from typing import Dict, List, Optional
from enum import Enum
import os


class ArticleType(Enum):
    """Supported article types with target word counts."""
    PROBLEM_SOLUTION = ("Problem Solution", 600, 1200)
    NEWS = ("News", 500, 1000)
    BEGINNER_TUTORIAL = ("Beginner Tutorial", 1200, 2000)
    DETAILED_TUTORIAL = ("Detailed Tutorial", 1800, 3000)
    COMPARISON = ("Comparison", 1800, 2800)
    COMPLETE_GUIDE = ("Complete Guide", 2500, 4000)
    RESEARCH_BENCHMARK = ("Research / Benchmark", 2000, 4000)
    TOOLS_LIST = ("Tools List", 1500, 2500)

    def __init__(self, display_name: str, min_words: int, max_words: int):
        self.display_name = display_name
        self.min_words = min_words
        self.max_words = max_words

    @property
    def target_range(self) -> tuple:
        return (self.min_words, self.max_words)


class SourcePriority(Enum):
    """Source priority levels for research."""
    PRIMARY = 1      # Official docs, release notes, research papers, specs
    SECONDARY = 2    # GitHub repos, engineering pubs, standards, reputable tech resources
    TERTIARY = 3     # Developer discussions, Reddit, community forums


@dataclass
class BlogConfig:
    """Main configuration for blog generation."""
    # Site settings
    site_name: str = "Hridoy AI"
    site_url: str = "https://hridoy.ai"
    author_name: str = "Hridoy"
    author_url: str = "https://hridoy.ai/about"

    # Language settings
    default_language: str = "en"
    supported_languages: List[str] = field(default_factory=lambda: ["en", "bn"])

    # URL structure
    english_url_prefix: str = "/en/blog/"
    bengali_url_prefix: str = "/bn/blog/"

    # Quality thresholds
    minimum_quality_score: int = 85
    critical_gates: List[str] = field(default_factory=lambda: [
        "no_fabricated_references",
        "no_critical_technical_errors",
        "no_plagiarism",
        "no_fake_experiments",
        "no_copyright_infringement",
        "correct_language",
        "search_intent_satisfied",
        "security_review_passed",
        "accurate_author_attribution"
    ])

    # Research settings
    max_research_sources: int = 20
    source_priority_weights: Dict[SourcePriority, float] = field(default_factory=lambda: {
        SourcePriority.PRIMARY: 1.0,
        SourcePriority.SECONDARY: 0.7,
        SourcePriority.TERTIARY: 0.4
    })

    # SEO settings
    title_max_length: int = 60
    meta_description_max_length: int = 155
    slug_max_length: int = 80

    # Output directories
    output_base_dir: str = "output/blogs"
    drafts_dir: str = "drafts"
    published_dir: str = "published"

    # Image settings
    featured_image_aspect_ratio: str = "16:9"
    diagram_aspect_ratio: str = "4:3"
    screenshot_aspect_ratio: str = "16:10"

    def get_output_path(self, language: str, slug: str, is_draft: bool = True) -> str:
        """Get the output file path for an article."""
        base = self.drafts_dir if is_draft else self.published_dir
        prefix = self.english_url_prefix if language == "en" else self.bengali_url_prefix
        # Remove leading slash and convert to filesystem path
        clean_prefix = prefix.strip("/").replace("/", os.sep)
        return os.path.join(self.output_base_dir, base, clean_prefix, f"{slug}.md")

    def get_article_type(self, type_str: str) -> ArticleType:
        """Get ArticleType enum from string."""
        for at in ArticleType:
            if at.name.lower() == type_str.lower().replace(" ", "_").replace("/", "_"):
                return at
        return ArticleType.COMPLETE_GUIDE  # default


# Default configuration instance
DEFAULT_CONFIG = BlogConfig()


def load_config_from_env() -> BlogConfig:
    """Load configuration from environment variables."""
    config = BlogConfig()

    if site_name := os.getenv("HRIDOY_SITE_NAME"):
        config.site_name = site_name
    if site_url := os.getenv("HRIDOY_SITE_URL"):
        config.site_url = site_url
    if author_name := os.getenv("HRIDOY_AUTHOR_NAME"):
        config.author_name = author_name
    if min_score := os.getenv("HRIDOY_MIN_QUALITY_SCORE"):
        config.minimum_quality_score = int(min_score)

    return config