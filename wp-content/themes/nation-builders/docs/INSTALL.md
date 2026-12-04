# Nation Builders — installation

A WordPress theme converted from the single-file `Nation_Builders_SEO_Mobile.html`
design. The front page reproduces that design; the content behind it is editable
in wp-admin.

## Requirements

- WordPress 6.0 or newer (built and verified against 7.1)
- PHP 7.4 or newer (verified on 8.3)
- Contact Form 7, for a contact form that actually delivers (see below)

## Install

1. Copy `wp-content/themes/nation-builders/` into the site's `wp-content/themes/`
   directory, or zip that folder and upload it under **Appearance → Themes → Add New**.
2. Activate it.
3. Load any wp-admin page once. On that first load the theme sets the site up:
   - imports the design's eleven photographs into the media library, with their
     alternative text;
   - creates 16 **Services**, 11 **Photo Cards**, 2 **Pathways** and 7 **FAQs**;
   - creates a `Home` page and sets it as the static front page;
   - creates a **Header navigation** menu with the design's five links and
     assigns it.

   This runs once. Re-activating the theme will not duplicate anything, and it
   never overwrites content that already exists.
4. Open **Appearance → Nation Builders** to see what is set up and what is not.

## The contact form

The theme handles the form itself — no plugin needed. On each submission it:

1. **emails the inquiry** to the address under **Customizer → Nation Builders
   content → Contact → Send inquiries to**. Left empty, it uses the site
   administrator address from Settings → General. The reply-to is set to the
   sender, so hitting Reply in your mail client answers the customer;
2. **saves a copy** under **Inquiries** in the admin menu. Email is the part
   that fails quietly, so nothing depends on it alone. The list shows whether
   each one was emailed; "No — saved only" means the site could not send mail;
3. **emails the sender a confirmation**, so they know it arrived. Replies to
   it come back to you, not to a dead address. Switch it off, or reword it,
   under Contact in the Customizer. Each inquiry's own screen records whether
   that confirmation sent.

### Tracing a submission

**Inquiries** in the admin menu lists every one, newest first, with the
sender's email, phone, what they chose and whether it was emailed. Opening one
shows every field they filled in, plus whether the confirmation reached them.
Nothing is ever only in an email.

The three modes still work: whichever button the visitor used — quote,
apprenticeship interest or partnership — is recorded and named in the subject
line.

### If messages do not arrive

That is almost always the host, not the form. Check **Inquiries** first: if
submissions are listed there, the form is working and only the email is
failing. WordPress sends through PHP mail by default, which many hosts block
or which lands in spam. Installing an SMTP plugin and pointing it at a real
mailbox fixes it.

### Spam

Three quiet checks, no puzzle for the customer: a field no visitor can see,
a minimum time between the page loading and the form being sent, and a limit
of five submissions an hour from one address. The address itself is never
stored — only a hash of it, which expires after an hour.

## Using Contact Form 7 instead

Only if you would rather the plugin owned the form. **Appearance → Nation
Builders** generates the exact form and mail templates for this site, with
the service list taken from the Service posts:

1. Install and activate **Contact Form 7**.
2. **Contact → Add New**, and replace the Form tab with the generated
   template and the Mail tab's message body with the generated mail template.
   Set the Mail tab's additional header to `Reply-To: [email]`.
3. Paste the form's shortcode into **Customizer → Nation Builders content →
   Contact → Form shortcode**.

The contact section then renders that form instead, and the mode switching
keeps working against it. Two details in the generated template matter, so
keep them if you edit it: the `40x2` size on the textarea, because Contact
Form 7 defaults to ten rows, and the `id:` options, which the mode switching
targets. Note that Contact Form 7 stores nothing by default — add Flamingo if
you want a record.

## Troubleshooting

### The page shows only the header and footer, with nothing in between

A page builder is replacing the theme's front page. Elementor does this: when a
page is assigned **Elementor Canvas** or **Elementor Full Width**, Elementor
swaps the theme's template out through the `template_include` filter, after
WordPress has already chosen `front-page.php`. The visitor is served the
header, the builder's content — empty, because the design is not an Elementor
layout — and the footer.

