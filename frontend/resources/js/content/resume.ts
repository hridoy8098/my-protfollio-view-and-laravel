import type { Education, Experience } from "@/types/site";

export const education: Education[] = [
  {
    id: 1,
    degree: "B.Sc. in Computer Science & Engineering",
    institution: "University of Liberal Arts Bangladesh (ULAB)",
    description:
      "Built a strong foundation in algorithms, data structures, databases, software engineering and machine learning — directly applied to my full stack and AI/ML work.",
    position: 1,
    is_published: true,
  },
];

export const experience: Experience[] = [
  {
    id: 1,
    role: "Full-Stack & AI/ML Developer",
    organization: "Independent Projects / Freelance",
    period: "Ongoing",
    responsibilities: [
      "Full-stack web application development from scope to deployment",
      "Backend development with Laravel and FastAPI",
      "Frontend development with Vue.js and Next.js",
      "AI/ML integration and AI automation feature work",
      "REST API design, development and integration",
      "Database architecture and schema design",
      "Admin dashboard design and development",
      "Deployment and production setup",
    ],
    description:
      "Working as a solo developer on independent and freelance projects, I take products from scope and architecture through to deployment, covering the full stack and the AI/ML layer.",
    position: 1,
    is_published: true,
  },
];
