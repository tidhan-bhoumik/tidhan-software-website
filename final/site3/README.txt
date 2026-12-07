Shree Sadguru Steel Agency website (Core PHP + MySQL)

Setup (3 steps in the browser)
1. Create an empty MySQL database and user in your hosting panel.
2. Upload every file in this folder to public_html (keep the .htaccess files).
3. Open https://yourdomain/install.php
   Step 1: database host, name, user, password (the connection is tested).
   Step 2: business name and admin login.
   Step 3: choose a theme. The installer writes config.php and creates the tables.
Then delete install.php and sign in at /admin.php.

Admin panel
Dashboard (before-launch checklist), Enquiries, Products, Categories, Home page slides, Menus, Pages,
Design and themes (switch theme, colors, fonts, animation, home section order and headings),
Domain (main domain, redirects, DNS check), Site settings, Change password.
While logged in, an "Edit this page" button shows on every website page.

Themes
Each theme is a folder in /themes with style.css and theme.json. Shared structure is in themes/base.css.
theme.json options: name, description, primary, accent, fonts (barlow, archivo, serif, plex),
header (left or center), hero (full or split), cats (tiles or rows), head_bg.
Copy a theme folder, rename it and edit those files to make a new one. It then shows up in the installer and the Design page.

Domain
The site reads the domain from each request, so pointing a new domain at the folder just works.
Adding the domain to the hosting account and creating DNS records is done at the host and registrar.
The Domain page checks DNS and can redirect other addresses and http to the main domain.

Requirements: PHP 8.0 or newer with PDO MySQL and fileinfo, Apache or LiteSpeed with mod_rewrite.
The uploads folder must be writable. Large videos need upload_max_filesize and post_max_size raised in the hosting panel.
