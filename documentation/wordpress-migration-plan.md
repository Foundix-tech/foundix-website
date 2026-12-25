# Foundix WordPress Migration Plan

## Decision
Migrate the existing Foundix React + TypeScript + Vite website to a custom WordPress Block Theme while preserving the current production deployment until the replacement passes acceptance testing.

- Repository: https://github.com/Foundix-tech/foundix-website
- Migration branch: wordpress-migration
- Existing production source: main (preserve as rollback)
- New design source: https://www.figma.com/design/4egRYJxY3JEGyRy31KCS76
- Brand line: INNOVATE · BUILD · GROW
- Positioning: Your Tech Partner
- Visual direction: dark-first, charcoal/black surfaces, mint/teal accents, Manrope + DM Mono
- Languages: English and Swahili
- Official contact: foundixtech@gmail.com

## Migration principles
1. Do not replace or disable the live React deployment during development.
2. Preserve the existing content, founder profiles, navigation, bilingual experience and honest concept-project labels.
3. Do not publish concept projects as client case studies or invent testimonials, metrics, client logos or credentials.
4. Keep WordPress core out of Git. Version-control custom themes, plugins, configuration and documentation only.
5. Build the public agency site first. Enable WooCommerce only when the digital-product storefront is ready to transact.
6. Keep content and business logic portable: theme handles presentation; the Foundix Core plugin handles custom post types and durable business functionality.
7. Prefer native WordPress blocks and patterns. Avoid mandatory premium page-builder dependencies.

## Target repository structure

```text
foundix-website/
├── legacy-react/                  # archived React/Vite source after acceptance
├── wordpress/
│   └── wp-content/
│       ├── themes/
│       │   └── foundix/
│       │       ├── assets/
│       │       │   ├── css/
│       │       │   ├── js/
│       │       │   └── images/
│       │       ├── patterns/
│       │       ├── parts/
│       │       ├── templates/
│       │       ├── functions.php
│       │       ├── style.css
│       │       ├── theme.json
│       │       └── screenshot.png
│       └── plugins/
│           └── foundix-core/
│               ├── includes/
│               ├── languages/
│               ├── foundix-core.php
│               └── readme.txt
├── starter-kit/
│   └── foundix-starter/            # reusable client-project foundation
├── design/
│   ├── design-tokens/
│   └── figma-handoff.md
├── documentation/
│   ├── architecture.md
│   ├── installation.md
│   ├── deployment.md
│   ├── maintenance.md
│   └── migration-checklist.md
└── README.md
```

The existing React source remains at the repository root on this branch until the WordPress version is accepted. Move it into legacy-react only as part of the final cutover commit; never delete it.

## WordPress theme architecture

### foundix theme
- WordPress Block Theme with Full Site Editing.
- theme.json owns global color, typography, spacing, layout and block presets.
- parts: header, footer, announcement bar where needed.
- templates: front page, page, single, archive, search, 404.
- patterns: hero, service grid, process, portfolio grid, team, CTA, contact, pricing.
- Native editable content; avoid hardcoding copy into PHP templates.

### foundix-core plugin
- Registers the Projects content type and any additional content type only when needed.
- Registers reusable taxonomies and metadata.
- Provides portable business functionality independent of the active theme.
- No duplicate page-builder framework and no bundled third-party premium code.

### WooCommerce
- Not required for the first agency-site launch.
- Add when Foundix is ready to sell templates or digital products.
- Validate payment gateway eligibility, settlement and customer support before enabling live checkout.

## Existing-content mapping

| Current React experience | WordPress destination |
|---|---|
| Home | Front Page template and editable block patterns |
| About | About page |
| Services | Services page and service content |
| Work | Projects archive and individual project pages |
| Team | Team section/page |
| Contact | Contact page, secure form and verified email |
| EN/SW toggle | Bilingual page/content structure |
| Concept project labels | Explicit project status and visible concept labels |

Preserve the current founder names and roles as supplied. Verify all public contact details before launch.

## Foundix Core design tokens

Figma file: https://www.figma.com/design/4egRYJxY3JEGyRy31KCS76

Collection: Foundix Core (Dark mode, one mode on the current Starter plan).

Color tokens:
- color/bg/canvas — #080E0D
- color/bg/surface — #0E1714
- color/bg/elevated — #14221C
- color/text/primary — #EDF5F0
- color/text/secondary — #9BAAA3
- color/brand/mint — #70E2B5
- color/brand/teal — #48BFA0
- color/border/subtle — #26332E

Spacing tokens: 4, 8, 12, 16, 24, 32 px.
Radius tokens: 4, 8, 16, 9999 px.
Typography: Manrope (display/headings/body), DM Mono (eyebrow/technical labels).
Text styles: Display/Hero, Heading/H1-H3, Body/Large-Medium-Small, Label/Mono.
Components: Button (Primary/Secondary), Service Card.

CSS variables use the --fx- prefix. Keep the WordPress theme.json values and Figma variables synchronized.

## First development milestone: WordPress foundation

1. Set up a local WordPress site using LocalWP; do not purchase hosting yet.
2. Create the custom Foundix block-theme skeleton.
3. Implement theme.json from the Figma tokens.
4. Build header, footer, buttons and the first hero/service patterns.
5. Recreate the existing Home, About, Services, Work, Team and Contact content.
6. Implement English/Swahili navigation and content handling.
7. Run mobile, accessibility, performance, form, SEO and content checks.
8. Deploy to a staging WordPress host only after local QA.
9. Cut over the production domain only after acceptance and a verified backup/rollback plan.

## Acceptance criteria
- Current production website remains available until cutover.
- All six existing content areas are represented.
- EN/SW language experience works on desktop and mobile.
- No invented client work, testimonials, performance claims or company credentials.
- Contact form submits successfully to a verified destination and has spam protection.
- No broken links, missing images, layout overflow or console/PHP errors.
- Responsive checks pass at phone, tablet and desktop widths.
- WordPress admin can edit pages and portfolio content without code.
- Theme and plugin pass security and update checks.
- Production domain cutover has a tested rollback path.

## Hosting constraint
The current Cloudflare Workers/Pages-style static deployment does not itself provide PHP + MySQL hosting for WordPress. Keep Cloudflare for DNS/CDN/security where appropriate, but run WordPress on a PHP-compatible host with a supported database. The exact provider and production domain cutover remain undecided.
