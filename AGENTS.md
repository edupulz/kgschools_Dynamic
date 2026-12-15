# KG Schools – Dynamic Website (project rules)

## Goal
Convert the static site in `design-reference/site/` into a plain PHP + MySQL website whose content is edited from an admin panel. Version 1 serves KG Matric Hr. Sec. School; the data model must allow more schools later.

## Stack
- Plain PHP 8.3+, MySQL 8 / MariaDB 10.6+ with PDO. No PHP framework (no Laravel).
- PHP templates, the existing CSS, vanilla JavaScript. No Node or build step.
- Composer only for PHPMailer, HTML Purifier and PHPUnit.
- Chart.js for admin charts, Lucide for admin icons (pinned versions).
- Production is Hostinger. On shared hosting keep `app/`, `views/`, `storage/`, `vendor/` and config beside `public_html/`, and put only the contents of `public/` inside it.
- Local: XAMPP MariaDB and `php -S 127.0.0.1:8000 -t public public/index.php`. The front controller returns false for existing static files.

## Folder structure
    public/              web root: index.php, .htaccess, css/, js/, images/, admin-assets/, uploads/
    app/Core/            router, database, auth, csrf, validator, view, upload
    app/Controllers/     Site/ and Admin/
    app/Repositories/    all SQL queries
    views/site/          layouts, partials, sections, pages
    views/admin/         layouts, components, screens
    database/            migrations/*.sql, migrate.php, seed.php
    storage/             logs, private resumes
    config/              config.example.php, config.local.php (git-ignored)
    design-reference/    READ ONLY: never edit

## Public website: design is fixed
- It must look identical to `design-reference/site/` at 1440, 1024, 768 and 390 px.
- Copy `css/style.css`, `js/main.js` and images unchanged. Keep the same HTML structure, class names, IDs, ARIA attributes and inline SVGs.
- Do not add Bootstrap, Tailwind or new styles to public pages.
- Tokens: primary #0C2953, gold #EAD175, accent #9D291F, heading #102744, body #5D6878, light bg #FAF8F0, border #E9DFC0. Fonts: Playfair Display (headings), Inter (body).
- Old URLs (`about.html`, `academics/primary.html`, ...) 301-redirect to the new clean URLs.

## Admin panel: match `design-reference/admin-dashboard.png`
Reference frame is 1280 x 1080 CSS px.
- Font: "Segoe UI", system-ui, sans-serif.
- Colors: page and sidebar #FAFAFA; topbar and cards #FFFFFF; border #E5E5E5; dark #030213; muted text #717182; input bg #F3F3F5; active menu bg #F5F5F5.
- Sidebar: fixed, 256px, right border. Brand block 72px high with a 40px dark rounded square logo. Grouped menu, small grey group labels, 36px items, 16px line icons, rounded active item.
- Topbar: 68px, search field (max 576px, 36px high), globe, bell with dark count badge, avatar + name + role + chevron.
- Content: 24px padding, 16px gaps.
- Cards: 1px border, 14px radius, no shadow, 24px padding. Title top-left in muted text, colored icon top-right, large regular-weight number, dark rounded pill for the change.
- Icon colors in order: #155DFC, #00A63E, #9810FA, #F54900, #4F39F6, #E60076, #0092B8, #009966.
- Every other admin screen (lists, forms, modals) reuses these tokens and components.
- Below 1024px the sidebar becomes a drawer; stat cards go 2 columns, then 1.

## Coding rules
- One front controller and router. No SQL or business logic in templates.
- PDO prepared statements only, with emulation off. Escape all output with `e()`. Sanitize rich text with HTML Purifier.
- CSRF token on every POST. `password_hash` / `password_verify`, secure HttpOnly SameSite session cookies, new session ID at login.
- Check permissions on the server for every admin route. Rate-limit logins and public forms.
- Uploads: check MIME type and size, rename files, block script execution in `uploads/`. Resumes are stored in `storage/`.
- Every content table has `school_id`, and every repository query filters by it.
- Migrations are numbered SQL files, run once and recorded. Never edit one that has run.
- Never show PHP errors in production; log them.

## Working method
- Build one module at a time. Show an implementation plan and wait for approval.
- Finish by testing in the browser and comparing screenshots with the reference. List any differences and fix them.
- Never mark a module done while a check fails.
