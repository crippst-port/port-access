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
 * Main accessibility manager - handles toolbar, modal, and scroll behavior.
 *
 * @module     local_access/accessibility_manager
 * @copyright  2026 Tom
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define(['jquery', 'core/modal_factory', 'core/modal_events', 'core/templates', 'core/notification',
        'local_access/preference_handler', 'local_access/theme_applier', 'local_access/tab_manager'],
function($, ModalFactory, ModalEvents, Templates, Notification, PreferenceHandler, ThemeApplier, TabManager) {

    let modalInstance = null;
    let lastScrollY = 0;
    let ticking = false;

    /**
     * Initialize the accessibility manager.
     */
    const init = () => {
        const toolbarButton = document.getElementById('local-access-toolbar-button');

        if (!toolbarButton) {
            return;
        }

        // Open modal on button click.
        toolbarButton.addEventListener('click', async(e) => {
            e.preventDefault();
            await openSettingsModal();
        });

        // Keyboard shortcut: Alt + A.
        document.addEventListener('keydown', (e) => {
            if (e.altKey && e.key.toLowerCase() === 'a') {
                e.preventDefault();
                openSettingsModal();
            }
        });

        // Initialize scroll behavior (mobile only).
        if (window.innerWidth < 768) {
            initScrollBehavior();
        }

        // Re-initialize scroll behavior on resize.
        window.addEventListener('resize', () => {
            if (window.innerWidth < 768) {
                initScrollBehavior();
            } else {
                // Ensure toolbar is visible on desktop.
                const toolbar = document.querySelector('.local-access-toolbar');
                if (toolbar) {
                    toolbar.classList.remove('hidden');
                }
            }
        });
    };

    /**
     * Initialize scroll behavior for auto-hiding toolbar on mobile.
     */
    const initScrollBehavior = () => {
        const toolbar = document.querySelector('.local-access-toolbar');
        if (!toolbar) {
            return;
        }

        lastScrollY = window.scrollY;

        window.addEventListener('scroll', () => {
            if (!ticking) {
                window.requestAnimationFrame(() => {
                    handleScroll(toolbar);
                    ticking = false;
                });
                ticking = true;
            }
        });
    };

    /**
     * Handle scroll event to show/hide toolbar.
     *
     * @param {HTMLElement} toolbar The toolbar element
     */
    const handleScroll = (toolbar) => {
        const currentScrollY = window.scrollY;

        // Only apply on mobile.
        if (window.innerWidth >= 768) {
            return;
        }

        // Threshold: 50px scroll distance.
        if (Math.abs(currentScrollY - lastScrollY) < 50) {
            return;
        }

        if (currentScrollY > lastScrollY && currentScrollY > 100) {
            // Scrolling down - hide toolbar.
            toolbar.classList.add('hidden');
        } else {
            // Scrolling up - show toolbar.
            toolbar.classList.remove('hidden');
        }

        lastScrollY = currentScrollY;
    };

    /**
     * Open the accessibility settings modal.
     */
    const openSettingsModal = async() => {
        try {
            // Load current preferences.
            const prefs = await PreferenceHandler.getPreferences();

            // Prepare template context.
            const context = buildModalContext(prefs);

            // Render modal body.
            const bodyHtml = await Templates.render('local_access/settings_modal', context);

            // Create modal.
            modalInstance = await ModalFactory.create({
                type: ModalFactory.types.SAVE_CANCEL,
                title: M.util.get_string('modal_title', 'local_access'),
                body: bodyHtml,
                large: true,
            });

            // Set up event listeners.
            setupModalEvents(modalInstance);

            // Show modal.
            modalInstance.show();

        } catch (error) {
            Notification.exception(error);
        }
    };

    /**
     * Set up modal event listeners.
     *
     * @param {Modal} modal The modal instance
     */
    const setupModalEvents = (modal) => {
        const root = modal.getRoot();

        // Initialize tab manager.
        root.on(ModalEvents.shown, () => {
            TabManager.init(root[0]);
        });

        // Save button.
        root.on(ModalEvents.save, async(e) => {
            e.preventDefault();
            await savePreferences(modal);
        });

        // Cancel button.
        root.on(ModalEvents.cancel, () => {
            ThemeApplier.clearPreview();
        });

        // Hidden event (cleanup).
        root.on(ModalEvents.hidden, () => {
            ThemeApplier.clearPreview();
            modal.destroy();
        });

        // Real-time preview on change.
        root.on('change', '[name^="access-"]', () => {
            const formData = collectFormData(root[0]);
            ThemeApplier.preview(formData);
        });

        // Reset button.
        root.on('click', '[data-action="reset-preferences"]', async(e) => {
            e.preventDefault();
            await resetPreferences(modal);
        });
    };

    /**
     * Save preferences via AJAX.
     *
     * @param {Modal} modal The modal instance
     */
    const savePreferences = async(modal) => {
        const root = modal.getRoot();
        const formData = collectFormData(root[0]);

        try {
            const result = await PreferenceHandler.savePreferences(formData);

            if (result.success) {
                ThemeApplier.apply(formData);
                await Notification.addNotification({
                    message: result.message,
                    type: 'success'
                });
                modal.hide();
                // Reload page to apply changes.
                window.location.reload();
            } else {
                await Notification.addNotification({
                    message: result.message,
                    type: 'error'
                });
            }
        } catch (error) {
            Notification.exception(error);
        }
    };

    /**
     * Reset preferences to defaults.
     *
     * @param {Modal} modal The modal instance
     */
    const resetPreferences = async(modal) => {
        try {
            const result = await PreferenceHandler.resetPreferences();

            if (result.success) {
                await Notification.addNotification({
                    message: result.message,
                    type: 'success'
                });
                modal.hide();
                // Reload page to clear preferences.
                window.location.reload();
            }
        } catch (error) {
            Notification.exception(error);
        }
    };

    /**
     * Collect form data from the modal.
     *
     * @param {HTMLElement} modalElement The modal DOM element
     * @return {Object} Form data object
     */
    const collectFormData = (modalElement) => {
        const theme = modalElement.querySelector('input[name="access-theme"]:checked')?.value || 'default';
        const fontSize = modalElement.querySelector('#access-font-size')?.value || 'normal';
        const lineSpacing = modalElement.querySelector('#access-line-spacing')?.value || 'normal';
        const dyslexiaFont = modalElement.querySelector('#access-dyslexia-font')?.checked || false;
        const underlineLinks = modalElement.querySelector('#access-underline-links')?.checked || false;
        const enhancedFocus = modalElement.querySelector('#access-enhanced-focus')?.checked || false;

        return {
            theme,
            font_size: fontSize,
            line_spacing: lineSpacing,
            dyslexia_font: dyslexiaFont,
            underline_links: underlineLinks,
            enhanced_focus: enhancedFocus,
        };
    };

    /**
     * Build template context for the modal.
     *
     * @param {Object} prefs Current preferences
     * @return {Object} Template context
     */
    const buildModalContext = (prefs) => {
        // Parse enabled themes.
        let enabledThemes = ['default', 'high_contrast_dark', 'high_contrast_light',
                             'high_contrast_yellow', 'low_light', 'inverted'];
        if (prefs.enabled_themes) {
            try {
                enabledThemes = JSON.parse(prefs.enabled_themes);
            } catch (e) {
                // Use default.
            }
        }

        // Build themes array.
        const themes = [
            {key: 'default', name: M.util.get_string('theme_default', 'local_access')},
            {key: 'high_contrast_dark', name: M.util.get_string('theme_hc_dark', 'local_access')},
            {key: 'high_contrast_light', name: M.util.get_string('theme_hc_light', 'local_access')},
            {key: 'high_contrast_yellow', name: M.util.get_string('theme_hc_yellow', 'local_access')},
            {key: 'low_light', name: M.util.get_string('theme_low_light', 'local_access')},
            {key: 'inverted', name: M.util.get_string('theme_inverted', 'local_access')},
        ];

        // Mark selected theme and enabled status.
        themes.forEach(t => {
            t.selected = (t.key === prefs.theme);
            t.enabled = enabledThemes.includes(t.key);
        });

        // Font sizes.
        const fontsizes = [
            {key: 'small', name: M.util.get_string('fontsize_small', 'local_access'),
             selected: prefs.font_size === 'small'},
            {key: 'normal', name: M.util.get_string('fontsize_normal', 'local_access'),
             selected: prefs.font_size === 'normal'},
            {key: 'large', name: M.util.get_string('fontsize_large', 'local_access'),
             selected: prefs.font_size === 'large'},
            {key: 'extra-large', name: M.util.get_string('fontsize_xlarge', 'local_access'),
             selected: prefs.font_size === 'extra-large'},
        ];

        // Line spacings.
        const linespacings = [
            {key: 'compact', name: M.util.get_string('linespacing_compact', 'local_access'),
             selected: prefs.line_spacing === 'compact'},
            {key: 'normal', name: M.util.get_string('linespacing_normal', 'local_access'),
             selected: prefs.line_spacing === 'normal'},
            {key: 'relaxed', name: M.util.get_string('linespacing_relaxed', 'local_access'),
             selected: prefs.line_spacing === 'relaxed'},
            {key: 'extra-relaxed', name: M.util.get_string('linespacing_xrelaxed', 'local_access'),
             selected: prefs.line_spacing === 'extra-relaxed'},
        ];

        return {
            themes,
            fontsizes,
            linespacings,
            currentPrefs: prefs,
            dyslexiaEnabled: prefs.dyslexia_enabled || false,
        };
    };

    return {
        init: init
    };
});
