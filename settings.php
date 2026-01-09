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
 * Plugin administration pages are defined here.
 *
 * @package     local_access
 * @copyright   2026 Tom
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_access', get_string('pluginname', 'local_access'));

    // Enable/disable plugin.
    $settings->add(new admin_setting_configcheckbox(
        'local_access/enabled',
        get_string('enabled', 'local_access'),
        get_string('enabled_desc', 'local_access'),
        1
    ));

    // Show for guests.
    $settings->add(new admin_setting_configcheckbox(
        'local_access/show_for_guests',
        get_string('show_for_guests', 'local_access'),
        get_string('show_for_guests_desc', 'local_access'),
        1
    ));

    // Enabled themes (multi-select).
    $themes = [
        'high_contrast_dark' => get_string('theme_hc_dark', 'local_access'),
        'high_contrast_light' => get_string('theme_hc_light', 'local_access'),
        'high_contrast_yellow' => get_string('theme_hc_yellow', 'local_access'),
        'low_light' => get_string('theme_low_light', 'local_access'),
        'inverted' => get_string('theme_inverted', 'local_access'),
    ];

    $settings->add(new admin_setting_configmultiselect(
        'local_access/enabled_themes',
        get_string('enabled_themes', 'local_access'),
        get_string('enabled_themes_desc', 'local_access'),
        array_keys($themes),
        $themes
    ));

    // Enable dyslexia font.
    $settings->add(new admin_setting_configcheckbox(
        'local_access/enable_dyslexia_font',
        get_string('enable_dyslexia_font', 'local_access'),
        get_string('enable_dyslexia_font_desc', 'local_access'),
        1
    ));

    // Custom CSS.
    $settings->add(new admin_setting_configtextarea(
        'local_access/custom_css',
        get_string('custom_css', 'local_access'),
        get_string('custom_css_desc', 'local_access'),
        '',
        PARAM_RAW
    ));

    $ADMIN->add('localplugins', $settings);
}
