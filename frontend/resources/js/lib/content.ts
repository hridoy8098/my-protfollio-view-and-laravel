import { usePage } from '@inertiajs/vue3';
import type {
    BlogCategory,
    BlogPost,
    Education,
    Experience,
    NavItem,
    PortfolioCategory,
    PortfolioItem,
    Profile,
    Service,
    SiteData,
    SiteSettings,
    SkillCategory,
    SocialLink,
    ThemeSettings,
} from '@/types/site';

/**
 * Full public content payload shared from Laravel (ContentService) on every
 * public Inertia response. Nothing in the public site reads static TS content
 * anymore: everything below is database driven.
 */
export interface SiteContent {
    profile: Profile;
    navItems: NavItem[];
    socialLinks: SocialLink[];
    skillCategories: SkillCategory[];
    services: Service[];
    portfolioCategories: PortfolioCategory[];
    portfolioItems: PortfolioItem[];
    education: Education[];
    experience: Experience[];
    blogCategories: BlogCategory[];
    blogPosts: BlogPost[];
    theme: ThemeSettings;
    siteSettings: SiteSettings;
}

function content(): SiteContent {
    const page = usePage();
    const payload = (page.props as { content?: SiteContent | null }).content;

    if (!payload) {
        throw new Error('Public site content is not available on this page.');
    }

    return payload;
}

function byPosition<T extends { position: number }>(items: T[]): T[] {
    return [...items].sort((a, b) => a.position - b.position);
}

export function getProfile(): Profile {
    return content().profile;
}

export function getNavItems(): NavItem[] {
    return byPosition(content().navItems.filter((item) => item.is_published));
}

export function getSocialLinks(): SocialLink[] {
    return byPosition(content().socialLinks.filter((item) => item.is_published));
}

export function getSkillCategories(): SkillCategory[] {
    return byPosition(content().skillCategories.filter((cat) => cat.is_published)).map((cat) => ({
        ...cat,
        skills: byPosition(cat.skills.filter((skill) => skill.is_published)),
    }));
}

export function getServices(): Service[] {
    return byPosition(content().services.filter((item) => item.is_published));
}

export function getPortfolioCategories(): PortfolioCategory[] {
    return byPosition(content().portfolioCategories.filter((item) => item.is_published));
}

export function getPortfolioItems(): PortfolioItem[] {
    return byPosition(content().portfolioItems.filter((item) => item.is_published));
}

export function getAllPortfolioSlugs(): string[] {
    return getPortfolioItems().map((item) => item.slug);
}

export function getPortfolioItemBySlug(slug: string): PortfolioItem | null {
    return getPortfolioItems().find((item) => item.slug === slug) ?? null;
}

export function getBlogCategories(): BlogCategory[] {
    return byPosition(content().blogCategories.filter((item) => item.is_published));
}

export function getBlogPosts(): BlogPost[] {
    return byPosition(content().blogPosts.filter((item) => item.is_published));
}

export function getBlogPostBySlug(slug: string): BlogPost | null {
    return getBlogPosts().find((item) => item.slug === slug) ?? null;
}

export function getBlogCategory(value: string): BlogCategory | null {
    return content().blogCategories.find((item) => item.is_published && item.value === value) ?? null;
}

/** Seeded most-viewed ranking. Live visitor views are layered on in the UI. */
export function getMostViewedBlogs(limit = 10): BlogPost[] {
    return [...getBlogPosts()]
        .sort((a, b) => b.views - a.views || b.date.localeCompare(a.date))
        .slice(0, limit);
}

/** Same-category posts first, then most-read posts from other categories. */
export function getRelatedBlogPosts(slug: string, limit = 3): BlogPost[] {
    const current = getBlogPostBySlug(slug);
    if (!current) return [];

    const others = getBlogPosts().filter((item) => item.slug !== slug);
    const sameCategory = others.filter((item) => item.category === current.category);
    const rest = others.filter((item) => item.category !== current.category);

    return [...sameCategory, ...rest].sort((a, b) => b.views - a.views).slice(0, limit);
}

export function getEducation(): Education[] {
    return byPosition(content().education.filter((item) => item.is_published));
}

export function getExperience(): Experience[] {
    return byPosition(content().experience.filter((item) => item.is_published));
}

export function getSettings(): SiteSettings {
    return content().siteSettings;
}

export function getTheme(): ThemeSettings {
    return content().theme;
}

export function getSiteData(): SiteData {
    return {
        profile: getProfile(),
        nav: getNavItems(),
        socials: getSocialLinks(),
    };
}
