"""
Output writer for saving generated blog articles.
"""

import os
import json
import yaml
from pathlib import Path
from typing import Dict, List, Optional, Any
from datetime import datetime

from .config import BlogConfig, DEFAULT_CONFIG
from .models import BilingualBlogPackage, CompleteArticle, ImageRequirement


class BlogWriter:
    """Handles writing blog articles to filesystem."""
    
    def __init__(self, config: Optional[BlogConfig] = None):
        self.config = config or DEFAULT_CONFIG
    
    def write_package(self, package: BilingualBlogPackage, 
                      output_dir: Optional[str] = None,
                      as_draft: bool = True) -> Dict[str, str]:
        """
        Write complete bilingual blog package to filesystem.
        
        Returns:
            Dict with paths to written files
        """
        base_dir = output_dir or self.config.output_base_dir
        written_files = {}
        
        # Write English article
        en_path = self._write_article(
            package.english_article, 
            base_dir, 
            as_draft,
            "en"
        )
        written_files["english_article"] = en_path
        
        # Write Bengali article
        bn_path = self._write_article(
            package.bengali_article, 
            base_dir, 
            as_draft,
            "bn"
        )
        written_files["bengali_article"] = bn_path
        
        # Write research report
        research_path = self._write_research_report(package, base_dir, as_draft)
        written_files["research_report"] = research_path
        
        # Write package metadata (JSON)
        package_path = self._write_package_json(package, base_dir, as_draft)
        written_files["package_json"] = package_path
        
        # Write image requirements
        images_path = self._write_image_requirements(package, base_dir, as_draft)
        written_files["image_requirements"] = images_path
        
        # Write internal link suggestions
        links_path = self._write_internal_links(package, base_dir, as_draft)
        written_files["internal_links"] = links_path
        
        # Write publication summary
        summary_path = self._write_publication_summary(package, base_dir, as_draft)
        written_files["publication_summary"] = summary_path
        
        return written_files
    
    def _write_article(self, article: CompleteArticle, base_dir: str, 
                       as_draft: bool, language: str) -> str:
        """Write a single article as markdown with frontmatter."""
        # Determine output path
        if language == "en":
            url_prefix = self.config.english_url_prefix
        else:
            url_prefix = self.config.bengali_url_prefix
        
        clean_prefix = url_prefix.strip("/").replace("/", os.sep)
        subdir = "drafts" if as_draft else "published"
        article_dir = os.path.join(base_dir, subdir, clean_prefix)
        os.makedirs(article_dir, exist_ok=True)
        
        slug = article.seo_metadata.url_slug
        filepath = os.path.join(article_dir, f"{slug}.md")
        
        # Build frontmatter
        frontmatter = self._build_frontmatter(article, language)
        
        # Write file
        with open(filepath, "w", encoding="utf-8") as f:
            f.write("---\n")
            f.write(yaml.dump(frontmatter, allow_unicode=True, sort_keys=False))
            f.write("---\n\n")
            f.write(article.content)
        
        return filepath
    
    def _build_frontmatter(self, article: CompleteArticle, language: str) -> Dict[str, Any]:
        """Build YAML frontmatter for the article."""
        base_url = self.config.site_url
        if language == "en":
            canonical = f"{base_url}{self.config.english_url_prefix}{article.seo_metadata.url_slug}"
        else:
            canonical = f"{base_url}{self.config.bengali_url_prefix}{article.seo_metadata.url_slug}"
        
        return {
            "title": article.seo_metadata.h1_title or article.outline.h1_title,
            "seo_title": article.seo_metadata.seo_title,
            "meta_description": article.seo_metadata.meta_description,
            "slug": article.seo_metadata.url_slug,
            "language": language,
            "author": self.config.author_name,
            "author_url": self.config.author_url,
            "primary_keyword": article.keyword_data.primary_keyword,
            "secondary_keywords": article.keyword_data.secondary_keywords,
            "search_intent": article.keyword_data.search_intent.value,
            "article_type": article.article_type,
            "target_audience": "Intermediate developers",  # Would come from package
            "canonical_url": canonical,
            "hreflang": article.seo_metadata.hreflang_urls,
            "og_title": article.seo_metadata.og_title or article.seo_metadata.seo_title,
            "og_description": article.seo_metadata.og_description or article.seo_metadata.meta_description,
            "og_image": article.seo_metadata.og_image,
            "twitter_card": article.seo_metadata.twitter_card,
            "twitter_title": article.seo_metadata.twitter_title or article.seo_metadata.seo_title,
            "twitter_description": article.seo_metadata.twitter_description or article.seo_metadata.meta_description,
            "robots": article.seo_metadata.robots,
            "structured_data": article.seo_metadata.structured_data,
            "quality_score": article.quality_audit.total_score,
            "quality_passed": article.quality_audit.is_publishable,
            "created_at": article.created_at,
            "updated_at": article.updated_at,
            "status": article.status,
            "featured_image": f"/images/blog/{article.seo_metadata.url_slug}-featured.jpg"
        }
    
    def _write_research_report(self, package: BilingualBlogPackage, 
                               base_dir: str, as_draft: bool) -> str:
        """Write research report as JSON."""
        subdir = "drafts" if as_draft else "published"
        research_dir = os.path.join(base_dir, subdir, "research")
        os.makedirs(research_dir, exist_ok=True)
        
        slug = package.english_article.seo_metadata.url_slug
        filepath = os.path.join(research_dir, f"{slug}-research.json")
        
        with open(filepath, "w", encoding="utf-8") as f:
            json.dump(package.research_report.to_dict(), f, indent=2, ensure_ascii=False)
        
        return filepath
    
    def _write_package_json(self, package: BilingualBlogPackage, 
                            base_dir: str, as_draft: bool) -> str:
        """Write complete package as JSON."""
        subdir = "drafts" if as_draft else "published"
        package_dir = os.path.join(base_dir, subdir, "packages")
        os.makedirs(package_dir, exist_ok=True)
        
        slug = package.english_article.seo_metadata.url_slug
        filepath = os.path.join(package_dir, f"{slug}-package.json")
        
        with open(filepath, "w", encoding="utf-8") as f:
            json.dump(package.to_dict(), f, indent=2, ensure_ascii=False)
        
        return filepath
    
    def _write_image_requirements(self, package: BilingualBlogPackage, 
                                  base_dir: str, as_draft: bool) -> str:
        """Write image requirements as JSON."""
        subdir = "drafts" if as_draft else "published"
        images_dir = os.path.join(base_dir, subdir, "images")
        os.makedirs(images_dir, exist_ok=True)
        
        slug = package.english_article.seo_metadata.url_slug
        filepath = os.path.join(images_dir, f"{slug}-images.json")
        
        data = {
            "images": [img.to_dict() for img in package.image_requirements],
            "total_required": len([img for img in package.image_requirements if img.priority == 1]),
            "total_recommended": len([img for img in package.image_requirements if img.priority == 2]),
            "total_optional": len([img for img in package.image_requirements if img.priority == 3])
        }
        
        with open(filepath, "w", encoding="utf-8") as f:
            json.dump(data, f, indent=2, ensure_ascii=False)
        
        return filepath
    
    def _write_internal_links(self, package: BilingualBlogPackage, 
                              base_dir: str, as_draft: bool) -> str:
        """Write internal link suggestions as JSON."""
        subdir = "drafts" if as_draft else "published"
        links_dir = os.path.join(base_dir, subdir, "links")
        os.makedirs(links_dir, exist_ok=True)
        
        slug = package.english_article.seo_metadata.url_slug
        filepath = os.path.join(links_dir, f"{slug}-links.json")
        
        with open(filepath, "w", encoding="utf-8") as f:
            json.dump({
                "suggestions": package.internal_link_suggestions,
                "english_article_links": package.english_article.internal_link_suggestions,
                "bengali_article_links": package.bengali_article.internal_link_suggestions
            }, f, indent=2, ensure_ascii=False)
        
        return filepath
    
    def _write_publication_summary(self, package: BilingualBlogPackage, 
                                   base_dir: str, as_draft: bool) -> str:
        """Write human-readable publication summary."""
        subdir = "drafts" if as_draft else "published"
        summary_dir = os.path.join(base_dir, subdir, "summaries")
        os.makedirs(summary_dir, exist_ok=True)
        
        slug = package.english_article.seo_metadata.url_slug
        filepath = os.path.join(summary_dir, f"{slug}-summary.md")
        
        en_audit = package.english_article.quality_audit
        bn_audit = package.bengali_article.quality_audit
        
        with open(filepath, "w", encoding="utf-8") as f:
            f.write(f"# Publication Summary: {package.topic}\n\n")
            f.write(f"**Generated:** {package.created_at}\n")
            f.write(f"**Article Type:** {package.article_type}\n")
            f.write(f"**Target Audience:** {package.target_audience}\n")
            f.write(f"**Primary Technology:** {package.primary_technology}\n\n")
            
            f.write("## English Article\n")
            f.write(f"- **Title:** {package.english_article.seo_metadata.h1_title}\n")
            f.write(f"- **Slug:** {package.english_article.seo_metadata.url_slug}\n")
            f.write(f"- **URL:** {self.config.site_url}{self.config.english_url_prefix}{package.english_article.seo_metadata.url_slug}\n")
            f.write(f"- **Primary Keyword:** {package.english_article.keyword_data.primary_keyword}\n")
            f.write(f"- **Quality Score:** {en_audit.total_score}/100\n")
            f.write(f"- **Publishable:** {'✅ Yes' if en_audit.is_publishable else '❌ No'}\n")
            f.write(f"- **Critical Gates Passed:** {'✅ Yes' if en_audit.passed_critical_gates else '❌ No'}\n\n")
            
            f.write("## Bengali Article\n")
            f.write(f"- **Title:** {package.bengali_article.seo_metadata.h1_title}\n")
            f.write(f"- **Slug:** {package.bengali_article.seo_metadata.url_slug}\n")
            f.write(f"- **URL:** {self.config.site_url}{self.config.bengali_url_prefix}{package.bengali_article.seo_metadata.url_slug}\n")
            f.write(f"- **Primary Keyword:** {package.bengali_article.keyword_data.primary_keyword}\n")
            f.write(f"- **Quality Score:** {bn_audit.total_score}/100\n")
            f.write(f"- **Publishable:** {'✅ Yes' if bn_audit.is_publishable else '❌ No'}\n")
            f.write(f"- **Critical Gates Passed:** {'✅ Yes' if bn_audit.passed_critical_gates else '❌ No'}\n\n")
            
            f.write("## Overall Status\n")
            f.write(f"- **Recommendation:** {package.publication_recommendation}\n")
            f.write(f"- **Overall Status:** {package.overall_status}\n\n")
            
            f.write("## Image Requirements\n")
            for img in package.image_requirements:
                priority_label = {1: "[REQ] Required", 2: "[REC] Recommended", 3: "[OPT] Optional"}.get(img.priority, "")
                f.write(f"- {priority_label} `{img.filename}` ({img.image_type}) - {img.description}\n")
            
            f.write("\n## Internal Link Suggestions\n")
            for link in package.internal_link_suggestions:
                f.write(f"- {link}\n")


