import type { Service } from "@/types/site";

export const services: Service[] = [
  {
    id: 1,
    icon: "bi-briefcase",
    title: "Full-Stack Web Development",
    description:
      "Complete web applications built end-to-end — Laravel/FastAPI backends, Vue.js/Next.js frontends and a database design that scales with the product.",
    points: ["Laravel + FastAPI backends", "Vue.js + Next.js frontends", "Database architecture & security"],
    position: 1,
    is_published: true,
  },
  {
    id: 2,
    icon: "bi-cpu",
    title: "AI/ML Integration",
    description:
      "Adding real AI value to products — AI assistants and tutors, recommendation systems, computer vision features and ML-powered tools.",
    points: ["AI assistants & chatbots", "Computer vision (YOLO/CNN)", "Explainable ML (Grad-CAM)"],
    position: 2,
    is_published: true,
  },
  {
    id: 3,
    icon: "bi-magic",
    title: "AI Automation",
    description:
      "Automating repetitive workflows with AI so teams spend less time on manual tasks and more time on the work that matters.",
    points: ["Workflow & task automation", "LLM-driven pipelines", "Integrations with existing tools"],
    position: 3,
    is_published: true,
  },
  {
    id: 4,
    icon: "bi-plug",
    title: "REST API Development",
    description:
      "Clean, documented and maintainable REST APIs that power web apps, dashboards, mobile clients and third-party integrations.",
    points: ["API design & versioning", "Authentication & authorization", "FastAPI / Laravel APIs"],
    position: 4,
    is_published: true,
  },
  {
    id: 5,
    icon: "bi-speedometer2",
    title: "Admin Dashboard Development",
    description:
      "Custom admin dashboards for content, orders, users, analytics and more — so clients can run their own product confidently.",
    points: ["Custom admin panels", "Content & user management", "Reports & analytics views"],
    position: 5,
    is_published: true,
  },
  {
    id: 6,
    icon: "bi-binoculars",
    title: "Freelance Web Development",
    description:
      "Available for freelance work — website migrations, custom platforms, admin panels and ongoing maintenance for small businesses.",
    points: ["Website migrations", "Custom platforms", "Ongoing maintenance"],
    position: 6,
    is_published: true,
  },
];
