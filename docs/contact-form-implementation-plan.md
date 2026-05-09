# Contact Form Implementation Plan

## Implementation Status

Implemented in theme:
- `/contact/` route template: `wordpress/wp-content/themes/walfordgroup/templates/page-contact.html`
- Central CTA target now defaults to `/contact/` via `walfordgroup_get_inquiry_url()`.
- Header/footer Contact and Inquire links point to `/contact/`.
- Contact page renders `[walfordgroup_inquiry_form]`.
- Shortcode renders WPForms when configured, otherwise shows direct email fallback.
- WPForms dark-theme styling added to `assets/css/theme.css`.
- Local bootstrap now creates the Contact page.

Local WordPress configured:
- WPForms Lite installed and activated.
- `Event Inquiry` form created with ID `48`.
- Theme mod `walfordgroup_wpforms_id` set to `48`.
- Notifications send to `sandra@walfordgroup.com`.
- reCAPTCHA enabled on the form and provider set to Google reCAPTCHA v2.
- Local uses Google reCAPTCHA test keys so `/contact/` renders without `Invalid site key` on localhost.
- Deploy script now creates `/contact/`, installs/activates WPForms Lite, creates/updates the `Event Inquiry` form, stores its ID in the theme mod, and configures Google reCAPTCHA v2.
- Production still needs domain-specific Google reCAPTCHA keys for `walfordgroup.com`, passed as `RECAPTCHA_SITE_KEY` and `RECAPTCHA_SECRET_KEY` during deploy.

Optional code configuration:
```php
add_filter( 'walfordgroup_wpforms_id', fn() => '48' );
add_filter( 'walfordgroup_contact_email', fn() => 'sandra@walfordgroup.com' );
```

## Recommendation

Use **WPForms Lite for the primary inquiry flow** and keep **direct email links as fallback/secondary CTAs**.

Why:
- Better conversion tracking than `mailto:` links.
- Cleaner mobile/desktop experience.
- Structured event details before follow-up.
- Built-in spam protection options.
- Easier for client/admin users to update without code.

Use direct email only if launch needs to be ultra-fast or no form routing details are available yet.

## Conversion Goals

Primary:
- Event/VIP inquiry submission.

Secondary:
- Direct email click.
- Instagram visit.
- Phone call, if client provides number.

## Form Strategy

Create one main form: **Event Inquiry / Book a Consultation**.

Recommended fields:
- Name — required.
- Email — required.
- Phone — optional, recommended.
- Inquiry type — required dropdown:
  - VIP Nightlife Hosting
  - Dayclub / Pool Party
  - Corporate Event
  - Private Event
  - Brand / Client Activation
  - Other
- Event date — optional.
- Guest count — optional.
- Budget range — optional if client approves.
- Message / event details — required.
- Consent checkbox — required:
  - “I agree to be contacted about my inquiry.”

## WordPress Implementation

### Phase 1 — Fast Launch

1. Install WPForms Lite.
2. Create `Event Inquiry` form.
3. Add form to a new `/contact/` or `/book/` page.
4. Set notification recipient to client email.
5. Add confirmation message:
   - “Thanks — your inquiry has been received. Walford Group will follow up shortly.”
6. Add direct email link below form as fallback.
7. Update all theme CTAs to point to the form page.

Current theme already centralizes CTA URLs through:
- `walfordgroup_get_inquiry_url()` in `wordpress/wp-content/themes/walfordgroup/functions.php`
- CTA pattern uses that helper in `wordpress/wp-content/themes/walfordgroup/patterns/cta.php`

Implementation options:
- Add a small theme/plugin filter to return `/contact/`.
- Or replace placeholder `#` default with `home_url( '/contact/' )` once page slug is final.

### Phase 2 — Polish

1. Style WPForms fields/buttons to match dark luxury theme.
2. Add hidden source field if multiple CTAs/pages need tracking.
3. Enable anti-spam/honeypot.
4. Add reCAPTCHA/Cloudflare Turnstile only if spam appears.
5. Add GA4 conversion event on successful form submission.
6. Test notifications, reply-to email, mobile layout, and confirmation state.

### Phase 3 — Optional Upgrade

Upgrade to WPForms Pro only if needed for:
- Multi-page forms.
- Conditional logic.
- File uploads.
- Better entry management.
- CRM/email marketing integrations.
- Payment/deposit workflows.

## Direct Email Fallback

Add fallback copy under the form:

> Prefer email? Contact us directly at [email address].

Use a normal `mailto:` link only as secondary CTA. Avoid making it the only conversion path because users may not have a configured mail app and inquiries become less structured.

## Acceptance Checklist

- `/contact/` or `/book/` page exists.
- Main nav contains Contact / Book Now.
- Homepage CTAs point to the form page.
- Footer contains direct email fallback.
- Form sends to correct inbox.
- Reply-to uses visitor email.
- Confirmation message displays after submit.
- Spam protection enabled.
- Mobile form layout tested.
- GA4 conversion tracking added, if analytics active.
- Test submission completed before launch.

## Open Decisions Needed

- Final recipient email address.
- Preferred page slug: `/contact/`, `/book/`, or `/inquire/`.
- Whether phone number should appear publicly.
- Whether budget range should be included.
- Whether inquiries should be stored in WordPress admin or only emailed.
