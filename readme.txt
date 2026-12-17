=== Calico Drill Down Menu for Elementor ===
Contributors: calicodesign
Tags: elementor, navigation, menu, dropdown, icons
Requires at least: 6.5
Requires PHP: 7.4
Requires Plugins: elementor
Stable tag: 1.8.6
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

WordPress menu navigation with icons, images, and sliding dropdown levels for Elementor.

== Description ==

Display an existing WordPress navigation menu using Elementor Free or Pro. Click anywhere on a parent row, including its label, image, icon, or arrow, to open its submenu. Top-level submenus open as dropdowns. Deeper submenus slide horizontally within that same panel, with a back button at each deeper level. A View [parent] link inside each submenu opens the parent's original destination, when one is supplied.

* Menu items at any depth can have an Elementor library icon, a WordPress media image, or both.
* Style top-level links, dropdown links, back navigation, and the mobile toggle separately.
* Typography, normal/hover/active colors, backgrounds, borders, padding, and corner radius.
* Panel alignment, width, padding, offset, height limit, border, shadow, and radius.
* Icon position, spacing, size, colors; image width, height, fit, and radius.
* Custom forward, back, and mobile icons; slide duration and back label.
* Responsive style controls and phone-only, tablet-and-phone, custom breakpoint, or never-collapse options.
* Keyboard focus, Escape to go back/close, ArrowDown to enter a dropdown, horizontal arrows on submenu buttons, reduced motion, and right-to-left direction.
* Multiple independent widgets. Hidden panels are inert so keyboard navigation stays in the visible level.
* No Elementor Pro dependency, remote service, tracking, or additional icon service.

== Installation ==

1. Install and activate Elementor.
2. Upload the plugin ZIP through Plugins > Add New > Upload Plugin and activate it.
3. Create or edit your menu under Appearance > Menus. Indent items to create submenu levels. On a block theme, you may need to open /wp-admin/nav-menus.php to create a classic menu.
4. Edit a page or header with Elementor and add Calico Drill Down Menu for Elementor.
5. Under Menu & behavior, select the WordPress menu and set the dropdown trigger. Set Collapse to mobile menu to Phone only, Tablet and phone, Custom breakpoint, or Never. Choose Never to keep full navigation on both tablets and phones.
6. Set Menu layout to Horizontal or Stacked vertical. Use the device icon for tablet/phone overrides. Vertical dropdowns expand beneath their parent and use the menu width. Choose Never under Collapse to mobile menu to keep the stack visible on small screens.
7. Under Link icons & images, add an entry, choose the menu item, and choose an icon, image, or both. Menu-item IDs distinguish links with the same label. Reopen Elementor after creating new menu items so the selector refreshes.
8. Use the Style tab for appearance and responsive overrides. Each icon/image assignment applies only to this widget instance.
9. Preview desktop and mobile and save your page/template.

== Frequently Asked Questions ==

= Can I keep the external logo sizing from Elementor? =
Yes. Leave logo width and maximum height blank to retain the Elementor image sizing. Enter a value to override only that dimension; clear it to restore the original inline value or stylesheet sizing. The two dimensions and before/after states work independently. Logo swapping, header backgrounds and sticky positioning remain available without a size override. Internal logos retain their built-in size fallbacks.


= How do I use the preset designs? =
Under Content > Design presets, choose Transparent header, Normal header or Vertical mobile menu. Selecting a preset applies editable layout, typography, spacing, behavior and global color references once. Existing widgets default to Custom / keep current. Switching back to Custom retains the applied styling. Your WordPress menu, link icons, logos, external logo ID and destinations are preserved.

The two header presets use a compact 104px bar, 84px logo, horizontal links, a button and a separate popup icon. Transparent header overlays page content and changes its background and link colors after the shared scroll threshold. Use one header controller per surrounding Elementor header container; clear conflicting container styles or use This widget scope.

Vertical mobile menu uses stacked full-row links, inline dropdowns, a large desktop logo and a smaller mobile logo, plus optional button, phone and social links. Put this widget inside your existing Elementor full-screen popup. Configure the popup's background, close button and slide-in entrance animation in Elementor. This preset does not create or replace a popup.

Use Header & logos for your logo or external logo ID. Under Button, popup & contact, supply the button URL, Popup dynamic link, phone/contact details and social icons. Empty destinations do not render inactive buttons/icons. A configured separate popup icon replaces the horizontal menu on mobile; without one, the built-in mobile toggle stays available. Style > Button & contact styles controls action colors and button typography/padding. All normal navigation style controls remain available. Global palette links use the site's Primary, Secondary, Text and Accent slots; replace any color using Elementor's global picker. Background and white contrast colors remain editable.



