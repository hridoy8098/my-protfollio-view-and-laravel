"""
Main blog generation orchestrator - implements the 11-phase process.
"""

from abc import ABC, abstractmethod
from typing import Dict, List, Optional, Any
from dataclasses import dataclass
import logging
import asyncio
from datetime import datetime

from .config import BlogConfig, DEFAULT_CONFIG, ArticleType
from .models import (
    ResearchReport, KeywordData, SEOMetadata, ArticleOutline,
    CompleteArticle, BilingualBlogPackage, QualityAudit,
    ImageRequirement, SearchIntent, QualityGateStatus, ResearchSource
)

logger = logging.getLogger(__name__)


class PhaseBase(ABC):
    """Base class for each generation phase."""
    
    def __init__(self, config: BlogConfig):
        self.config = config
        self.phase_name = self.__class__.__name__
    
    @abstractmethod
    async def execute(self, context: Dict[str, Any]) -> Dict[str, Any]:
        """Execute the phase and return updated context."""
        pass
    
    def log_start(self, topic: str):
        logger.info(f"[{self.phase_name}] Starting for topic: {topic}")
    
    def log_complete(self, topic: str):
        logger.info(f"[{self.phase_name}] Completed for topic: {topic}")


class ResearchPhase(PhaseBase):
    """Phase 1: Deep Research"""
    
    async def execute(self, context: Dict[str, Any]) -> Dict[str, Any]:
        topic = context["topic"]
        self.log_start(topic)
        
        # This is where deep research happens
        # In production, this would call research agents, web search, etc.
        research_report = await self._conduct_research(topic, context)
        
        context["research_report"] = research_report
        self.log_complete(topic)
        return context
    
    async def _conduct_research(self, topic: str, context: Dict[str, Any]) -> ResearchReport:
        """Conduct comprehensive research on the topic."""
        # This would integrate with:
        # - Official documentation APIs
        # - GitHub API for repos
        # - Web search for latest articles
        # - Technical standards databases
        # - Research paper APIs (arXiv, etc.)
        
        # For now, return a structured template
        return ResearchReport(
            topic=topic,
            summary=f"Research summary for {topic} - to be populated by research agents",
            key_problems_identified=[],
            content_gaps=[],
            sources=[],
            technical_specifications={},
            version_info={},
            best_practices=[],
            common_mistakes=[],
            security_considerations=[]
        )


class KeywordResearchPhase(PhaseBase):
    """Phase 2: Bilingual Keyword Research"""
    
    async def execute(self, context: Dict[str, Any]) -> Dict[str, Any]:
        topic = context["topic"]
        self.log_start(topic)
        
        english_keywords = await self._research_english_keywords(topic, context)
        bengali_keywords = await self._research_bengali_keywords(topic, context)
        
        context["english_keywords"] = english_keywords
        context["bengali_keywords"] = bengali_keywords
        self.log_complete(topic)
        return context
    
    async def _research_english_keywords(self, topic: str, context: Dict[str, Any]) -> KeywordData:
        """Research English keywords independently."""
        return KeywordData(
            language="en",
            primary_keyword=f"{topic.lower()} tutorial",
            secondary_keywords=[f"{topic.lower()} guide", f"{topic.lower()} example"],
            long_tail_keywords=[f"how to {topic.lower()}", f"{topic.lower()} best practices"],
            search_intent=SearchIntent.TUTORIAL,
            audience_questions=[f"How to {topic}?", f"Best practices for {topic}?"]
        )
    
    async def _research_bengali_keywords(self, topic: str, context: Dict[str, Any]) -> KeywordData:
        """Research Bengali keywords independently (not translated)."""
        # Bengali users often search in mixed Bengali-English
        return KeywordData(
            language="bn",
            primary_keyword=f"{topic} টিউটোরিয়াল বাংলা",
            secondary_keywords=[f"{topic} গাইড", f"{topic} উদাহরণ"],
            long_tail_keywords=[f"{topic} কিভাবে করবেন", f"{topic} সেরা পদ্ধতি"],
            related_search_terms=[f"{topic} বাংলা", f"{topic} শিখুন"],
            search_intent=SearchIntent.TUTORIAL,
            audience_questions=[f"{topic} কিভাবে করবেন?", f"{topic} এর জন্য সেরা টুল কী?"],
            notes="Bengali users often search with English technical terms mixed in"
        )


