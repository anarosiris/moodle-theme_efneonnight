# Changelog

## 1.3.4 (2026-12-07)

- Readability fixes for parts of Moodle that still assumed a light background. They were found by
  testing the theme on more administration and plugin pages:
- Tables: the column headers were black on the dark background. They now use the text colour.
  Coloured tables and rows (`table-primary`, `table-warning`...) had black text on the dark page;
  they now show their pale background, with dark links, icons, secondary and emphasis text on it
  (`table-light` is a dark panel with light text). The three-dot button of the actions menu of such
  a row (for example a flagged tag in "Manage tags") is dark too, also under the mouse, with
  keyboard focus and with its menu open, and the menu, lists and page numbers inside the row keep
  their light text. The class name of a highlighted scheduled task is readable. Outline buttons in
  the main colour (`btn-outline-primary`) on such a row are dark too.
- A table placed inside a coloured notice, a pale colour shade or a coloured list item: its body
  shows the pale background, so its secondary and emphasis text is dark. The header and footer of a
  plain table there are a dark panel with light text and links; those of a coloured table
  (`table-warning`..., and `table-dark`, which is a light table in this theme) keep their pale
  background with dark text. A table placed inside a coloured row takes the pale background of the
  row, header and footer included: its text and links are dark, and so are the icon buttons and the
  secondary and emphasis text of its body. Not covered yet: secondary and emphasis text and outline
  buttons in the header and footer of a table placed inside a coloured row, and a card, a link badge
  and the `btn-outline-dark` and `btn-subtle-body` buttons placed inside a coloured row.
- Headings inside a coloured box (for example a card header in the main colour, `text-bg-primary`)
  were near-white on the neon colour. They now take the text colour of the box. The same goes for
  headings inside notices and pale colour shades.
- Text on the neon colour was white in several places: the chosen item of menus, lists, pills and
  page numbers, the badge in the main colour, today's date in the calendar, the progress bar label
  and the tick of checkboxes. It now uses the "text on the neon colour" of the theme, as the main
  button does.
- "Light" and "dark" notices and buttons (`alert-light`, `alert-dark`, `btn-subtle-light`...): light
  text on a mid-grey box. They are now a dark panel with a border, and the links inside are
  readable. Filled link-shaped buttons inside any notice keep the colour of the button (Moodle gave
  them the dark colour of the notice). On the coloured notices, link-style and icon buttons stay
  dark under the mouse and with keyboard focus. A dropdown menu or a list of links inside a notice
  keeps its light text on its dark panel (Moodle gave its items the dark colour of the notice).
- Menus whose items are a box with the link inside (for example the "Edit" menu of competency
  frameworks): the link under the mouse or with keyboard focus keeps its light text on the dark
  highlight.
- The suggestion list of autocomplete fields was white with light text; it is now a dark panel.
- Lists of links (for example in blocks): the link under the mouse or with keyboard focus turned
  black. It now keeps the text colour. Tooltips had dark text on black; they are now dark text on a
  light box.
- Forms: the name of an uploaded file was a light link on white; it now sits on a dark panel. The
  file picker window had light labels on a white panel; it now uses the theme panels. On Moodle 5.2
  the whole window was white, with a light title and light links; it is now dark as on 5.3.
- Course page: the file type label ("PDF") on Moodle 5.3 and the file size next to the name are now
  readable.
- Some of the backgrounds that stay light now get dark text: plain text and links on the pale colour
  shades (`bg-*-subtle`), the chosen tab inside such a shade, a coloured list item that is a link
  and the links inside one, highlighted text (`mark`) and the "dark" badge. Link badges with a
  background of their own (`a.badge.bg-secondary`...) keep their own text colour there. The
  secondary navigation keeps its dark bar inside such a shade, so its tabs, the disabled one too,
  keep their light text. Not covered yet: `text-*-emphasis` text placed straight on the page,
  `btn-outline-light`, icon buttons inside the pale colour shades and coloured list items (under the
  mouse and with keyboard focus they read worse than in 1.3.3), the main menu and tabs of Boost
  Union for Moodle 5.3 placed inside a pale colour shade (under the mouse), link-shaped outline
  buttons inside a card placed in a "light" notice, and the folder icons of the file picker.
- Boost Union for Moodle 5.3 (v5.3-r3) draws the main menu and the tabs with a new component: they
  were dark grey on the dark background, and the chosen tab was a light box. They now use the theme
  colours (checked by hand on Moodle 5.3.1).
- Small visible changes on everyday pages, all from the fixes above: the tick of checkboxes, the
  knob of switches, the text of badges in the main colour and of today's date are now dark instead
  of white, and on the course page the file size and the file type label change colour. The layout,
  the login page and the rest of the design are as in 1.3.3.

## 1.3.3 (2026-12-07)

