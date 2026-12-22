# REEX Group WordPress theme

Converted from the approved design. Bringing together Refurbishment & Excellence.

## Install
1. WordPress > Appearance > Themes > Add New > Upload Theme. Upload the zip of this `reex` folder and activate it.
2. On activation the theme creates all 42 pages, sets the Home page as the front page, and sets permalinks to `/%postname%/`. Pages live at addresses such as `/lift-interiors`-style slugs: `/lifts/`, `/flooring/`, `/contact/`.
3. Project case studies live at `/projects/{project-id}/` and are generated from `data/projects.json`.
4. Enquiry forms (Contact page and the Get a Quote pop-up) email `hello@reexgroup.com` with photo attachments through `wp_mail`. Change the address in `functions.php` (`REEX_TO`) or with the `reex_enquiry_to` filter. Install an SMTP plugin (WP Mail SMTP, Postmark) so mail is delivered reliably.

## Editing
- Page content: `template-parts/pages/{slug}.php`
- Projects and case studies: `data/projects.json`
- Page titles and descriptions: `data/meta.json`
- Header, mobile menu, footer: `template-parts/`
- Design values and animation CSS: `style.css`

## Known gaps in this first conversion
- Hero headline is static text, not the typewriter. The hero image fade runs from `js/main.js`.
- Projects carousel scrolls with arrows; client logo carousel arrows, newsletter sign-up and the Technical page filter chips are not wired.
- Social links point to guessed profiles. Replace them in `template-parts/footer-body.php`.
- Page text lives in template files, so editors cannot change it in the WordPress editor yet. Moving it into editable blocks or ACF fields is the next step.
- Not tested on a live WordPress install.
