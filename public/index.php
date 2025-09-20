<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
  <head>
     <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portfolio of Paras Kaushal — a skilled web developer specializing in PHP, HTML, CSS, JavaScript, Node.js, and Express.js. Discover projects, expertise, and contact information.">

    <link rel="canonical" href="https://paraskaushal.com/">

    <!-- Robots tag: allows indexing and link following -->
    <meta name="robots" content="index, follow">

    <!-- Open Graph for better social sharing -->
    <meta property="og:title" content="Full Stack Web Developer | PHP| Express JS | Node JS | MY SQL | HTML |Javascript| TAILWIND| CSS">
    <meta property="og:description" content="Hi, I'm passionate Developer. Self learned and mastered the web skills. I have more than 10+ years experience of Creating, Modifying, Fixing Websites, Plugins, Themes, Scripts or any kind of code.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://paraskaushal.com/">
    <meta property="og:image" content="https://paraskaushal.com/og-image.jpg">

    <!-- Twitter Card tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Paras Kaushal Twitter">
    <meta name="twitter:description" content="https://x.com/paraskaushal80">
    <meta name="twitter:image" content="https://paraskaushal.com/og-image.jpg">

    <title>Paras Kaushal</title>
    <link rel="icon" href="img/favicon.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      // Tailwind config: fonts & container
      tailwind.config = {
        darkMode: 'class',
        theme: {
          extend: {
            fontFamily: {
              display: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
              body: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            colors: {
              brand: {
                50: '#eef9ff',
                100: '#d9f0ff',
                200: '#bde5ff',
                300: '#91d5ff',
                400: '#5bc1ff',
                500: '#2aa7ff',
                600: '#1787db',
                700: '#156db1',
                800: '#155a8f',
                900: '#134b75',
              },
            },
            boxShadow: {
              soft: '0 10px 30px -12px rgba(2, 6, 23, 0.25)'
            }
          }
        }
      }
    </script>

    <!-- Inter font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">


    <!-- Schema.org JSON-LD -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Person",
      "name": "Paras Kaushal",
      "url": "https://paraskaushal.com",
      "sameAs": [
        "https://github.com/",
        "https://www.linkedin.com/in/",
        "https://x.com/"
      ],
      "jobTitle": "Full‑Stack Web Developer",
      "worksFor": {
        "@type": "Organization",
        "name": "Independent"
      }
    }
    </script>

    <style>
      /* Smooth fade-up animation */
      @keyframes fadeUp { from { opacity: 0; transform: translateY(10px);} to { opacity: 1; transform: translateY(0);} }
      .reveal { opacity: 0; animation: fadeUp .7s ease forwards; }
      .reveal.delay-1 { animation-delay: .1s; }
      .reveal.delay-2 { animation-delay: .2s; }
      .reveal.delay-3 { animation-delay: .3s; }
      .reveal.delay-4 { animation-delay: .4s; }
    </style>
  </head>
  <body class="bg-white text-slate-800 dark:bg-slate-950 dark:text-slate-100 font-body">
    <!-- Theme + Mobile menu helpers -->
    <script>
      // Theme persistence
      const userPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches
      const storedTheme = localStorage.getItem('theme')
      if ((storedTheme === 'dark') || (!storedTheme && userPrefersDark)) {
        document.documentElement.classList.add('dark')
      }
      function toggleTheme() {
        const isDark = document.documentElement.classList.toggle('dark')
        localStorage.setItem('theme', isDark ? 'dark' : 'light')
      }
      function toggleMenu() {
        document.getElementById('mobileMenu').classList.toggle('hidden')
      }
    </script>

    <!-- Top Bar / Nav -->
    <header class="sticky top-0 z-40 backdrop-blur supports-[backdrop-filter]:bg-white/60 dark:supports-[backdrop-filter]:bg-slate-900/60 border-b border-slate-900/5 dark:border-slate-50/10">
      <nav class="mx-auto container px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
          <a href="#home" class="flex items-center gap-3 group">
            <span class="grid place-items-center h-9 w-9 rounded-xl bg-brand-500/10 text-brand-600 dark:text-brand-400 shadow-soft group-hover:scale-105 transition">
              <img src="img/favicon.png" alt="Paras Kaushal" class="w-full h-full object-cover">
              </span>
            </span>
            <span class="font-display font-semibold tracking-tight text-lg">Paras Kaushal</span>
          </a>
          <div class="hidden md:flex items-center gap-8">
            <a href="#about" class="hover:text-brand-600 dark:hover:text-brand-400">About</a>
            <a href="#work" class="hover:text-brand-600 dark:hover:text-brand-400">Work</a>
            <a href="#skills" class="hover:text-brand-600 dark:hover:text-brand-400">Skills</a>
            <a href="#blog" class="hover:text-brand-600 dark:hover:text-brand-400">Blog</a>
            <a href="#contact" class="hover:text-brand-600 dark:hover:text-brand-400">Contact</a>
            <button aria-label="Toggle theme" onclick="toggleTheme()" class="rounded-xl border border-slate-200 dark:border-slate-700 px-3 py-2 hover:bg-slate-100 dark:hover:bg-slate-800">🌙</button>
          </div>
          <div class="md:hidden flex items-center gap-2">
            <button aria-label="Toggle theme" onclick="toggleTheme()" class="rounded-xl border border-slate-200 dark:border-slate-700 px-3 py-2">🌙</button>
            <button aria-label="Open menu" onclick="toggleMenu()" class="rounded-xl border border-slate-200 dark:border-slate-700 px-3 py-2">☰</button>
          </div>
        </div>
        <div id="mobileMenu" class="md:hidden hidden pb-4">
          <div class="flex flex-col gap-2 pt-2">
            <a href="#about" class="px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">About</a>
            <a href="#work" class="px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Work</a>
            <a href="#skills" class="px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Skills</a>
            <a href="#blog" class="px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Blog</a>
            <a href="#contact" class="px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Contact</a>
          </div>
        </div>
      </nav>
    </header>

    <!-- Hero -->
    <section id="home" class="relative overflow-hidden">
      <div class="absolute inset-0 -z-10 bg-gradient-to-b from-brand-50 to-transparent dark:from-brand-900/10"></div>
      <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="grid lg:grid-cols-12 gap-10 items-center">
          <div class="lg:col-span-7 reveal">
            <h1 class="font-display text-4xl sm:text-5xl/tight md:text-6xl/tight font-extrabold tracking-tight">
              Hi, I'm <span class="text-brand-600 dark:text-brand-400">Paras</span> — I build fast, clean web apps.
            </h1>
            <p class="mt-6 text-lg text-slate-600 dark:text-slate-300 max-w-2xl">
            Hi, I'm passionate Developer. Self learned and mastered the web skills. I have more than 10+ years experience of Creating, Modifying, Fixing Websites, Plugins, Themes, Scripts or any kind of code.            </p>
            <div class="mt-8 flex flex-wrap gap-4">
              <a href="#work" class="inline-flex items-center gap-2 rounded-2xl bg-brand-600 px-5 py-3 text-white shadow-soft hover:-translate-y-0.5 transition">
                <span>View Projects</span> <span>↗</span>
              </a>
              <a href="#contact" class="inline-flex items-center gap-2 rounded-2xl border border-slate-300 dark:border-slate-700 px-5 py-3 hover:bg-slate-100 dark:hover:bg-slate-800">
                <span>Contact Me</span>
              </a>
            </div>
            <div class="mt-10 flex items-center gap-5 text-sm text-slate-500 dark:text-slate-400">
              <a href="#" class="hover:text-brand-600 dark:hover:text-brand-400" aria-label="GitHub">GitHub</a>
              <span>•</span>
              <a href="#" class="hover:text-brand-600 dark:hover:text-brand-400" aria-label="LinkedIn">LinkedIn</a>
              <span>•</span>
              <a href="#" class="hover:text-brand-600 dark:hover:text-brand-400" aria-label="Email">Email</a>
            </div>
          </div>
          <div class="lg:col-span-5 reveal delay-2">
            <div class="relative mx-auto w-56 h-56 sm:w-64 sm:h-64 md:w-72 md:h-72">
              <div class="absolute inset-0 rounded-[2rem] bg-gradient-to-br from-brand-500 to-brand-700 blur-2xl opacity-20"></div>
              <img src="https://avatars.githubusercontent.com/u/9919?s=460&v=4" alt="Profile" class="relative w-full h-full object-cover rounded-[2rem] shadow-soft border border-slate-200 dark:border-slate-700" />
            </div>
            <p class="mt-6 text-center text-sm text-slate-500 dark:text-slate-400">Open for freelance & collaborations.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- About -->
    <section id="about" class="py-20">
      <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 items-start">
          <div class="lg:col-span-5 reveal">
            <h2 class="text-3xl font-bold tracking-tight">About</h2>
            <p class="mt-4 text-slate-600 dark:text-slate-300">
            Hi, I'm passionate Developer. Self learned and mastered the web skills. I have more than 10+ years experience of Creating, Modifying, Fixing Websites, Plugins, Themes, Scripts or any kind of code.</p>
            <div class="mt-6 grid grid-cols-2 gap-4 text-sm">
              <div class="p-4 rounded-2xl border border-slate-200 dark:border-slate-700">
                <div class="text-2xl font-bold">10+<span class="text-brand-600 dark:text-brand-400"> years</span></div>
                <div class="text-slate-500">Experience</div>
              </div>
              <div class="p-4 rounded-2xl border border-slate-200 dark:border-slate-700">
                <div class="text-2xl font-bold">30+<span class="text-brand-600 dark:text-brand-400"> projects</span></div>
                <div class="text-slate-500">Delivered</div>
              </div>
            </div>
          </div>
          <div class="lg:col-span-7 reveal delay-2">
            <ol class="relative border-s border-l border-slate-200 dark:border-slate-700 pl-6">
              <li class="mb-8">
                <div class="absolute -left-3 top-1.5 h-2.5 w-2.5 rounded-full bg-brand-600"></div>
                <h3 class="font-semibold">Senior Frontend Engineer — Acme</h3>
                <p class="text-sm text-slate-500">2023 — Present</p>
                <p class="mt-2 text-slate-600 dark:text-slate-300">Lead UI for dashboard used by 50k+ users; shipped design system and cut bundle by 38%.</p>
              </li>
              <li class="mb-8">
                <div class="absolute -left-3 top-1.5 h-2.5 w-2.5 rounded-full bg-brand-600"></div>
                <h3 class="font-semibold">Full‑Stack Developer — Freelance</h3>
                <p class="text-sm text-slate-500">2020 — 2023</p>
                <p class="mt-2 text-slate-600 dark:text-slate-300">Built and maintained client apps (Next.js + Node + Postgres), CI/CD, analytics and A/B testing.</p>
              </li>
              <li>
                <div class="absolute -left-3 top-1.5 h-2.5 w-2.5 rounded-full bg-brand-600"></div>
                <h3 class="font-semibold">B.Tech — CSE</h3>
                <p class="text-sm text-slate-500">2016 — 2020</p>
                <p class="mt-2 text-slate-600 dark:text-slate-300">Graduated with focus on web technologies and HCI.</p>
              </li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <!-- Work / Projects -->
    <section id="work" class="py-20 bg-slate-50 dark:bg-slate-900/50">
      <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-6">
          <div>
            <h2 class="text-3xl font-bold tracking-tight">Selected Work</h2>
            <p class="mt-2 text-slate-600 dark:text-slate-300">A few projects I enjoyed building recently.</p>
          </div>
          <a href="#contact" class="hidden sm:inline-flex items-center gap-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 px-3 py-2 hover:bg-slate-100 dark:hover:bg-slate-800">Start a project →</a>
        </div>

        <div class="mt-10 grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <!-- Card -->
          <article class="group rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 reveal">
            <a href="#" class="block">
              <img class="h-48 w-full object-cover group-hover:scale-[1.02] transition" src="https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=1200&q=80&auto=format&fit=crop" alt="Dashboard app" />
            </a>
            <div class="p-5">
              <div class="flex items-center gap-2 text-xs text-slate-500">
                <span class="px-2 py-1 rounded-full bg-slate-100 dark:bg-slate-800">Next.js</span>
                <span class="px-2 py-1 rounded-full bg-slate-100 dark:bg-slate-800">Tailwind</span>
                <span class="px-2 py-1 rounded-full bg-slate-100 dark:bg-slate-800">Postgres</span>
              </div>
              <h3 class="mt-3 font-semibold text-lg">Analytics Dashboard</h3>
              <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">A modular, themable analytics suite with real‑time charts and role-based access.</p>
              <a href="#" class="mt-4 inline-flex items-center gap-1 text-brand-600 dark:text-brand-400">View case study ↗</a>
            </div>
          </article>

          <article class="group rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 reveal delay-1">
            <a href="#" class="block">
              <img class="h-48 w-full object-cover group-hover:scale-[1.02] transition" src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=1200&q=80&auto=format&fit=crop" alt="SaaS landing page" />
            </a>
            <div class="p-5">
              <div class="flex items-center gap-2 text-xs text-slate-500">
                <span class="px-2 py-1 rounded-full bg-slate-100 dark:bg-slate-800">Remix</span>
                <span class="px-2 py-1 rounded-full bg-slate-100 dark:bg-slate-800">Cloudflare</span>
              </div>
              <h3 class="mt-3 font-semibold text-lg">SaaS Landing + Billing</h3>
              <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">High‑converting landing with Stripe billing, i18n, and A/B testing.</p>
              <a href="#" class="mt-4 inline-flex items-center gap-1 text-brand-600 dark:text-brand-400">Live demo ↗</a>
            </div>
          </article>

          <article class="group rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 reveal delay-2">
            <a href="#" class="block">
              <img class="h-48 w-full object-cover group-hover:scale-[1.02] transition" src="https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=1200&q=80&auto=format&fit=crop" alt="Open source" />
            </a>
            <div class="p-5">
              <div class="flex items-center gap-2 text-xs text-slate-500">
                <span class="px-2 py-1 rounded-full bg-slate-100 dark:bg-slate-800">Open Source</span>
                <span class="px-2 py-1 rounded-full bg-slate-100 dark:bg-slate-800">TypeScript</span>
              </div>
              <h3 class="mt-3 font-semibold text-lg">UI Component Kit</h3>
              <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Accessible headless components with docs, stories, and tests.</p>
              <a href="#" class="mt-4 inline-flex items-center gap-1 text-brand-600 dark:text-brand-400">GitHub ↗</a>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Skills -->
    <section id="skills" class="py-20">
      <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold tracking-tight">Skills</h2>
        <p class="mt-2 text-slate-600 dark:text-slate-300">Tech I use day‑to‑day.</p>
        <div class="mt-8 flex flex-wrap gap-3 text-sm">
          <span class="px-3 py-1 rounded-full border border-slate-300 dark:border-slate-700">HTML</span>
          <span class="px-3 py-1 rounded-full border border-slate-300 dark:border-slate-700">CSS / Tailwind</span>
          <span class="px-3 py-1 rounded-full border border-slate-300 dark:border-slate-700">JavaScript / TypeScript</span>
          <span class="px-3 py-1 rounded-full border border-slate-300 dark:border-slate-700">React / Next.js</span>
          <span class="px-3 py-1 rounded-full border border-slate-300 dark:border-slate-700">Node / Express</span>
          <span class="px-3 py-1 rounded-full border border-slate-300 dark:border-slate-700">PostgreSQL</span>
          <span class="px-3 py-1 rounded-full border border-slate-300 dark:border-slate-700">Prisma</span>
          <span class="px-3 py-1 rounded-full border border-slate-300 dark:border-slate-700">Cloudflare</span>
          <span class="px-3 py-1 rounded-full border border-slate-300 dark:border-slate-700">Vite</span>
          <span class="px-3 py-1 rounded-full border border-slate-300 dark:border-slate-700">Vitest / Playwright</span>
        </div>
      </div>
    </section>

    <!-- Testimonials -->
    <section class="py-20 bg-slate-50 dark:bg-slate-900/50">
      <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold tracking-tight">What clients say</h2>
        <div class="mt-8 grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <figure class="p-6 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
            <blockquote class="text-slate-700 dark:text-slate-300">“Lightning‑fast delivery and pixel‑perfect implementation. Our Core Web Vitals skyrocketed.”</blockquote>
            <figcaption class="mt-4 text-sm text-slate-500">— Priya, Product Manager</figcaption>
          </figure>
          <figure class="p-6 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
            <blockquote class="text-slate-700 dark:text-slate-300">“Great communicator. Turned vague ideas into a polished product with docs and tests.”</blockquote>
            <figcaption class="mt-4 text-sm text-slate-500">— Arjun, Founder</figcaption>
          </figure>
          <figure class="p-6 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
            <blockquote class="text-slate-700 dark:text-slate-300">“Clean code, thoughtful UX, and measurable results. Highly recommended.”</blockquote>
            <figcaption class="mt-4 text-sm text-slate-500">— Neha, CTO</figcaption>
          </figure>
        </div>
      </div>
    </section>

    <!-- Blog -->
    <section id="blog" class="py-20">
      <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between">
          <div>
            <h2 class="text-3xl font-bold tracking-tight">Latest posts</h2>
            <p class="mt-2 text-slate-600 dark:text-slate-300">Writing on engineering, design and shipping.</p>
          </div>
          <a href="#" class="hidden sm:inline-flex items-center gap-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 px-3 py-2 hover:bg-slate-100 dark:hover:bg-slate-800">All posts →</a>
        </div>
        <div class="mt-8 grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <article class="p-6 rounded-2xl border border-slate-200 dark:border-slate-800 hover:shadow-soft transition">
            <h3 class="font-semibold">Optimizing Next.js for CWV in 2025</h3>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Practical steps to hit 95+ on mobile without over‑engineering.</p>
            <a href="#" class="mt-3 inline-flex items-center gap-1 text-brand-600 dark:text-brand-400">Read more →</a>
          </article>
          <article class="p-6 rounded-2xl border border-slate-200 dark:border-slate-800 hover:shadow-soft transition">
            <h3 class="font-semibold">Design systems that don’t slow you down</h3>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Ship fast with consistency — minimal tokens, max impact.</p>
            <a href="#" class="mt-3 inline-flex items-center gap-1 text-brand-600 dark:text-brand-400">Read more →</a>
          </article>
          <article class="p-6 rounded-2xl border border-slate-200 dark:border-slate-800 hover:shadow-soft transition">
            <h3 class="font-semibold">Edge deploys with Cloudflare</h3>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">From zero to global in minutes with durable objects.</p>
            <a href="#" class="mt-3 inline-flex items-center gap-1 text-brand-600 dark:text-brand-400">Read more →</a>
          </article>
        </div>
      </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="py-20 bg-slate-50 dark:bg-slate-900/50">
      <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 items-start">
          <div class="lg:col-span-5">
            <h2 class="text-3xl font-bold tracking-tight">Let's work together</h2>
            <p class="mt-2 text-slate-600 dark:text-slate-300">Tell me about your project — I'll get back within 24 hours.</p>
            <div class="mt-6 text-sm text-slate-500">
              <p>📍 India (IST)</p>
              <p>✉️ hello@example.com</p>
            </div>
          </div>
          <div class="lg:col-span-7">
            <form class="grid grid-cols-1 gap-4">
              <div>
                <label for="name" class="block text-sm mb-1">Your name</label>
                <input id="name" type="text" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-3" placeholder="Jane Doe" required>
              </div>
              <div class="grid md:grid-cols-2 gap-4">
                <div>
                  <label for="email" class="block text-sm mb-1">Email</label>
                  <input id="email" type="email" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-3" placeholder="you@company.com" required>
                </div>
                <div>
                  <label for="budget" class="block text-sm mb-1">Budget</label>
                  <select id="budget" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-3">
                    <option>₹25k – ₹50k</option>
                    <option>₹50k – ₹1L</option>
                    <option>₹1L – ₹3L</option>
                    <option>₹3L+</option>
                  </select>
                </div>
              </div>
              <div>
                <label for="message" class="block text-sm mb-1">Message</label>
                <textarea id="message" rows="5" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-3" placeholder="Project details, goals, timeline…"></textarea>
              </div>
              <button type="submit" class="mt-2 inline-flex items-center justify-center gap-2 rounded-2xl bg-brand-600 px-5 py-3 text-white shadow-soft hover:-translate-y-0.5 transition">
                Send message
              </button>
              <p class="text-xs text-slate-500">This form is a demo — wire it to your backend/service.</p>
            </form>
          </div>
        </div>
      </div>
    </section>

    <footer class="py-10">
      <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
          <p>© <span id="year"></span> Paras Kaushal. All rights reserved.</p>
          <div class="flex items-center gap-4">
            <a href="#home" class="hover:text-brand-600 dark:hover:text-brand-400">Back to top ↑</a>
          </div>
        </div>
      </div>
    </footer>

    <script>
      // Set year & reveal animations on scroll
      document.getElementById('year').textContent = new Date().getFullYear()
      const observer = new IntersectionObserver((entries)=>{
        entries.forEach(e=>{ if(e.isIntersecting){ e.target.classList.add('!opacity-100'); }})
      }, { threshold: 0.12 })
      document.querySelectorAll('.reveal').forEach(el=>observer.observe(el))
    </script>
  </body>
</html>
