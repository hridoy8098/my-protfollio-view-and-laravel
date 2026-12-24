import type { BlogCategory, BlogPost } from "@/types/site";

/*
|--------------------------------------------------------------------------
| Blog Content
|--------------------------------------------------------------------------
|
| Frontend-first source of truth for the journal. Every post carries its own
| body blocks, seeded rating distribution and demo comments. Visitor views,
| ratings and new comments are layered on top client-side (useBlogEngagement)
| until the Laravel backend takes over.
|
*/

export const blogCategories: BlogCategory[] = [
  { id: 1, value: "ai-ml", label: "AI / ML", icon: "bi-cpu", position: 1, is_published: true },
  { id: 2, value: "web-dev", label: "Web Development", icon: "bi-code-slash", position: 2, is_published: true },
  { id: 3, value: "laravel-backend", label: "Laravel & Backend", icon: "bi-server", position: 3, is_published: true },
  { id: 4, value: "career", label: "Career & Productivity", icon: "bi-rocket-takeoff", position: 4, is_published: true },
];

export const blogPosts: BlogPost[] = [
  {
    id: 1,
    slug: "production-ai-assistants-laravel-fastapi",
    title: "Building Production-Ready AI Assistants with Laravel and FastAPI",
    excerpt:
      "An AI assistant that only works in a demo is a liability. Here is the Laravel + FastAPI architecture I use to ship streaming answers, guardrails and observability that hold up under real users.",
    category: "ai-ml",
    tags: ["Laravel", "FastAPI", "LLM", "AI Assistant", "Architecture"],
    cover: "/portfolio/product-1.jpg",
    author: "Hridoy Hussain",
    date: "2026-11-28",
    read_time: 8,
    views: 4820,
    rating_distribution: [20, 3, 1, 0, 0],
    is_featured: true,
    is_published: true,
    position: 1,
    sections: [
      {
        type: "paragraph",
        text: "Most AI assistant demos fall apart the moment a real user types something unexpected. The model is rarely the problem — the plumbing around it is. After shipping several assistants inside Laravel products, I settled on a split architecture where Laravel owns the product and FastAPI owns the model runtime.",
      },
      { type: "heading", text: "Why split Laravel and FastAPI?" },
      {
        type: "paragraph",
        text: "Laravel is excellent at everything a product needs around the AI feature: authentication, billing, quotas, conversations, audit logs and queues. Python, on the other hand, is where the LLM and ML ecosystem lives. Trying to force one runtime to do both usually means a fragile bridge in one direction or the other.",
      },
      {
        type: "list",
        items: [
          "Laravel handles users, plans, rate limits and conversation history.",
          "FastAPI exposes a small internal API: embed, complete, stream and evaluate.",
          "A signed service token protects the internal boundary — the FastAPI service is never public.",
          "Redis or a queue carries slow work like summarisation and evaluation out of the request cycle.",
        ],
      },
      { type: "heading", text: "Streaming responses without blocking the UI" },
      {
        type: "paragraph",
        text: "Users tolerate a slow answer far better when they can watch it arrive. FastAPI's StreamingResponse plus server-sent events gives you token-by-token output without pulling a heavy websocket layer into the product.",
      },
      {
        type: "code",
        language: "python",
        code: `@app.post("/assistant/stream")
async def stream_answer(payload: Question):
    async def events():
        async for token in llm.stream(payload.text):
            yield f"data: {token}\\n\\n"
        yield "data: [DONE]\\n\\n"

    return StreamingResponse(events(), media_type="text/event-stream")`,
      },
      {
        type: "paragraph",
        text: "On the Laravel side, the browser never talks to FastAPI directly. A controller validates the prompt, records the message, then streams the upstream response through to the client. That keeps quotas and conversation ownership in one place.",
      },
      { type: "heading", text: "Guardrails that actually matter" },
      {
        type: "paragraph",
        text: "Guardrails are not just a system prompt. They are the boring checks that stop a bad answer from becoming a bad action. Every assistant I ship has at least these layers:",
      },
      {
        type: "list",
        items: [
          "Input limits: cap prompt length and reject unsupported file types before the model is ever called.",
          "Grounded context: retrieve from your own documents first and pass citations back with the answer.",
          "Structured output: validate JSON against a schema and retry once with the validation error before failing gracefully.",
          "Cost ceilings: track tokens per user and per request so a runaway loop cannot burn your bill.",
          "Human handoff: when confidence is low, offer a clear path to a human instead of guessing.",
        ],
      },
      {
        type: "callout",
        title: "Rule of thumb",
        text: "If a wrong answer would cost the user money, time or trust, the assistant should propose an action and let a person confirm it — never execute silently.",
      },
      { type: "heading", text: "Observability is part of the feature" },
      {
        type: "paragraph",
        text: "Log the prompt template version, model name, latency, token usage and retrieval document IDs for every turn. When a user says the assistant gave a strange answer last Tuesday, you want to replay that exact turn — not guess. With this split in place, swapping models or adding a new retrieval source becomes a configuration change instead of a rewrite.",
      },
      {
        type: "paragraph",
        text: "Start small: one assistant, one workflow, one clear success metric. The architecture above scales from a single tutor feature to a full product without changing its shape.",
      },
    ],
    comments: [
      {
        id: "seed-1-1",
        name: "Tanvir Ahmed",
        text: "The Laravel → FastAPI split is exactly how we ship LLM features now. Clear and practical.",
        rating: 5,
        date: "2026-12-01",
        is_seed: true,
      },
      {
        id: "seed-1-2",
        name: "Sadia Rahman",
        text: "Loved the part about streaming and guardrails. Would love a follow-up on evaluating assistant quality.",
        rating: 5,
        date: "2026-12-03",
        is_seed: true,
      },
      {
        id: "seed-1-3",
        name: "Mahmudul Hasan",
        text: "Great breakdown. The observability checklist is going straight into our next sprint.",
        rating: 4,
        date: "2026-12-05",
        is_seed: true,
      },
    ],
  },
  {
    id: 2,
    slug: "yolov8-opencv-realtime-object-detection",
    title: "YOLOv8 + OpenCV: Real-Time Object Detection in Production",
    excerpt:
      "Real-time detection is a systems problem disguised as a machine learning problem. These are the pipeline decisions that kept our fish-farm monitoring model fast, stable and useful.",
    category: "ai-ml",
    tags: ["YOLOv8", "OpenCV", "Computer Vision", "Python"],
    cover: "/portfolio/product-2.jpg",
    author: "Hridoy Hussain",
    date: "2026-10-19",
    read_time: 7,
    views: 4110,
    rating_distribution: [13, 4, 1, 0, 0],
    is_featured: true,
    is_published: true,
    position: 2,
    sections: [
      {
        type: "paragraph",
        text: "When I built a fish-farm monitoring system as my capstone project, the model itself was the easy part. YOLOv8 learned to detect fish quickly. What took real engineering was turning a notebook into a live pipeline that runs on modest hardware, all day, without drifting.",
      },
      { type: "heading", text: "Start with the pipeline, not the model" },
      {
        type: "paragraph",
        text: "Before touching training hyperparameters, sketch the full path a frame takes from camera to alert. Every stage has a budget, and the slowest stage decides your frame rate.",
      },
      {
        type: "list",
        items: [
          "Capture: pull frames at a fixed rate instead of processing every frame the camera produces.",
          "Pre-process: resize with letterboxing, keep a single normalisation path between training and inference.",
          "Inference: run YOLO in a dedicated worker process so the web server stays responsive.",
          "Post-process: filter by confidence, apply NMS and convert boxes back to original coordinates.",
          "Act: write events to a queue, evaluate zone rules and notify only when something meaningful changes.",
        ],
      },
      { type: "heading", text: "Frame skipping beats bigger GPUs" },
      {
        type: "paragraph",
        text: "A pond does not change every thirtieth of a second. Sampling three to five frames per second and skipping the rest cut our CPU usage by more than half with zero loss in event accuracy. For real-time alerts, add a lightweight tracker such as ByteTrack and only evaluate zone crossings when a track ID moves between regions.",
      },
      {
        type: "code",
        language: "python",
        code: `model = YOLO("weights/fish-yolov8n.pt")

cap = cv2.VideoCapture(camera_url)
frame_id = 0

while running:
    ok, frame = cap.read()
    if not ok:
        break

    frame_id += 1
    if frame_id % sample_every != 0:
        continue

    results = model.track(frame, persist=True, conf=0.4, verbose=False)
    events = evaluate_zones(results[0], zone_map)
    publish(events)`,
      },
      { type: "heading", text: "Zone logic belongs outside the model" },
      {
        type: "paragraph",
        text: "The model detects fish. It should not know what a feeding zone is. Keeping geometry and business rules in a well-tested module meant we could change alert thresholds and add new zones without retraining. It also made the system explainable: every alert stored the bounding boxes, frame timestamp and rule that produced it.",
      },
      {
        type: "callout",
        title: "Deployment tip",
        text: "Pin your model weights, class map and image size together as a single versioned artifact. Most silent detection bugs come from preprocessing drift, not from the network.",
      },
      { type: "heading", text: "Final thoughts" },
      {
        type: "paragraph",
        text: "Measure frame latency, queue depth and false-alert rate from day one. A detector that is 2% more accurate but drops frames under load is worse than a smaller model that never misses a reading.",
      },
    ],
    comments: [
      {
        id: "seed-2-1",
        name: "Nusrat Jahan",
        text: "Sampling a few frames per second instead of processing everything is such a sensible optimisation. Great read.",
        rating: 5,
        date: "2026-10-24",
        is_seed: true,
      },
      {
        id: "seed-2-2",
        name: "Arif Hossain",
        text: "Would like to see how you handled night-time footage! The zone logic idea is very clean.",
        rating: 4,
        date: "2026-10-27",
        is_seed: true,
      },
    ],
  },
  {
    id: 3,
    slug: "laravel-12-vue-3-inertia-workflow",
    title: "Laravel 12 + Vue 3 + Inertia: A Modern Full-Stack Workflow",
    excerpt:
      "One repository, two runtimes and almost no API boilerplate. This is the day-to-day workflow — typing, routing and boundaries — I use for Laravel + Inertia products.",
    category: "laravel-backend",
    tags: ["Laravel", "Vue", "Inertia", "TypeScript"],
    cover: "/portfolio/app-1.jpg",
    author: "Hridoy Hussain",
    date: "2026-12-06",
    read_time: 9,
    views: 3960,
    rating_distribution: [28, 3, 0, 0, 0],
    is_featured: true,
    is_published: true,
    position: 3,
    sections: [
      {
        type: "paragraph",
        text: "Inertia sits in a sweet spot that API-first stacks often miss: you get server-side routing, validation and session auth from Laravel with the component model of Vue 3 on the front end — and you never hand-write a JSON endpoint just to render a page.",
      },
      { type: "heading", text: "One repo, two runtimes, zero API glue" },
      {
        type: "paragraph",
        text: "Controllers return Inertia responses with plain props. Vue pages receive those props as typed component data. The moment you find yourself building a separate REST endpoint for a page that only renders UI, stop — put it in the page response instead.",
      },
      {
        type: "list",
        items: [
          "Pages live in resources/js/pages and map one-to-one with controllers.",
          "Shared read-only data (auth user, flash messages, settings) lives in HandleInertiaRequests.",
          "Form submissions use useForm so server validation errors arrive as reactive props.",
          "TypeScript types in a single site.ts keep page props and static content in sync.",
        ],
      },
      { type: "heading", text: "Typed pages with Vue 3 and TypeScript" },
      {
        type: "paragraph",
        text: "Vue 3's script setup plus defineProps is all the ceremony you need. One typed interface per page makes prop mismatches a compile-time error instead of a runtime mystery.",
      },
      {
        type: "code",
        language: "vue",
        code: `<script setup lang="ts">
import type { BlogPost } from '@/types/site';

const props = defineProps<{
    posts: BlogPost[];
    subtitle: string;
}>();
</script>`,
      },
      { type: "heading", text: "Routing that stays boring" },
      {
        type: "paragraph",
        text: "Every controller action has a named route, and every front-end link uses Inertia's Link component. Redirects after mutations use to_route, so a form submission never leaves the SPA flow and the back button behaves the way users expect.",
      },
      {
        type: "code",
        language: "php",
        code: `Route::get('/blog/{slug}', fn (string $slug) => Inertia::render('BlogDetails', [
    'slug' => $slug,
]))->name('pages.blog.show');`,
      },
      { type: "heading", text: "Where Inertia stops and an API starts" },
      {
        type: "paragraph",
        text: "Inertia is not a replacement for every endpoint. Draw the line clearly so you do not fight the tool later.",
      },
      {
        type: "list",
        items: [
          "Use Inertia for pages, forms and anything that renders UI.",
          "Use real JSON endpoints for mobile clients, third-party consumers or polling widgets.",
          "Use queues for work that should not block a response — emails, exports, AI calls.",
          "Share validation rules, not responses: a FormRequest can protect both a page and an API route.",
        ],
      },
      { type: "heading", text: "Ship it" },
      {
        type: "paragraph",
        text: "Run vite build on deploy, keep APP_DEBUG off in production and cache routes and config. The resulting app is a fast, SEO-friendly Laravel application with a Vue front end that feels like a first-class SPA — without maintaining two codebases.",
      },
    ],
    comments: [
      {
        id: "seed-3-1",
        name: "Rafid Karim",
        text: "The 'where Inertia stops and an API starts' section should be required reading. Very well put.",
        rating: 5,
        date: "2026-12-07",
        is_seed: true,
      },
      {
        id: "seed-3-2",
        name: "Mehedi Hasan",
        text: "I switched a project from separate API + SPA to Inertia last month and this matches my experience exactly.",
        rating: 5,
        date: "2026-12-09",
        is_seed: true,
      },
      {
        id: "seed-3-3",
        name: "Farzana Akter",
        text: "Clean, to the point and the type-safe props example is handy. Thanks!",
        rating: 5,
        date: "2026-12-11",
        is_seed: true,
      },
    ],
  },
  {
    id: 4,
    slug: "nextjs-app-router-patterns-that-scale",
    title: "Next.js App Router Patterns That Actually Scale",
    excerpt:
      "Server Components, colocated data fetching and small client boundaries — the App Router patterns that stay maintainable once a Next.js codebase grows past a handful of routes.",
    category: "web-dev",
    tags: ["Next.js", "React", "App Router", "Architecture"],
    cover: "/portfolio/app-2.jpg",
    author: "Hridoy Hussain",
    date: "2026-09-22",
    read_time: 7,
    views: 3520,
    rating_distribution: [10, 4, 1, 0, 0],
    is_featured: false,
    is_published: true,
    position: 4,
    sections: [
      {
        type: "paragraph",
        text: "The Next.js App Router rewards teams that think in boundaries. Used carelessly, it turns into a maze of 'use client' files and unpredictable caching. Used well, it gives you a fast default with explicit escape hatches.",
      },
      { type: "heading", text: "Server Components are the default, not the rule" },
      {
        type: "paragraph",
        text: "Start every new route as a Server Component. Fetch data close to where it is rendered, render static structure on the server and push interactivity into small leaf components. A good signal that a boundary is in the right place: the client file receives primitive props and owns one job.",
      },
      { type: "heading", text: "Colocate data fetching with the route" },
      {
        type: "paragraph",
        text: "Fetching in the page or layout that needs the data beats a global store on the server. Loading and error files belong next to the route as well, so every segment has an explicit loading and failure story.",
      },
      {
        type: "code",
        language: "tsx",
        code: `// app/projects/[slug]/page.tsx
export default async function ProjectPage({ params }: Props) {
    const project = await getProject(params.slug);
    if (!project) notFound();

    return (
        <article>
            <ProjectHero project={project} />
            <ProjectGallery images={project.screenshots} />
        </article>
    );
}`,
      },
      { type: "heading", text: "Keep client boundaries small" },
      {
        type: "list",
        items: [
          "Pass serialisable props across the boundary — no functions, class instances or Dates.",
          "Never import a barrel file that drags server-only code into a client component.",
          "Prefer URL search params for shareable UI state like filters and sort order.",
          "Extract a client wrapper around the single interactive element instead of marking a whole page.",
        ],
      },
      {
        type: "callout",
        title: "Watch the bundle",
        text: "If a client component only needs a click handler on one button, it should not be importing your entire charting library. Check the build output after adding new client boundaries.",
      },
      { type: "heading", text: "Caching is a product decision" },
      {
        type: "paragraph",
        text: "Decide per route how fresh the data must be: static content can be cached aggressively, dashboards should revalidate on every request or with short windows, and mutations must call revalidatePath or revalidateTag. Write the decision in code — not in a team member's memory.",
      },
      { type: "heading", text: "Wrapping up" },
      {
        type: "paragraph",
        text: "The App Router is at its best when routes are server-first, client components are leaves, and caching is explicit. Keep those three rules and the framework stays out of your way as the product grows.",
      },
    ],
    comments: [
      {
        id: "seed-4-1",
        name: "Sabbir Islam",
        text: "Colocating loading and error files with the route really cleaned up our codebase. Good write-up.",
        rating: 5,
        date: "2026-09-26",
        is_seed: true,
      },
      {
        id: "seed-4-2",
        name: "Lamia Chowdhury",
        text: "The reminder about barrel files and server-only code saved me hours of debugging once. Solid advice.",
        rating: 4,
        date: "2026-09-30",
        is_seed: true,
      },
    ],
  },
  {
    id: 5,
    slug: "explainable-ai-grad-cam-cnn",
    title: "Explainable AI with Grad-CAM: Seeing What Your CNN Sees",
    excerpt:
      "A model that cannot explain itself is hard to trust and harder to debug. Grad-CAM gives you a visual answer in a few lines of code — if you use and interpret it carefully.",
    category: "ai-ml",
    tags: ["Grad-CAM", "CNN", "Explainable AI", "TensorFlow"],
    cover: "/portfolio/books-2.jpg",
    author: "Hridoy Hussain",
    date: "2026-08-30",
    read_time: 6,
    views: 3180,
    rating_distribution: [10, 2, 0, 0, 0],
    is_featured: false,
    is_published: true,
    position: 5,
    sections: [
      {
        type: "paragraph",
        text: "Image classifiers are confidently wrong all the time. In medical, agricultural or industrial settings, a prediction without an explanation is nearly impossible to act on. Grad-CAM is the most practical way to open the black box: it highlights the regions of an input image that pushed the model toward a class.",
      },
      { type: "heading", text: "Why explainability is a feature" },
      {
        type: "list",
        items: [
          "Debugging: if the heatmap lights up the background instead of the object, your dataset has a shortcut.",
          "Trust: reviewers accept a prediction far more readily when they can see the evidence.",
          "Safety: explanations expose spurious correlations before a model reaches real users.",
          "Documentation: saved heatmaps become part of the model card for each release.",
        ],
      },
      { type: "heading", text: "The Grad-CAM idea in three steps" },
      {
        type: "list",
        ordered: true,
        items: [
          "Run the image through the network and take the feature maps from the last convolutional layer.",
          "Compute the gradient of the target class score with respect to those feature maps and average each channel's gradient to get a weight.",
          "Combine the feature maps using those weights, keep the positive activations, resize to the input size and overlay as a heatmap.",
        ],
      },
      {
        type: "code",
        language: "python",
        code: `grad_model = tf.keras.models.Model(
    inputs=model.inputs,
    outputs=[model.get_layer(last_conv_layer).output, model.output],
)

with tf.GradientTape() as tape:
    conv_out, preds = grad_model(img_batch)
    class_score = preds[:, target_class]

grads = tape.gradient(class_score, conv_out)
weights = tf.reduce_mean(grads, axis=(0, 1, 2))
heatmap = tf.reduce_sum(conv_out[0] * weights, axis=-1)
heatmap = tf.maximum(heatmap, 0) / tf.reduce_max(heatmap)`,
      },
      { type: "heading", text: "Making heatmaps trustworthy" },
      {
        type: "paragraph",
        text: "A heatmap is only as honest as the layer you read it from. Always visualise several correct and incorrect samples side by side, not a single flattering example. Check that the target layer is genuinely the last convolutional stage, and be careful with upsampling — a coarse map stretched over a large image can look more precise than it is.",
      },
      {
        type: "callout",
        title: "Avoid the confirmation trap",
        text: "Grad-CAM shows where the model looked, not why it was right. Use it to generate hypotheses, then validate them with ablations or occlusion tests.",
      },
      { type: "heading", text: "Closing note" },
      {
        type: "paragraph",
        text: "Adding Grad-CAM to my CNN projects changed how I review models. I now look at the heatmaps before I look at the accuracy table — because a high score with the wrong focus is a bug waiting to happen.",
      },
    ],
    comments: [
      {
        id: "seed-5-1",
        name: "Tasnim Sultana",
        text: "The confirmation trap point is underrated. Great article!",
        rating: 5,
        date: "2026-09-02",
        is_seed: true,
      },
      {
        id: "seed-5-2",
        name: "Imran Kabir",
        text: "Short, visual and practical. I am going to add Grad-CAM to my thesis experiments.",
        rating: 5,
        date: "2026-09-06",
        is_seed: true,
      },
    ],
  },
  {
    id: 6,
    slug: "clean-rest-apis-fastapi-pydantic-v2",
    title: "Designing Clean REST APIs with FastAPI and Pydantic v2",
    excerpt:
      "FastAPI makes it easy to publish an endpoint and just as easy to publish a messy one. Here is how I structure schemas, services and errors so an API stays pleasant to consume a year later.",
    category: "laravel-backend",
    tags: ["FastAPI", "Pydantic", "REST", "Python"],
    cover: "/portfolio/app-3.jpg",
    author: "Hridoy Hussain",
    date: "2026-11-09",
    read_time: 7,
    views: 2890,
    rating_distribution: [11, 2, 1, 0, 0],
    is_featured: false,
    is_published: true,
    position: 6,
    sections: [
      {
        type: "paragraph",
        text: "A clean API is mostly about restraint. FastAPI's automatic docs and Pydantic validation give you a head start, but the shape of your contracts and the way you handle failure decide whether consumers enjoy integrating with you.",
      },
      { type: "heading", text: "Model the contract first" },
      {
        type: "paragraph",
        text: "Write request and response models before the route. Separate base, create and read schemas so database details never leak into the public surface. Pydantic v2's model_config and field validators keep this concise.",
      },
      {
        type: "code",
        language: "python",
        code: `class ProjectBase(BaseModel):
    title: str = Field(min_length=2, max_length=120)
    summary: str = Field(max_length=600)
    tags: list[str] = Field(default_factory=list)

class ProjectCreate(ProjectBase):
    pass

class ProjectRead(ProjectBase):
    id: int
    slug: str
    created_at: datetime

    model_config = ConfigDict(from_attributes=True)`,
      },
      { type: "heading", text: "Separate transport from business logic" },
      {
        type: "paragraph",
        text: "Route functions should validate input, call a service, and return a response. Nothing else. When business logic lives in a service layer, you can test it without spinning up HTTP and reuse it from background jobs or CLI commands.",
      },
      {
        type: "list",
        items: [
          "routers/ — HTTP concerns: paths, status codes, dependencies.",
          "schemas/ — Pydantic contracts for input and output.",
          "services/ — business rules and orchestration.",
          "repositories/ — database queries only, easy to mock in tests.",
        ],
      },
      { type: "heading", text: "Errors are part of your API" },
      {
        type: "paragraph",
        text: "Return a consistent error envelope instead of raw exception strings. Register exception handlers so validation errors, not-found errors and unexpected failures all share the same structure.",
      },
      {
        type: "code",
        language: "json",
        code: `{
  "error": {
    "code": "project_not_found",
    "message": "No project exists with that slug.",
    "details": []
  }
}`,
      },
      { type: "heading", text: "Versioning without pain" },
      {
        type: "paragraph",
        text: "Prefix routes with /api/v1 from the very first commit — adding it later breaks every client. When a breaking change is unavoidable, introduce v2 beside v1, keep v1 alive with a deprecation header and give consumers a migration window.",
      },
      {
        type: "callout",
        title: "Pagination defaults",
        text: "Limit page size to a sensible maximum, return a cursor or total count and document the default sort order. Consumers should never have to guess.",
      },
      { type: "heading", text: "Final checklist" },
      {
        type: "list",
        items: [
          "Every endpoint has an explicit response_model.",
          "Status codes are meaningful: 201 on create, 204 on delete, 422 for validation.",
          "Tests cover happy paths, validation failures and auth boundaries.",
          "OpenAPI tags and summaries make the generated docs readable.",
        ],
      },
    ],
    comments: [
      {
        id: "seed-6-1",
        name: "Shakib Al Amin",
        text: "The error envelope pattern is so clean. Implementing it in my current project.",
        rating: 5,
        date: "2026-11-12",
        is_seed: true,
      },
      {
        id: "seed-6-2",
        name: "Rumana Islam",
        text: "Helpful checklist. Would love to see your pytest setup for these routers.",
        rating: 4,
        date: "2026-11-15",
        is_seed: true,
      },
    ],
  },
  {
    id: 7,
    slug: "vue-3-composables-i-reach-for",
    title: "Vue 3 Composition API: Composables I Reach For in Every Project",
    excerpt:
      "Composables are at their best when they wrap one browser behaviour and stay boring. These are the small utilities I keep reusing in Vue 3 interfaces, and the rules that keep them reusable.",
    category: "web-dev",
    tags: ["Vue", "Composition API", "TypeScript", "Frontend"],
    cover: "/portfolio/branding-2.jpg",
    author: "Hridoy Hussain",
    date: "2026-10-02",
    read_time: 6,
    views: 2640,
    rating_distribution: [8, 2, 1, 0, 0],
    is_featured: false,
    is_published: true,
    position: 7,
    sections: [
      {
        type: "paragraph",
        text: "The Composition API did not just give Vue 3 a nicer way to organise components — it made browser behaviour portable. A composable that handles one concern can be dropped into any page without dragging the rest of the app along. These are the ones I reach for constantly.",
      },
      { type: "heading", text: "useInView for reveal animations" },
      {
        type: "paragraph",
        text: "Scroll reveals should not ship a heavy animation library. A tiny IntersectionObserver wrapper gives you a reactive boolean and cleans itself up on unmount.",
      },
      {
        type: "code",
        language: "ts",
        code: `export function useInView<T extends HTMLElement>(threshold = 0.15) {
    const target = ref<T | null>(null);
    const inView = ref(false);

    let observer: IntersectionObserver | null = null;
    onMounted(() => {
        if (!target.value) return;
        observer = new IntersectionObserver(([entry]) => {
            if (entry?.isIntersecting) {
                inView.value = true;
                observer?.disconnect();
            }
        }, { threshold });
        observer.observe(target.value);
    });

    onBeforeUnmount(() => observer?.disconnect());
    return { target, inView };
}`,
      },
      { type: "heading", text: "useSpotlight for pointer-driven glow" },
      {
        type: "paragraph",
        text: "A cursor-following highlight makes glass cards feel alive. Keep the pointer coordinates in a ref keyed by card id, update them on pointermove and expose a small style helper. Both the move and leave handlers stay in the composable so the component just binds events.",
      },
      { type: "heading", text: "useScrollLock and focus traps" },
      {
        type: "paragraph",
        text: "Every mobile drawer needs the same accessibility chores: stop background scrolling, move focus into the panel and close on Escape. If those live in an ad hoc component, they are wrong half the time.",
      },
      {
        type: "list",
        items: [
          "Lock document scroll without layout shift by compensating for the scrollbar width.",
          "Return focus to the trigger element when the drawer closes.",
          "Close overlays on Escape and respect aria-modal on dialogs.",
          "Always clean up listeners in onBeforeUnmount.",
        ],
      },
      { type: "heading", text: "Rules that keep composables reusable" },
      {
        type: "list",
        items: [
          "One composable, one concern. If the name needs an 'And', split it.",
          "Accept reactive inputs via MaybeRefOrGetter and read them with toValue.",
          "Return refs and plain functions — never internal mutable objects.",
          "Do not import stores or router instances unless the composable is explicitly app-specific.",
          "Guard browser APIs so the code is safe during SSR or prerendering.",
        ],
      },
      {
        type: "callout",
        title: "Naming matters",
        text: "Start every composable with 'use' and name it after the behaviour it provides, not after the component that first needed it.",
      },
      { type: "heading", text: "Closing thought" },
      {
        type: "paragraph",
        text: "Good composables disappear. You stop thinking about scroll observation, focus management or reveal timing and start thinking about the product again — which is exactly the point.",
      },
    ],
    comments: [
      {
        id: "seed-7-1",
        name: "Anika Tabassum",
        text: "The useInView snippet is going straight into my portfolio. So clean!",
        rating: 5,
        date: "2026-10-05",
        is_seed: true,
      },
      {
        id: "seed-7-2",
        name: "Rashed Khan",
        text: "Good rules at the end. Splitting composables early saves a lot of pain.",
        rating: 4,
        date: "2026-10-08",
        is_seed: true,
      },
    ],
  },
  {
    id: 8,
    slug: "notebook-to-api-deploying-ml-models",
    title: "From Notebook to API: Deploying ML Models Without the Headache",
    excerpt:
      "A model in a Jupyter notebook helps nobody until it answers a request. This is the lean path I use to take a trained model from experiment to a reliable containerised API.",
    category: "ai-ml",
    tags: ["MLOps", "FastAPI", "Docker", "Deployment"],
    cover: "/portfolio/product-3.jpg",
    author: "Hridoy Hussain",
    date: "2026-07-18",
    read_time: 8,
    views: 2410,
    rating_distribution: [6, 2, 1, 0, 0],
    is_featured: false,
    is_published: true,
    position: 8,
    sections: [
      {
        type: "paragraph",
        text: "Notebooks are brilliant for exploration and terrible for serving. Cells run out of order, dependencies hide in the environment and 'it works on my machine' becomes the team motto. Moving a model to an API does not need a platform team — it needs discipline about five steps.",
      },
      { type: "heading", text: "Freeze the pipeline, not just the weights" },
      {
        type: "paragraph",
        text: "The biggest source of training-serving skew is preprocessing that lives in a notebook cell. Package the exact transformations with the model so inference cannot drift from training.",
      },
      {
        type: "list",
        items: [
          "Export weights with a fixed version and record the training commit alongside them.",
          "Wrap preprocessing and post-processing in a single predictor class that both training evaluation and the API import.",
          "Pin library versions in a lockfile — especially the ML framework and image libraries.",
          "Keep a golden set of sample inputs and expected outputs as a smoke test for every deploy.",
        ],
      },
      { type: "heading", text: "One endpoint, one job" },
      {
        type: "paragraph",
        text: "Create a /predict endpoint that accepts a validated payload and returns a typed response. Resist the urge to add training controls or debug utilities to the same service. Load the model once at startup, warm it with a dummy input, and keep each request stateless.",
      },
      {
        type: "code",
        language: "python",
        code: `predictor = Predictor.from_path(settings.model_path)

@app.post("/predict", response_model=Prediction)
def predict(payload: PredictionInput) -> Prediction:
    result = predictor.run(payload.image_url)
    return Prediction(label=result.label, score=result.score, model_version=predictor.version)`,
      },
      { type: "heading", text: "Monitor inputs, not only accuracy" },
      {
        type: "paragraph",
        text: "Ground-truth labels arrive late or never. You can still catch trouble early by tracking input distributions: image brightness, resolution, file size, missing fields and the share of low-confidence predictions. Drift in inputs is the earliest warning you get.",
      },
      {
        type: "callout",
        title: "Health checks that mean something",
        text: "A /health endpoint should verify the model is loaded and able to run a tiny inference — not just that the web server is awake.",
      },
      { type: "heading", text: "Container and ship" },
      {
        type: "paragraph",
        text: "Use a slim base image, copy only what inference needs, run as a non-root user and expose a single port. With the Dockerfile checked into the repository, deploying becomes repeating the same command for every version. When a new model arrives, roll it out beside the old one and shift traffic once the smoke tests pass.",
      },
    ],
    comments: [
      {
        id: "seed-8-1",
        name: "Jahid Hasan",
        text: "Packaging preprocessing with the model saved us from so many bugs. Great advice.",
        rating: 5,
        date: "2026-07-22",
        is_seed: true,
      },
      {
        id: "seed-8-2",
        name: "Sumaiya Islam",
        text: "Short and actionable. The health check tip is a nice touch.",
        rating: 4,
        date: "2026-07-26",
        is_seed: true,
      },
    ],
  },
  {
    id: 9,
    slug: "ai-automation-for-small-teams",
    title: "AI Automation for Small Teams: Where to Start",
    excerpt:
      "You do not need a platform rewrite to benefit from AI automation. Start with a narrow workflow, a clear trigger and a number you want to move — here is a practical way to choose the first one.",
    category: "ai-ml",
    tags: ["Automation", "LLM", "Workflow", "Small Business"],
    cover: "/portfolio/books-3.jpg",
    author: "Hridoy Hussain",
    date: "2026-06-27",
    read_time: 5,
    views: 2130,
    rating_distribution: [6, 2, 0, 0, 0],
    is_featured: false,
    is_published: true,
    position: 9,
    sections: [
      {
        type: "paragraph",
        text: "Small teams often assume AI automation is for enterprises with data teams and large budgets. In practice, the best first automations are modest: a form submission that needs summarising, a repeated report that needs drafting, a support inbox that needs sorting. The trick is picking one that pays for itself quickly.",
      },
      { type: "heading", text: "Pick workflows with a clear trigger" },
      {
        type: "paragraph",
        text: "Automation needs an unambiguous start and end. If team members disagree about when a task begins, an LLM will only make the ambiguity faster. Look for work that already has a recognisable event and a predictable output.",
      },
      {
        type: "list",
        items: [
          "Strong candidates: lead qualification notes, meeting summaries, invoice data extraction, first-draft replies.",
          "Weak candidates: open-ended strategy work, anything with legal risk and no review step, low-volume tasks that take minutes.",
          "Score each candidate by frequency × minutes saved × error tolerance.",
        ],
      },
      { type: "heading", text: "Keep a human in the loop" },
      {
        type: "paragraph",
        text: "The first version should suggest, not send. Let the automation draft the reply, tag the ticket or prepare the report, then ask a person to approve. This gives you a labelled stream of corrections to improve prompts and makes it easy to quantify how often the draft is accepted unchanged.",
      },
      { type: "heading", text: "Measure hours saved, not prompts sent" },
      {
        type: "paragraph",
        text: "A dashboard counting model calls impresses nobody. Track the outcome: minutes saved per task, how many drafts were approved without edits, how long the handoff used to take. If a workflow is not saving meaningful time after a month, retire it and move to the next candidate.",
      },
      {
        type: "callout",
        title: "Start with one workflow",
        text: "Three half-working automations create more confusion than they remove. Ship one, measure it for two weeks, then expand.",
      },
      { type: "heading", text: "Final word" },
      {
        type: "paragraph",
        text: "Good automation feels like a quiet assistant who handles the repetitive first pass. Keep the scope narrow, keep the cost visible and keep people in control — the rest is iteration.",
      },
    ],
    comments: [
      {
        id: "seed-9-1",
        name: "Mizanur Rahman",
        text: "Scoring candidates by frequency × minutes × error tolerance is a great way to prioritise. Thanks!",
        rating: 5,
        date: "2026-07-01",
        is_seed: true,
      },
      {
        id: "seed-9-2",
        name: "Farhan Ferdous",
        text: "Sharing this with my team. The 'one workflow' rule is exactly what we needed to hear.",
        rating: 5,
        date: "2026-07-04",
        is_seed: true,
      },
    ],
  },
  {
    id: 10,
    slug: "first-freelance-dev-client-cse-graduate",
    title: "Landing Your First Freelance Dev Client as a CSE Graduate",
    excerpt:
      "Your degree proves you can learn; a client needs proof you can deliver. These are the positioning, portfolio and pricing habits that turned my first freelance conversations into paid projects.",
    category: "career",
    tags: ["Freelance", "Career", "Portfolio", "Client Work"],
    cover: "/portfolio/branding-3.jpg",
    author: "Hridoy Hussain",
    date: "2026-05-15",
    read_time: 6,
    views: 1980,
    rating_distribution: [10, 2, 1, 0, 0],
    is_featured: false,
    is_published: true,
    position: 10,
    sections: [
      {
        type: "paragraph",
        text: "Fresh out of university, I thought my portfolio needed to look like a big agency. It did not. What it needed was evidence that I could take a messy requirement, build something reliable and communicate clearly while doing it. Here is what actually moved the needle.",
      },
      { type: "heading", text: "Your portfolio is a product, not a gallery" },
      {
        type: "paragraph",
        text: "A grid of screenshots tells a client almost nothing. Treat your portfolio like the applications you want to build: start with the visitor's problem, make the path to contact obvious and keep the experience fast and accessible.",
      },
      {
        type: "list",
        items: [
          "Lead with outcomes, not a list of frameworks.",
          "Make load time part of the demonstration — a slow portfolio sells the opposite.",
          "Give every project a clear next step: live link or case study.",
          "Use a real photo and real name; anonymous portfolios build no trust.",
        ],
      },
      { type: "heading", text: "Write case studies, not feature lists" },
      {
        type: "paragraph",
        text: "Recruiters scan skills; clients read stories. For each serious project, answer five questions: what was the problem, what did you build, which decisions did you make, what was hard and what changed afterwards? Even a university project can show this arc if you are honest about the context.",
      },
      { type: "heading", text: "Where the first conversations come from" },
      {
        type: "paragraph",
        text: "Most first clients come from a narrow circle: former classmates now working at small companies, local business owners who know your family, open-source users and communities where you answer questions helpfully. Cold proposals work better when they reference a specific problem you noticed — 'your booking form fails on mobile' beats 'I am a full-stack developer'.",
      },
      {
        type: "callout",
        title: "Do a small, fast first delivery",
        text: "A focused two-week engagement builds trust for both sides. Deliver more than the scope, document what you did and ask for a testimonial while the excitement is still fresh.",
      },
      { type: "heading", text: "Price the outcome" },
      {
        type: "paragraph",
        text: "Hourly pricing punishes you for getting faster. For defined work, quote a fixed price tied to a clear scope and list what is out of scope. For ongoing work, use a monthly retainer. If you do not know how long something takes, estimate in ranges, start with a discovery phase and adjust the next quote with real data.",
      },
      {
        type: "paragraph",
        text: "The first client is harder than the tenth. Once you have two case studies, a clear niche and a delivery process you can repeat, the rest becomes a pipeline problem instead of a confidence problem.",
      },
    ],
    comments: [
      {
        id: "seed-10-1",
        name: "Tahmid Chowdhury",
        text: "Treating the portfolio like a product is such an important mindset shift. Greetings from a fellow CSE grad!",
        rating: 5,
        date: "2026-05-19",
        is_seed: true,
      },
      {
        id: "seed-10-2",
        name: "Sneha Roy",
        text: "The case study questions give me a clear template. Thanks for sharing your experience.",
        rating: 5,
        date: "2026-05-23",
        is_seed: true,
      },
    ],
  },
  {
    id: 11,
    slug: "structuring-llm-outputs-beyond-prompt-engineering",
    title: "Prompt Engineering Is Not Enough: Structuring LLM Outputs",
    excerpt:
      "Asking nicely for JSON is not a data contract. If another service depends on what an LLM returns, schemas, validation and retries are the difference between a feature and an outage.",
    category: "ai-ml",
    tags: ["LLM", "Prompt Engineering", "JSON Schema", "Pydantic"],
    cover: "/portfolio/books-1.jpg",
    author: "Hridoy Hussain",
    date: "2026-04-08",
    read_time: 6,
    views: 1740,
    rating_distribution: [5, 1, 1, 0, 0],
    is_featured: false,
    is_published: true,
    position: 11,
    sections: [
      {
        type: "paragraph",
        text: "The first version of most LLM features ends with a line like 'respond in JSON'. It works in testing and fails on the one input that matters. Models add markdown fences, rename keys, invent extra fields or return prose explaining why they cannot comply. Once code parses that output, you have a reliability problem.",
      },
      { type: "heading", text: "Ask for JSON, get chaos" },
      {
        type: "paragraph",
        text: "Natural language is the interface, not the contract. The prompt should describe the task, but the shape of the answer must be enforced outside the model. Otherwise a prompt tweak for a different model version can silently break everything downstream.",
      },
      { type: "heading", text: "Schemas turn vibes into contracts" },
      {
        type: "paragraph",
        text: "Define the expected output with a JSON Schema or a Pydantic model and pass it to your model provider's structured output mode when one exists. When it does not, validate the raw text with the same schema before using it.",
      },
      {
        type: "code",
        language: "python",
        code: `class ExtractedOrder(BaseModel):
    customer_name: str
    items: list[ItemLine] = Field(min_length=1)
    total: Decimal = Field(ge=0)
    currency: Literal["BDT", "USD", "EUR"]

def parse_order(raw: str) -> ExtractedOrder:
    data = json.loads(strip_code_fences(raw))
    return ExtractedOrder.model_validate(data)`,
      },
      { type: "heading", text: "Validate, retry, then fall back" },
      {
        type: "list",
        ordered: true,
        items: [
          "Validate the response against the schema.",
          "If validation fails, retry once with the validation error appended to the prompt.",
          "If it fails again, return a controlled fallback or hand off to a human — never pass malformed data downstream.",
          "Log the raw response and schema version for every failure so you can improve prompts and models with evidence.",
        ],
      },
      {
        type: "callout",
        title: "Structured output checklist",
        text: "Pin the schema version, forbid extra fields, cap retries and write a test with the ugliest model output you have ever seen.",
      },
      { type: "heading", text: "Final thought" },
      {
        type: "paragraph",
        text: "Prompt engineering is how you get good answers. Structured outputs are how you make those answers safe to build on. Treat the model as an unreliable network call behind a strict validation layer, and your LLM features will stop surprising you in production.",
      },
    ],
    comments: [
      {
        id: "seed-11-1",
        name: "Omar Faruk",
        text: "Retry-once-then-fallback is exactly the pattern we landed on after weeks of edge cases. Good to see it written down.",
        rating: 5,
        date: "2026-04-12",
        is_seed: true,
      },
    ],
  },
  {
    id: 12,
    slug: "my-developer-setup-tools",
    title: "My Developer Setup: Tools That Keep Me Shipping",
    excerpt:
      "A fast setup does not need dozens of extensions. These are the small tooling and workflow habits that reduce friction between an idea and something running in the browser.",
    category: "career",
    tags: ["Productivity", "Tooling", "Workflow", "Dev Setup"],
    cover: "/portfolio/branding-1.jpg",
    author: "Hridoy Hussain",
    date: "2026-03-14",
    read_time: 4,
    views: 1290,
    rating_distribution: [3, 2, 1, 0, 0],
    is_featured: false,
    is_published: true,
    position: 12,
    sections: [
      {
        type: "paragraph",
        text: "Nobody ever got paid for having the most extensions installed. A good developer setup removes decisions and gets out of the way. Over the last year I trimmed mine down to a handful of tools and habits that consistently shorten the loop between idea and working feature.",
      },
      { type: "heading", text: "A boring editor and a fast terminal" },
      {
        type: "paragraph",
        text: "I use VS Code with a consistent font, format-on-save and very few plugins — Vue, Tailwind CSS IntelliSense, ESLint, Prettier and a Git graph. The terminal is Windows Terminal with PowerShell and a few aliases: one to start the Laravel and Vite servers together, one to run typecheck before every commit.",
      },
      { type: "heading", text: "Automate the repeatable parts" },
      {
        type: "list",
        items: [
          "npm scripts for lint, typecheck and build so CI and local runs use the same commands.",
          "A .env.example kept up to date so onboarding a collaborator takes minutes.",
          "Feature folders and consistent naming so files can be found by muscle memory.",
          "Small pull requests and focused commits — the easiest way to make Git history useful.",
        ],
      },
      { type: "heading", text: "Protect deep work" },
      {
        type: "paragraph",
        text: "The most productive change was not a tool: it was batching communication. I check messages at fixed times, keep a paper list of the single next task and stop starting new side quests while a feature is half-built.",
      },
      {
        type: "list",
        items: [
          "Write the smallest version of the feature first, then polish it with real feedback.",
          "Keep a 'later' list so bright ideas do not derail the current task.",
          "End the day by writing the first step for tomorrow — it cuts morning warm-up to minutes.",
        ],
      },
      { type: "heading", text: "Wrapping up" },
      {
        type: "paragraph",
        text: "Tools are multipliers, not the work. Pick a setup you can explain in five minutes, keep the feedback loop short and spend the saved energy on problems worth solving.",
      },
    ],
    comments: [
      {
        id: "seed-12-1",
        name: "Naimur Rahman",
        text: "Batching communication and writing the first step for tomorrow — trying both this week. Thanks!",
        rating: 4,
        date: "2026-03-18",
        is_seed: true,
      },
    ],
  },
];