= How do I set up a shrinking sticky header and separate logos? =
Enable Content > Header & logos > Enable header controls. Choose This widget for the built-in logo/menu bar, Elementor header container to control the surrounding Theme Builder header, or an ancestor CSS selector for a specific surrounding container. Enable this on one menu per container. Upload Logo before scroll and Logo after scroll; a single supplied image is used in both states. Set the logo link and accessible label.

Choose Sticky header and Start sticking, a top offset, Transparent before scroll and Shrink logo and header after scroll. Under Style > Header bar & logo sizes, set before/after backgrounds, minimum bar heights, padding, logo widths/maximum heights and transition duration, with responsive sizes. Content and padding can make a bar taller than its minimum. Set the shared Switch after threshold under Style > Scroll colors, even if menu color changes are off. Existing Elementor Sticky owns positioning when enabled; use one sticky controller per container. Sticky positioning is suppressed in the Elementor editor. Reduced-motion preferences disable transitions.

Run header effects when menu is hidden defaults on under Header & logos. With Header to control set to a visible Elementor header container or ancestor selector, overlay, background changes, sticky behavior and an external logo keep working when the menu widget is hidden by responsive settings. The menu remains hidden. A separate mobile icon/popup stays separate. Turn this option off to stop effects while the widget is hidden. Fully hidden header templates and sticky spacer clones do not control anything. Header controls are off by default. Transparent background clears the controlled element's background, not separate ancestor backgrounds or Elementor background overlays. Enable Overlay page content to place the header over the hero rather than reserving space above it. Choose Elementor header container to overlay the whole Theme Builder header. Overlay is off by default and suppressed in the Elementor editor; use the front-end preview to verify it. Elementor sticky placeholders remain inside the overlaid header and do not push the page content down. Container controls preserve other header widgets. To control a separate Image or Site Logo widget, choose Logo location > Existing logo by CSS ID. Set Advanced > CSS ID on that logo widget to header-logo, then enter header-logo (or #header-logo) in Existing logo CSS ID. Choose Elementor header container to shrink the entire header together. The logo must be in the same header; its link and alt text are preserved. Optional before/after images replace the existing image in place. Leave Before empty to retain the original top-state image. A missing ID leaves the existing image untouched and adds no duplicate.


= How do I use different colors over a transparent header? =
Enable Style > Scroll colors > Change colors on scroll. Set Switch after (px) and Color transition (ms), then choose normal/hover text colors and optional backgrounds in At top and After scrolling. These palettes override top-level current-link and icon/arrow colors while enabled. Dropdown panels keep their own styles. The mobile toggle follows the same palette. At a zero threshold, colors switch as soon as the page leaves the top. Enable Content > Header & logos for coordinated header transparency, sticky behavior and logo changes.


= Do parent labels still link to their pages? =
Clicking a parent label opens its submenu. Use View [parent] inside that submenu to visit the parent's page. Leaf items still link directly. Empty URLs and a standalone # do not get View links. New-tab targets and link relationships are retained on the View link.

= Is there a fixed depth limit? =
There is no configured depth limit. Five menu levels are covered by the local browser fixture. All items come from the selected WordPress menu.

= Are link images decorative? =
Yes. The visible link label supplies the accessible name, so adjacent images/icons are hidden from assistive technology to avoid repeated labels.

= Why is a dropdown clipped by my header? =
An ancestor container with overflow hidden/clip can clip dropdown content. Give the header/container visible overflow and appropriate stacking. The widget constrains panel width and shifts desktop dropdowns inside the browser viewport.

= Does it replace WordPress menus or require a separate menu builder? =
No. Hierarchy, labels, order, destinations, new-tab targets, and link relationships remain in your existing WordPress menu. Per-link media is stored in the Elementor widget settings.

= Does this build provide automatic updates? =
Yes. WordPress checks stable releases from https://github.com/CalicoDesignCo/calico-drill-down-menu-for-elementor without a GitHub token. Use Dashboard > Updates > Check again. Drafts, prereleases and downgrades are ignored. Upload this updater-enabled release manually once if you installed local 0.1.0 or 0.2.0. Automatic-update scheduling stays under the administrator's control.

== Changelog ==

= 1.8.6 =
* Fixed a first-tap issue in Elementor popups. A dropdown now stays open when Elementor automatically focuses the popup close button. Outside taps, a second tap and keyboard navigation still close the dropdown.

= 1.8.5 =
* Back buttons now show only the arrow and Back label by default, including on existing menus. Enable Content > Menu & behavior > Show parent menu name to append the parent title.

