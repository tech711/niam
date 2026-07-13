# NIAM — Website (Multi-page, SEO/AIO/GEO/AEO optimised)

Business & real estate management and consulting group. Static site, no build step.
Design system: navy / cream / gold. HTML5 + modern CSS + vanilla JS.

## Pages (11)
Core:
- index — Home (hero, verticals, programs, process, insights teaser, coverage)
- about — About (approach, principles, engagement modes, coverage)
- services — Services (6 verticals detailed, anchors, banner)
- mandates — Sales Mandates (developers)
- investor-deals — Bulk & Pre-Launch Investor Deals (+ FAQ schema)
- contact — Contact + lead form

Blog / Insights:
- blog/index — Article listing (featured + grid + newsletter)
- blog/coliving-student-housing-india
- blog/senior-living-investment-india
- blog/land-highest-best-use
- blog/bulk-pre-launch-deals-explained

## SEO / AIO / GEO / AEO
- **On-page SEO:** unique title + meta description per page, canonical URLs,
  Open Graph + Twitter Card tags, semantic HTML, descriptive alt text, lazy-loaded images.
- **Structured data (schema.org JSON-LD):** Organization, ProfessionalService,
  Service ItemList, Blog, BlogPosting/Article, FAQPage, BreadcrumbList.
- **AEO (Answer Engine Optimization):** FAQ blocks with FAQPage schema, TL;DR
  key-point boxes and "People also ask" sections written as direct Q&A.
- **AIO / GEO (AI & Generative Engine Optimization):** llms.txt summary file,
  robots.txt explicitly allowing GPTBot, ClaudeBot, PerplexityBot, Google-Extended, etc.,
  clear entity definitions and citable, self-contained facts.
- **Technical:** sitemap.xml, robots.txt, site.webmanifest (PWA), humans.txt, SVG favicon.

## Structure
```
niam/
├── index, about, services, mandates, investor-deals, contact
├── blog/ (index + 4 articles)
├── robots.txt, sitemap.xml, llms.txt, site.webmanifest, humans.txt
└── assets/ (css/style.css, js/main.js, favicon.svg)
```

## Deploy
Upload the whole `niam/` folder to any static host (Netlify, Vercel, cPanel,
GitHub Pages, S3/CloudFront). index is the entry point. No server required.

## BEFORE GOING LIVE — replace placeholders
1. **Domain** — replace `https://www.niamgroup.in` in canonical/OG/sitemap/robots/llms
   if the live domain differs (find-and-replace across all files).
2. **Phone** ``, **Email** `niamgroup.in@gmail.com`, **Office address**.
3. **Contact form** — wire #formSubmit in assets/js/main.js to your backend / WhatsApp API.
4. **Images** — currently Unsplash hotlinks (great for staging). For production,
   download to assets/img/ and self-host, or swap in NIAM's own photography.
5. **Article dates/author** — adjust datePublished + "NIAM Research" byline as needed.
6. **Newsletter** — wire the subscribe input to your email platform.

## Notes
- Fully responsive, mobile menu, scroll-reveal, reduced-motion safe.
- No legacy / track-record numbers shown, by design — capability-focused.
- CTAs pass ?interest=... to pre-select the contact form dropdown.
