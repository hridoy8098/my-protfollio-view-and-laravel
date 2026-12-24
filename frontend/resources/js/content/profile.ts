import type { NavItem, Profile, SocialLink } from "@/types/site";

export const profile: Profile = {
  name: "Hridoy Hussain",
  role: "Full-Stack Developer & AI/ML Engineer",
  typed_items: ["Full-Stack Developer", "AI/ML Engineer", "Freelance Developer"],
  subtitle:
    "I build reliable full-stack web applications with Laravel, Vue.js and Next.js, and integrate modern AI/ML features that work in production — from REST APIs and admin dashboards to computer vision and AI automation.",
  cv_url: "",
  email: "hridoy308098@gmail.com",
  phone: "",
  city: "Dhaka, Bangladesh",
  degree: "B.Sc. in CSE, ULAB",
  availability: "Available",
  github_handle: "github.com/hridoy8098",
  github_url: "https://github.com/hridoy8098",
  linkedin_handle: "linkedin.com/in/hridoy-hussain-1610a5331",
  linkedin_url: "https://linkedin.com/in/hridoy-hussain-1610a5331",
  photo_url: "/my-profile-img.jpg",
  avatar_url: "/hridoy-avatar.webp",
  hero_bg_url: "/hero-bg.jpg",
  about_headline: "Full-Stack Developer & AI/ML Engineer",
  about_intro:
    "I build complete products end-to-end — Laravel/FastAPI backends, Vue.js/Next.js frontends, and AI/ML features designed to work reliably in production.",
  about_body: [
    "I completed my B.Sc. in Computer Science & Engineering at the University of Liberal Arts Bangladesh (ULAB), building a strong foundation in algorithms, databases, software engineering and machine learning.",
    "Since graduating, I've worked as a full-stack and AI/ML developer across independent and freelance projects — Laravel and Vue.js web platforms, FastAPI backends, Next.js applications, REST APIs, admin dashboards and AI/ML integrations such as AI assistants, computer vision pipelines and ML-powered tools. My focus is on shipping clean, maintainable products where the AI features add real value, not just a demo.",
  ],
  resume_summary:
    "Full-Stack Developer & AI/ML Engineer — building complete products for independent and freelance clients, from Laravel and FastAPI backends to Vue.js and Next.js frontends, with production-focused AI features.",
  resume_bullets: ["Dhaka, Bangladesh", "github.com/hridoy8098", "B.Sc. in CSE, ULAB"],
  facts: [
    { label: "Degree", value: "B.Sc. in CSE, ULAB" },
    { label: "Focus", value: "Full-Stack + AI/ML" },
    { label: "City", value: "Dhaka, Bangladesh" },
    { label: "GitHub", value: "github.com/hridoy8098" },
    { label: "LinkedIn", value: "hridoy-hussain" },
    { label: "Freelance", value: "Available" },
  ],
};

export const navItems: NavItem[] = [
  { id: 1, section_id: "hero", label: "Home", icon: "bi-house", position: 1, is_published: true },
  { id: 2, section_id: "about", label: "About", icon: "bi-person", position: 2, is_published: true },
  { id: 3, section_id: "skills", label: "Skills", icon: "bi-lightbulb", position: 3, is_published: true },
  { id: 4, section_id: "resume", label: "Resume", icon: "bi-file-earmark-text", position: 4, is_published: true },
  { id: 5, section_id: "portfolio", label: "Featured Projects", icon: "bi-images", position: 5, is_published: true },
  { id: 8, section_id: "blog", label: "Blog", icon: "bi-journal-richtext", position: 6, is_published: true },
  { id: 6, section_id: "services", label: "Services", icon: "bi-hdd-stack", position: 7, is_published: true },
  { id: 7, section_id: "contact", label: "Contact", icon: "bi-envelope", position: 8, is_published: true },
];

export const socialLinks: SocialLink[] = [
  { id: 1, label: "GitHub", icon: "bi-github", url: "https://github.com/hridoy8098", position: 1, is_published: true },
  { id: 2, label: "LinkedIn", icon: "bi-linkedin", url: "https://linkedin.com/in/hridoy-hussain-1610a5331", position: 2, is_published: true },
];
