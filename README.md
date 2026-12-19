# Tri Borough Tropics NYC

WordPress theme for a Queens home grower: grow education and affiliate partners.
**State compliant. Nothing for sale.**

The theme is the `tri-borough-tropics` folder. Built from the approved design canvas (Main, Phone, AgeGate and Logos boards). Tested on WordPress 7.2 with PHP 8.3.

## Install

1. Zip the `tri-borough-tropics` folder.
2. In WordPress, go to **Appearance > Themes > Add New > Upload Theme**, upload the zip and activate it.
3. Go to **Appearance > Launch checklist** and press **Create starter pages**.
4. Work down the checklist. It updates as you go.

## Where to edit

| What | Where |
| --- | --- |
| Grower name, email, gear lists, Grove Bags copy | Appearance > Customize > Tri Borough Tropics |
| Grower portrait, partner logos, every photo | Appearance > Customize > Tri Borough Tropics > Pictures & partner logos |
| Grow guides | Posts |
| Our story, affiliate disclosure | Pages |
| Affiliate links and codes | `inc/options.php`, `tbt_partners()` (fixed in code so they can't change by accident) |

Guides and pages saved as drafts are hidden from visitors. Their homepage cards say "Coming soon" until you publish.

## Feedback copy on GitHub Pages

`index.html` is a plain, public snapshot of the design for feedback: https://louisliberty.github.io/Tri-Borough-Tropics-Web/. It is not WordPress and does not update itself. Unpublished guides are left out, and all photos are temporary.

## House rules

- **21+ gate on every page.** The page stays hidden until the visitor says yes, including when scripts fail. It works with page caching. If a speed plugin offers to "delay JavaScript", exclude `site.js`.
- **No sales.** No shop, cart, ordering or cannabis prices. Don't add WooCommerce.
- **No cartoons or mascots.**
- **Every affiliate link** has a disclosure beside it and `rel="sponsored"`.
- **No invented facts.** Unknowns stay in `[square brackets]` until the owner fills them in.

## Newsletter

The form posts to any email provider that gives you a form address. Set it in Customize > Newsletter signup. Check the provider's rules first: many bar cannabis content, affiliate marketing or both.

## Licenses

Theme code: GPL-2.0-or-later. Fonts: SIL Open Font License (texts in `assets/fonts`). Photos, logos and the Tri Borough Tropics name are **not** covered by either license. See [IMAGES.md](IMAGES.md).
