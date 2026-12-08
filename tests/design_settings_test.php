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

namespace theme_efneonnight;

use theme_efneonnight\admin\setting_hexcolour;
use theme_efneonnight\admin\setting_switch;

/**
 * Theme Neon Night - Tests of the design settings and of the SCSS variables they write.
 *
 * @package    theme_efneonnight
 * @copyright  2026 eLearning Fácil
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(design_settings::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(setting_hexcolour::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(setting_switch::class)]
#[\PHPUnit\Framework\Attributes\CoversFunction('theme_efneonnight_get_pre_scss')]
final class design_settings_test extends \advanced_testcase {
    /**
     * Returns a value of a setting that differs from its default, and the SCSS line it has to write.
     *
     * @param string $name The setting name.
     * @return string[] The value to store and the expected SCSS line.
     */
    private function changed_value(string $name): array {
        [$type, $variable, $default] = design_settings::SETTINGS[$name];
        if ($type === design_settings::TYPE_SWITCH) {
            return [$default ? '0' : '1', '$' . $variable . ': ' . ($default ? 'false' : 'true') . " !default;\n"];
        }
        return ['#0A7B5C', '$' . $variable . ": #0a7b5c !default;\n"];
    }

    /**
     * The theme has settings, of the two known types and with safe names and variables.
     */
    public function test_definitions(): void {
        $this->assertNotEmpty(design_settings::SETTINGS);
        // Boost reads these settings from the active theme: a design setting must not use their names.
        $reserved = ['brandcolor', 'scss', 'scsspre', 'preset', 'presetfiles', 'backgroundimage', 'loginbackgroundimage',
            'unaddableblocks', 'version', 'themerev'];
        $preset = file_get_contents(__DIR__ . '/../scss/preset.scss');
        foreach (design_settings::SETTINGS as $name => [$type, $variable, $default]) {
            $this->assertMatchesRegularExpression('/^[a-z][a-z0-9]*$/', $name);
            $this->assertNotContains($name, $reserved);
            $this->assertMatchesRegularExpression('/^[a-z][a-z0-9-]*$/', $variable);
            // The preset declares the variable with !default: otherwise the setting would have no effect.
            $this->assertMatchesRegularExpression('/^\\$' . preg_quote($variable, '/') . ':[^;]+!default;/m', $preset, $variable);
            if ($type === design_settings::TYPE_SWITCH) {
                $this->assertIsBool($default);
            } else {
                $this->assertSame(design_settings::TYPE_COLOUR, $type);
                $this->assertSame($default, design_settings::clean_colour($default));
            }
            $this->assertTrue(get_string_manager()->string_exists('setting_' . $name, 'theme_efneonnight'));
            $this->assertTrue(get_string_manager()->string_exists('setting_' . $name . '_desc', 'theme_efneonnight'));
        }
    }

    /**
     * Nothing is written while the settings have never been saved, nor when they hold their default values.
     */
    public function test_defaults_write_nothing(): void {
        $this->resetAfterTest();
        foreach (array_keys(design_settings::SETTINGS) as $name) {
            unset_config($name, 'theme_efneonnight');
        }
        $this->assertSame('', design_settings::get_pre_scss());

        foreach (design_settings::SETTINGS as $name => [$type, , $default]) {
            set_config($name, $type === design_settings::TYPE_SWITCH ? (int) $default : '', 'theme_efneonnight');
        }
        $this->assertSame('', design_settings::get_pre_scss());
        // The theme's lib.php is loaded with the theme config.
        $theme = \core\output\theme_config::load('efneonnight');
        $this->assertSame('', \theme_efneonnight_get_pre_scss($theme));
    }

    /**
     * Each setting, changed on its own, writes its variable (and only that one) with the !default flag.
     */
    public function test_each_setting_writes_its_variable(): void {
        $this->resetAfterTest();
        foreach (array_keys(design_settings::SETTINGS) as $name) {
            [$value, $expected] = $this->changed_value($name);
            set_config($name, $value, 'theme_efneonnight');
            $this->assertSame($expected, design_settings::get_pre_scss(), $name);
            unset_config($name, 'theme_efneonnight');
        }
    }

    /**
     * A stored colour that is not a hexadecimal colour is never written into the SCSS.
     */
    public function test_invalid_colours_are_not_written(): void {
        $this->resetAfterTest();
        $colours = array_keys(array_filter(
            design_settings::SETTINGS,
            fn($definition) => $definition[0] === design_settings::TYPE_COLOUR
        ));
        if (!$colours) {
            $this->markTestSkipped('This theme has no colour settings.');
        }
        $invalid = ['red', 'transparent', 'inherit', 'rgb(1, 2, 3)', '#12', '#12345', '#1234567', '#00gg00',
            '#fff; } body { display: none', '$primary', 'darken(#fff, 10%)'];
        foreach ($invalid as $value) {
            $this->assertNull(design_settings::clean_colour($value), $value);
            set_config($colours[0], $value, 'theme_efneonnight');
            $this->assertSame('', design_settings::get_pre_scss(), $value);
        }
        $this->assertSame('#abc', design_settings::clean_colour(' #ABC '));
        $this->assertSame('#006666', design_settings::clean_colour('006666'));
    }

    /**
     * The colour setting refuses anything but a hexadecimal colour or an empty value when the administrator saves it.
     */
    public function test_colour_setting_validation(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $setting = new setting_hexcolour('theme_efneonnight/testcolour', 'Test colour', '', '');

        foreach (['red', 'transparent', 'rgb(1, 2, 3)', '#12345', '#fff; }'] as $value) {
            $this->assertNotSame('', $setting->write_setting($value), $value);
            $this->assertFalse(get_config('theme_efneonnight', 'testcolour'), $value);
        }
        $this->assertSame('', $setting->write_setting('006666'));
        $this->assertSame('#006666', get_config('theme_efneonnight', 'testcolour'));
        $this->assertSame('', $setting->write_setting(''));
        $this->assertSame('', get_config('theme_efneonnight', 'testcolour'));
    }

    /**
     * Every setting is added to the settings page, and saving one resets the theme caches.
     */
    public function test_settings_page(): void {
        global $CFG;
        require_once($CFG->libdir . '/adminlib.php');
        $this->resetAfterTest();
        $this->setAdminUser();

        $page = new \admin_settingpage('themesettingefneonnight', 'Test');
        design_settings::add_to_page($page);
        foreach (design_settings::SETTINGS as $name => [$type]) {
            $setting = $page->settings->{'theme_efneonnight' . $name};
            $this->assertInstanceOf(
                $type === design_settings::TYPE_SWITCH ? setting_switch::class : setting_hexcolour::class,
                $setting
            );
            $this->assertSame('theme_efneonnight', $setting->plugin);
            $this->assertSame('theme_reset_all_caches', $setting->updatedcallback);
        }
    }

    /**
     * Every setting has a preview, and the image files of the previews exist, are PNG images with the declared
     * proportions (stored at double density or more), stay under the weight cap and are the only files in pix/ajustes/.
     */
    public function test_every_setting_has_its_preview_images(): void {
        $dir = __DIR__ . '/../pix/ajustes';
        $expected = [];
        $this->assertSame(array_keys(design_settings::SETTINGS), array_keys(design_settings::PREVIEWS));
        foreach (design_settings::SETTINGS as $name => [$type]) {
            [$kind, $width, $height] = design_settings::PREVIEWS[$name];
            $this->assertContains($kind, [design_settings::PREVIEW_PAIR, design_settings::PREVIEW_AREAS], $name);
            if ($type === design_settings::TYPE_COLOUR) {
                // A colour has no "off": its preview shows the parts of the page it paints.
                $this->assertSame(design_settings::PREVIEW_AREAS, $kind, $name);
            }
            $images = design_settings::preview_images($name);
            $this->assertCount($kind === design_settings::PREVIEW_PAIR ? 2 : 1, $images, $name);
            foreach ($images as $file) {
                $path = $dir . '/' . $file . '.png';
                $this->assertFileExists($path);
                $info = getimagesize($path);
                $this->assertSame('image/png', $info['mime'], $file);
                // The file has at least twice the pixels it is shown at, and the declared size keeps its proportions.
                $this->assertGreaterThanOrEqual(2 * $width, $info[0], $file);
                $this->assertEqualsWithDelta($info[1] * $width / $info[0], $height, 0.5, $file);
                $this->assertLessThanOrEqual(design_settings::PREVIEW_MAX_BYTES, filesize($path), $file);
                $expected[] = $file . '.png';
            }
        }
        $found = array_map('basename', glob($dir . '/*'));
        sort($expected);
        sort($found);
        $this->assertSame($expected, $found);
        $this->assertSame([], design_settings::preview_images('notasetting'));
        $this->assertSame('', design_settings::preview_html('notasetting', 'Not a setting'));
    }

    /**
     * The preview of each setting is shown with the setting: images served by Moodle from the theme itself, each
     * one with its alternative text, its size and lazy loading, and captions that are language strings.
     */
    public function test_settings_show_their_previews(): void {
        global $CFG, $OUTPUT, $PAGE;
        require_once($CFG->libdir . '/adminlib.php');
        $this->resetAfterTest();
        $this->setAdminUser();
        $PAGE->set_url('/admin/settings.php', ['section' => 'themesettingefneonnight']);
        $PAGE->set_context(\core\context\system::instance());

        $page = new \admin_settingpage('themesettingefneonnight', 'Test');
        design_settings::add_to_page($page);
        foreach (design_settings::SETTINGS as $name => [$type]) {
            $setting = $page->settings->{'theme_efneonnight' . $name};
            $description = $setting->description;
            $html = $setting->output_html($setting->get_setting());
            // The preview is added while the setting is printed only: its description is left as it was.
            $this->assertSame($description, $setting->description);
            $this->assertStringNotContainsString('<img', $description);

            $images = design_settings::preview_images($name);
            // Counted by their classes: the colour picker of Moodle prints an image of its own.
            $this->assertSame(count($images), substr_count($html, 'class="img-fluid border rounded"'), $name);
            $this->assertSame(count($images), substr_count($html, 'loading="lazy"'), $name);
            $this->assertStringNotContainsString('data:image', $html);
            foreach ($images as $state => $file) {
                // Moodle resolves the image inside this theme, whichever theme is active.
                $this->assertStringEndsWith(
                    '/theme/efneonnight/pix/ajustes/' . $file . '.png',
                    str_replace('\\', '/', $PAGE->theme->resolve_image_location('ajustes/' . $file, 'theme_efneonnight'))
                );
                $url = $OUTPUT->image_url('ajustes/' . $file, 'theme_efneonnight')->out(false);
                $this->assertStringContainsString('src="' . s($url) . '"', $html);
                $alt = get_string('previewalt_' . $state, 'theme_efneonnight', $setting->visiblename);
                $this->assertStringContainsString($setting->visiblename, $alt);
                $this->assertStringContainsString('alt="' . s($alt) . '"', $html);
                $this->assertStringContainsString(
                    '<figcaption class="small">' . get_string('preview_' . $state, 'theme_efneonnight') . '</figcaption>',
                    $html
                );
            }
            [, $width, $height] = design_settings::PREVIEWS[$name];
            $this->assertStringContainsString('width="' . $width . '" height="' . $height . '"', $html);

            // In the administration search the words found are highlighted in the text, never inside a tag.
            $word = explode(' ', $setting->visiblename)[0];
            $found = $setting->output_html($setting->get_setting(), $word);
            $this->assertSame(count($images), substr_count($found, 'class="img-fluid border rounded"'), $name);
            $this->assertStringContainsString('class="highlight"', $found);
            $this->assertDoesNotMatchRegularExpression('/<img[^>]*<span/', $found, $name);
        }
    }

    /**
     * The theme's settings.php adds a visible page, with every setting, to the site administration tree.
     */
    public function test_settings_page_is_in_the_admin_tree(): void {
        global $CFG;
        require_once($CFG->libdir . '/adminlib.php');
        $this->resetAfterTest();
        $this->setAdminUser();

        $page = admin_get_root(true, true)->locate('themesettingefneonnight');
        $this->assertInstanceOf(\admin_settingpage::class, $page);
        $this->assertFalse($page->hidden);
        $this->assertTrue($page->check_access());
        foreach (array_keys(design_settings::SETTINGS) as $name) {
            $this->assertObjectHasProperty('theme_efneonnight' . $name, $page->settings);
        }
    }

    /**
     * The variables of the settings come after Boost Union's "Raw initial SCSS" and carry the !default flag, so a
     * variable written there by the administrator keeps its value.
     */
    public function test_raw_initial_scss_takes_precedence(): void {
        global $PAGE;
        $this->resetAfterTest();
        $name = array_key_first(design_settings::SETTINGS);
        [$value, $expected] = $this->changed_value($name);
        $variable = design_settings::SETTINGS[$name][1];
        $raw = "\$" . $variable . ": 12345; // Written by the administrator.";
        set_config('scsspre', $raw, 'theme_boost_union');
        set_config($name, $value, 'theme_efneonnight');
        set_config('theme', 'efneonnight');
        $PAGE->reset_theme_and_output();

        $prescss = \core\output\theme_config::load('efneonnight')->get_pre_scss_code();
        $this->assertStringContainsString($raw, $prescss);
        $this->assertStringContainsString($expected, $prescss);
        $this->assertGreaterThan(strrpos($prescss, $raw), strpos($prescss, $expected));

        // With the administrator's variable first, the !default assignment that follows does not replace it.
        $compiler = new \core_scss();
        $compiler->append_raw_scss('$' . $variable . ": first;\n" . $expected . '.t { v: $' . $variable . '; }');
        $this->assertStringContainsString('v: first', $compiler->to_css());
    }

    /**
     * The SCSS still compiles with every setting changed from its default.
     */
    public function test_scss_compiles_with_every_setting_changed(): void {
        $this->resetAfterTest();
        $expected = '';
        foreach (array_keys(design_settings::SETTINGS) as $name) {
            [$value, $line] = $this->changed_value($name);
            set_config($name, $value, 'theme_efneonnight');
            $expected .= $line;
        }
        $theme = \core\output\theme_config::load('efneonnight');
        $this->assertStringContainsString($expected, $theme->get_pre_scss_code());
        $compile = new \ReflectionMethod($theme, 'get_css_content_from_scss');
        $css = $compile->invoke($theme, false);
        // False means the compiler failed (Moodle also emits a debugging message, which fails the test).
        $this->assertIsString($css);
        $this->assertGreaterThan(500000, strlen($css));
    }
}
