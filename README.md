# Calico Drill Down Menu for Elementor

## Top-level underline (1.8.0)

Turn on **Style → Top-level underline → Underline**. The open dropdown is selected by default. Current page and Hover or keyboard focus can be enabled independently. Leave the color blank to follow the text. Choose thickness, gap, draw direction, duration and easing. The line retracts when the state ends. Choose None for an instant line. Reduced motion also skips animation.


## External logo sizing (1.7.1)

Leave logo width or maximum height blank to preserve the existing Elementor image sizing. An explicit value overrides only that property; clearing it restores the original inline value or stylesheet sizing. Logo swapping and sticky/header effects work independently. Internal-logo fallback sizes remain unchanged.

## Design presets (1.7.0)

Choose **Content > Design presets > Preset design**: Transparent header, Normal header, or Vertical mobile menu. Presets apply editable styling once and preserve your menu, logos, links and contact details. Colors connect to Elementor global palette slots. Existing widgets remain Custom.

Set your logo under **Header & logos**, and optional button, popup URL, phone and social links under **Button, popup & contact**. The vertical preset belongs inside an existing Elementor full-screen popup; configure its background, close control and entrance animation in Elementor. Empty links stay hidden.

A WordPress navigation widget for Elementor Free or Pro. Deeper menu levels slide into the same dropdown panel instead of opening another flyout.

## Features

- Click an entire parent row to open its submenu. Back arrows return one level.
- A **View [parent]** link keeps the parent's original page accessible.
- Assign icons, images, or both to menu items at any depth.
- Style typography, normal/hover/active colors, spacing, backgrounds, borders, rounded corners, shadows, icons, images, and arrows in Elementor.
- Choose horizontal or stacked vertical layout with responsive device overrides.
- Collapse on phones, tablets and phones, a custom breakpoint, or never.
- Optionally hide top-level arrows while keeping submenu navigation arrows.
- Keyboard navigation, focus restoration, reduced-motion support, and right-to-left layouts.
- Use multiple widgets with separate menus and styling.
- Optional normal/hover color palettes at page top and after a configurable scroll distance, for transparent headers.
- Optional sticky header, transparent background, separate before/after logos and synchronized bar/logo shrinking.
- GitHub-backed WordPress updates without a GitHub token.

## Download and install

