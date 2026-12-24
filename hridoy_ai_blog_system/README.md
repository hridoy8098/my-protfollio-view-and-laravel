# Hridoy AI — Bilingual Tech Blog Generation System

**Version:** 1.0  
**Language Support:** English + Bengali (বাংলা)  
**Architecture:** 11-Phase Pipeline with Quality Gates

---

## 🎯 Overview

This system generates **high-quality, SEO-optimized, technically accurate** bilingual technology blog articles from a single topic input. It follows an rigorous 11-phase process with independent research, keyword strategy, writing, verification, and quality auditing for each language.

### Key Differentiators

| Feature | Standard Approach | **This System** |
|---------|-------------------|-----------------|
| Bengali Content | Translated from English | **Independently researched & written** |
| Keywords | Mechanical translation | **Per-language audience research** |
| Technical Accuracy | Assumed | **Verified against docs/source code** |
| SEO | Same for both | **Independent optimization** |
| Quality | Unmeasured | **100-point audit + critical gates** |

---

## 🏗️ System Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                    BLOG GENERATOR                            │
├─────────────────────────────────────────────────────────────┤
│  Phase 1:  Deep Research          │  Phase 7:  Visual Content│
│  Phase 2:  Bilingual Keywords     │  Phase 8:  SEO Optimize  │
│  Phase 3:  Article Type Select    │  Phase 9:  Quality Audit │
│  Phase 4:  English Article        │  Phase 10: Self Revision │
│  Phase 5:  Bengali Article        │  Phase 11: Final Output  │
│  Phase 6:  Technical Verification │                            │
└─────────────────────────────────────────────────────────────┘
```

---

## 📦 Installation

```bash
# Clone or navigate to project
cd hridoy-ai-portfolio

# Install dependencies
pip install pyyaml

# Verify installation
python -m hridoy_ai_blog_system.cli --status
```

---

## 🚀 Quick Start

### Command Line

```bash
# Basic usage
python -m hridoy_ai_blog_system.cli "Building AI Agents with LangGraph"

# With options
python -m hridoy_ai_blog_system.cli "React 19 Server Components" \
  --audience "Frontend developers" \
  --type "DETAILED_TUTORIAL" \
  --tech "React 19, Next.js 15" \
  --output "./my-blogs"

# From config file
python -m hridoy_ai_blog_system.cli --config blog-config.json
```

### Python API

```python
from hridoy_ai_blog_system import generate_blog_sync

# Synchronous
package = generate_blog_sync(
    topic="Building AI Agents with LangGraph",
    target_audience="Intermediate Python developers",
    article_type="COMPLETE_GUIDE",
    primary_technology="LangGraph, LangChain, Python",
    special_instructions="Include deployment, memory, human-in-loop"
)

