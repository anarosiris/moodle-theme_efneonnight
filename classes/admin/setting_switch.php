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

namespace theme_efneonnight\admin;

use theme_efneonnight\design_settings;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/adminlib.php');

/**
 * Theme Neon Night - Checkbox setting that shows, under its description, a preview of what it changes.
 *
 * @package    theme_efneonnight
 * @copyright  2026 eLearning Fácil
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class setting_switch extends \admin_setting_configcheckbox {
    /**
     * Returns the HTML of the setting, with its preview after the description.
     *
     * The preview is added here, and not when the setting is created, because its image URLs need the page
     * output, which does not exist yet when Moodle builds the administration tree (upgrades, command line).
     *
     * @param string $data The current value.
     * @param string $query The text searched in the administration, if any.
     * @return string
     */
    public function output_html($data, $query = '') {
        $description = $this->description;
        $this->description .= design_settings::preview_html($this->name, $this->visiblename);
        try {
            return parent::output_html($data, $query);
        } finally {
            $this->description = $description;
        }
    }
}