Since 1.4.0 the theme takes the front page back by itself in that case, so a
blank home page should not survive an upgrade. The notice still appears,
because the page is better off on the default template permanently.

"No builder content" is judged two ways, because the stored data cannot be
trusted on its own:

- a page holding only empty sections and columns has no widget in its data,
  which the theme spots before rendering anything;
- a page whose widgets belong to a plugin or theme that has since gone still
  lists those widgets in its data for ever. The theme asks Elementor whether
  it even has that widget registered, and ignores the ones it does not;
- and because a widget that does exist can still draw nothing — one with no
  text set, say — the theme checks the finished output too, and puts its
  sections in if nothing came out.

Either way the result is the same: the home page shows the site rather than a
gap.

If you genuinely build the front page in Elementor, the theme steps aside and
shows your page; that is supported and raises no warning.

The theme detects this and shows a notice in wp-admin with a button that puts
the page back on the default template. **Appearance → Nation Builders** reports
the same thing under *Front page template*.

To fix it by hand, either:

- edit the page set as the homepage and set **Page Attributes → Template** to
  **Default template**; or
- set it to **Nation Builders one-page site**, the theme's own template. Use
  this one if you want the design on a page that is not the homepage, or if
  something keeps resetting the default.

Then check **Settings → Reading** points *Your homepage displays* at the right
page.

### Nothing was created when I activated the theme

The first-run setup skips anything that already exists, so on a site that
already had a static front page it will not touch that setting. Check
**Appearance → Nation Builders**: it lists how many Services, Photo Cards,
Pathways and FAQs exist. If the counts are zero, visit any wp-admin page once —
the setup runs on the next admin page load after activation.

### The contact form sends nothing

That is the built-in placeholder until Contact Form 7 is connected. See
*Connecting the contact form* above.

## Where the content lives

| On the page | Edited in |
| --- | --- |
| Service grid (16 cards) | **Services** — excerpt is the summary, plus icon, tag and bullet list |
| Training and technology photo grids | **Photo Cards** — featured image, excerpt, section, focal point |
| Apprenticeship pathways | **Pathways** — track label, intro, bullet list, progression |
| Project questions | **FAQs** — title is the question, content is the answer |
| Founder section | **Customizer → Nation Builders content → Founder** |
| Headings, intros, hero and mission photographs, fine print, footer | **Customizer → Nation Builders content** |
| Header and footer links | **Appearance → Menus** |
| Front page title and description, schema.org data | **Customizer → Nation Builders content → Search engines** |

Ordering within each post type follows the **Order** field under Page Attributes.

Photograph alternative text comes from the media library, not from the Photo
Card, so edit it on the attachment.

## Working with Elementor

The theme does not need Elementor, but co-operates with it:

- **Theme Builder locations** are registered, so Elementor **Pro** can replace
  the header, footer, single or archive. Without Pro this does nothing.
- **A front page you build in Elementor wins.** The theme renders your page
  rather than its own sections, and the Elementor editor can open an empty
  front page to start building on.
- **Two page templates** ship with the theme: *Nation Builders one-page site*,
  which draws the full design on any page, and *Full width (for page
  builders)*, which gives a builder the whole width inside the site's header
  and footer.

- **Every section is an Elementor widget.** Open the builder and the panel has
  a **Nation Builders** category holding all eleven: Hero, Credential strip,
  Our community, Our training, Services grid, Residential & commercial,
  Apprenticeship pathways, Technology, How we work, Project questions and
  Contact. Each one draws the very same template part the front page uses, so
  a section can never drift between the two.
- **The theme's palette and type are written into Elementor's Site Settings**
  the first time an administrator opens wp-admin, so anything you build
  alongside the sections matches. Whatever you change afterwards is yours and
  is never overwritten.

### Editing a section placed as a widget

Each widget's fields start empty and the panel shows the site-wide wording as
placeholder text. Type into a field and it changes **that placement only**;
clear it again and the section falls back to the Customizer value. So the same
Services grid can carry one heading on the front page and another on a landing
page without either needing its own template.

