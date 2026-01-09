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
 * External API to save accessibility preferences.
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
 * External API to save user accessibility preferences.
 */
class save_preferences extends external_api {

    /**
     * Describes the parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters() {
        return new external_function_parameters([
            'theme' => new external_value(PARAM_TEXT, 'Theme name', VALUE_DEFAULT, 'default'),
            'font_size' => new external_value(PARAM_TEXT, 'Font size', VALUE_DEFAULT, 'normal'),
            'line_spacing' => new external_value(PARAM_TEXT, 'Line spacing', VALUE_DEFAULT, 'normal'),
            'dyslexia_font' => new external_value(PARAM_BOOL, 'Dyslexia font enabled', VALUE_DEFAULT, false),
            'underline_links' => new external_value(PARAM_BOOL, 'Underline links', VALUE_DEFAULT, false),
            'enhanced_focus' => new external_value(PARAM_BOOL, 'Enhanced focus', VALUE_DEFAULT, false),
        ]);
    }

    /**
     * Describes the return value.
     *
     * @return external_single_structure
     */
    public static function execute_returns() {
        return new external_single_structure([
            'success' => new external_value(PARAM_BOOL, 'Operation success'),
            'message' => new external_value(PARAM_TEXT, 'Status message'),
            'errors' => new external_value(PARAM_RAW, 'JSON array of errors', VALUE_OPTIONAL),
        ]);
    }

    /**
     * Save preferences for current user.
     *
     * @param string $theme Theme name
     * @param string $fontsize Font size
     * @param string $linespacing Line spacing
     * @param bool $dyslexiafont Dyslexia font enabled
     * @param bool $underlinelinks Underline links
     * @param bool $enhancedfocus Enhanced focus
     * @return array Result data
     */
    public static function execute(
        string $theme,
        string $fontsize,
        string $linespacing,
        bool $dyslexiafont,
        bool $underlinelinks,
        bool $enhancedfocus
    ): array {
        global $USER;

        // Validate context.
        $context = \context_system::instance();
        self::validate_context($context);

        // Validate parameters.
        $params = self::validate_parameters(self::execute_parameters(), [
            'theme' => $theme,
            'font_size' => $fontsize,
            'line_spacing' => $linespacing,
            'dyslexia_font' => $dyslexiafont,
            'underline_links' => $underlinelinks,
            'enhanced_focus' => $enhancedfocus,
        ]);

        // Save preferences.
        $results = preference_manager::set_preferences($params);

        // Check for errors.
        $errors = array_filter($results, function($v) {
            return $v === false;
        });

        if (!empty($errors)) {
            return [
                'success' => false,
                'message' => get_string('save_error', 'local_access'),
                'errors' => json_encode(array_keys($errors)),
            ];
        }

        return [
            'success' => true,
            'message' => get_string('save_success', 'local_access'),
        ];
    }
}
