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

namespace theme_efneonnight\output;

/**
 * Theme Neon Night - Renderer of the pages that use the maintenance layout.
 *
 * Moodle renders the pages of the maintenance layout (the "New settings" page shown after installing or
 * upgrading a plugin, among others) with its own maintenance renderer instead of the renderer of the theme.
 * Boost Union's footer asks the renderer for the place where the page JavaScript goes with two methods that
 * only Boost Union's general renderer has, so on those pages the JavaScript was never printed: colour pickers
 * stayed as a loading icon, and help icons and other scripted controls did nothing. These two methods give
 * the footer what Boost's own footer gets from the maintenance renderer. They read no database and no cache.
 *
 * @package    theme_efneonnight
 * @copyright  2026 eLearning Fácil
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class core_renderer_maintenance extends \core\output\core_renderer_maintenance {
    /**
     * Returns the placeholder that the footer replaces with the JavaScript of the page.
     *
     * @return string
     */
    public function standard_end_of_body_html_endtoken() {
        return $this->unique_end_html_token;
    }

    /**
     * Returns the additional HTML that the site adds before the body is closed, as Moodle prints it.
     *
     * @return string
     */
    public function standard_end_of_body_html_additionalhtmlfooter() {
        global $CFG;

        return empty($CFG->additionalhtmlfooter) ? '' : "\n" . $CFG->additionalhtmlfooter;
    }
}
