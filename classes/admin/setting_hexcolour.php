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
 * Theme Neon Night - Colour picker setting that only accepts hexadecimal colours, or nothing, and shows a preview.
 *
 * Moodle's colour picker also accepts colour names, rgb(), hsl(), "transparent" or "inherit". The theme does
 * arithmetic with its colours in SCSS, where those values would break the compilation, so they are refused here.
 *
 * @package    theme_efneonnight
 * @copyright  2026 eLearning Fácil
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class setting_hexcolour extends \admin_setting_configcolourpicker {
    /**
     * Validates the colour: empty (the theme's own colour) or a hexadecimal colour.
     *
     * @param string $data The value sent by the administrator.
     * @return string|false The value to store, or false if it is not valid.
     */
    protected function validate($data) {
        $data = trim((string) $data);
        if ($data === '') {
            return '';
        }
        return design_settings::clean_colour($data) ?? false;
    }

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
