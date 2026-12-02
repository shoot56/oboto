## Purpose

This file is a catalog of **existing reusable building blocks** in this theme. Prefer reusing these before adding new one-off implementations.

## Theme-level reusable modules (`inc/`)

- **`inc/helpers.php`**
  - **When to use**: Always; it is the block registration backbone.
  - **Provides**
    - Registers all blocks by scanning `blocks/*` and calling `register_block_type($blockDir)` + `require $blockDir.'/block.php'`.
    - Registers custom block categories `theme_block_category` and `obot_landing`.
    - Registers a pattern category `theme_pattern_category`.
    - `dd(mixed $data, string $label = '', bool $return = false)` debug helper (prints styled dump and terminates).
- **`inc/custom-post-type.php`**
  - **When to use**: Extending the Learning Center or MCP Server content model and rewrite settings.
  - **Provides**: `learning-center`, `learning-center-category`, and the generated read-only `mcp-server` CPT with an administrator diagnostics list.
- **`inc/class-mcp-catalog-fetcher.php`**
  - **When to use**: Reading or refreshing normalized upstream MCP catalog data.
  - **Provides**: stale-while-revalidate catalog access, daily/async refresh callbacks, SHA-based reuse, and sync status.
- **`inc/class-mcp-server-sync.php`**
  - **When to use**: Resolving a catalog entry to an internal URL or reading the immutable server payload for a detail page.
  - **Provides**: Full-catalog post synchronization, payload access, internal URL resolution, versioned payload repair, admin diagnostics, and one-time rewrite flushing.
- **`inc/navigations-functions.php`**
  - **When to use**: Rendering navigation menus with ACF-enhanced menu items.
  - **Provides**: `Header_Menu_Walker` (custom `Walker_Nav_Menu`) supporting ACF fields like `icon`, `item_type`, `open_in_new_tab`.
- **`inc/class-alison-contact-forms.php`**
  - **When to use**: Enforcing corporate email-only submissions on Contact Form 7 forms.
  - **Provides**: `Alison_Contact_Forms_Handler` (blocked domains list + typo detection with Levenshtein).
- **`inc/pricing.php`**
  - **When to use**: Building or extending the `oboto/pricing-*` blocks.
  - **Provides**: The shared `pricing-base` stylesheet (tokens, green/blue/purple `pricing-theme--*` classes, pill, buttons, check list), `oboto_pricing_add_block_style()` to register a block stylesheet that depends on it, and small helpers for text, links, numbers, the check icon, the centered section header and the editor placeholder.

## Theme settings (ACF options)

- **Options page**: `theme-general-settings` (created in `functions.php`)
  - **When to use**: Global header/footer CTAs or similar site-wide configurable content.
  - **Known fields (from `acf-json/group_679915aae0db5.json`)**
    - `header_button` (ACF Link field; used by `blocks/navigation/block-render.php`)
    - `github_button` (optional ACF Link field; renders the GitHub CTA in the main header navigation)
    - `cta_1` through `cta_5` (ACF WYSIWYG fields)

## Reusable blocks (`blocks/*`)

> Use blocks by inserting them in the Site Editor or templates (e.g. `templates/*.html`). Each block’s canonical implementation lives in its folder under `blocks/<slug>/`.

### Navigation / layout

- **`oboto/navigation`** — Navigation block.
  - **When to use**: Header and footer menus (see `parts/header.html`, `parts/footer.html`).

### Learning Center

- **`oboto/learning-center-archive`** — Archive block for Learning Center with category filter and AJAX load more.
  - **When to use**: `archive-learning-center.html` and `taxonomy-learning-center-category.html`.
- **`oboto/learning-center-single`** — Single post block for Learning Center with related posts sidebar.
  - **When to use**: `single-learning-center.html`.