class ArticleTypePhase(PhaseBase):
    """Phase 3: Article Type and Length Selection"""
    
    async def execute(self, context: Dict[str, Any]) -> Dict[str, Any]:
        topic = context["topic"]
        self.log_start(topic)
        
        article_type_str = context.get("article_type", "COMPLETE_GUIDE")
        article_type = self.config.get_article_type(article_type_str)
        
        context["article_type"] = article_type
        context["target_word_count"] = article_type.target_range
        self.log_complete(topic)
        return context


class EnglishArticlePhase(PhaseBase):
    """Phase 4: English Article Generation"""
    
    async def execute(self, context: Dict[str, Any]) -> Dict[str, Any]:
        topic = context["topic"]
        self.log_start(topic)
        
        article = await self._generate_english_article(context)
        context["english_article"] = article
        self.log_complete(topic)
        return context
    
    async def _generate_english_article(self, context: Dict[str, Any]) -> CompleteArticle:
        """Generate complete English article."""
        # This would use an LLM with detailed prompts
        # For now, return a structured template
        return CompleteArticle(
            language="en",
            topic=context["topic"],
            article_type=context["article_type"].name,
            outline=ArticleOutline(h1_title=f"Complete Guide to {context['topic']}"),
            content=f"# Complete Guide to {context['topic']}\n\nContent to be generated...",
            seo_metadata=SEOMetadata(
                seo_title=f"Complete Guide to {context['topic']} | {self.config.site_name}",
                meta_description=f"Learn {context['topic']} with this comprehensive guide...",
                url_slug=context["topic"].lower().replace(" ", "-"),
                primary_keyword=context["english_keywords"].primary_keyword,
                h1_title=f"Complete Guide to {context['topic']}"
            ),
            keyword_data=context["english_keywords"],
            quality_audit=QualityAudit()
        )


class BengaliArticlePhase(PhaseBase):
    """Phase 5: Bengali Article Generation (Independent, not translated)"""
    
    async def execute(self, context: Dict[str, Any]) -> Dict[str, Any]:
        topic = context["topic"]
        self.log_start(topic)
        
        article = await self._generate_bengali_article(context)
        context["bengali_article"] = article
        self.log_complete(topic)
        return context
    
    async def _generate_bengali_article(self, context: Dict[str, Any]) -> CompleteArticle:
        """Generate complete Bengali article independently."""
        return CompleteArticle(
            language="bn",
            topic=context["topic"],
            article_type=context["article_type"].name,
            outline=ArticleOutline(h1_title=f"{context['topic']}: সম্পূর্ণ গাইড"),
            content=f"# {context['topic']}: সম্পূর্ণ গাইড\n\nকন্টেন্ট তৈরি হবে...",
            seo_metadata=SEOMetadata(
                seo_title=f"{context['topic']}: সম্পূর্ণ গাইড | {self.config.site_name}",
                meta_description=f"এই সমৃদ্ধ গাইডে {context['topic']} শিখুন...",
                url_slug=f"{context['topic'].lower().replace(' ', '-')}-bn",
                primary_keyword=context["bengali_keywords"].primary_keyword,
                h1_title=f"{context['topic']}: সম্পূর্ণ গাইড"
            ),
            keyword_data=context["bengali_keywords"],
            quality_audit=QualityAudit()
        )


