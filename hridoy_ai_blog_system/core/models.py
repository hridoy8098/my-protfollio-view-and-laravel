"""
Data models for the Bilingual Blog Generation System.
"""

from dataclasses import dataclass, field
from typing import List, Dict, Optional, Any
from enum import Enum
from datetime import datetime
import json


class SearchIntent(Enum):
    INFORMATIONAL = "informational"
    NAVIGATIONAL = "navigational"
    TRANSACTIONAL = "transactional"
    COMMERCIAL = "commercial"
    TUTORIAL = "tutorial"
    COMPARISON = "comparison"
    TROUBLESHOOTING = "troubleshooting"


class QualityGateStatus(Enum):
    PASSED = "passed"
    FAILED = "failed"
    WARNING = "warning"
    NOT_CHECKED = "not_checked"


@dataclass
class KeywordData:
    """Keyword research data for a specific language."""
    language: str
    primary_keyword: str
    secondary_keywords: List[str] = field(default_factory=list)
    long_tail_keywords: List[str] = field(default_factory=list)
    related_search_terms: List[str] = field(default_factory=list)
    search_intent: SearchIntent = SearchIntent.INFORMATIONAL
    audience_questions: List[str] = field(default_factory=list)
    search_volume_estimate: Optional[str] = None  # "high", "medium", "low", or "unavailable"
    competition_estimate: Optional[str] = None    # "high", "medium", "low", or "unavailable"
    notes: str = ""

    def to_dict(self) -> dict:
        return {
            "language": self.language,
            "primary_keyword": self.primary_keyword,
            "secondary_keywords": self.secondary_keywords,
            "long_tail_keywords": self.long_tail_keywords,
            "related_search_terms": self.related_search_terms,
            "search_intent": self.search_intent.value,
            "audience_questions": self.audience_questions,
            "search_volume_estimate": self.search_volume_estimate,
            "competition_estimate": self.competition_estimate,
            "notes": self.notes
        }


@dataclass
class ResearchSource:
    """A research source with metadata."""
    url: str
    title: str
    priority: int  # 1=primary, 2=secondary, 3=tertiary
    source_type: str  # "official_docs", "github", "research_paper", "tech_blog", "forum", etc.
    key_findings: List[str] = field(default_factory=list)
    publication_date: Optional[str] = None
    author: Optional[str] = None
    credibility_score: float = 1.0  # 0.0 to 1.0
    accessed_date: str = field(default_factory=lambda: datetime.now().isoformat())

    def to_dict(self) -> dict:
        return {
            "url": self.url,
            "title": self.title,
            "priority": self.priority,
            "source_type": self.source_type,
            "key_findings": self.key_findings,
            "publication_date": self.publication_date,
            "author": self.author,
            "credibility_score": self.credibility_score,
            "accessed_date": self.accessed_date
        }


@dataclass
class ResearchReport:
    """Comprehensive research report for a topic."""
    topic: str
    summary: str
    key_problems_identified: List[str] = field(default_factory=list)
    content_gaps: List[str] = field(default_factory=list)
    outdated_info_flagged: List[str] = field(default_factory=list)
    conflicting_info: List[Dict[str, str]] = field(default_factory=list)
    sources: List[ResearchSource] = field(default_factory=list)
    technical_specifications: Dict[str, Any] = field(default_factory=dict)
    version_info: Dict[str, str] = field(default_factory=dict)  # software versions, API versions
    best_practices: List[str] = field(default_factory=list)
    common_mistakes: List[str] = field(default_factory=list)
    security_considerations: List[str] = field(default_factory=list)
    research_date: str = field(default_factory=lambda: datetime.now().isoformat())
    researcher_notes: str = ""

    def to_dict(self) -> dict:
        return {
            "topic": self.topic,
            "summary": self.summary,
            "key_problems_identified": self.key_problems_identified,
            "content_gaps": self.content_gaps,
            "outdated_info_flagged": self.outdated_info_flagged,
            "conflicting_info": self.conflicting_info,
            "sources": [s.to_dict() for s in self.sources],
            "technical_specifications": self.technical_specifications,
            "version_info": self.version_info,
            "best_practices": self.best_practices,
            "common_mistakes": self.common_mistakes,
            "security_considerations": self.security_considerations,
            "research_date": self.research_date,
            "researcher_notes": self.researcher_notes
        }