- **`oboto/learning-centre-list`** — Learning Centre block.
  - **When to use**: On pages where a “Learning Centre” listing/section is required.
  - **TODO: Clarify with tech lead**: intended difference between `learning-centre` (British spelling) and `learning-center` blocks.

### Blog / posts

- **`oboto/blog-list`** — Blog List block.
  - **When to use**: Blog listing experiences (some variants use AJAX filtering/load-more).
- **`oboto/posts-list`** — Posts List block.
  - **When to use**: Generic listing of posts (implementation details in `blocks/posts/*`).
- **`oboto/latest-posts`** — Latest Posts block.
  - **When to use**: “Latest” feed section.
- **`oboto/latest-posts-v2`** — Latest Posts V2 block.
  - **When to use**: The homepage latest-news section with a centered eyebrow/title and a static responsive grid of three post cards.
  - **Note**: Supports manual post selection, included categories, and excluded categories; cards display categories, date, title, excerpt, and a read-more link.
- **`oboto/author-blog`** — Author Blog List block.
  - **When to use**: Author-focused listings.
- **`oboto/post-head`** — Post Head block.
  - **When to use**: Post header/hero section for a single post view.
- **`oboto/releated-posts`** — Releated Posts block.
  - **When to use**: Related content sections.

### Content sections / components

- **`oboto/enterprise-guide-hero`** — Enterprise MCP guide hero with a HubSpot form.
  - **When to use**: Guide download pages with a two-column introduction and an embedded HubSpot form. Paste the full `hbspt.forms.create` embed into one ACF field; the form card follows the rendered form height.
- **`oboto/enterprise-guide-overview`** — Guide metrics, cover, and contents.
  - **When to use**: Whitepaper pages with a metric strip and an editable list of guide topics. Each topic selects its own reference icon.
- **`oboto/enterprise-guide-maturity`** — Four-stage maturity model.
  - **When to use**: Present up to four maturity stages with short point lists and a progress rail that responds to card hover and keyboard focus.
- **`oboto/enterprise-guide-audience`** — Audience roles and download CTA.
  - **When to use**: Close a guide landing page with role-specific benefits and two optional ACF link buttons.
- **Obot Landing AOS attributes** — `oboto_get_aos_attributes(...)` in `inc/helpers.php` and `css/obot-landing-aos.css`.
  - **When to use**: Add the existing ACF `Add Animation` / `Animations` behavior to `oboto/landing-*` block elements.
  - **Note**: Reuses the legacy AOS field group and the globally enqueued AOS assets; landing blocks apply it to individual inner elements with staggered delays, 700ms duration, and a reduced 24px fade movement to match the archived frontend reference.
- **`oboto/landing-hero`** — Landing Hero block.
  - **When to use**: Obot landing pages that need the MCP gateway hero from the archived frontend reference.
  - **Note**: Registered under the `Obot Landing` block category, includes ACF fields for hero copy, rotating subheading text, and the optional GitHub meta link.
- **`oboto/hero-v2`** — Hero V2 block.
  - **When to use**: The homepage hero that needs centered copy, two CTA links, and the hardcoded animated security-rain backdrop from the homepage reference.
  - **Note**: Includes separate ACF fields for eyebrow, title, text, primary button, and secondary button; the animation is fixed in the block implementation and respects reduced-motion preferences.
- **`oboto/why-obot`** — Why Obot block.
  - **When to use**: The homepage feature overview with a centered introduction and a responsive grid of feature cards.
  - **Note**: Includes ACF fields for eyebrow, title, text, and repeatable cards with an uploaded icon, optional accent color, title, text, and link; card accents cycle automatically when no color is selected.
- **`oboto/obot-editions`** — Obot Editions block.
  - **When to use**: Product or landing pages that need a three-card editions or deployment comparison section.
  - **Note**: Includes ACF fields for the section eyebrow and title, plus exactly three cards with an accent color, eyebrow, title, text, check/cross option rows, and a CTA link. The second card is hardcoded as Recommended and receives the highlighted treatment.
