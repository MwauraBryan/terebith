# Public page inventory

This is a proposed keep/combine/redirect classification of the 49 top-level PHP
pages in `public/`. It is based on filenames, visible navigation, page content,
and in-repository links. It is not a substitute for checking analytics, search
traffic, external backlinks, or confirming which services and content the
business intends to launch with.

No page has been removed or redirected. All 49 PHP pages remain available for
launch review. The `.html` fallback stubs point to their matching PHP pages,
and Apache continues to serve matching `.html` URLs through the PHP equivalent.

## Keep

| Page | Proposed purpose / qualification |
| --- | --- |
| `index.php` | Main landing page. |
| `about-us-1.php` | Canonical About page; merge any wanted material from `about-us-2.php`. |
| `contact-us-1.php` | Canonical Contact page; keep after confirming its form configuration. |
| `book-now.php` | Booking entry page. Its form currently has no backend action, so it is not a working booking flow yet. |
| `tour-packages.php` | Canonical tour/package listing. |
| `upcoming-trips.php` | Keep if upcoming departures differ from the general package catalogue. |
| `trip-details.php` | Candidate shared tour-detail layout. Replace its demo content with approved tour data. |
| `services.php` | Keep if this represents services the company intends to offer. |
| `service-detail.php` | Keep only if a distinct service-detail page is needed; current “Digital Marketing” demo content needs business review. |
| `faqs-1.php` | Canonical FAQ page. |
| `blog.php` | Keep if the blog is in launch scope; source documents include blog material. |
| `blog-details.php` | Candidate shared article layout if the blog is in launch scope. |
| `team-1.php` | Keep if the page will contain approved staff information. |
| `error-404.php` | Keep as the single not-found page. |

## Combine

| Page(s) to consolidate | Proposed destination |
| --- | --- |
| `about-us-2.php` | `about-us-1.php` |
| `contact-us-2.php` | `contact-us-1.php` |
| `trip-details-2.php` | `trip-details.php`; retain any genuinely distinct itinerary fields in the shared layout/data. |
| `faqs-2.php` | `faqs-1.php` |
| `error-404-2.php` | `error-404.php` |
| `header-image.php` | `index.php`, if its distinct hero content is wanted. |
| `team-2.php` | `team-1.php`, if a team page is confirmed. |
| `blog-card.php`, `blog-collage.php`, `blog-grid-2.php`, `blog-grid-3.php`, `blog-grid-4.php`, `blog-list-both-sidebar.php`, `blog-list-left-sidebar.php`, `blog-list-no-sidebar.php`, `blog-list-right-sidebar.php` | `blog.php`; choose one listing design. |
| `blog-details-both-sidebar.php`, `blog-details-left-sidebar.php`, `blog-details-no-sidebar.php`, `blog-details-right-sidebar.php` | `blog-details.php`; choose one article layout. |
| `audio-post.php`, `corner-post.php`, `link-post.php`, `post-catalogue.php`, `post-gallery.php`, `post-image.php`, `post-quote.php`, `post-slider.php`, `side-post.php`, `standard-post.php`, `tutorial-post.php`, `video-post.php` | `blog-details.php`; represent real articles as content records rather than separate layout pages. |

The duplicate and temporary PHP pages remain available so that all existing
launch options can be reviewed. Their `.html` aliases point to the matching
PHP page for use with PHP's built-in development server.

## Remaining route and content checks

- The PHP pages still contain template/demo branding and copy; verify final page
  content before launch.
- The shared navigation still includes conditional team and blog examples.
  Update it after confirming whether those sections are in launch scope.
- `blog-grid.html` is linked from the PHP pages but has no matching
  `blog-grid.php` target. The current `.htaccess` redirect only forwards an
  `.html` URL when the matching `.php` file exists, so those links need to be
  changed to the chosen blog listing route.
- No standalone `remove` recommendation is made at this stage. First confirm
  business intent and check external traffic/backlinks; redirect legacy URLs
  when consolidating.