- No change in this theme: the six themes share the version number. The compiled CSS is identical to
  1.3.2.

## 1.3.2 (2026-11-29)

- No change in this theme: the six themes share the version number. The compiled CSS is identical to
  1.3.1.

## 1.3.1 (2026-11-29)

- "New settings" page shown after installing or upgrading (and the other pages of the maintenance
  layout): while this theme is the one in use the page gets its JavaScript again, so the colour
  pickers appear instead of staying as a loading icon. Boost Union's footer left those pages without
  JavaScript. When the theme in use is still Boost Union (for example, while installing this theme
  for the first time on a site that uses Boost Union), that page still shows the loading icon above
  the text box of each colour: a hexadecimal colour can be typed in the text box, or the settings
  saved empty and set later on the theme's settings page.
- No visual change when updating: the compiled CSS is identical to 1.3.0.

## 1.3.0 (2026-11-28)

- New settings page (Site administration → Appearance → Themes → Neon Night): the switches and the
  main colours of the theme are now set with checkboxes and colour pickers, without writing SCSS.
  Decorations: neon glow; translucent blur; custom activity icons. Colours: neon colour; text on the
  neon colour.
- The design variables keep working: a variable written in Boost Union's *Raw initial SCSS* (or in a
  flavour) takes precedence over the setting of the settings page that writes the same variable.
- Colour settings only accept hexadecimal colours; a colour left empty uses the theme's own colour.
- Each setting shows a small preview of what it changes: the affected part of the page with the
  setting off and on, or, for the colours, the page in grey with what that colour paints in colour.
  The previews are screenshots of the theme itself (`pix/ajustes/`) and carry no text: captions and
  alternative texts are language strings.
- No visual change when updating: with the settings at their default values the compiled CSS is
  identical to 1.2.0.

## 1.2.0 (2026-11-27)

- Moodle 5.3: the theme now loads Moodle's own typography (the Noto Sans font files and the font
  stacks that Boost's stock preset imports on 5.3). Without them, the new design-system components
  of Moodle 5.3, such as the course tabs (Participants, Grades…), were shown in the browser's serif
  font. The interface text uses Noto Sans on Moodle 5.3, as in Boost.
- Moodle 5.2: no change; the compiled CSS is identical to 1.1.0.

## 1.1.0 (2026-11-17)

- The colours are now customisation variables that can be changed in Boost Union's *Raw
  initial SCSS* or in a flavour, without editing the theme: `$neon-acento` (buttons, borders,
  glows, icons and links follow it), `$neon-tinta`, `$neon-fondo`, `$neon-panel`,
  `$neon-panel-2`, `$neon-borde`, `$neon-texto`, `$neon-titulos`, `$neon-enlace` and
  `$neon-enlace-activo`. The in-between surfaces follow the background and the panels.
- New switches: `$neon-brillo` (neon glow), `$neon-vidrio` (blur on the top bar and the cards)
  and `$neon-iconos` (custom activity icons).
- No other visual change by default: with the default values the rest of the compiled CSS is
  identical to 1.0.3.
- Footer login links underlined on narrow screens (accessibility).
- Guides: the user guide (`docs/manual/`) and the quick guide explain the new variables and
  switches, with examples.

## 1.0.3 (2026-11-16)

- Documentation: the user guide is now included as a PDF, in English and in
  Spanish, in `docs/manual/`. No change in the design or in the compiled CSS.
- New preview image in the theme selector.

## 1.0.2 (2026-11-16)

- Moodle 5.3 colour modes (experimental, off by default): the theme now keeps
  its own colours when a site turns them on. Before, the dark colour mode left
  activity names, section titles and course cards unreadable.
- Login pages: the page background is dark too, and the login card has inner
  padding in the two-column layout (Boost Union's side-by-side arrangement).
- Course page: the section collapse buttons are no longer white.
- Keyboard focus on links: the link text can be read (dark text on teal;
  it was light text on a white box).

## 1.0.1 (2026-10-30)

- Wording and documentation: the theme is described as a "Theme for Moodle™"
  (eLearning Fácil is an independent company); README with the same sections in
  English and Spanish (requirements, installation, customising); Boost Union's
  *Brand colour* setting named as the interface shows it; the INSTRUCTIONS block
  of `scss/preset.scss` points to this README for installation (the stand-alone
  preset instructions do not apply to the installed theme). No change in the
  design or in the compiled CSS.
- Boost Union dependency floor raised to v5.2-r13 (the release the theme is
  tested with).

## 1.0.0 (2026-10-22)

- First stable release: the Neon Night preset packaged as a Boost Union child
  theme. Tested on Moodle 5.2 and 5.3 with Boost Union
  v5.2-r13 (SCSS compilation, PHPUnit, Behat and axe-core WCAG 2.2 AA).