class TechnicalVerificationPhase(PhaseBase):
    """Phase 6: Technical Verification"""
    
    async def execute(self, context: Dict[str, Any]) -> Dict[str, Any]:
        topic = context["topic"]
        self.log_start(topic)
        
        verification_results = await self._verify_technical_accuracy(context)
        context["technical_verification"] = verification_results
        self.log_complete(topic)
        return context
    
    async def _verify_technical_accuracy(self, context: Dict[str, Any]) -> Dict[str, Any]:
        """Verify code, versions, APIs, configurations."""
        return {
            "code_verified": False,
            "versions_checked": False,
            "apis_verified": False,
            "commands_tested": False,
            "deprecated_features_flagged": [],
            "security_issues_found": [],
            "needs_human_review": True,
            "notes": "Technical verification requires human review or execution environment"
        }


class VisualContentPhase(PhaseBase):
    """Phase 7: Visual Content Requirements"""
    
    async def execute(self, context: Dict[str, Any]) -> Dict[str, Any]:
        topic = context["topic"]
        self.log_start(topic)
        
        images = await self._define_visual_requirements(context)
        context["image_requirements"] = images
        self.log_complete(topic)
        return context
    
    async def _define_visual_requirements(self, context: Dict[str, Any]) -> List[ImageRequirement]:
        """Define required visuals for both articles."""
        topic_slug = context["topic"].lower().replace(" ", "-")
        return [
            ImageRequirement(
                filename=f"{topic_slug}-featured.jpg",
                description=f"Featured image for {context['topic']}",
                alt_text_en=f"Complete guide to {context['topic']}",
                alt_text_bn=f"{context['topic']} এর সম্পূর্ণ গাইড",
                placement_section="introduction",
                image_type="featured",
                aspect_ratio="16:9",
                priority=1
            ),
            ImageRequirement(
                filename=f"{topic_slug}-architecture.png",
                description=f"Architecture diagram for {context['topic']}",
                alt_text_en=f"{context['topic']} architecture overview",
                alt_text_bn=f"{context['topic']} আর্কিটেকচার ওভারভিউ",
                placement_section="architecture",
                image_type="architecture",
                aspect_ratio="4:3",
                priority=2
            )
        ]


class SEOOptimizationPhase(PhaseBase):
    """Phase 8: SEO Optimization"""
    
    async def execute(self, context: Dict[str, Any]) -> Dict[str, Any]:
        topic = context["topic"]
        self.log_start(topic)
        
        seo_results = await self._optimize_seo(context)
        context["seo_optimization"] = seo_results
        self.log_complete(topic)
        return context
    
    async def _optimize_seo(self, context: Dict[str, Any]) -> Dict[str, Any]:
        """Optimize SEO for both languages independently."""
        en_article = context.get("english_article")
        bn_article = context.get("bengali_article")
        
        # Set hreflang relationships
        if en_article and bn_article:
            en_slug = en_article.seo_metadata.url_slug
            bn_slug = bn_article.seo_metadata.url_slug
            base_url = self.config.site_url
            
            en_article.seo_metadata.hreflang_urls = {
                "en": f"{base_url}{self.config.english_url_prefix}{en_slug}",
                "bn": f"{base_url}{self.config.bengali_url_prefix}{bn_slug}",
                "x-default": f"{base_url}{self.config.english_url_prefix}{en_slug}"
            }
            bn_article.seo_metadata.hreflang_urls = {
                "en": f"{base_url}{self.config.english_url_prefix}{en_slug}",
                "bn": f"{base_url}{self.config.bengali_url_prefix}{bn_slug}",
                "x-default": f"{base_url}{self.config.english_url_prefix}{en_slug}"
            }
        
        return {
            "hreflang_configured": True,
            "canonical_urls_set": True,
            "structured_data_added": True
        }


