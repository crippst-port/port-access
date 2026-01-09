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
 * Hook callback implementations.
 *
 * @package     local_access
 * @copyright   2026 Tom
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_access;

use core\hook\output\before_standard_top_of_body_html_generation;
use core\hook\output\before_html_attributes;
use core\hook\output\before_standard_head_html_generation;

/**
 * Hook callbacks for injecting accessibility features.
 */
class hook_callbacks {

    /**
     * Inject accessibility toolbar button.
     *
     * @param before_standard_top_of_body_html_generation $hook Hook instance
     */
    public static function inject_toolbar(before_standard_top_of_body_html_generation $hook): void {
        global $PAGE, $USER, $OUTPUT;

        // Check if plugin is enabled.
        $enabled = get_config('local_access', 'enabled');
        if (empty($enabled)) {
            return;
        }

        // Check if should show for guests.
        $showforguests = get_config('local_access', 'show_for_guests');
        if (preference_manager::is_guest() && empty($showforguests)) {
            return;
        }

        // Don't show on login page or during installation.
        if ($PAGE->pagelayout === 'login' || during_initial_install()) {
            return;
        }

        // Initialize the JS module and load required strings.
        $PAGE->requires->strings_for_js([
            'modal_title',
            'theme_default',
            'theme_hc_dark',
            'theme_hc_light',
            'theme_hc_yellow',
            'theme_low_light',
            'theme_inverted',
            'fontsize_small',
            'fontsize_normal',
            'fontsize_large',
            'fontsize_xlarge',
            'linespacing_compact',
            'linespacing_normal',
            'linespacing_relaxed',
            'linespacing_xrelaxed',
        ], 'local_access');
        $PAGE->requires->js_call_amd('local_access/accessibility_manager', 'init');

        // Render toolbar button.
        $templatecontext = [
            'userid' => $USER->id ?? 0,
        ];

        $html = $OUTPUT->render_from_template('local_access/toolbar_button', $templatecontext);
        $hook->add_html($html);
    }

    /**
     * Add theme data attributes to <html> tag.
     *
     * @param before_html_attributes $hook Hook instance
     */
    public static function add_theme_attributes(before_html_attributes $hook): void {
        global $USER;

        // Check if plugin is enabled.
        $enabled = get_config('local_access', 'enabled');
        if (empty($enabled)) {
            return;
        }

        // Check if should show for guests.
        $showforguests = get_config('local_access', 'show_for_guests');
        if (preference_manager::is_guest() && empty($showforguests)) {
            return;
        }

        $prefs = preference_manager::get_all_preferences();

        // Add theme attribute.
        if (!empty($prefs['theme']) && $prefs['theme'] !== 'default') {
            $hook->add_attribute('data-accessibility-theme', $prefs['theme']);
        }

        // Add dyslexia font flag.
        if (!empty($prefs['dyslexia_font']) && $prefs['dyslexia_font'] != '0') {
            $hook->add_attribute('data-accessibility-dyslexia', 'true');
        }

        // Add link underline flag.
        if (!empty($prefs['underline_links']) && $prefs['underline_links'] != '0') {
            $hook->add_attribute('data-accessibility-underline-links', 'true');
        }

        // Add focus indicator flag.
        if (!empty($prefs['enhanced_focus']) && $prefs['enhanced_focus'] != '0') {
            $hook->add_attribute('data-accessibility-enhanced-focus', 'true');
        }
    }

    /**
     * Inject user-specific CSS overrides in <head>.
     *
     * @param before_standard_head_html_generation $hook Hook instance
     */
    public static function inject_user_styles(before_standard_head_html_generation $hook): void {
        global $USER;

        // Check if plugin is enabled.
        $enabled = get_config('local_access', 'enabled');
        if (empty($enabled)) {
            return;
        }

        // Check if should show for guests.
        $showforguests = get_config('local_access', 'show_for_guests');
        if (preference_manager::is_guest() && empty($showforguests)) {
            return;
        }

        $prefs = preference_manager::get_all_preferences();

        // Build inline CSS for numeric values (font size, line spacing).
        $cssrules = [];

        // Font size (using rem units).
        $fontsizemap = [
            'small' => '0.875rem',
            'normal' => '1rem',
            'large' => '1.25rem',
            'extra-large' => '1.5rem',
        ];
        if (!empty($prefs['font_size']) && $prefs['font_size'] !== 'normal') {
            $size = $fontsizemap[$prefs['font_size']] ?? '1rem';
            $cssrules[] = "html { font-size: {$size}; }";
        }

        // Line spacing (using em units).
        $linespacingmap = [
            'compact' => '1.2',
            'normal' => '1.5',
            'relaxed' => '1.8',
            'extra-relaxed' => '2.2',
        ];
        if (!empty($prefs['line_spacing']) && $prefs['line_spacing'] !== 'normal') {
            $spacing = $linespacingmap[$prefs['line_spacing']] ?? '1.5';
            $cssrules[] = "body { line-height: {$spacing}; }";
        }

        // Add custom CSS from admin settings.
        $customcss = get_config('local_access', 'custom_css');
        if (!empty($customcss)) {
            $cssrules[] = $customcss;
        }

        // Output inline style tag.
        if (!empty($cssrules)) {
            $css = implode("\n", $cssrules);
            $html = "<style id=\"local-access-user-styles\">\n{$css}\n</style>\n";
            $hook->add_html($html);
        }
    }
}
