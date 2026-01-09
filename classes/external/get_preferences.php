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
 * External API to get accessibility preferences.
 *
 * @package     local_access
 * @copyright   2026 Tom
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_access\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;
use local_access\preference_manager;

/**
 * External API to get user accessibility preferences.
 */
class get_preferences extends external_api {

    /**
     * Describes the parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters() {
        return new external_function_parameters([]);
    }

    /**
     * Describes the return value.
     *
     * @return external_single_structure
     */
    public static function execute_returns() {
        return new external_single_structure([
            'theme' => new external_value(PARAM_TEXT, 'Theme name', VALUE_DEFAULT, 'default'),
            'font_size' => new external_value(PARAM_TEXT, 'Font size', VALUE_DEFAULT, 'normal'),
            'line_spacing' => new external_value(PARAM_TEXT, 'Line spacing', VALUE_DEFAULT, 'normal'),
            'dyslexia_font' => new external_value(PARAM_BOOL, 'Dyslexia font enabled', VALUE_DEFAULT, false),
            'underline_links' => new external_value(PARAM_BOOL, 'Underline links', VALUE_DEFAULT, false),
            'enhanced_focus' => new external_value(PARAM_BOOL, 'Enhanced focus indicators', VALUE_DEFAULT, false),
            'enabled_themes' => new external_value(PARAM_RAW, 'JSON array of enabled themes'),
            'is_guest' => new external_value(PARAM_BOOL, 'Is guest user'),
            'dyslexia_enabled' => new external_value(PARAM_BOOL, 'Is dyslexia font feature enabled'),
            'success' => new external_value(PARAM_BOOL, 'Operation success'),
        ]);
    }

    /**
     * Get preferences for current user.
     *
     * @return array Preferences data
     */
    public static function execute(): array {
        global $USER;

        // Validate context.
        $context = \context_system::instance();
        self::validate_context($context);

        // Get preferences.
        $prefs = preference_manager::get_all_preferences();
        $enabledthemes = preference_manager::get_enabled_themes();
        $isguest = preference_manager::is_guest();
        $dyslexiaenabled = (bool)get_config('local_access', 'enable_dyslexia_font');

        // Set defaults for missing values.
        $result = [
            'theme' => $prefs['theme'] ?? 'default',
            'font_size' => $prefs['font_size'] ?? 'normal',
            'line_spacing' => $prefs['line_spacing'] ?? 'normal',
            'dyslexia_font' => isset($prefs['dyslexia_font']) ? (bool)$prefs['dyslexia_font'] : false,
            'underline_links' => isset($prefs['underline_links']) ? (bool)$prefs['underline_links'] : false,
            'enhanced_focus' => isset($prefs['enhanced_focus']) ? (bool)$prefs['enhanced_focus'] : false,
            'enabled_themes' => json_encode($enabledthemes),
            'is_guest' => $isguest,
            'dyslexia_enabled' => $dyslexiaenabled,
            'success' => true,
        ];

        return $result;
    }
}
