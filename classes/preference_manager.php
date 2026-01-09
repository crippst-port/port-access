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
 * Preference manager for accessibility options.
 *
 * @package     local_access
 * @copyright   2026 Tom
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_access;

defined('MOODLE_INTERNAL') || die();

/**
 * Manages user accessibility preferences.
 */
class preference_manager {

    /** Preference key prefix */
    const PREF_PREFIX = 'local_access_';

    /** Available preference keys */
    const PREFS = [
        'theme',
        'font_size',
        'line_spacing',
        'dyslexia_font',
        'underline_links',
        'enhanced_focus',
    ];

    /**
     * Get all accessibility preferences for a user.
     *
     * @param int|null $userid User ID (defaults to current user, null for guests checks session)
     * @return array Associative array of preferences
     */
    public static function get_all_preferences(?int $userid = null): array {
        global $USER;

        // If userid is explicitly null and user is guest, read from session.
        if ($userid === null && self::is_guest()) {
            return self::get_session_preferences();
        }

        // If no userid specified, use current user.
        if ($userid === null) {
            $userid = $USER->id;
        }

        $prefs = [];

        foreach (self::PREFS as $key) {
            $prefname = self::PREF_PREFIX . $key;
            $value = get_user_preferences($prefname, null, $userid);

            // Only include if set.
            if ($value !== null) {
                $prefs[$key] = $value;
            }
        }

        return $prefs;
    }

    /**
     * Set a single preference.
     *
     * @param string $key Preference key (without prefix)
     * @param mixed $value Preference value
     * @param int|null $userid User ID (null for guests uses session)
     * @return bool Success
     */
    public static function set_preference(string $key, $value, ?int $userid = null): bool {
        global $USER;

        if (!in_array($key, self::PREFS)) {
            return false;
        }

        // Validate value.
        if (!self::validate_preference($key, $value)) {
            return false;
        }

        // If userid is null and user is guest, store in session.
        if ($userid === null && self::is_guest()) {
            return self::set_session_preference($key, $value);
        }

        // If no userid specified, use current user.
        if ($userid === null) {
            $userid = $USER->id;
        }

        $prefname = self::PREF_PREFIX . $key;
        set_user_preference($prefname, $value, $userid);

        return true;
    }

    /**
     * Set multiple preferences at once.
     *
     * @param array $preferences Associative array of key => value
     * @param int|null $userid User ID (null for guests uses session)
     * @return array Array of results (key => bool)
     */
    public static function set_preferences(array $preferences, ?int $userid = null): array {
        $results = [];

        foreach ($preferences as $key => $value) {
            $results[$key] = self::set_preference($key, $value, $userid);
        }

        return $results;
    }

    /**
     * Reset all preferences to defaults.
     *
     * @param int|null $userid User ID (null for guests clears session)
     */
    public static function reset_all(?int $userid = null): void {
        global $USER, $SESSION;

        // If guest, clear session.
        if ($userid === null && self::is_guest()) {
            if (isset($SESSION->local_access)) {
                unset($SESSION->local_access);
            }
            return;
        }

        // If no userid specified, use current user.
        if ($userid === null) {
            $userid = $USER->id;
        }

        foreach (self::PREFS as $key) {
            $prefname = self::PREF_PREFIX . $key;
            unset_user_preference($prefname, $userid);
        }
    }

    /**
     * Validate a preference value.
     *
     * @param string $key Preference key
     * @param mixed $value Value to validate
     * @return bool Valid or not
     */
    protected static function validate_preference(string $key, $value): bool {
        switch ($key) {
            case 'theme':
                $allowed = ['default', 'high_contrast_dark', 'high_contrast_light',
                           'high_contrast_yellow', 'low_light', 'inverted'];
                return in_array($value, $allowed);

            case 'font_size':
                $allowed = ['small', 'normal', 'large', 'extra-large'];
                return in_array($value, $allowed);

            case 'line_spacing':
                $allowed = ['compact', 'normal', 'relaxed', 'extra-relaxed'];
                return in_array($value, $allowed);

            case 'dyslexia_font':
            case 'underline_links':
            case 'enhanced_focus':
                return is_bool($value) || $value === '0' || $value === '1' || $value === 0 || $value === 1;

            default:
                return false;
        }
    }

    /**
     * Get enabled themes from admin settings.
     *
     * @return array Array of enabled theme keys
     */
    public static function get_enabled_themes(): array {
        $config = get_config('local_access', 'enabled_themes');

        if (empty($config)) {
            // Default: all themes enabled.
            return ['default', 'high_contrast_dark', 'high_contrast_light',
                   'high_contrast_yellow', 'low_light', 'inverted'];
        }

        return explode(',', $config);
    }

    /**
     * Check if current user is a guest.
     *
     * @return bool True if guest user
     */
    public static function is_guest(): bool {
        return isguestuser() || !isloggedin();
    }

    /**
     * Get preferences from session (for guest users).
     *
     * @return array Array of preferences
     */
    protected static function get_session_preferences(): array {
        global $SESSION;

        if (!isset($SESSION->local_access) || !is_array($SESSION->local_access)) {
            return [];
        }

        return $SESSION->local_access;
    }

    /**
     * Set a preference in session (for guest users).
     *
     * @param string $key Preference key
     * @param mixed $value Preference value
     * @return bool Success
     */
    protected static function set_session_preference(string $key, $value): bool {
        global $SESSION;

        if (!isset($SESSION->local_access)) {
            $SESSION->local_access = [];
        }

        $SESSION->local_access[$key] = $value;

        return true;
    }
}
