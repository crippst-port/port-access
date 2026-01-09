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
 * Tab manager - handles vertical tab navigation with ARIA pattern.
 *
 * @module     local_access/tab_manager
 * @copyright  2026 Tom
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define([], function() {

    let tabs = [];
    let panels = [];

    /**
     * Initialize tab navigation.
     *
     * @param {HTMLElement} modalElement The modal DOM element
     */
    const init = (modalElement) => {
        tabs = Array.from(modalElement.querySelectorAll('[role="tab"]'));
        panels = Array.from(modalElement.querySelectorAll('[role="tabpanel"]'));

        if (tabs.length === 0 || panels.length === 0) {
            return;
        }

        // Set up click handlers.
        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => {
                switchTab(index);
            });
        });

        // Set up keyboard navigation.
        tabs.forEach((tab, index) => {
            tab.addEventListener('keydown', (e) => {
                handleTabKeydown(e, index);
            });
        });
    };

    /**
     * Switch to a specific tab.
     *
     * @param {Number} index Tab index
     */
    const switchTab = (index) => {
        if (index < 0 || index >= tabs.length) {
            return;
        }

        // Deactivate all tabs.
        tabs.forEach((tab) => {
            tab.setAttribute('aria-selected', 'false');
            tab.setAttribute('tabindex', '-1');
        });

        // Hide all panels.
        panels.forEach((panel) => {
            panel.setAttribute('hidden', '');
        });

        // Activate selected tab.
        tabs[index].setAttribute('aria-selected', 'true');
        tabs[index].setAttribute('tabindex', '0');
        tabs[index].focus();

        // Show selected panel.
        panels[index].removeAttribute('hidden');
    };

    /**
     * Handle keyboard navigation within tabs.
     *
     * @param {KeyboardEvent} e The keyboard event
     * @param {Number} currentIndex Current tab index
     */
    const handleTabKeydown = (e, currentIndex) => {
        let newIndex = currentIndex;

        switch (e.key) {
            case 'ArrowLeft':
            case 'ArrowUp':
                e.preventDefault();
                newIndex = currentIndex - 1;
                if (newIndex < 0) {
                    newIndex = tabs.length - 1;
                }
                switchTab(newIndex);
                break;

            case 'ArrowRight':
            case 'ArrowDown':
                e.preventDefault();
                newIndex = currentIndex + 1;
                if (newIndex >= tabs.length) {
                    newIndex = 0;
                }
                switchTab(newIndex);
                break;

            case 'Home':
                e.preventDefault();
                switchTab(0);
                break;

            case 'End':
                e.preventDefault();
                switchTab(tabs.length - 1);
                break;

            case 'Enter':
            case ' ':
                e.preventDefault();
                switchTab(currentIndex);
                break;
        }
    };

    return {
        init: init,
        switchTab: switchTab,
    };
});