# Async (for production)
from hridoy_ai_blog_system import generate_blog
package = await generate_blog(topic="Your Topic", ...)
```

---

## 📋 Article Types & Word Counts

| Type | Words | Best For |
|------|-------|----------|
| `PROBLEM_SOLUTION` | 600-1,200 | Specific error fixes, how-to |
| `NEWS` | 500-1,000 | Announcements, releases |
| `BEGINNER_TUTORIAL` | 1,200-2,000 | First-time learners |
| `DETAILED_TUTORIAL` | 1,800-3,000 | Implementation guides |
| `COMPARISON` | 1,800-2,800 | X vs Y decisions |
| `COMPLETE_GUIDE` | 2,500-4,000 | Exhaustive references |
| `RESEARCH_BENCHMARK` | 2,000-4,000+ | Data-driven analysis |
| `TOOLS_LIST` | 1,500-2,500 | Curated comparisons |

---

## 📁 Output Structure

```
output/blogs/
├── drafts/
│   ├── en/blog/{slug}.md          # English article
│   ├── bn/blog/{slug}.md          # Bengali article
│   ├── research/{slug}-research.json
│   ├── packages/{slug}-package.json
│   ├── images/{slug}-images.json
│   ├── links/{slug}-links.json
│   └── summaries/{slug}-summary.md
└── published/                      # Same structure when published
```

---

## 🔧 Configuration

### Environment Variables

```bash
export HRIDOY_SITE_NAME="Hridoy AI"
export HRIDOY_SITE_URL="https://hridoy.ai"
export HRIDOY_AUTHOR_NAME="Hridoy"
export HRIDOY_MIN_QUALITY_SCORE=85
```

### Config File (blog-config.json)

```json
{
  "topic": "Building Production-Ready AI Agents with LangGraph",
  "audience": "Intermediate Python developers familiar with LLMs",
  "type": "COMPLETE_GUIDE",
  "tech": "LangGraph, LangChain, Python 3.11+, FastAPI",
  "instructions": "Include deployment patterns, memory management, human-in-the-loop examples, streaming responses, and error handling. Add comparison with AutoGen and CrewAI. Include production monitoring setup.",
  "output": "./output/blogs",
  "publish": false
}
```

---

## 📊 Quality Assurance

### 100-Point Scoring

| Dimension | Weight | Description |
|-----------|--------|-------------|
| Research Quality | 15 | Source depth, diversity, recency |
| Search Intent | 10 | Satisfies user intent |
| Technical Accuracy | 15 | Verified code, versions, APIs |
| Originality | 15 | Unique insights, analysis |
| Writing Quality | 10 | Clarity, structure, professionalism |
| SEO Optimization | 10 | Titles, headings, schema |
| Practical Value | 10 | Actionable, complete examples |
| Language Quality | 5 | Native-level, natural terminology |
| Structure & UX | 5 | Logical flow, scannability |
| Trust & References | 5 | Citations, authoritative sources |

### Critical Gates (All Must Pass)

- ✅ No fabricated references
- ✅ No critical technical errors
- ✅ No plagiarism
- ✅ No fake experiments/benchmarks
- ✅ No copyright infringement
- ✅ Correct language
- ✅ Search intent satisfied
- ✅ Security review passed
- ✅ Accurate author attribution

**Minimum Publication Threshold: 85/100**

---

## 🌐 Bengali Writing Standards

### Technical Terminology (Keep in English)

```
API, database, deployment, authentication, framework, library,
function, class, variable, loop, array, object, promise,
async/await, component, props, state, hook, middleware,
endpoint, schema, migration, container, orchestration,
load balancer, cache, index, query, mutation, subscription,
resolver, type, interface, generic, decorator, annotation,
dependency injection, inversion of control, design pattern
```

### Natural Bengali Patterns

| English Pattern | Bengali Pattern |
|-----------------|-----------------|
| "You can write code" | "কোড লেখা সম্ভব" |
| "This function returns" | "এই ফাংশনটি রিটার্ন করে" |
| "Install the package" | "প্যাকেজটি ইনস্টল করুন" |

### Bangladesh Context Examples

- Local hosting: "বাংলাদেশ থেকে হোস্টিং করলে..."
- Payment: "bKash/Nagad интеграশন..."
- Regulations: "বাংলাদেশ ব্যাংকের নির্দেশনা অনুযায়ী..."

---

## 🔍 Research Source Priority

```
Priority 1 (Weight: 1.0)  → Official docs, release notes, research papers, specs
Priority 2 (Weight: 0.7)  → GitHub repos, engineering blogs, standards, reputable tech
Priority 3 (Weight: 0.4)  → Discussions, Reddit, community forums
```

---

## 🖼️ Visual Content Types

| Type | Aspect Ratio | Use Case |
|------|-------------|----------|
| Featured | 16:9 | Social sharing, article header |
| Architecture | 4:3 | System/component diagrams |
| Workflow | 16:9 | Process flows, data flow |
| Screenshot | 16:10 | Real UI/CLI captures |
| Comparison | 4:3 | Feature/performance tables |
| Diagram | 1:1 | Concept illustrations |

---

## 🔗 SEO Features

- **Independent per-language optimization**
- **Hreflang relationships** automatically configured
- **Structured data** (Article, HowTo, FAQ schema)
- **Canonical URLs** correctly set
- **Open Graph & Twitter Cards** optimized
- **Internal linking** suggestions generated

---

## 📝 Example Topics

### AI/ML
- "Building Production-Ready AI Agents with LangGraph"
- "RAG vs Fine-tuning: When to Use Which"
- "Local LLMs with Ollama: Complete Setup Guide"

### Frontend
- "React 19 Server Components Deep Dive"
- "Next.js 15 App Router Migration Guide"
- "TypeScript 5.5: New Features for Library Authors"

### Backend/Cloud
- "Zero Trust Security Implementation"
- "Kubernetes Platform Engineering with Backstage"
- "Serverless vs Containers: Cost Analysis 2024"

### Cross-Platform
- "Kotlin Multiplatform for iOS/Android/Desktop"
- "Tauri 2.0: Rust-Powered Desktop Apps"
- "Flutter Web: Production Deployment Guide"

---

## 🛠️ Development

### Project Structure

```
hridoy_ai_blog_system/
├── core/
│   ├── config.py       # Configuration management
│   ├── models.py       # Data models (dataclasses)
│   ├── generator.py    # 11-phase orchestrator
│   └── writer.py       # Output/file management
├── prompts/
│   └── research_prompts.py  # LLM prompt templates
├── cli.py              # Command-line interface
├── __init__.py
└── README.md
```

### Extending the System

1. **Add new article types** in `core/config.py`
2. **Customize prompts** in `prompts/research_prompts.py`
3. **Add new phases** by extending `PhaseBase` in `generator.py`
4. **New output formats** in `writer.py`

---

## 📄 License

MIT License - See LICENSE file for details.

---

## 🤝 Contributing

1. Fork the repository
2. Create feature branch
3. Follow existing code patterns
4. Add tests for new functionality
5. Submit PR with description

---

## 📞 Support

- **Documentation:** This README
- **Issues:** GitHub Issues
- **Author:** Hridoy AI

---

*Built with ❤️ for high-quality bilingual technical content*