# Website structure audit

This is phase 1 of the website roadmap. It inventories the current public
routes, records the current content and functionality gaps, and recommends a
launch sitemap. It is an audit and recommendation, not authorization to
delete pages or change legacy routes.

## Current state

- `public/` has 49 top-level PHP pages and 49 top-level HTML files.
- The HTML files for `tour-packages`, `trip-details`, and `trip-details-2`
  initially lacked matching PHP destinations during the audit. They now resolve
  to the shared package catalogue/detail routes; the old second detail URL
  forwards to the catalogue.
- The rest of the HTML aliases have a matching PHP page. Apache's `.htaccess`
  redirects an HTML URL only when its matching PHP file exists.
- The shared header exposes many template/demo pages, including blog layouts,
  post formats, duplicate pages, a generic services section, and a non-working
  booking page. The current menu is not an appropriate launch sitemap.
- Core page titles, descriptions, canonicals, social metadata, `robots.txt`,
  and `sitemap.xml` now have a technical SEO baseline. Template/demo pages are
  marked `noindex` until they are replaced or approved; page content and images
  still need business review.
- Source material exists for 14 tour packages, blog articles, FAQs, privacy,
  and terms. The documents include conflicting prices, incomplete itineraries,
  and draft/legal content that still needs business review.

## Recommended launch sitemap

Primary navigation:

1. **Home** — company introduction, key destinations, selected packages, and
   clear links to explore trips and contact the agency.
2. **About Terebinth Safaris** — verified company story, operating regions,
   and what customers can expect.
3. **Safaris** — the complete package catalogue, with filters or grouping only
   if useful for the supplied tours.
   - **Safari detail** — a shared route/template for each tour, showing
     destination, duration, summary, itinerary, price basis, inclusions,
     exclusions, conditions, and an inquiry call to action.
4. **Travel guides** — a single article listing, with reusable article detail
   pages for approved travel content.
5. **FAQs** — answers based on confirmed agency policies and package facts.
6. **Contact** — verified email and telephone details plus a working general
   inquiry form.

Footer / utility pages:

- Privacy Policy and Terms and Conditions, based on the supplied drafts after
  business/legal review.
- Booking and Cancellation Policy and Refund Policy once operational terms
  are confirmed.
- Cookie Policy only if the site's actual analytics, advertising, or other
  cookie use requires one.
- A single 404 page.

**Booking and payment are out of scope until the earlier roadmap phases are
complete.** The current `book-now.php` is a nonfunctional demo form and must
not be presented as a working booking flow. During the content phases, package
calls to action should be inquiries, not payment or confirmed bookings.

**Conditional pages:** An Upcoming Trips page is useful only when the agency
has confirmed dated departures or availability. A Team page should be
published only with approved staff names, roles, and images. A Services page
should be retained only if it describes real Terebinth Safaris services;
the current service-detail page is about digital marketing.

## Existing page disposition recommendations

No page is removed by this audit. Preserve the existing URLs until the
business approves consolidation and any necessary redirects.