- **Pricing blocks** (`/pricing` page) — `oboto/pricing-hero`, `oboto/pricing-plans`, `oboto/pricing-compare`, `oboto/pricing-calculator`, `oboto/pricing-faq`, `oboto/pricing-cta`.
  - **When to use**: The pricing page and any page that needs plan cards, an edition comparison table, the Obot Cloud cost estimator, an FAQ accordion or a closing trial CTA.
  - **Note**: Every section is a separate ACF block with no default field values; an empty field is not rendered. The hero reuses the global `is-style-has-overlay` glow. Plan cards, comparison columns and their buttons take a green/blue/purple color. Plan card rows (labels, price, buttons, features) line up across cards via CSS subgrid. The calculator recalculates the total and resource rows in `blocks/pricing-calculator/view-script.js`; each resource value is base + per added user × added users + per compute unit × compute units, and values of 0 are hidden. The plan link to the calculator uses the calculator block anchor (`#cloud-addons` on the pricing page).
- **`oboto/how-obot-works`** — How Obot Works block.
  - **When to use**: The homepage walkthrough that presents product steps as an autoplaying, manually navigable carousel.
  - **Note**: Includes ACF fields for the section introduction and repeatable steps with a short name, title, text, bottom-line text, browser address-bar text, and image, looping MP4/WebM video, or sandboxed custom HTML media. HTML supports automatic height and a fixed aspect-ratio mode. Image steps support selectable motion effects that default to static; video steps keep the browser frame static, pause off-screen, and respect reduced-motion preferences.
- **`oboto/product-hero`** — Product Hero block.
  - **When to use**: Product pages that need a two-column hero with eyebrow text, a title field that supports a gradient `<span>`, CTA buttons, and the hardcoded AI Control Plane animation.
  - **Note**: Registered under the `Obot Landing` block category, includes ACF fields for eyebrow, title with allowed gradient `<span>` markup, body text, and repeatable buttons; its bundled animation cycles through the Claude workflow, Obot scan callout, and eight product screenshots.
- **`oboto/product-feature`** — Product Feature block.
  - **When to use**: Product pages that need repeated feature sections matching the Claude product page reference: accent eyebrow, centered title/text, screenshot, bullet list, and CTA.
  - **Note**: Registered under the `Obot Landing` block category, includes ACF fields for accent color, eyebrow, title, text, image, autoplaying video, or sandboxed custom HTML media with automatic height and a manual aspect-ratio fallback, an optional browser header/address for images, list rows, and one button with an optional custom image icon and an automatic arrow fallback.
- **`oboto/product-feature-v2`** — Product Feature V2 block.
  - **When to use**: Homepage or product sections that need an alternating two-column feature layout with detailed icon rows.
  - **Note**: Keeps the image, looping video, and sandboxed HTML media options from Product Feature, adds an optional centered section eyebrow/title, a desktop media-position toggle, a separate eyebrow/title inside the content column, uploaded icons and WYSIWYG copy per list row, and one consistent CTA style derived from the selected accent color. Content always appears above media on smaller screens.
- **`oboto/product-resources`** — Product Resources block.
  - **When to use**: Product pages that need the `resources` anchor section with an eyebrow, title, and linked resource cards.
  - **Note**: Defaults to `id="resources"` unless an anchor is provided, and includes ACF fields for eyebrow, title, and card rows with title, text, and button link.
- **`oboto/comparison-hero`** — Comparison Hero block.
  - **When to use**: Comparison pages that need a top hero with an eyebrow, paired service identities, supporting copy, and CTA buttons.
  - **Note**: Uses ACF fields for an eyebrow, two services (uploaded logo with a text-name fallback), a multiline title, text, up to two primary/secondary buttons, and an optional gradient background toggle.
