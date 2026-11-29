# Nation Builders

WordPress theme for Nation Builders, a Philadelphia residential and commercial
electrical contractor running wireman apprenticeship pathways.

It is a conversion of the hand-built single-file design
(`Nation_Builders_SEO_Mobile.html`) into a classic PHP theme. The front page
reproduces that design; the repeating content behind it — services, photo
cards, apprenticeship pathways, FAQs — is editable in wp-admin rather than
hard-coded.

```
wp-content/themes/nation-builders/
├── style.css             theme header + the original stylesheet, verbatim,
│                         then the rules WordPress and the form plugin need
├── functions.php         theme supports, assets
├── front-page.php        the one-page site, assembled from template parts
├── header.php footer.php index.php singular.php 404.php comments.php
├── inc/
│   ├── content-defaults.php  the source's copy, used to seed and as fallback
│   ├── post-types.php        Services, Photo Cards, Pathways, FAQs
│   ├── meta-boxes.php        their edit screens (no field plugin needed)
│   ├── customizer.php        all one-off section copy and the hero images
│   ├── setup-content.php     one-time first-run setup on activation
│   ├── inquiry-form.php      the three-mode form + Contact Form 7 integration
│   ├── schema.php            Electrician + FAQPage JSON-LD, meta tags
│   ├── elementor.php         builder support; each section as a widget
│   ├── elementor/            the section widget class
│   ├── front-page-guard.php  catches a builder emptying the front page
│   ├── nav-walker.php        menus rendered as the design's bare anchors
│   ├── template-tags.php     helpers
│   └── icons.php             the design's SVG icon set
├── page-templates/       one-page site, and full width for builders
├── template-parts/       one file per section of the page
├── assets/js/            nav, lightbox, inquiry mode switching
├── assets/images/        the design's 11 photographs, imported on activation
└── docs/INSTALL.md       installation, form setup, and what to edit
```

Start with [`wp-content/themes/nation-builders/docs/INSTALL.md`](wp-content/themes/nation-builders/docs/INSTALL.md).
