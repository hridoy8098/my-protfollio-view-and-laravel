"""
Hridoy AI — Bilingual Tech Blog Generation System
Version: 1.0.0

A comprehensive system for generating high-quality, SEO-optimized,
technically accurate bilingual (English + Bengali) technology blog articles.

Usage:
    from hridoy_ai_blog_system import generate_blog_sync
    
    package = generate_blog_sync(
        topic="Building AI Agents with LangGraph",
        target_audience="Intermediate Python developers",
        article_type="COMPLETE_GUIDE",
        primary_technology="LangGraph, LangChain, Python"
    )
"""

__version__ = "1.0.0"
__author__ = "Hridoy AI"
__email__ = "hridoy@hridoy.ai"
__description__ = "Bilingual Tech Blog Generation System"

# Main exports
from .core.config import BlogConfig, DEFAULT_CONFIG, ArticleType, load_config_from_env
from .core.models import (
    BilingualBlogPackage,
    CompleteArticle,
    ResearchReport,
    KeywordData,
    SEOMetadata,
    ArticleOutline,
    QualityAudit,
    ImageRequirement,
    SearchIntent,
    QualityGateStatus,
    ResearchSource
)
from .core.generator import BlogGenerator, generate_blog, generate_blog_sync
from .core.writer import BlogWriter, MarkdownExporter, save_blog_package

__all__ = [
    # Config
    "BlogConfig",
    "DEFAULT_CONFIG",
    "ArticleType",
    "load_config_from_env",
    
    # Models
    "BilingualBlogPackage",
    "CompleteArticle",
    "ResearchReport",
    "KeywordData",
    "SEOMetadata",
    "ArticleOutline",
    "QualityAudit",
    "ImageRequirement",
    "SearchIntent",
    "QualityGateStatus",
    "ResearchSource",
    
    # Generator
    "BlogGenerator",
    "generate_blog",
    "generate_blog_sync",
    
    # Writer
    "BlogWriter",
    "MarkdownExporter",
    "save_blog_package",
]