- **`oboto/comparison-two-columns`** — Comparison Two Columns block.
  - **When to use**: Comparison pages that introduce both services in two adjacent cards.
  - **Note**: Each fixed column has an uploaded logo, title, and multiline text field; the cards stack on smaller screens.
- **`oboto/comparison`** — Comparison block.
  - **When to use**: Product or landing pages that need a responsive feature comparison table with configurable column headings and comparison rows.
  - **Note**: Uses ACF fields for title, feature/column headings, comparison rows, and optional check/cross/semicircle status icons in both comparison columns; the first comparison column is visually highlighted on desktop and mobile.
- **`oboto/comparison-matrix`** — Comparison Matrix block.
  - **When to use**: Blog posts, Learning Center pages, or landing pages that need a wide comparison table with two to ten columns.
  - **Note**: Uses ACF fields for an eyebrow, title, introductory text, bottom note, selectable column count, column headings, highlighted rows, and neutral/yes/no cell statuses. The first column stays fixed while the remaining columns scroll horizontally on narrower screens.
- **`oboto/landing-logos`** — Landing Logos block.
  - **When to use**: Obot landing pages that need the logo strip from the archived frontend reference.
  - **Note**: Registered under the `Obot Landing` block category, includes ACF fields for the section title and a repeater of uploaded logo images.
- **`oboto/landing-alerts`** — Landing Alerts block.
  - **When to use**: Obot landing pages that need the threat monitor alert section from the archived frontend reference.
  - **Note**: Registered under the `Obot Landing` block category, includes ACF fields for section header text, bottom text, and a repeater of alerts. The monitor title and live status label are hardcoded; the active count comes from the alert rows.
- **`oboto/landing-solution`** — Landing Solution block.
  - **When to use**: Obot landing pages that need the solution copy/image section from the archived frontend reference.
  - **Note**: Registered under the `Obot Landing` block category, includes ACF fields for eyebrow, title, text, image, and a repeater of badges.
- **`oboto/landing-flow`** — Landing Flow block.
  - **When to use**: Obot landing pages that need the MCP traffic flow section from the archived frontend reference.
  - **Note**: Registered under the `Obot Landing` block category, includes ACF fields for eyebrow, title, an uploaded animated SVG, and bottom badge/caption text rows.
- **`oboto/landing-capabilities`** — Landing Capabilities block.
  - **When to use**: Obot landing pages that need the tabbed capabilities section from the archived frontend reference.
  - **Note**: Registered under the `Obot Landing` block category, includes ACF fields for eyebrow, title, and capability rows with tab text, icon, title, copy, link, and uploaded animated image/SVG.
- **`oboto/landing-how-it-works`** — Landing How It Works block.
  - **When to use**: Obot landing pages that need the rollout steps section from the archived frontend reference.
  - **Note**: Registered under the `Obot Landing` block category, includes ACF fields for eyebrow, title, a list repeater, image, and two CTA buttons.
- **`oboto/landing-video`** — Landing Video block.
  - **When to use**: Obot landing pages that need the YouTube video section from the archived frontend reference.
  - **Note**: Registered under the `Obot Landing` block category, includes ACF fields for eyebrow, title, text, YouTube URL, and three CTA buttons. Each CTA independently supports either a regular link or a Fillout popup embed and defaults to link behavior for existing content.
- **`oboto/landing-traction`** — Landing Traction block.
  - **When to use**: Obot landing pages that need the traction cards and quote section from the archived frontend reference.
  - **Note**: Registered under the `Obot Landing` block category, includes ACF fields for eyebrow, three metric cards, quote text, and quote author.
- **`oboto/landing-faq`** — Landing FAQ block.
  - **When to use**: Obot landing pages that need the FAQ accordion section from the archived frontend reference.
  - **Note**: Registered under the `Obot Landing` block category, includes ACF fields for eyebrow, title, and FAQ rows with question and answer text.
