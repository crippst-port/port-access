<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Plugin strings are defined here.
 *
 * @package     local_access
 * @copyright   2026 Tom
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Accessibility Options';

// Toolbar.
$string['toolbar_label'] = 'Accessibility toolbar';
$string['open_settings'] = 'Open accessibility settings';

// Modal.
$string['modal_title'] = 'Accessibility Settings';

// Tab labels.
$string['tab_colors'] = 'Color & Contrast';
$string['tab_text'] = 'Text & Spacing';
$string['tab_features'] = 'Special Features';

// Settings labels and help.
$string['setting_theme_label'] = 'Color Theme';
$string['setting_theme_help'] = 'Choose a high-contrast theme that makes text easier to read.';

$string['setting_fontsize_label'] = 'Font Size';
$string['setting_fontsize_help'] = 'Adjust the size of text across the site.';

$string['setting_linespacing_label'] = 'Line Spacing';
$string['setting_linespacing_help'] = 'Adjust the space between lines of text for easier reading.';

$string['setting_dyslexia_label'] = 'Use dyslexia-friendly font';
$string['setting_dyslexia_help'] = 'Applies the OpenDyslexic font, designed to make reading easier for people with dyslexia.';

$string['setting_underline_label'] = 'Underline all links';
$string['setting_underline_help'] = 'Makes links more visible by underlining them.';

$string['setting_focus_label'] = 'Enhanced focus indicators';
$string['setting_focus_help'] = 'Adds more visible outlines when navigating with the keyboard.';

// Themes.
$string['theme_default'] = 'Default';
$string['theme_hc_dark'] = 'High Contrast Dark';
$string['theme_hc_light'] = 'High Contrast Light';
$string['theme_hc_yellow'] = 'High Contrast Yellow';
$string['theme_low_light'] = 'Low Light';
$string['theme_inverted'] = 'Inverted Colors';

// Font sizes.
$string['fontsize_small'] = 'Small';
$string['fontsize_normal'] = 'Normal';
$string['fontsize_large'] = 'Large';
$string['fontsize_xlarge'] = 'Extra Large';

// Line spacing.
$string['linespacing_compact'] = 'Compact';
$string['linespacing_normal'] = 'Normal';
$string['linespacing_relaxed'] = 'Relaxed';
$string['linespacing_xrelaxed'] = 'Extra Relaxed';

// Actions.
$string['reset_to_defaults'] = 'Reset to defaults';
$string['save_success'] = 'Accessibility preferences saved successfully';
$string['save_error'] = 'Error saving preferences. Please try again.';
$string['reset_success'] = 'Preferences reset to defaults';

// Privacy.
$string['privacy:metadata'] = 'The Accessibility Options plugin stores user preferences for accessibility features.';
$string['privacy:metadata:pref:theme'] = 'User\'s preferred color theme';
$string['privacy:metadata:pref:font_size'] = 'User\'s preferred font size';
$string['privacy:metadata:pref:line_spacing'] = 'User\'s preferred line spacing';
$string['privacy:metadata:pref:dyslexia_font'] = 'Whether user has enabled dyslexia-friendly font';
$string['privacy:metadata:pref:underline_links'] = 'Whether user has enabled link underlining';
$string['privacy:metadata:pref:enhanced_focus'] = 'Whether user has enabled enhanced focus indicators';

// Admin settings.
$string['settings_heading'] = 'Accessibility Options Settings';
$string['enabled'] = 'Enable accessibility toolbar';
$string['enabled_desc'] = 'Show the accessibility toolbar button on all pages (enabled by default, admin killswitch)';
$string['show_for_guests'] = 'Show for guest users';
$string['show_for_guests_desc'] = 'Allow guest users to use accessibility options (preferences stored in session)';
$string['enabled_themes'] = 'Enabled themes';
$string['enabled_themes_desc'] = 'Select which themes users can choose from';
$string['enable_dyslexia_font'] = 'Enable dyslexia font';
$string['enable_dyslexia_font_desc'] = 'Allow users to select OpenDyslexic font (requires font file)';
$string['custom_css'] = 'Custom CSS';
$string['custom_css_desc'] = 'Additional CSS rules to apply with accessibility themes';