Sections that show a list — services, photo cards, pathways, questions — also
get a **How many to show** box. Leave it empty for all of them. The entries
themselves stay in their admin menus, so they remain the one source of truth
wherever they appear.

Two things worth knowing:

- Dropping the same section twice on one page is supported, but only the first
  keeps its anchor id, so the navigation still has one place to scroll to.
  The contact section is the exception: its form uses fixed ids, so place it
  once per page.
- Widgets are only for pages you build in the builder. The front page draws
  its sections directly and needs no Elementor at all.

## Keeping the site out of search while you build

Use WordPress's own switch, **Settings → Reading → "Discourage search engines
from indexing this site"**. The theme adds no second setting, and respects
that one: it sends an `X-Robots-Tag` header as well as the meta tag, so
photographs, feeds and REST responses are covered too, not just the pages.

Turn it off when the site goes live.

## The founder section

"Meet Newman Lewis" sits between *Our community* and *Our training*. The
photograph, heading, role, biography, pull quote and focal point are all under
**Customizer → Nation Builders content → Founder**, and the section is an
Elementor widget too.

The biography is one paragraph per line in the Biography field. Clearing it
leaves the name, role, photograph and pull quote, which still reads as a
finished section.

To move the section, reorder the `get_template_part()` calls in
`nation_builders_render_sections()` in `inc/template-tags.php`.

## Notes

- **Structured data.** The theme publishes `Electrician` schema (built from the
  Service posts) and `FAQPage` schema (built from the FAQs). The original page
  had the former hand-written and no FAQ schema. The theme also outputs the
  Open Graph, Twitter and robots tags the source had. All of this stands aside
  automatically when Yoast, Rank Math, All in One SEO, SEOPress or The SEO
  Framework is active, so there is never a duplicate set.
- **Business details.** `Customizer → Search engines` has optional telephone,
  street and postal code fields. They are left out of the structured data while
  empty — fill them in once the real details are confirmed.
- **Copy to revisit before launch.** The design is a concept, and several lines
  say so. They are now editable content rather than hard-coded text:
  - the apprenticeship fine print ("These are proposed pathways…")
  - the contact note ("…(proposed). Project availability … subject to confirmation.")
  - the footer ("Website concept • Confirm operating details before public launch.")
  - the last FAQ answer, which states that the inquiry form prepares a summary
    rather than sending it. **Edit that one after connecting Contact Form 7**,
    because it will no longer be true.
- **Fonts.** The design asks for Inter and falls back to Arial/Helvetica. The
  source loaded no webfont, and neither does the theme, so rendering matches.
  To use the real Inter, enqueue it and the stylesheet will pick it up.
- **Images.** The eleven photographs were WebP in the source and stay WebP. The
  theme keeps `image/webp` in the allowed upload types in case the host has not
  enabled it. WordPress serves responsive variants, which the source could not;
  the mission figure carries an explicit `sizes` attribute because its crop
  needs about twice as many source pixels as its box is wide.
- **Blog.** The site is one page, but `index.php`, `singular.php`, `404.php` and
  `comments.php` are included and styled, so posts and pages render in the
  site's design if any are added.

## Verification

The converted front page was rendered in WordPress and compared with the source
document at 1440px and 390px:

- every section has identical top offset and height at both widths;
- 11 of 13 sections are 100.00% pixel-identical at 1440px. The mission figure
  differs by 97 pixels out of 1.5 million, from serving a responsive variant.
  The hero differs on purpose: the two "Request Quote" buttons that sat over
  the smaller mosaic photographs were removed at the client's request in
  1.9.0, leaving the one on the main photograph;
- the markup matches element for element (33 `h3`, 78 `li`, 16 `img`, 25
  `article`, 11 `section`, same ids and classes);
- mode switching, service preselection, the `?service=` deep link, the photo
  lightbox and the mobile menu all behave as in the source;
- no JavaScript errors, and no PHP notices on the front page or on any admin
  screen with `WP_DEBUG` on.
