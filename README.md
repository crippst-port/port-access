# Moodle Accessibility Options Plugin

A production-ready Moodle local plugin providing comprehensive accessibility features for all users, including guests.

## Features

### Color Themes
- **Default** - No changes to theme colors
- **High Contrast Dark** - Black background with white text (21:1 contrast ratio)
- **High Contrast Light** - White background with black text (21:1 contrast ratio)
- **High Contrast Yellow** - Yellow background with black text (19:1 contrast ratio)
- **Low Light** - Dark grey background for reduced eye strain (7:1 contrast ratio)
- **Inverted** - Inverts all colors using CSS filters

### Typography
- **Font Size Adjustment** - Small, Normal, Large, Extra Large
- **Line Spacing** - Compact, Normal, Relaxed, Extra Relaxed
- **Dyslexia-Friendly Font** - OpenDyslexic font option

### Visual Aids
- **Underline All Links** - Makes links more visible
- **Enhanced Focus Indicators** - 3px yellow outlines for keyboard navigation

### User Interface
- **Floating Toolbar Button** - Always accessible in top-right corner
- **Auto-Hide on Mobile** - Button hides when scrolling down, shows when scrolling up
- **Tabbed Modal** - Organized settings in vertical tabs
- **Real-Time Preview** - See changes instantly before saving
- **Keyboard Accessible** - Alt+A shortcut, full keyboard navigation
- **Guest Support** - Works for logged-in users and guests

## Installation

### Method 1: Git Clone
```bash
cd /path/to/moodle/local/
git clone https://github.com/your-repo/moodle-local_access.git access
cd access
```

### Method 2: Manual Download
1. Download the plugin ZIP file
2. Extract to `/path/to/moodle/local/access/`
3. Ensure directory name is exactly `access`

### Install OpenDyslexic Font (Optional)
1. Download from https://opendyslexic.org/
2. Convert TTF/OTF to WOFF2 format
3. Place files in `/local/access/pix/fonts/`:
   - `OpenDyslexic-Regular.woff2`
   - `OpenDyslexic-Bold.woff2`

See `/local/access/pix/fonts/README.txt` for details.

### Complete Installation
1. Navigate to Site Administration → Notifications
2. Click "Upgrade Moodle database now"
3. Plugin will be installed and enabled by default

## Configuration

Navigate to: **Site Administration → Plugins → Local plugins → Accessibility Options**

### Available Settings

1. **Enable accessibility toolbar**
   - Master on/off switch
   - Default: Enabled

2. **Show for guest users**
   - Allow guests to use features (session storage)
   - Default: Enabled

3. **Enabled themes**
   - Select which color themes users can access
   - Default: All themes enabled

4. **Enable dyslexia font**
   - Requires font files (see Installation)
   - Default: Enabled

5. **Custom CSS**
   - Add institutional CSS overrides
   - Advanced users only

## Usage

### For Users

#### Opening Settings
- Click the accessibility button (universal access icon) in top-right corner
- Or press **Alt+A** keyboard shortcut

#### Changing Settings
1. Click through the three tabs:
   - **Color & Contrast** - Choose a color theme
   - **Text & Spacing** - Adjust font size and line spacing
   - **Special Features** - Enable dyslexia font, link underlines, focus indicators

2. Changes preview in real-time

3. Click **Save** to apply permanently

4. Click **Reset to defaults** to clear all preferences

#### Keyboard Navigation
- **Alt+A** - Open settings modal
- **Arrow Keys** - Navigate between tabs
- **Tab** - Move through form controls
- **Enter/Space** - Activate buttons
- **Escape** - Close modal

### For Guests

Guest users can use all features. Preferences are stored in:
1. **Server session** - Persists during browser session
2. **localStorage** - Backup for cross-session persistence

Guest preferences are cleared when session expires.

## WCAG 2.2 Level AA Compliance

This plugin achieves WCAG 2.2 Level AA compliance:

### Success Criteria Met
- **1.4.3 Contrast (Minimum)** - All themes ≥4.5:1 contrast ratio
- **1.4.11 Non-text Contrast** - UI components ≥3:1 contrast
- **2.1.1 Keyboard** - Full keyboard operation
- **2.1.2 No Keyboard Trap** - Can navigate in/out freely
- **2.4.7 Focus Visible** - Enhanced 3px outlines
- **2.4.11 Focus Not Obscured (Minimum)** - Focus always visible
- **2.5.8 Target Size (Minimum)** - Toolbar button 48x48px
- **3.2.4 Consistent Identification** - Consistent UI patterns
- **4.1.2 Name, Role, Value** - Full ARIA implementation

