import type { Skill, SkillCategory } from "@/types/site";

export const skillCategories: SkillCategory[] = [
  {
    id: 1,
    label: "Backend",
    icon: "bi-hdd-stack",
    position: 1,
    is_published: true,
    skills: [
      { id: 1, category_id: 1, name: "Laravel", icon: "bi-boxes", position: 1, is_published: true },
      { id: 2, category_id: 1, name: "PHP", icon: "bi-filetype-php", position: 2, is_published: true },
      { id: 3, category_id: 1, name: "Python", icon: "bi-filetype-py", position: 3, is_published: true },
      { id: 4, category_id: 1, name: "FastAPI", icon: "bi-lightning-charge-fill", position: 4, is_published: true },
      { id: 5, category_id: 1, name: "REST API", icon: "bi-diagram-3", position: 5, is_published: true },
      { id: 6, category_id: 1, name: "MySQL", icon: "bi-database-fill", position: 6, is_published: true },
    ],
  },
  {
    id: 2,
    label: "Frontend",
    icon: "bi-display",
    position: 2,
    is_published: true,
    skills: [
      { id: 7, category_id: 2, name: "HTML", icon: "bi-filetype-html", position: 1, is_published: true },
      { id: 8, category_id: 2, name: "CSS", icon: "bi-filetype-css", position: 2, is_published: true },
      { id: 9, category_id: 2, name: "JavaScript", icon: "bi-filetype-js", position: 3, is_published: true },
      { id: 10, category_id: 2, name: "Bootstrap", icon: "bi-bootstrap", position: 4, is_published: true },
      { id: 11, category_id: 2, name: "Vue.js", icon: "bi-code-square", position: 5, is_published: true },
      { id: 12, category_id: 2, name: "Next.js", icon: "bi-box-seam", position: 6, is_published: true },
    ],
  },
  {
    id: 3,
    label: "AI/ML",
    icon: "bi-cpu",
    position: 3,
    is_published: true,
    skills: [
      { id: 13, category_id: 3, name: "Machine Learning", icon: "bi-cpu-fill", position: 1, is_published: true },
      { id: 14, category_id: 3, name: "Computer Vision", icon: "bi-eye-fill", position: 2, is_published: true },
      { id: 15, category_id: 3, name: "YOLO", icon: "bi-bullseye", position: 3, is_published: true },
      { id: 16, category_id: 3, name: "CNN", icon: "bi-diagram-3-fill", position: 4, is_published: true },
      { id: 17, category_id: 3, name: "Transfer Learning", icon: "bi-arrow-repeat", position: 5, is_published: true },
      { id: 18, category_id: 3, name: "Grad-CAM", icon: "bi-search", position: 6, is_published: true },
      { id: 19, category_id: 3, name: "AI Integration", icon: "bi-plugin", position: 7, is_published: true },
      { id: 20, category_id: 3, name: "AI Automation", icon: "bi-robot", position: 8, is_published: true },
    ],
  },
  {
    id: 4,
    label: "Tools",
    icon: "bi-wrench-adjustable",
    position: 4,
    is_published: true,
    skills: [
      { id: 21, category_id: 4, name: "Git", icon: "bi-git", position: 1, is_published: true },
      { id: 22, category_id: 4, name: "GitHub", icon: "bi-github", position: 2, is_published: true },
      { id: 23, category_id: 4, name: "Docker", icon: "bi-box", position: 3, is_published: true },
      { id: 24, category_id: 4, name: "Hugging Face", icon: "bi-emoji-smile", position: 4, is_published: true },
      { id: 25, category_id: 4, name: "Vercel", icon: "bi-triangle-fill", position: 5, is_published: true },
      { id: 26, category_id: 4, name: "Cloudflare", icon: "bi-cloud-slash", position: 6, is_published: true },
    ],
  },
];

export const skills: Skill[] = skillCategories.flatMap((cat) => cat.skills);