[Download the latest installable ZIP](https://github.com/CalicoDesignCo/calico-drill-down-menu-for-elementor/releases/latest/download/calico-drilldown-navigation.zip)

1. Install and activate Elementor. Requires WordPress 6.5+ and PHP 7.4+.
2. In WordPress, open **Plugins → Add New → Upload Plugin**, select the ZIP, and activate it.
3. Create a classic WordPress menu under **Appearance → Menus**. Indent items to create levels. Block themes can access the classic menu editor at `/wp-admin/nav-menus.php`.
4. Add **Calico Drill Down Menu for Elementor** in Elementor and select your menu.
5. Under **Link icons & images**, choose menu items and assign media. Reopen Elementor after adding new WordPress menu items to refresh the choices.
6. Configure **Menu & behavior** and the **Style** tab, preview, and save.

Use the attached release ZIP. GitHub's automatic source archive is not the installation package.

## Updates

WordPress checks this repository's latest stable release and offers newer versions under **Dashboard → Updates**. Use **Check again** to refresh the release cache. Automatic-update scheduling remains under the site administrator's control.

The original local 0.1.0 and 0.2.0 builds have no updater. Upload 1.0.0 manually once to enable future WordPress updates. The installed folder, PHP basename, and Elementor widget identifier remain `calico-drilldown-navigation`, preserving the original widget settings despite the new display name.

Updater requests use HTTPS, bounded timeouts, cached metadata, and version-pinned release packages. Drafts, prereleases, missing packages, and downgrades are ignored. If GitHub is unavailable, the installed menu continues working.

## Layout and accessibility

Parent rows are submenu buttons; leaf items and View links are ordinary links. Tab follows visible controls. Enter/Space activates buttons, Escape goes back or closes, ArrowDown enters a top-level dropdown, and horizontal arrows enter or leave deeper levels. Decorative images and icons do not repeat the visible link label for assistive technology.

Set **Collapse to mobile menu → Never** to retain full navigation on tablets and phones. Links may wrap to fit the available header width. A parent header with `overflow: hidden` or `clip` can clip dropdowns; use visible overflow and suitable stacking.

Enable **Style → Scroll colors → Change colors on scroll**, set **Switch after (px)**, and configure the **At top** and **After scrolling** tabs. This overrides top-level active text/icon colors while enabled. Header backgrounds, sticky positioning, logos and shrinking can share this threshold through the optional header controls.

## Header and logos

Enable Content → Header & logos → Enable header controls. Choose This widget for the built-in logo/menu bar, Elementor header container to control the surrounding Theme Builder header, or an ancestor CSS selector for a specific surrounding container. Enable this on one menu per container. Upload Logo before scroll and Logo after scroll; a single supplied image is used in both states. Set the logo link and accessible label.

Choose Sticky header and Start sticking, a top offset, Transparent before scroll and Shrink logo and header after scroll. Under Style → Header bar & logo sizes, set before/after backgrounds, minimum bar heights, padding, logo widths/maximum heights and transition duration, with responsive sizes. Content and padding can make a bar taller than its minimum. Set the shared Switch after threshold under Style → Scroll colors, even if menu color changes are off. Existing Elementor Sticky owns positioning when enabled; use one sticky controller per container. Sticky positioning is suppressed in the Elementor editor. Reduced-motion preferences disable transitions.

Header controls are off by default. Transparent background clears the controlled element's background, not separate ancestor backgrounds or Elementor background overlays. Enable **Content → Header & logos → Overlay page content** to overlap the hero. Choose **Elementor header container** to overlay the whole Theme Builder header. Overlay is off by default and suppressed in the editor; verify it in the front-end preview. Elementor sticky placeholders stay inside the overlaid header, so they do not reserve a blank strip above the hero. To control your separate Image or Site Logo widget, set its Advanced → CSS ID to **header-logo**. In the menu, choose **Content → Header & logos → Logo location → Existing logo by CSS ID**, then enter **header-logo** or **#header-logo**. Choose **Header to control → Elementor header container** to shrink the entire bar. Keep both widgets in the same header. Before/after images are optional overrides; an empty Before field retains the original image. Existing links and alt text are preserved. No logo is inserted inside the menu in this mode.

Menu color changes now fade using **Style → Scroll colors → Color transition (ms)**. Header background blending follows **Style → Header bar & logo sizes → Header transition (ms)** together with the bar/logo shrink. Set a duration to zero for immediate changes. Reduced-motion preferences disable these transitions.

**Run header effects when menu is hidden** defaults **on** under Content → Header & logos. Select a visible **Elementor header container** (or ancestor selector) and an external logo by CSS ID. Header overlay, backgrounds and logo sizing keep working even if Elementor hides this menu widget on tablet/mobile. Your separate hamburger/popup remains separate, and the menu stays hidden. Turn the option off to stop effects when hidden. A fully hidden header template and Elementor sticky spacer clones never take control.

## Verification and limits

PHP 7.4/8.3 isolated render checks and local Chrome interaction checks cover five menu levels, parent-label navigation, View links, focus, keyboard behavior, multiple instances, mobile breakpoint boundaries, never-collapse layouts, and the Elementor replacement-widget hook. Updater tests cover stable release parsing, pinned assets, version comparisons, caching, and safe failures. These checks do not establish compatibility with every theme, screen reader, or physical device.

## Recovery

Deactivate the plugin to stop its widget and updater. WordPress menus, media, and Elementor settings remain owned by WordPress/Elementor; the plugin creates no custom tables. Reinstall the prior saved package if rollback is needed.

## Changelog

### 1.8.6

Fixed a first-tap issue in Elementor popups. A dropdown now stays open when Elementor automatically focuses the popup close button. Outside taps, a second tap and keyboard navigation still close the dropdown.

### 1.8.5

Back buttons show just the arrow and your Back label by default, including on existing menus. Enable **Content → Menu & behavior → Show parent menu name** to append the parent title at every submenu level.

### 1.8.4

Clicks and taps automatically suppress focus outlines across all menu levels, Back and the built-in mobile toggle. Use **Style → Focus outline** to customize the keyboard indicator's style, color, width and offset. Existing borders and animated underlines stay independent.

### 1.8.3

Keep the full top-level underline visible above stacked and mobile submenu backgrounds, including layouts with zero padding and zero dropdown gap.

### 1.8.2

Blank before and after colors now preserve Elementor container backgrounds independently. Clearing a color restores the container's styling. Custom and global colors refresh in the editor without scrolling. Transparent before scroll still takes precedence at the top. The built-in widget bar retains its white fallback.

### 1.8.1

Top-level submenu buttons now suppress theme focus outlines and shadows on click or tap by default. Keyboard focus, row borders and animated underlines are preserved.

### 1.8.0

Added optional animated underlines for top-level labels, with independent triggers, responsive thickness and spacing, global or custom color, direction, duration and easing.

### 1.7.1

- Make external-logo width and maximum height optional and independent.
- Clear previous overrides when fields are cleared, preserving Elementor image styling.


### 1.7.0

- Add editable Transparent header, Normal header and Vertical mobile menu presets, using Elementor global colors.
- Add optional button, popup link, phone and social icons while preserving existing menu, logo and destination settings.
- Include the first-load dropdown flash fix.
- Verified with WordPress 6.8.11, Elementor 4.3.5, PHP 7.4/8.3 and desktop/mobile browser regression tests.


### 1.6.1

- Close dropdowns from the initial stylesheet to prevent a flash of expanded submenu panels before JavaScript initializes.
- Retain visible parent labels and a hover/focus fallback if JavaScript is unavailable.

### 1.6.0

- Default-on header effects when the navigation widget is hidden by responsive settings, with an off switch.
- Control the visible header container/external logo independently of hidden navigation.
- Prefer visible sibling controllers and avoid fully hidden header templates and sticky spacer clones.


### 1.5.1

- Fix transparent-to-solid header background fades conflicting with Elementor background transitions.
- Preserve the configured Header transition duration and restore existing CSS transition settings after reading animation endpoints.


### 1.5.0

- Add Overlay page content for a header that sits over the hero, including with Elementor Sticky.
- Add adjustable menu normal/hover/scroll color fades and retain synchronized header background/bar/logo transitions.
- Skip initialization of sticky spacer clones, restore overlay styles on cleanup and keep editor content in normal flow.


### 1.4.1

- Add Existing logo by CSS ID mode for a separate Elementor Image or Site Logo widget.
- Swap and shrink that image in place, preserve its link/alt text, and restore original responsive image attributes and styles on cleanup.


### 1.4.0

- Optional sticky header with transparency and separate before/after logos.
- Responsive minimum bar heights, padding and logo sizes shrink together at the shared threshold.
- Widget or ancestor container scope, offsets/admin bar handling, reduced motion, clone initialization and original-style restoration.


### 1.3.0

- Add Style → Scroll colors: optional top/after-scroll palettes and pixel threshold.
- Set normal/hover text colors and optional backgrounds. Top-level icons/arrows and the mobile toggle follow the palette; dropdown styling remains separate.
- Off by default. Returning above the threshold restores the top palette. Zero switches on leaving page top.


### 1.2.4

- Switch stacked top-level submenus in one click, including from deeper panels. Preserve the current panel until the sibling click opens the new one and closes the old one together.


### 1.2.3

- Let custom padding determine ordinary link and parent-button row heights equally, including zero padding. Remove the fixed parent-button minimum; preserve configured row gaps.


### 1.2.2

- Keep menu-row backgrounds visible beneath parent buttons when Elementor global button styles are configured.
- Verify normal/hover backgrounds and hover/focus text on top-level buttons and links under conflicting kit styles.


### 1.2.1

- Initialize popup menus when attached, including cloned and reopened Elementor widgets.
- Smooth vertical/mobile expand and collapse, controlled by the existing animation duration and reduced-motion preference.
- Regression checks cover detached popup rendering, copied ready attributes, reopen, and interrupted animation.


### 1.2.0

- Add responsive Horizontal / Stacked vertical menu layout under Menu & behavior.
- Vertical dropdowns expand beneath the parent at the menu width; deeper levels retain sliding navigation.

### 1.1.0

- Prevent dropdown closure during deeper-level focus transitions in sticky headers.
- Keep hover-open menus open when the top-level label is clicked.
- Add Show top-level arrows control.

### 1.0.0

- First GitHub release under the name Calico Drill Down Menu for Elementor.
- Added native WordPress GitHub update support.
- Includes sliding submenus, View parent links, icons/images, styling, and all mobile-collapse options from the local builds.

Licensed under GPL-2.0-or-later. See [LICENSE](LICENSE).