class QualityAuditPhase(PhaseBase):
    """Phase 9: Quality Audit"""
    
    async def execute(self, context: Dict[str, Any]) -> Dict[str, Any]:
        topic = context["topic"]
        self.log_start(topic)
        
        audit_results = await self._audit_quality(context)
        context["quality_audits"] = audit_results
        self.log_complete(topic)
        return context
    
    async def _audit_quality(self, context: Dict[str, Any]) -> Dict[str, QualityAudit]:
        """Audit quality for both articles."""
        en_article = context.get("english_article")
        bn_article = context.get("bengali_article")
        
        results = {}
        for lang, article in [("en", en_article), ("bn", bn_article)]:
            if article:
                audit = self._score_article(article, context)
                article.quality_audit = audit
                results[lang] = audit
        
        return results
    
    def _score_article(self, article: CompleteArticle, context: Dict[str, Any]) -> QualityAudit:
        """Score an article across all dimensions."""
        # This would be a detailed evaluation
        # For now, return a template with placeholder scores
        return QualityAudit(
            research_quality=12,
            search_intent=8,
            technical_accuracy=10,
            originality=12,
            writing_quality=8,
            seo_optimization=9,
            practical_value=9,
            language_quality=4,
            structure_ux=4,
            trust_references=4,
            critical_gates={
                "no_fabricated_references": QualityGateStatus.NOT_CHECKED,
                "no_critical_technical_errors": QualityGateStatus.NOT_CHECKED,
                "no_plagiarism": QualityGateStatus.NOT_CHECKED,
                "no_fake_experiments": QualityGateStatus.NOT_CHECKED,
                "no_copyright_infringement": QualityGateStatus.NOT_CHECKED,
                "correct_language": QualityGateStatus.NOT_CHECKED,
                "search_intent_satisfied": QualityGateStatus.NOT_CHECKED,
                "security_review_passed": QualityGateStatus.NOT_CHECKED,
                "accurate_author_attribution": QualityGateStatus.NOT_CHECKED
            },
            weaknesses=["Needs human review for technical verification"],
            missing_information=["Code examples need verification", "Benchmarks need real data"]
        )


class SelfRevisionPhase(PhaseBase):
    """Phase 10: Self Revision"""
    
    async def execute(self, context: Dict[str, Any]) -> Dict[str, Any]:
        topic = context["topic"]
        self.log_start(topic)
        
        revised = await self._revise_articles(context)
        context["revision_results"] = revised
        self.log_complete(topic)
        return context
    
    async def _revise_articles(self, context: Dict[str, Any]) -> Dict[str, Any]:
        """Revise articles based on audit results."""
        return {
            "english_revised": False,
            "bengali_revised": False,
            "revisions_made": [],
            "notes": "Self-revision phase - would improve weak sections based on audit"
        }


class FinalOutputPhase(PhaseBase):
    """Phase 11: Final Output Generation"""
    
    async def execute(self, context: Dict[str, Any]) -> Dict[str, Any]:
        topic = context["topic"]
        self.log_start(topic)
        
        package = await self._create_final_package(context)
        context["final_package"] = package
        self.log_complete(topic)
        return context
    
    async def _create_final_package(self, context: Dict[str, Any]) -> BilingualBlogPackage:
        """Create the final bilingual blog package."""
        return BilingualBlogPackage(
            topic=context["topic"],
            article_type=context["article_type"].name,
            target_audience=context.get("target_audience", "Intermediate developers"),
            primary_technology=context.get("primary_technology", ""),
            special_instructions=context.get("special_instructions", ""),
            research_report=context.get("research_report", ResearchReport(topic=context["topic"], summary="")),
            english_article=context.get("english_article", CompleteArticle(
                language="en", topic=context["topic"], article_type="", outline=ArticleOutline(h1_title=""),
                content="", seo_metadata=SEOMetadata(seo_title="", meta_description="", url_slug="", primary_keyword=""),
                keyword_data=KeywordData(language="en", primary_keyword=""), quality_audit=QualityAudit()
            )),
            bengali_article=context.get("bengali_article", CompleteArticle(
                language="bn", topic=context["topic"], article_type="", outline=ArticleOutline(h1_title=""),
                content="", seo_metadata=SEOMetadata(seo_title="", meta_description="", url_slug="", primary_keyword=""),
                keyword_data=KeywordData(language="bn", primary_keyword=""), quality_audit=QualityAudit()
            )),
            shared_references=context.get("research_report", ResearchReport(topic="", summary="")).sources,
            image_requirements=context.get("image_requirements", []),
            internal_link_suggestions=[],
            publication_recommendation=self._generate_publication_recommendation(context)
        )
    
    def _generate_publication_recommendation(self, context: Dict[str, Any]) -> str:
        """Generate publication recommendation."""
        en_audit = context.get("english_article", CompleteArticle(
            language="en", topic="", article_type="", outline=ArticleOutline(h1_title=""),
            content="", seo_metadata=SEOMetadata(seo_title="", meta_description="", url_slug="", primary_keyword=""),
            keyword_data=KeywordData(language="en", primary_keyword=""), quality_audit=QualityAudit()
        )).quality_audit
        
        bn_audit = context.get("bengali_article", CompleteArticle(
            language="bn", topic="", article_type="", outline=ArticleOutline(h1_title=""),
            content="", seo_metadata=SEOMetadata(seo_title="", meta_description="", url_slug="", primary_keyword=""),
            keyword_data=KeywordData(language="bn", primary_keyword=""), quality_audit=QualityAudit()
        )).quality_audit
        
        en_pass = en_audit.is_publishable if en_audit else False
        bn_pass = bn_audit.is_publishable if bn_audit else False
        
        if en_pass and bn_pass:
            return "READY FOR PUBLICATION - Both articles meet quality thresholds"
        elif en_pass or bn_pass:
            return "PARTIAL - One language meets threshold, other needs revision"
        else:
            return "NEEDS REVIEW - Both articles below publication threshold"


