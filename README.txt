PYROPATHS CHILD THEME — BRAND PREVIEW
Version 1.1.0

This package updates the existing Astra child theme from the old HotLines visual
identity to the new PyroPaths palette.

BRAND COLORS
Onyx       #161616
Taupe      #4A4540
Bone       #EDE4D4
Red Ochre  #BA582B
Chestnut   #8C2F1E
Goldenrod  #D6A23A

HEAT LEVELS
Yellow     #D6A23A (Goldenrod)
Orange     #BA582B (Red Ochre)
Red        #8C2F1E (Chestnut)

FONT
The CSS is configured to prefer "Avenir Next Rounded" and then fall back to
Avenir Next / Avenir / common sans-serif fonts. The supplied font file is not
bundled in this package. For consistent typography on every visitor's device,
serve a properly licensed webfont from the site and add an @font-face rule.

LOGO
The supplied square PyroPaths logo JPG is included at:
assets/images/pyropaths-logo.jpg

WordPress/Astra stores the active site logo as a Customizer/Site Identity
setting rather than in the child theme CSS. To show the new logo in the header,
set it under Appearance > Customize > Site Identity (or the corresponding Astra
header builder Site Logo control).

WHAT CHANGED
- My Account's Downloads item is now My Templates, linking to the published
  /templates/ page (or /library/ if that is the existing page). Old account
  downloads URLs redirect there too. Ensure one of these pages is published
  and contains [pyropaths_library]. Page titles and main menus are edited in
  WordPress separately. Links use the configured site domain.
- New PyroPaths palette applied to Astra header/navigation, body, links, forms,
  buttons, footer, and WooCommerce.
- Gutenberg editor palette now includes the six PyroPaths colors.
- Heat-level utility classes map Yellow/Orange/Red to the new palette.
- Existing HotLines class names are retained so current pages do not break.
- Existing heat-navigation gallery behavior and Favorites layout are retained.
- Cache-busting now uses the CSS file modification time.

OPTIONAL CSS CLASSES
Add these in a block's Advanced > Additional CSS class(es) field:
pp-card
pp-button-gold
pp-bg-onyx
pp-bg-taupe
pp-bg-bone
pp-bg-ochre
pp-bg-chestnut
pp-bg-goldenrod
pp-text-onyx
pp-text-taupe
pp-text-ochre
pp-text-chestnut
pp-text-goldenrod

Heat level examples:
heat-yellow heat-level
heat-orange heat-level
heat-red heat-level

INSTALLATION / PREVIEW
1. Back up the current child theme.
2. Upload this ZIP under Appearance > Themes > Add New > Upload Theme.
3. Because it replaces the existing hotlines-child directory, WordPress may
   prompt you to replace the installed version. Review and confirm.
4. Clear any WordPress, host, CDN, and browser caches.
5. Review Home, Learn, Shop, product pages, Favorites, forms, and mobile menu.

This is intended as a branding preview pass. Page-specific block backgrounds or
hard-coded colors can still override the theme and may need a second pass after
the team chooses the final direction.
