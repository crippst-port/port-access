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
 * External API service definitions.
 *
 * @package     local_access
 * @copyright   2026 Tom
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_access_get_preferences' => [
        'classname'   => 'local_access\external\get_preferences',
        'description' => 'Get accessibility preferences for current user',
        'type'        => 'read',
        'ajax'        => true,
        'loginrequired' => false, // Allow guests.
    ],

    'local_access_save_preferences' => [
        'classname'   => 'local_access\external\save_preferences',
        'description' => 'Save accessibility preferences for current user',
        'type'        => 'write',
        'ajax'        => true,
        'loginrequired' => false, // Allow guests.
    ],

    'local_access_reset_preferences' => [
        'classname'   => 'local_access\external\reset_preferences',
        'description' => 'Reset accessibility preferences to defaults',
        'type'        => 'write',
        'ajax'        => true,
        'loginrequired' => false, // Allow guests.
    ],
];