- **`oboto/landing-final-cta`** — Landing Final CTA block.
  - **When to use**: Obot landing pages that need the final conversion section from the archived frontend reference.
  - **Note**: Registered under the `Obot Landing` block category, includes ACF fields for eyebrow, title, text, checklist rows, HubSpot or Fillout form embed code, and bottom button rows.
- **`oboto/landing-compact-trial`** — Landing Compact Trial block.
  - **When to use**: Repeatable conversion prompts directly below a landing hero and again mid-page.
  - **Note**: Includes editable eyebrow, title, text, up to three benefits, a CTA that can use either a link or a Fillout popup embed, and an optional secondary text-and-link line below the CTA. The first enabled instance with a configured CTA supplies a single mobile sticky CTA after the visitor scrolls past the block; the sticky CTA hides again while the footer is visible.
- **`obot/hero`** — Hero block.
  - **When to use**: Primary hero sections on landing pages.
- **`oboto/hero-questions`** — Hero Chat block.
  - **When to use**: A hero section with question/chat UI.
- **`obot/banner`** — Banner block.
  - **When to use**: Page banners and announcements.
- **`oboto/tools-grid`** — Tools Grid block.
  - **When to use**: Grid presentation of tools/items.
- **`oboto/tools-tabs`** — Tools Tabs block.
  - **When to use**: Tabbed tool/item presentation.
- **`obot/cards`** — Cards block.
  - **When to use**: Card grids/lists.
