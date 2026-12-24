export interface AdminUser {
    id: number;
    name: string;
    email: string;
    job_title: string | null;
    phone: string | null;
    avatar_url: string;
    is_admin: boolean;
    last_login_at: string | null;
    created_at: string | null;
}

export interface AdminBadges {
    unreadMessages: number;
}

export interface AdminPageProps {
    [key: string]: unknown;
    auth: {
        user: AdminUser | null;
    };
    flashMessages: {
        success: string | null;
        error: string | null;
    };
    adminBadges?: AdminBadges | null;
}

export interface DashboardStats {
    totalUsers: number;
    adminUsers: number;
    databaseName: string;
    databaseDriver: string;
    databaseVersion: string;
    posts: number;
    publishedPosts: number;
    blogViews: number;
    comments: number;
    pendingComments: number;
    ratings: number;
    messages: number;
    unreadMessages: number;
    projects: number;
    publishedProjects: number;
    services: number;
    skills: number;
}

export interface AdminCategoryRef {
    id: number;
    value: string;
    label: string;
    icon?: string;
    position?: number;
    is_published?: boolean;
}

export interface AdminBlogSummary {
    id: number;
    slug: string;
    title: string;
    excerpt: string;
    category_id: number;
    category: AdminCategoryRef | null;
    cover: string;
    author: string;
    date: string;
    read_time: number;
    views: number;
    is_featured: boolean;
    is_published: boolean;
    position: number;
    comments_count: number;
    rating_average: number | null;
    rating_count: number;
}

export type BlogBlockType = 'paragraph' | 'heading' | 'list' | 'quote' | 'code' | 'callout' | 'image';

export interface AdminBlogBlock {
    type: BlogBlockType;
    text?: string;
    items?: string[];
    ordered?: boolean;
    code?: string;
    language?: string;
    title?: string;
    cite?: string;
    /** Heading level. Omitted means default h2; 3 renders an h3. */
    level?: 2 | 3;
    /** Image URL for image blocks. */
    url?: string;
    alt?: string;
    caption?: string;
    width?: number;
    height?: number;
}

export interface AdminBlogPost {
    id: number;
    slug: string;
    title: string;
    excerpt: string;
    blog_category_id: number;
    category: string;
    tags: string[];
    cover: string;
    author: string;
    published_at: string;
    read_time: number;
    views: number;
    rating_distribution: [number, number, number, number, number];
    /**
     * Full article body. The admin list ships summaries without sections;
     * the editor fetches the complete payload via GET /admin/blog/{id}.
     */
    sections?: AdminBlogBlock[];
    /** Number of content blocks, always available on list summaries. */
    blocks_count?: number;
    is_featured: boolean;
    is_published: boolean;
    position: number;
    comments_count: number;
    rating_average: number | null;
    rating_count: number;
}

export interface AdminComment {
    id: number;
    blog_post_id: number;
    post_title: string;
    post_slug: string;
    name: string;
    text: string;
    rating: number | null;
    is_seed: boolean;
    is_approved: boolean;
    created_at: string;
    date_label: string;
}

export interface AdminMessage {
    id: number;
    name: string;
    email: string;
    subject: string;
    message: string;
    is_read: boolean;
    created_at: string;
    date_label: string;
    excerpt: string;
}
