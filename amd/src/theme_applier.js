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
 * Theme applier - applies accessibility settings to the DOM.
 *
 * @module     local_access/theme_applier
 * @copyright  2026 Tom
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define([], function() {

    let previewActive = false;
    let originalAttributes = {};

    /**
     * Apply accessibility preferences to the page.
     *
     * @param {Object} prefs Preferences object
     */
    const apply = (prefs) => {
        const html = document.documentElement;

        // Apply theme data attribute.
        if (prefs.theme && prefs.theme !== 'default') {
            html.setAttribute('data-accessibility-theme', prefs.theme);
        } else {
            html.removeAttribute('data-accessibility-theme');
        }

        // Dyslexia font.
        if (prefs.dyslexia_font) {
            html.setAttribute('data-accessibility-dyslexia', 'true');
        } else {
            html.removeAttribute('data-accessibility-dyslexia');
        }

        // Underline links.
        if (prefs.underline_links) {
            html.setAttribute('data-accessibility-underline-links', 'true');
        } else {
            html.removeAttribute('data-accessibility-underline-links');
        }

        // Enhanced focus.
        if (prefs.enhanced_focus) {
            html.setAttribute('data-accessibility-enhanced-focus', 'true');
        } else {
            html.removeAttribute('data-accessibility-enhanced-focus');
        }

        // Update inline styles for font size and line spacing.
        updateInlineStyles(prefs);
    };

    /**
     * Preview accessibility preferences (temporary, can be cleared).
     *
     * @param {Object} prefs Preferences object
     */
    const preview = (prefs) => {
        if (!previewActive) {
            // Store original attributes.
            const html = document.documentElement;
            originalAttributes = {
                theme: html.getAttribute('data-accessibility-theme'),
                dyslexia: html.getAttribute('data-accessibility-dyslexia'),
                underline: html.getAttribute('data-accessibility-underline-links'),
                focus: html.getAttribute('data-accessibility-enhanced-focus'),
            };
            previewActive = true;
        }

        // Apply preview.
        apply(prefs);
    };

    /**
     * Clear preview and restore original attributes.
     */
    const clearPreview = () => {
        if (!previewActive) {
            return;
        }

        const html = document.documentElement;

        // Restore original attributes.
        if (originalAttributes.theme) {
            html.setAttribute('data-accessibility-theme', originalAttributes.theme);
        } else {
            html.removeAttribute('data-accessibility-theme');
        }

        if (originalAttributes.dyslexia) {
            html.setAttribute('data-accessibility-dyslexia', originalAttributes.dyslexia);
        } else {
            html.removeAttribute('data-accessibility-dyslexia');
        }

        if (originalAttributes.underline) {
            html.setAttribute('data-accessibility-underline-links', originalAttributes.underline);
        } else {
            html.removeAttribute('data-accessibility-underline-links');
        }

        if (originalAttributes.focus) {
            html.setAttribute('data-accessibility-enhanced-focus', originalAttributes.focus);
        } else {
            html.removeAttribute('data-accessibility-enhanced-focus');
        }

        previewActive = false;
        originalAttributes = {};
    };

    /**
     * Update inline styles for font size and line spacing.
     *
     * @param {Object} prefs Preferences object
     */
    const updateInlineStyles = (prefs) => {
        let styleTag = document.getElementById('local-access-user-styles');

        if (!styleTag) {
            styleTag = document.createElement('style');
            styleTag.id = 'local-access-user-styles';
            document.head.appendChild(styleTag);
        }

        const cssRules = [];

        // Font size.
        const fontsizeMap = {
            'small': '0.875rem',
            'normal': '1rem',
            'large': '1.25rem',
            'extra-large': '1.5rem'
        };

        if (prefs.font_size && prefs.font_size !== 'normal') {
            cssRules.push(`html { font-size: ${fontsizeMap[prefs.font_size]}; }`);
        }

        // Line spacing.
        const linespacingMap = {
            'compact': '1.2',
            'normal': '1.5',
            'relaxed': '1.8',
            'extra-relaxed': '2.2'
        };

        if (prefs.line_spacing && prefs.line_spacing !== 'normal') {
            cssRules.push(`body { line-height: ${linespacingMap[prefs.line_spacing]}; }`);
        }

        styleTag.textContent = cssRules.join('\n');
    };

    return {
        apply: apply,
        preview: preview,
        clearPreview: clearPreview,
    };
});
