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
 * Theme Neon Night - Settings page (Site administration > Appearance > Themes > Neon Night).
 *
 * @package    theme_efneonnight
 * @copyright  2026 eLearning Fácil
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// As in Boost: the page Moodle prepares for a theme is hidden, so the theme creates the one that is shown.
if ($ADMIN->fulltree) {
    $settings = new admin_settingpage('themesettingefneonnight', get_string('configtitle', 'theme_efneonnight'));
    \theme_efneonnight\design_settings::add_to_page($settings);
}
