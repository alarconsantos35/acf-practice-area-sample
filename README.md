# ACF Practice Area Sample

A small WordPress child theme that shows how I build a custom page template with **ACF Pro**: a "Practice Area" page for a law-firm site, with a hero, a repeater of services and a call to action.

## What's inside
```
acf-practice-area-sample/
├── style.css                       # Child theme header (parent: Twenty Twenty-Four)
├── functions.php                   # ACF JSON save/load, conditional CSS, ACF check
├── page-templates/
│   └── template-practice-area.php  # The page template
├── template-parts/
│   └── service-card.php            # One repeater row, reused in the loop
├── acf-json/
│   └── group_practice_area.json    # Field group, version-controlled
└── assets/
    ├── scss/practice-area.scss     # Mobile-first source styles
    └── css/practice-area.css       # Compiled CSS
```

## ACF fields
| Field | Type | Notes |
|---|---|---|
| `pa_hero_title` | Text | Falls back to the page title |
| `pa_hero_intro` | WYSIWYG (basic) | Output with `wp_kses_post()` |
| `pa_hero_image` | Image (ID) | Rendered with `wp_get_attachment_image()` for srcset and alt text |
| `pa_services` | Repeater | Title (required), short text, link |
| `pa_cta` | Group | Button label and link |

The location rule shows the fields **only** on the Practice Area template, so editors see a clean, focused screen.

## Decisions
- **ACF JSON in Git:** field changes travel with the code from local → staging → production, with no manual re-creation.
- **Safe output:** every value is escaped (`esc_html`, `esc_url`, `esc_attr`, `wp_kses_post`).
- **No broken layouts:** empty fields and empty repeater rows are skipped.
- **Accessibility:** semantic headings and lists, visible `:focus-visible` states, 44px tap target, extra screen-reader text on repeated "Learn more" links.
- **Performance:** the CSS loads only on this template; images use responsive `sizes`.
- **Reusable parts:** the service card is a template part, easy to reuse on other templates.

## How to try it
1. Install WordPress (e.g., with LocalWP) and the parent theme **Twenty Twenty-Four**.
2. Install and activate **ACF Pro**.
3. Copy this folder to `wp-content/themes/` and activate **ACF Practice Area Sample**.
4. Go to **ACF → Field Groups → Sync** to import the "Practice Area" group.
5. Create a page, choose the **Practice Area** template and fill in the fields.

To rebuild the CSS: `npx sass assets/scss/practice-area.scss assets/css/practice-area.css`

## Deployment workflow I use
Feature branch → commit template + ACF JSON → pull request and review → merge → deploy to staging and check → deploy to production → verify the live page.

---
Santos Alarcón · santosalarcon.netlify.app
