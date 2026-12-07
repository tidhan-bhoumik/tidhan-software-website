# Base website (Core PHP + MySQL)

## Setup
1. Upload all files to the hosting root (or a subfolder). Apache with mod_rewrite is required.
2. Edit `config.php`: name, contact details, about text, credentials, products, colours.
3. Put the client's logo at `assets/logo.svg` (or change the `logo` path in config). Replace `assets/favicon.svg` with the client's own favicon.
4. Optional enquiry storage: create a MySQL database, import `schema.sql`, and fill `db_*` in config. Set `enquiry_email` to also receive each enquiry by email.
5. Anything left empty in `config.php` is hidden. Nothing is invented by the site.

## Pre-launch checklist
- [ ] Custom domain connected, HTTPS working, `site_url` set in config
- [ ] Favicon replaced with the client's mark
- [ ] No "Made with AI" or builder tag anywhere (view page source and footer)
- [ ] Privacy Policy page reviewed by the client or their lawyer (`/privacy-policy`)
- [ ] Terms and Conditions page reviewed by the client or their lawyer (`/terms-and-conditions`)
- [ ] Real logo, real photos, real details only. No stock or generated images, no invented reviews or numbers
- [ ] Enquiry form tested end to end (database row and email)
- [ ] `indexing` set to true in config (the site is noindex until you do this)
- [ ] Test on a phone and check keyboard navigation
