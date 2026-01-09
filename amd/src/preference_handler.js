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
 * Preference handler - manages AJAX calls and session storage for guests.
 *
 * @module     local_access/preference_handler
 * @copyright  2026 Tom
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define(['core/ajax'], function(Ajax) {

    let cachedPrefs = null;

    /**
     * Get user preferences.
     *
     * @return {Promise} Promise resolving to preferences object
     */
    const getPreferences = async() => {
        if (cachedPrefs) {
            return cachedPrefs;
        }

        try {
            const result = await Ajax.call([{
                methodname: 'local_access_get_preferences',
                args: {}
            }])[0];

            cachedPrefs = result;

            // For guests, also store in localStorage as backup.
            if (result.is_guest) {
                try {
                    localStorage.setItem('local_access_prefs', JSON.stringify(result));
                } catch (e) {
                    // localStorage might be disabled, ignore.
                }
            }

            return result;
        } catch (error) {
            // If AJAX fails and we're a guest, try localStorage.
            try {
                const stored = localStorage.getItem('local_access_prefs');
                if (stored) {
                    return JSON.parse(stored);
                }
            } catch (e) {
                // Ignore localStorage errors.
            }

            // Return defaults.
            return {
                theme: 'default',
                font_size: 'normal',
                line_spacing: 'normal',
                dyslexia_font: false,
                underline_links: false,
                enhanced_focus: false,
                enabled_themes: JSON.stringify(['default', 'high_contrast_dark', 'high_contrast_light',
                                                'high_contrast_yellow', 'low_light', 'inverted']),
                is_guest: true,
                dyslexia_enabled: true,
                success: true,
            };
        }
    };

    /**
     * Save user preferences.
     *
     * @param {Object} prefs Preferences object
     * @return {Promise} Promise resolving to result object
     */
    const savePreferences = async(prefs) => {
        try {
            const result = await Ajax.call([{
                methodname: 'local_access_save_preferences',
                args: prefs
            }])[0];

            // Update cache on success.
            if (result.success) {
                cachedPrefs = {...cachedPrefs, ...prefs};

                // For guests, also update localStorage.
                if (cachedPrefs && cachedPrefs.is_guest) {
                    try {
                        localStorage.setItem('local_access_prefs', JSON.stringify(cachedPrefs));
                    } catch (e) {
                        // Ignore localStorage errors.
                    }
                }
            }

            return result;
        } catch (error) {
            return {
                success: false,
                message: 'Error saving preferences: ' + error.message,
            };
        }
    };

    /**
     * Reset preferences to defaults.
     *
     * @return {Promise} Promise resolving to result object
     */
    const resetPreferences = async() => {
        try {
            const result = await Ajax.call([{
                methodname: 'local_access_reset_preferences',
                args: {}
            }])[0];

            // Clear cache.
            cachedPrefs = null;

            // Clear localStorage for guests.
            try {
                localStorage.removeItem('local_access_prefs');
            } catch (e) {
                // Ignore localStorage errors.
            }

            return result;
        } catch (error) {
            return {
                success: false,
                message: 'Error resetting preferences: ' + error.message,
            };
        }
    };

    return {
        getPreferences: getPreferences,
        savePreferences: savePreferences,
        resetPreferences: resetPreferences,
    };
});