| Existing page(s) | Audit finding | Recommendation |
| --- | --- | --- |
| `index.php` | Home layout; content and metadata still require review. | Keep as Home. |
| `about-us-1.php`, `about-us-2.php` | Two About variants; the second includes template/demo content. | Keep one About page; review and merge any genuine company material before redirecting the other. |
| `contact-us-1.php`, `contact-us-2.php` | Duplicate contact variants. Both now show the verified email and phone, omit the unapproved address/map, and use the same validated inquiry form. | Preserve both legacy URLs for now; consolidate only after approval. SMTP delivery still requires deployment configuration and testing. |
| `tour-packages.php` | Catalogue route now renders the 14 document-backed tour records. | Keep as Safaris catalogue; verify factual details and prices with the business before launch. |
| `trip-details.php`, `trip-details-2.php` | Shared data-driven detail route is in place; the second legacy route forwards to the catalogue. | Keep one shared detail template and preserve old URLs. |
| `upcoming-trips.php` | Separate page exists, but actual departure dates/availability need confirmation. | Keep only if the agency will maintain confirmed departures; otherwise remove from primary navigation and redirect only after approval. |
| `book-now.php` | Demo form posts to `#`, contains unrelated sample destinations, and has no booking handler. | Defer implementation until the booking phase; do not advertise it as functional. |
| `faqs-1.php`, `faqs-2.php` | Both now render shared safari FAQs based on documented packages and confirmed contact details; unconfirmed booking, payment, and cancellation terms are identified as pending. | Preserve both legacy URLs; consolidate only after approval. |
| `blog.php` | Listing layout contains sample web-design copy and images. | Keep as the Travel Guides listing after replacing demo content with approved articles. |
| `blog-details.php`, `blog-details-*-sidebar.php` | Multiple article layout variants with demo copy; no single article content model. | Use one reusable article-detail layout. |
| `blog-card.php`, `blog-collage.php`, `blog-grid-2.php`, `blog-grid-3.php`, `blog-grid-4.php`, `blog-list-*-sidebar.php` | Alternate listing designs, not distinct business pages. | Choose one listing design; remove from navigation and redirect legacy URLs after approval. |
| `audio-post.php`, `corner-post.php`, `link-post.php`, `post-catalogue.php`, `post-gallery.php`, `post-image.php`, `post-quote.php`, `post-slider.php`, `side-post.php`, `standard-post.php`, `tutorial-post.php`, `video-post.php`, `status-slider.php`, `header-image.php` | Blog-post-format/theme demonstration pages, not separate customer needs. | Replace with content-driven article details; remove from navigation and redirect legacy URLs after approval. |
| `services.php`, `service-detail.php` | The detail page is titled “Digital Marketing”; these appear to be generic agency-template content. | Keep only if rewritten to describe verified safari services; otherwise redirect after approval. |
| `team-1.php`, `team-2.php` | Generic agency/team copy, images, and metrics; no confirmed staff content. | Do not publish as factual team pages until staff details are approved; consolidate if retained. |
| `error-404.php`, `error-404-2.php` | Duplicate not-found pages. | Keep one 404 page and redirect/remove the duplicate after approval. |
| `coming-soon.php`, `under-construction.php` | Temporary-state pages; not useful as launch destinations. | Keep unlinked only if needed during development; remove or redirect after approval. |
| `index.html` and the other matching `.html` files | Legacy URL aliases that redirect to matching PHP pages. | Preserve working redirects for retained/consolidated routes; test them when Apache routing is available. |
| `tour-packages.html`, `trip-details.html`, `trip-details-2.html` | Legacy aliases now have PHP targets; the shared detail route needs a tour slug for a specific package. | Preserve redirects; requests to the old generic detail route go to the catalogue. |

Links to the nonexistent `blog-grid.html` route were changed to the existing
Travel Guides listing.

## Shared navigation and contact findings

- The shared header now uses a compact launch menu. Template pages remain
  reachable by legacy URLs but are not promoted in the primary navigation.
- Placeholder social links have been removed from shared navigation/footer;
  no official social profiles or WhatsApp confirmation have been supplied.
- Confirmed contact details are `info@terebinth-safaris.com` and
  `+254 791 152 713`. A WhatsApp link should be added only after the business
  confirms that this number accepts WhatsApp inquiries.
- The Contact forms now use server-side validation, a session token, a
  honeypot, and an SMTP endpoint. Delivery is not enabled until the deployment
  supplies and verifies SMTP settings. The planned reCAPTCHA check is enabled
  only when both real site and secret keys are configured.
- The unconfigured newsletter signup was removed from the shared footer. Do
  not restore it until a provider/configuration is chosen and tested.

## Missing or not-yet-approved pages/content

- Business review of all 14 package records, prices, itinerary inconsistencies,
  and source-based images used in the catalogue.
- Travel destination overview pages are not required if the package catalogue
  and detail pages adequately cover destinations; add them only if they offer
  distinct, approved content.
- A reusable safari FAQ section is in place; business review is still needed
  for package conflicts and the final booking, payment, and cancellation terms.
- Public Privacy Policy and Terms and Conditions pages, plus confirmed
  cancellation/refund terms. Source documents are drafts, not approved
  publication text.
- Official social profile URLs and any WhatsApp confirmation.
- Confirmed trip dates/availability and verified staff information, if those
  sections are to be published.
- SMTP configuration and an end-to-end email-delivery test for the inquiry
  form; real reCAPTCHA keys and a verification test.

## Current roadmap progress

- Phases 1–3 have established the page inventory, compact navigation, and
  reusable 14-tour catalogue/detail pages.
- Phase 4 has replaced template FAQs and connected both contact-page variants
  to the validated inquiry endpoint. No booking or payment flow was added.
- The inquiry endpoint intentionally returns an error until SMTP is
  configured; local validation confirms it does not report a false success.
- Core technical SEO metadata, `robots.txt`, and `sitemap.xml` are implemented.
  Link, responsive, accessibility, and performance checks remain. Blog content,
  verified social profiles, legal approval, and booking/payment remain
  outstanding.

## Implementation policy

The current implementation uses the least disruptive recommendation:
existing legacy pages and URLs remain in place, while unverified Team,
Services, and Upcoming Trips are excluded from primary navigation. Any later
redirects or deletions must preserve important legacy URLs and be checked
before release. Booking and payment remain explicitly deferred.
