# WordPress Build Checklist

## Local Docker Setup

- [x] Create Docker Compose WordPress/MariaDB/phpMyAdmin stack
- [x] Add `scripts/bootstrap-local.sh` for fresh local installs
- [x] Install WordPress locally at `http://localhost:8091`
- [x] Configure site title and local admin
- [x] Disable search indexing for local development
- [x] Configure permalinks to `/post-name/`
- [x] Create MVP pages
- [x] Activate custom `walfordgroup` theme

## Theme

- [x] Create custom block theme in `wordpress/wp-content/themes/walfordgroup`
- [x] Add `style.css` theme metadata
- [x] Add `functions.php` for theme supports/assets/pattern categories
- [x] Add `theme.json` design tokens
- [x] Add frontend/editor CSS
- [x] Add header/footer template parts
- [x] Add homepage/default/archive/single/404 templates
- [x] Add reusable block patterns

## Pages

- [x] Home
- [x] Services
- [ ] VIP Hosting later if needed
- [ ] Dayclub & Pool Parties later if needed
- [ ] Corporate Events later if needed
- [ ] Private Events later if needed
- [ ] Gallery later if needed
- [x] About
- [ ] Contact route/form later if needed
- [ ] Privacy Policy final copy

## Content Still Needed

- [ ] Final logo files
- [ ] Final contact email
- [ ] Final phone number
- [x] Temporary remote stock imagery for prototype
- [ ] Approved event photos/video
- [ ] Replace/harden stock images before production if client media is not ready
- [ ] Instagram media permission, if reused
- [ ] Testimonials or client proof
- [ ] Final service descriptions
- [ ] Privacy policy/legal text

## Plugins To Add Later

Keep plugin count lean:

- [ ] Forms: Fluent Forms / WPForms / Gravity Forms
- [ ] SEO: Rank Math or Yoast
- [ ] Performance: host cache / LiteSpeed Cache / WP Rocket as appropriate
- [ ] Backups/security if not handled by host
- [ ] Analytics: GA4 / Google Site Kit / GTM

## Conversion

- [x] CTA buttons across key sections
- [x] Mailto CTAs for MVP
- [ ] Add selected form plugin or custom form after MVP
- [ ] Configure SMTP/host mail delivery if form is added
- [ ] Test email notifications if form is added
- [ ] Add click-to-call once phone number is confirmed
- [ ] Add final email/social links

## Launch QA

- [ ] Domain DNS pointed to host
- [ ] SSL active
- [ ] Forms send successfully
- [ ] Mobile/tablet/desktop QA
- [ ] Page speed check
- [ ] 404 page check
- [ ] GA4 installed
- [ ] Search Console verified
- [ ] XML sitemap submitted
- [ ] Basic SEO titles/descriptions set
- [ ] Backup schedule active