= 1.8.4 =
* Hide click and tap outlines throughout the navigation, including drill-down transitions, Back and the mobile toggle. Customize keyboard outline style, color, width and offset under Style > Focus outline.

= 1.8.3 =
* Keep the full label underline visible when stacked or mobile submenus open directly below a top-level button.

= 1.8.2 =
* Blank header colors preserve Elementor container backgrounds. Clearing a color restores the container styling. Global and custom colors refresh in the editor without scrolling.

= 1.8.1 =
* Hide theme focus outlines and shadows when a top-level submenu button is clicked or tapped. Keyboard focus and configured row borders remain visible.

= 1.8.0 =
* Enable Style > Top-level underline for open dropdowns, current links or hover and keyboard focus. Choose the line color, thickness, gap, draw direction, duration and easing. Reduced motion skips the animation.

= 1.7.1 =
* External logos retain Elementor sizing when width or maximum height is blank.
* Apply explicit dimensions independently and restore the original property when cleared.
* Preserve Elementor height, maximum width and object-fit during logo swapping.


= 1.7.0 =
* Add Transparent header, Normal header and Vertical mobile menu editable design presets.
* Add optional button, Elementor popup link, phone and social links.
* Preserve content and logos while applying responsive preset styling and global palette links.
* Include the prepared first-paint dropdown flash fix.


= 1.6.1 =
* Keep dropdowns closed in the initial CSS so delayed JavaScript cannot flash all submenu panels or expand the header.
* Keep parent labels visible before initialization and preserve hover/focus access when JavaScript is unavailable.

= 1.6.0 =
* Keep header effects running when Elementor hides the menu widget on mobile/tablet. New Run header effects when menu is hidden option defaults on.
* Control the visible header container and external logo while leaving the navigation hidden. Opt out to stop effects when hidden.
* Prefer a visible sibling menu controller, skip fully hidden header templates and retain sticky-spacer exclusions.


= 1.5.1 =
* Fix transparent header backgrounds jumping to solid when Elementor also applies a CSS background transition.
* Read the destination color with CSS transitions temporarily suspended, then restore them before playing the configured header animation.


= 1.5.0 =
* Add opt-in Overlay page content: overlap the hero without a reserved header strip, including Elementor Sticky.
* Add adjustable smooth normal/hover/scroll menu-color transitions; header background blends with the existing bar/logo transition.
* Skip initialization of Elementor sticky spacer clones; restore overlay positioning on cleanup and keep editor layout in normal flow.


= 1.4.1 =
* Control an existing Elementor Image or Site Logo widget by CSS ID; no duplicate logo inside the menu.
* Preserve the external logo link/alt text, restore responsive image sources/styles on cleanup, and scope targeting to its header.


= 1.4.0 =
* Add optional sticky header controls, transparent before-scroll background and separate before/after logos.
* Coordinate responsive bar height/padding and logo shrink at the shared scroll threshold.
* Support widget/ancestor header scope, sticky offsets, admin bars, reduced motion and style restoration.


= 1.3.0 =
* Optional scroll colors for top-level links, icons/arrows and the mobile toggle, with a configurable pixel threshold.
* Separate normal/hover text colors and optional backgrounds at the top and after scrolling. Disabled by default; dropdown styling is retained.

= 1.2.4 =
* Switch stacked top-level menus with one click; prevent focus changes from collapsing the old panel before the new button receives its click.

= 1.2.3 =
* Remove the fixed minimum height from full-row submenu buttons so custom padding controls link and button row heights consistently, including zero padding.

= 1.2.2 =
* Prevent global Elementor button backgrounds from covering menu-row normal, hover, and active colors.

= 1.2.1 =
* Fix initialization of popup menus, cloned widgets, and reopened Elementor overlays.
* Animate vertical/mobile dropdown expansion and collapse using the existing animation duration; respect reduced motion.

= 1.2.0 =
* Add responsive horizontal / stacked vertical menu layout.
* Vertical dropdowns expand below the parent within the menu width; deeper levels retain drill-down navigation.

= 1.1.0 =
* Fix submenu focus transitions that could close dropdowns in sticky headers.
* Preserve hover-open dropdowns when their top-level button is clicked.
* Add Show top-level arrows switch; deeper arrows remain available.

= 1.0.0 =
* First GitHub release as Calico Drill Down Menu for Elementor, with native WordPress update support.

= 0.2.0 =
* Parent rows open submenus across their full width, including labels, images, icons, and arrows.
* Added View parent links inside submenus.
* Added phone, tablet, custom, and never-collapse settings.

= 0.1.0 =
* Initial local build with drill-down panels, icons and images, responsive styles, and keyboard navigation.