@dataclass
class SEOMetadata:
    """SEO metadata for an article."""
    seo_title: str
    meta_description: str
    url_slug: str
    primary_keyword: str
    secondary_keywords: List[str] = field(default_factory=list)
    h1_title: str = ""
    canonical_url: str = ""
    hreflang_urls: Dict[str, str] = field(default_factory=dict)  # lang -> url
    structured_data: Dict[str, Any] = field(default_factory=dict)
    og_title: str = ""
    og_description: str = ""
    og_image: str = ""
    twitter_card: str = "summary_large_image"
    twitter_title: str = ""
    twitter_description: str = ""
    robots: str = "index, follow"

    def to_dict(self) -> dict:
        return {
            "seo_title": self.seo_title,
            "meta_description": self.meta_description,
            "url_slug": self.url_slug,
            "primary_keyword": self.primary_keyword,
            "secondary_keywords": self.secondary_keywords,
            "h1_title": self.h1_title,
            "canonical_url": self.canonical_url,
            "hreflang_urls": self.hreflang_urls,
            "structured_data": self.structured_data,
            "og_title": self.og_title,
            "og_description": self.og_description,
            "og_image": self.og_image,
            "twitter_card": self.twitter_card,
            "twitter_title": self.twitter_title,
            "twitter_description": self.twitter_description,
            "robots": self.robots
        }


@dataclass
class ImageRequirement:
    """Visual content requirement for an article."""
    filename: str
    description: str
    alt_text_en: str
    alt_text_bn: str
    placement_section: str  # H2 section identifier where image should appear
    image_type: str  # "featured", "architecture", "workflow", "screenshot", "comparison", "diagram"
    aspect_ratio: str = "16:9"
    width: Optional[int] = None
    height: Optional[int] = None
    source: str = "generate"  # "generate", "screenshot", "official", "custom"
    priority: int = 1  # 1=required, 2=recommended, 3=optional
    caption_en: str = ""
    caption_bn: str = ""

    def to_dict(self) -> dict:
        return {
            "filename": self.filename,
            "description": self.description,
            "alt_text_en": self.alt_text_en,
            "alt_text_bn": self.alt_text_bn,
            "placement_section": self.placement_section,
            "image_type": self.image_type,
            "aspect_ratio": self.aspect_ratio,
            "width": self.width,
            "height": self.height,
            "source": self.source,
            "priority": self.priority,
            "caption_en": self.caption_en,
            "caption_bn": self.caption_bn
        }


@dataclass
class ArticleOutline:
    """Structured outline for an article."""
    h1_title: str
    introduction_key_points: List[str] = field(default_factory=list)
    quick_answer: str = ""
    toc_sections: List[Dict[str, Any]] = field(default_factory=list)  # [{"id": "h2-id", "title": "H2 Title", "h3s": [...]}]
    conclusion_key_points: List[str] = field(default_factory=list)
    faq: List[Dict[str, str]] = field(default_factory=list)  # [{"question": "...", "answer": "..."}]
    related_articles: List[str] = field(default_factory=list)  # slugs of related articles

    def to_dict(self) -> dict:
        return {
            "h1_title": self.h1_title,
            "introduction_key_points": self.introduction_key_points,
            "quick_answer": self.quick_answer,
            "toc_sections": self.toc_sections,
            "conclusion_key_points": self.conclusion_key_points,
            "faq": self.faq,
            "related_articles": self.related_articles
        }