- **`oboto/mcp-list`** — MCP List block.
  - **When to use**: Catalog of MCP servers (from [obot-platform/mcp-catalog](https://github.com/obot-platform/mcp-catalog)) with search and category filters. Supports manual or automatic data; every automatic catalog card links to its internal detail page.
- **`oboto/mcp-server-single`** — MCP Server detail block.
  - **When to use**: Only in `templates/single-mcp-server.html`; it renders the synchronized description, conditional runtime configuration, related servers, official provider link, remote MCP endpoint, and GitHub catalog-source link.
- **`obot/steps`** — Steps block.
  - **When to use**: Step-by-step sections.
- **`obot/work-steps`** — work-steps block.
  - **When to use**: Work process steps (variant of steps).
- **`oboto/media-text`** — Media Text block.
  - **When to use**: Media + text split layouts.
- **`obot/image-tabs`** — Image tabs block.
  - **When to use**: Image-based tabbed UI.
- **`oboto/cta`** — Form CTA block.
  - **When to use**: Call-to-action section that includes a form (as implemented).
- **`oboto/cta-content`** — CTA Content block.
  - **When to use**: CTA content sections without the form variant.
- **`obot/button`** — button block.
  - **When to use**: Consistent button markup/styling where a block is required.
- **`obot/quote`** — quote block.
  - **When to use**: Quote/testimonial sections.
- **`oboto/custom-video`** — Custom Video block.
  - **When to use**: Video embeds with theme styling.
- **`oboto/faqs`** — Faqs block.
  - **When to use**: FAQ sections.
- **`oboto/oboto-faqs`** — Oboto Faqs block.
  - **When to use**: A second FAQ variant; see `blocks/oboto-faqs/*`.
  - **TODO: Clarify with tech lead**: intended difference vs `oboto/faqs`.
- **`obot/glossary-item`** — Glossary item block (accordion row with InnerBlocks content).
  - **When to use**: Glossary/definition lists where each item expands to reveal rich content.
- **`oboto/glossary`** — Glossary block (A–Z listing built from taxonomy terms).
  - **When to use**: The `/glossary` page. Reads terms from the taxonomies selected in the block settings (Learning Center categories and blog tags by default): the term name is the entry title, the term description is the definition, and each row links to the term archive. Provides hero + instant search with suggestions, sticky A–Z navigation, category filter chips, an optional featured-cards row, an optional sidebar (popular terms + CTA) and optional `DefinedTermSet` JSON-LD. Filtering is client-side, so no AJAX endpoint is involved.
  - **Content workflow**: definitions live in the term descriptions (Learning Center → Categories, Posts → Tags). Turn on “Only terms with a description” once the definitions are written.
  - **Terms in several taxonomies**: terms are merged by name (case insensitive). When a name exists in more than one taxonomy — for example both a Learning Center category and a blog tag — the row shows one button per source (defaults “Visit Learning Center” / “View Blogs”, editable under “Button labels for terms in several sources”) instead of a whole-row link. Sources with no posts are skipped when another source has content; if the same name appears twice inside one taxonomy, the term with more posts is used. Sources are always ordered Learning Center categories first, then blog tags, then any other taxonomy (`oboto_glossary_source_priority()`); this order decides the button order, the primary link and which description is used as the definition (the first non-empty one).
  - **Headings and anchors**: the A, B, C letters are plain text, not headings; each term name is an `<h3>`, and each term row has an id made from the name (`Agent Academy` → `#agent-academy`, numeric suffix on a clash), so `/glossary/#agent-academy` jumps to the term and search engines can show jump links. The JSON-LD `DefinedTerm` `@id` uses the same anchor. Renaming a term changes its anchor.
- **`oboto/glossary-page`** — Glossary term page block (one template for the standalone term pages).
  - **When to use**: Child pages of the glossary page, for example `/glossary/mcp-gateway/`. Put this one block on the page (default page template); it renders the whole layout: breadcrumbs (Learning Center / glossary page / term), the page title as H1, subtitle, definition, explainer sections with a diagram (optional separate mobile image), Learning Center articles, blog posts, “How Obot helps” CTA and a sidebar with “On this page”, related terms, a CTA box and a link back to the glossary. Up to 1024px wide the layout is one column: “On this page” moves under the definition and the CTA box above the Learning Center section; related terms and the back link stay at the bottom.
  - **Dynamic content**: Learning Center shows the 3 latest articles of the selected category and the blog the 3 latest posts with the selected tag; both are topped up with the latest articles/posts when there are fewer (or nothing is selected). Related terms are the glossary terms used most often on the same posts as the selected category and tag; they link to the term's own page when one exists under the glossary, otherwise to the term's anchor on the glossary page.
  - **Empty fields**: nothing has a default text; a field left empty is simply not shown (the CTA section needs its title, the sidebar box its text or button).
- **`oboto/footer-get-started`** — Footer Get Started block.
  - **When to use**: Footer “get started” CTA section.
- **`oboto/not-found`** — 404 Block.
  - **When to use**: Not-found/empty-state UI.
- **`oboto/resources-hub`** — Resources Hub block.
  - **When to use**: Resources landing page: Docs & Resources buttons (from main nav + optional extra links), latest 3 blog posts, latest 3 Learning Center posts, community links (Discord/GitHub), and manual events list. Use template `page-resources.html` or add the block to any page.
- **`oboto/event-info`** — Event Info block.
  - **When to use**: Reusable event/workshop/session details lists with optional rows, rich text content, and configurable font and border colors.

## Reusable patterns (`patterns/`)

- **`theme_pattern_category/hero-code`** (`patterns/hero-code.php`)
  - **When to use**: Hero pattern with a code snippet callout.
  - **Note**: Contains a `docker run ...` snippet in markup (content, not executable code).
- **`theme_pattern_category/plams`** (`patterns/plans.php`)
  - **When to use**: Pricing/plan comparison layout.
  - **Note**: The slug is `plams` (typo) in the file header.
- **`theme_pattern_category/404`** (`patterns/hidden-404.php`)
  - **When to use**: A 404 pattern that includes a search block.

## Global frontend utilities

- **`js/script.js`**
  - **When to use**: Site-wide UX behaviors already present (AOS init, smooth scroll, code copy/highlighting, navigation submenu toggles).
  - **Caution**: Avoid duplicating similar behaviors in block scripts if already handled globally.
