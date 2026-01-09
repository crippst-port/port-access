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
 * Privacy provider for GDPR compliance.
 *
 * @package     local_access
 * @copyright   2026 Tom
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_access\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\writer;
use core_privacy\local\request\user_preference_provider;

/**
 * Privacy provider that declares user data stored by the plugin.
 */
class provider implements
    \core_privacy\local\metadata\provider,
    user_preference_provider {

    /**
     * Return metadata about the user data stored by the plugin.
     *
     * @param collection $collection The collection to add metadata to
     * @return collection The updated collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_user_preference('local_access_theme',
            'privacy:metadata:pref:theme');
        $collection->add_user_preference('local_access_font_size',
            'privacy:metadata:pref:font_size');
        $collection->add_user_preference('local_access_line_spacing',
            'privacy:metadata:pref:line_spacing');
        $collection->add_user_preference('local_access_dyslexia_font',
            'privacy:metadata:pref:dyslexia_font');
        $collection->add_user_preference('local_access_underline_links',
            'privacy:metadata:pref:underline_links');
        $collection->add_user_preference('local_access_enhanced_focus',
            'privacy:metadata:pref:enhanced_focus');

        return $collection;
    }

    /**
     * Export all user preferences for the plugin.
     *
     * @param int $userid The user ID to export preferences for
     */
    public static function export_user_preferences(int $userid) {
        $prefs = \local_access\preference_manager::get_all_preferences($userid);

        foreach ($prefs as $key => $value) {
            $prefname = 'local_access_' . $key;
            writer::export_user_preference(
                'local_access',
                $prefname,
                $value,
                get_string("privacy:metadata:pref:{$key}", 'local_access')
            );
        }
    }
}