@dataclass
class QualityAudit:
    """Quality audit results for an article."""
    research_quality: int = 0           # 15
    search_intent: int = 0              # 10
    technical_accuracy: int = 0         # 15
    originality: int = 0                # 15
    writing_quality: int = 0            # 10
    seo_optimization: int = 0           # 10
    practical_value: int = 0            # 10
    language_quality: int = 0           # 5
    structure_ux: int = 0               # 5
    trust_references: int = 0           # 5

    # Critical gates
    critical_gates: Dict[str, QualityGateStatus] = field(default_factory=dict)

    # Detailed feedback
    strengths: List[str] = field(default_factory=list)
    weaknesses: List[str] = field(default_factory=list)
    missing_information: List[str] = field(default_factory=list)
    technical_mistakes: List[str] = field(default_factory=list)
    weak_explanations: List[str] = field(default_factory=list)
    repetitive_sections: List[str] = field(default_factory=list)
    language_issues: List[str] = field(default_factory=list)
    seo_issues: List[str] = field(default_factory=list)
    reference_issues: List[str] = field(default_factory=list)

    @property
    def total_score(self) -> int:
        return (self.research_quality + self.search_intent + self.technical_accuracy +
                self.originality + self.writing_quality + self.seo_optimization +
                self.practical_value + self.language_quality + self.structure_ux +
                self.trust_references)

    @property
    def passed_critical_gates(self) -> bool:
        return all(status == QualityGateStatus.PASSED for status in self.critical_gates.values())

    @property
    def is_publishable(self) -> bool:
        return self.total_score >= 85 and self.passed_critical_gates

    def to_dict(self) -> dict:
        return {
            "scores": {
                "research_quality": self.research_quality,
                "search_intent": self.search_intent,
                "technical_accuracy": self.technical_accuracy,
                "originality": self.originality,
                "writing_quality": self.writing_quality,
                "seo_optimization": self.seo_optimization,
                "practical_value": self.practical_value,
                "language_quality": self.language_quality,
                "structure_ux": self.structure_ux,
                "trust_references": self.trust_references,
                "total": self.total_score
            },
            "critical_gates": {k: v.value for k, v in self.critical_gates.items()},
            "passed_critical_gates": self.passed_critical_gates,
            "is_publishable": self.is_publishable,
            "strengths": self.strengths,
            "weaknesses": self.weaknesses,
            "missing_information": self.missing_information,
            "technical_mistakes": self.technical_mistakes,
            "weak_explanations": self.weak_explanations,
            "repetitive_sections": self.repetitive_sections,
            "language_issues": self.language_issues,
            "seo_issues": self.seo_issues,
            "reference_issues": self.reference_issues
        }


@dataclass
class CompleteArticle:
    """Complete article package for one language."""
    language: str
    topic: str
    article_type: str
    outline: ArticleOutline
    content: str  # Full markdown content
    seo_metadata: SEOMetadata
    keyword_data: KeywordData
    quality_audit: QualityAudit
    image_requirements: List[ImageRequirement] = field(default_factory=list)
    internal_link_suggestions: List[Dict[str, str]] = field(default_factory=list)
    created_at: str = field(default_factory=lambda: datetime.now().isoformat())
    updated_at: str = field(default_factory=lambda: datetime.now().isoformat())
    status: str = "draft"  # "draft", "review", "approved", "published"
    review_notes: str = ""

    def to_dict(self) -> dict:
        return {
            "language": self.language,
            "topic": self.topic,
            "article_type": self.article_type,
            "outline": self.outline.to_dict(),
            "content": self.content,
            "seo_metadata": self.seo_metadata.to_dict(),
            "keyword_data": self.keyword_data.to_dict(),
            "quality_audit": self.quality_audit.to_dict(),
            "image_requirements": [img.to_dict() for img in self.image_requirements],
            "internal_link_suggestions": self.internal_link_suggestions,
            "created_at": self.created_at,
            "updated_at": self.updated_at,
            "status": self.status,
            "review_notes": self.review_notes
        }


@dataclass
class BilingualBlogPackage:
    """Complete bilingual blog package."""
    topic: str
    article_type: str
    target_audience: str
    primary_technology: str
    special_instructions: str
    research_report: ResearchReport
    english_article: CompleteArticle
    bengali_article: CompleteArticle
    shared_references: List[ResearchSource] = field(default_factory=list)
    image_requirements: List[ImageRequirement] = field(default_factory=list)
    internal_link_suggestions: List[Dict[str, str]] = field(default_factory=list)
    publication_recommendation: str = ""
    created_at: str = field(default_factory=lambda: datetime.now().isoformat())
    overall_status: str = "needs_review"  # "needs_review", "ready_for_approval", "approved", "published"

    def to_dict(self) -> dict:
        return {
            "topic": self.topic,
            "article_type": self.article_type,
            "target_audience": self.target_audience,
            "primary_technology": self.primary_technology,
            "special_instructions": self.special_instructions,
            "research_report": self.research_report.to_dict(),
            "english_article": self.english_article.to_dict(),
            "bengali_article": self.bengali_article.to_dict(),
            "shared_references": [s.to_dict() for s in self.shared_references],
            "image_requirements": [img.to_dict() for img in self.image_requirements],
            "internal_link_suggestions": self.internal_link_suggestions,
            "publication_recommendation": self.publication_recommendation,
            "created_at": self.created_at,
            "overall_status": self.overall_status
        }

    def to_json(self, indent: int = 2) -> str:
        return json.dumps(self.to_dict(), indent=indent, ensure_ascii=False)