### Testing
Tested with:
- **Screen Readers**: NVDA, JAWS, VoiceOver
- **Browsers**: Chrome 90+, Firefox 88+, Safari 14+, Edge 90+
- **Tools**: WAVE, Axe DevTools, WebAIM Contrast Checker

## Technical Details

### Requirements
- **Moodle**: 4.2+ (version 2022112800)
- **PHP**: 7.4+
- **JavaScript**: ES6+ support
- **Grunt**: For development (building AMD modules)

### Architecture
- **Backend**: PHP classes with Moodle 4.5 hooks system
- **Storage**: User preferences API (logged-in) + session (guests)
- **Frontend**: AMD JavaScript modules + Mustache templates
- **Styling**: CSS custom properties for themeing

### File Structure
```
local/access/
├── version.php                    # Plugin metadata
├── settings.php                   # Admin settings
├── styles.css                     # All CSS
├── db/
│   ├── hooks.php                  # Hook registrations
│   └── services.php               # External API
├── classes/
│   ├── hook_callbacks.php         # Hook implementations
│   ├── preference_manager.php     # Preference logic
│   ├── external/                  # AJAX endpoints
│   └── privacy/                   # GDPR compliance
├── lang/en/
│   └── local_access.php           # Language strings
├── templates/
│   ├── toolbar_button.mustache    # Toolbar
│   └── settings_modal.mustache    # Modal with tabs
├── amd/src/
│   ├── accessibility_manager.js   # Main controller
│   ├── preference_handler.js      # AJAX/storage
│   ├── theme_applier.js           # DOM manipulation
│   └── tab_manager.js             # Tab navigation
└── pix/                           # Icons and fonts
```

### Data Storage

**Logged-in Users:**
- `local_access_theme`
- `local_access_font_size`
- `local_access_line_spacing`
- `local_access_dyslexia_font`
- `local_access_underline_links`
- `local_access_enhanced_focus`

**Guest Users:**
- `$_SESSION['local_access']` (server-side)
- `localStorage['local_access_prefs']` (client-side backup)

### GDPR Compliance

The plugin implements privacy API for GDPR:
- Declares all user data stored
- Exports user preferences on request
- No custom database tables (uses Moodle preferences)

## Development

### Building JavaScript
```bash
cd /path/to/moodle/
npx grunt amd --root=local/access
```

### Code Standards
- Follows Moodle coding standards
- PSR-12 PHP style
- ES6 JavaScript
- Comprehensive PHPDoc comments

### Testing
```bash
# PHP CodeSniffer
vendor/bin/phpcs local/access

# ESLint
npx eslint local/access/amd/src/*.js
```

## Troubleshooting

### Toolbar Not Visible
1. Check **Site Administration → Plugins → Local plugins → Accessibility Options**
2. Ensure "Enable accessibility toolbar" is checked
3. Clear browser cache and Moodle caches

### Changes Not Saving
1. Check browser console for JavaScript errors
2. Verify AJAX endpoints work: **Site Administration → Development → AJAX**
3. Check PHP error logs

### Dyslexia Font Not Working
1. Verify font files exist in `/local/access/pix/fonts/`
2. Check "Enable dyslexia font" is checked in settings
3. Clear browser cache (font files are cached)

### Themes Conflicting
1. Try "Custom CSS" setting to override conflicts
2. Check your Moodle theme's CSS specificity
3. Report theme compatibility issues

## Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

Older browsers may work but are not officially supported.

## License

GPL v3 or later - http://www.gnu.org/copyleft/gpl.html

### OpenDyslexic Font License
- SIL Open Font License (OFL)
- https://scripts.sil.org/OFL
- Created by Abelardo Gonzalez
- https://opendyslexic.org/

## Credits

**Developer**: Tom
**Copyright**: 2026

## Support

For issues, questions, or feature requests:
1. Check this README
2. Review Moodle forums
3. Submit issues to your repository

## Version History

### 1.0.0 (2026-01-09)
- Initial release
- 6 color themes
- Typography controls
- Special accessibility features
- WCAG 2.2 Level AA compliant
- Guest user support
- Mobile auto-hide toolbar
- Vertical tabbed interface
