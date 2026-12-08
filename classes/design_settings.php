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

use core\output\html_writer;
use theme_efneonnight\admin\setting_hexcolour;
use theme_efneonnight\admin\setting_switch;

/**
 * Theme Neon Night - Design settings: each one writes a SCSS variable of the theme's preset.
 *
 * A setting that is left at its default value writes nothing, so the theme looks as designed. The variables are
 * written with the !default flag: the same variable set by the administrator in Boost Union's "Raw initial SCSS"
 * (or in a flavour), which Moodle places before this theme's pre SCSS, keeps its value.
 *
 * @package    theme_efneonnight
 * @copyright  2026 eLearning Fácil
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class design_settings {
    /** @var string Setting shown as a checkbox that turns a part of the design on or off. */
    public const TYPE_SWITCH = 'switch';

    /** @var string Setting shown as a colour picker; empty means the theme's own colour. */
    public const TYPE_COLOUR = 'colour';

    /** @var string Preview made of two images: the affected part of the page with the setting off and on. */
    public const PREVIEW_PAIR = 'pair';

    /** @var string Preview made of one image: the parts of the page the setting changes in colour, the rest in grey. */
    public const PREVIEW_AREAS = 'areas';

    /** @var int Largest size, in bytes, of a preview image (they are shown on the settings page only). */
    public const PREVIEW_MAX_BYTES = 102400;

    /** @var array[] Setting name => [type, SCSS variable of the preset, default value of that variable]. */
    public const SETTINGS = [
        'glow' => ['switch', 'neon-brillo', true],
        'glass' => ['switch', 'neon-vidrio', true],
        'activityicons' => ['switch', 'neon-iconos', true],
        'accentcolour' => ['colour', 'neon-acento', '#35d0ba'],
        'accenttextcolour' => ['colour', 'neon-tinta', '#0b1512'],
    ];

    /**
     * @var array[] Setting name => [kind of preview, width, height]. The size is the one the images are shown at, in
     * CSS pixels; the files in pix/ajustes/ have over twice as many pixels, for high-density screens.
     */
    public const PREVIEWS = [
        'glow' => ['pair', 300, 94],
        'glass' => ['pair', 300, 61],
        'activityicons' => ['pair', 300, 141],
        'accentcolour' => ['areas', 300, 188],
        'accenttextcolour' => ['areas', 300, 94],
    ];

    /**
     * Adds the settings to the theme's settings page.
     *
     * @param \admin_settingpage $page The settings page of the theme.
     */
    public static function add_to_page(\admin_settingpage $page): void {
        $component = 'theme_efneonnight';
        $page->add(new \admin_setting_heading(
            $component . '/settingsintro',
            get_string('settingsintro', $component),
            get_string('settingsintro_desc', $component)
        ));

        $headings = [self::TYPE_SWITCH => 'settingsdecorations', self::TYPE_COLOUR => 'settingscolours'];
        foreach ($headings as $type => $heading) {
            $page->add(new \admin_setting_heading(
                $component . '/' . $heading,
                get_string($heading, $component),
                get_string($heading . '_desc', $component)
            ));
            foreach (self::SETTINGS as $name => [$settingtype, , $default]) {
                if ($settingtype !== $type) {
                    continue;
                }
                $title = get_string('setting_' . $name, $component);
                $description = get_string('setting_' . $name . '_desc', $component);
                if ($type === self::TYPE_SWITCH) {
                    $setting = new setting_switch($component . '/' . $name, $title, $description, (int) $default);
                } else {
                    $setting = new setting_hexcolour($component . '/' . $name, $title, $description, '');
                }
                // The settings end up in the compiled CSS: rebuild it when one changes.
                $setting->set_updatedcallback('theme_reset_all_caches');
                $page->add($setting);
            }
        }
    }

    /**
     * Returns the SCSS variables of the settings that differ from the theme's defaults.
     *
     * The values are never trusted: a switch only ever writes true or false, and a colour is written only if it
     * is a plain hexadecimal colour.
     *
     * @return string SCSS code, empty when every setting has its default value.
     */
    public static function get_pre_scss(): string {
        $scss = '';
        foreach (self::SETTINGS as $name => [$type, $variable, $default]) {
            $value = get_config('theme_efneonnight', $name);
            if ($value === false || $value === null) {
                // Never saved (for example, right after an upgrade): the theme's default applies.
                continue;
            }
            if ($type === self::TYPE_SWITCH) {
                $on = !empty($value);
                if ($on === $default) {
                    continue;
                }
                $scss .= '$' . $variable . ': ' . ($on ? 'true' : 'false') . " !default;\n";
            } else {
                $colour = self::clean_colour((string) $value);
                if ($colour === null) {
                    continue;
                }
                $scss .= '$' . $variable . ': ' . $colour . " !default;\n";
            }
        }
        return $scss;
    }

    /**
     * Returns the names of the image files (in pix/ajustes/, without extension) of a setting's preview.
     *
     * @param string $name The setting name.
     * @return string[] State of the setting shown by the image (off, on or areas) => file name.
     */
    public static function preview_images(string $name): array {
        if (!isset(self::PREVIEWS[$name])) {
            return [];
        }
        if (self::PREVIEWS[$name][0] === self::PREVIEW_PAIR) {
            return ['off' => $name . '_off', 'on' => $name . '_on'];
        }
        return ['areas' => $name];
    }

    /**
     * Returns the preview of a setting: small screenshots of the part of the page that the setting changes.
     *
     * The images carry no text: the captions and the alternative texts are language strings. Only Bootstrap
     * classes are used, so the page looks the same whichever theme is active and the theme's CSS does not grow.
     * The HTML is a single line because Moodle passes the description of a setting through Markdown.
     *
     * @param string $name The setting name.
     * @param string $title The visible name of the setting, used in the alternative texts.
     * @return string HTML code, empty if the setting has no preview.
     */
    public static function preview_html(string $name, string $title): string {
        global $OUTPUT;
        $component = 'theme_efneonnight';
        $figures = '';
        foreach (self::preview_images($name) as $state => $file) {
            [, $width, $height] = self::PREVIEWS[$name];
            $image = html_writer::empty_tag('img', [
                'src' => $OUTPUT->image_url('ajustes/' . $file, $component)->out(false),
                'alt' => get_string('previewalt_' . $state, $component, $title),
                'width' => $width,
                'height' => $height,
                'loading' => 'lazy',
                'decoding' => 'async',
                'class' => 'img-fluid border rounded',
            ]);
            $caption = html_writer::tag('figcaption', get_string('preview_' . $state, $component), ['class' => 'small']);
            $figures .= html_writer::tag('figure', $image . $caption, ['class' => 'm-0']);
        }
        if ($figures === '') {
            return '';
        }
        return html_writer::div($figures, 'theme_efneonnight-settingpreview d-flex flex-wrap gap-3 mt-2 mb-3');
    }

    /**
     * Returns a colour as a lowercase hexadecimal colour (#rgb or #rrggbb), or null if it is not one.
     *
     * Colour names, rgb(), hsl(), transparent and the like are rejected on purpose: the preset does arithmetic
     * with these colours and the value is written into SCSS code.
     *
     * @param string $value The value to check.
     * @return string|null
     */
    public static function clean_colour(string $value): ?string {
        $value = trim($value);
        if (!preg_match('/^#?((?:[0-9a-fA-F]{3}){1,2})$/', $value, $matches)) {
            return null;
        }
        return '#' . strtolower($matches[1]);
    }
}
