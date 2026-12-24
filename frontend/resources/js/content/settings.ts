import type { SiteSettings, ThemeSettings } from "@/types/site";

export const theme: ThemeSettings = {
  accent: "#149ddd",
  accent_dark: "#0f7fae",
  accent_soft: "#d7eefb",
  navy: "#040b14",
  navy_light: "#151f2b",
  heading: "#050d18",
  body: "#272829",
  light: "#f4fafd",
  navm: "#a8a9b4",
  danger: "#df1529",
  success: "#059652",
  hero_overlay_opacity: 30,
  font_heading: "raleway",
  font_body: "roboto",
  font_nav: "poppins",
  updated_at: "",
};

export const siteSettings: SiteSettings = {
  meta: {
    site_title: "Hridoy Hussain - Full-Stack Developer & AI/ML Engineer",
    description:
      "Portfolio of Hridoy Hussain — Full-Stack Developer & AI/ML Engineer working with Laravel, Vue.js, Next.js, FastAPI and AI/ML integration.",
    keywords: [
      "full stack developer",
      "laravel",
      "vue.js",
      "nextjs",
      "fastapi",
      "ai integration",
      "ai automation",
      "bangladesh",
    ],
    og_title: "Hridoy Hussain - Full-Stack Developer & AI/ML Engineer",
    og_description:
      "Solo developer building full stack web apps and AI-powered products.",
    og_image: "",
    canonical_url: "https://hridoy.dev",
    lang: "en",
    favicon_url: "/icon.png",
    apple_icon_url: "",
  },
  hero: {
    hello_prefix: "Hello, I'm",
    typed_prefix: "I'm a",
    primary_label: "View My Work",
    primary_link: "/#portfolio",
    cv_label: "Download CV",
    cv_soon_label: "(soon)",
    contact_label: "Contact Me",
    contact_link: "/#contact",
  },
  footer: {
    copyright_text: "All Rights Reserved",
    show_credit: false,
    credit_html: "",
  },
  section_subtitles: {
    about:
      "A CSE graduate specializing in full-stack web development and AI/ML integration — building products end-to-end, from database to dashboard.",
    skills:
      "My tech stack organized by area — backend, frontend, AI/ML and the tools I use every day",
    resume:
      "My professional experience and education as a full-stack & AI/ML developer",
    portfolio:
      "A selection of projects I've built — from full-stack web platforms to AI/ML-powered products",
    blog: "Field notes on full-stack engineering, applied AI/ML and shipping products that actually work in production.",
    services: "What I can help you build — from full-stack products to AI/ML integration and automation",
    contact: "Have a project in mind or want to discuss a collaboration? Send me a message.",
  },
  resume_labels: {
    summary_heading: "Summary",
    education_heading: "Education",
    experience_heading: "Professional Experience",
  },
  service_details: {
    page_title: "Service Details",
    sidebar_heading: "Services",
    heading: "Full stack platforms with production-ready AI features",
    image_url: "/services.jpg",
    highlight_heading: "A complete product partner",
    highlight_body:
      "From scoping to deployment, I handle the full build — backend, frontend, AI features and the automation glue that ties it together.",
    paragraph:
      "I build complete products end-to-end — Laravel/FastAPI backends, Vue.js/Next.js frontends, and AI features that actually work in production. Every project starts with a clear scope: data model, API design, UI structure and the AI pieces that make the product feel smart.",
    paragraph_2:
      "Whether it's an AI tutor, a recommendation engine, or replacing manual workflows with AI automation, I focus on shipping features that are reliable, measurable and maintainable.",
    checklist: [
      "End-to-end development with Laravel, Vue.js, Next.js and FastAPI",
      "AI assistants, chatbots and ML-powered product features",
      "AI automation to cut repetitive manual workflows",
      "Website migrations and maintainable admin panels",
    ],
  },
  contact: {
    name_label: "Name",
    email_label: "Email",
    subject_label: "Subject",
    message_label: "Message",
    submit_label: "Send Message",
    sending_label: "Opening...",
    success_message:
      "Thanks! Your email app has been opened with your message — just hit send and I'll get back to you soon.",
    error_message:
      "Something went wrong while opening your email app. Please write to me directly at the email address listed on this page.",
    name_placeholder: "Your name",
    email_placeholder: "you@example.com",
    subject_placeholder: "What is this about?",
    message_placeholder: "Tell me about your project or question...",
    fieldErrorRequired: {
      name_required: "Please enter your name.",
      name_min: "Name must be at least 2 characters.",
      email_required: "Please enter your email.",
      email_invalid: "Please enter a valid email address.",
      subject_required: "Please add a subject.",
      subject_min: "Subject must be at least 3 characters.",
      message_required: "Please write a message.",
      message_min: "Message must be at least 10 characters.",
    },
  },
};