class MarkdownExporter:
    """Export articles in various markdown formats."""
    
    @staticmethod
    def to_github_flavored(article: CompleteArticle) -> str:
        """Export as GitHub Flavored Markdown."""
        return article.content
    
    @staticmethod
    def to_hugo(article: CompleteArticle, config: BlogConfig) -> str:
        """Export with Hugo-compatible frontmatter."""
        writer = BlogWriter(config)
        frontmatter = writer._build_frontmatter(article, article.language)
        
        import yaml
        output = "---\n"
        output += yaml.dump(frontmatter, allow_unicode=True, sort_keys=False)
        output += "---\n\n"
        output += article.content
        return output
    
    @staticmethod
    def to_nextjs(article: CompleteArticle, config: BlogConfig) -> str:
        """Export with Next.js (MDX) compatible frontmatter."""
        return MarkdownExporter.to_hugo(article, config)  # Same format
    
    @staticmethod
    def to_jekyll(article: CompleteArticle, config: BlogConfig) -> str:
        """Export with Jekyll compatible frontmatter."""
        return MarkdownExporter.to_hugo(article, config)  # Same format


def save_blog_package(package: BilingualBlogPackage, 
                      config: Optional[BlogConfig] = None,
                      as_draft: bool = True) -> Dict[str, str]:
    """Convenience function to save a blog package."""
    writer = BlogWriter(config)
    return writer.write_package(package, as_draft=as_draft)