class BlogGenerator:
    """Main orchestrator for the 11-phase bilingual blog generation process."""
    
    def __init__(self, config: Optional[BlogConfig] = None):
        self.config = config or DEFAULT_CONFIG
        self.phases = [
            ResearchPhase(self.config),
            KeywordResearchPhase(self.config),
            ArticleTypePhase(self.config),
            EnglishArticlePhase(self.config),
            BengaliArticlePhase(self.config),
            TechnicalVerificationPhase(self.config),
            VisualContentPhase(self.config),
            SEOOptimizationPhase(self.config),
            QualityAuditPhase(self.config),
            SelfRevisionPhase(self.config),
            FinalOutputPhase(self.config)
        ]
    
    async def generate(self, 
                       topic: str,
                       target_audience: str = "Intermediate developers",
                       article_type: str = "COMPLETE_GUIDE",
                       primary_technology: str = "",
                       special_instructions: str = "") -> BilingualBlogPackage:
        """
        Generate a complete bilingual blog package.
        
        Args:
            topic: The main topic for the blog
            target_audience: Target audience description
            article_type: Type of article (see ArticleType enum)
            primary_technology: Primary technology/framework
            special_instructions: Any special requirements
            
        Returns:
            BilingualBlogPackage with all generated content
        """
        context = {
            "topic": topic,
            "target_audience": target_audience,
            "article_type": article_type,
            "primary_technology": primary_technology,
            "special_instructions": special_instructions,
            "config": self.config
        }
        
        logger.info(f"Starting bilingual blog generation for: {topic}")
        
        # Execute all phases sequentially
        for phase in self.phases:
            try:
                context = await phase.execute(context)
            except Exception as e:
                logger.error(f"Phase {phase.phase_name} failed: {e}")
                context[f"{phase.phase_name}_error"] = str(e)
        
        final_package = context.get("final_package")
        if not final_package:
            raise RuntimeError("Failed to generate final package")
        
        logger.info(f"Generation complete for: {topic}")
        return final_package
    
    def generate_sync(self, *args, **kwargs) -> BilingualBlogPackage:
        """Synchronous wrapper for generate()."""
        return asyncio.run(self.generate(*args, **kwargs))


# Convenience function
async def generate_blog(topic: str, **kwargs) -> BilingualBlogPackage:
    """Quick function to generate a bilingual blog."""
    generator = BlogGenerator()
    return await generator.generate(topic, **kwargs)


def generate_blog_sync(topic: str, **kwargs) -> BilingualBlogPackage:
    """Synchronous version of generate_blog()."""
    generator = BlogGenerator()
    return generator.generate_sync(topic, **kwargs)