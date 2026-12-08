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
 * Theme Neon Night - Tests that the pages of the maintenance layout get the place for their JavaScript.
 *
 * @package    theme_efneonnight
 * @copyright  2026 eLearning Fácil
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(core_renderer_maintenance::class)]
final class core_renderer_maintenance_test extends \advanced_testcase {
    /**
     * Builds the renderer of a page that uses the maintenance layout.
     *
     * @return core_renderer_maintenance
     */
    private function renderer(): core_renderer_maintenance {
        $page = new \moodle_page();
        $page->set_context(\core\context\system::instance());
        $page->set_pagelayout('maintenance');
        return new core_renderer_maintenance($page, RENDERER_TARGET_MAINTENANCE);
    }

    /**
     * The two pieces that Boost Union's footer asks for add up to what Boost's footer gets from Moodle.
     */
    public function test_footer_pieces_match_the_standard_end_of_body(): void {
        global $CFG;
        $this->resetAfterTest();

        $CFG->additionalhtmlfooter = '';
        $renderer = $this->renderer();
        $this->assertNotSame('', $renderer->standard_end_of_body_html_endtoken());
        $this->assertSame('', $renderer->standard_end_of_body_html_additionalhtmlfooter());
        $this->assertSame($renderer->standard_end_of_body_html(), $renderer->standard_end_of_body_html_endtoken());

        $CFG->additionalhtmlfooter = '<span id="extra"></span>';
        $renderer = $this->renderer();
        $this->assertSame(
            $renderer->standard_end_of_body_html(),
            $renderer->standard_end_of_body_html_additionalhtmlfooter() . $renderer->standard_end_of_body_html_endtoken(),
        );
    }

    /**
     * Moodle finds this renderer for the maintenance layout while the theme is the one in use.
     */
    public function test_theme_offers_the_renderer(): void {
        $this->resetAfterTest();

        $prefixes = \core\output\theme_config::load('efneonnight')->renderer_prefixes();
        $this->assertSame('theme_efneonnight', reset($prefixes));
        $this->assertTrue(class_exists('\\theme_efneonnight\\output\\core_renderer_maintenance'));
        $this->assertInstanceOf(\core\output\core_renderer_maintenance::class, $this->renderer());
    }

    /**
     * Watches Boost Union: the renderer exists because of how its footer asks for the place of the JavaScript.
     *
     * If one of these fails after updating Boost Union, review (or remove) this theme's maintenance renderer: either
     * the footer no longer asks for these two methods, or Boost Union now has a maintenance renderer of its own,
     * which this one would hide.
     */
    public function test_boost_union_still_needs_the_renderer(): void {
        global $CFG;

        $footer = file_get_contents($CFG->dirroot . '/theme/boost_union/templates/theme_boost/footer.mustache');
        $this->assertStringContainsString('output.standard_end_of_body_html_endtoken', $footer);
        $this->assertStringContainsString('output.standard_end_of_body_html_additionalhtmlfooter', $footer);
        $this->assertFalse(class_exists('\\theme_boost_union\\output\\core_renderer_maintenance'));
    }
}
