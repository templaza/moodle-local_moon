<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Moon element tk_pricing: options.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class moon_element_tk_pricing extends \local_moon\kit\widget {
    /** @var string Element type. */
    const TYPE = 'tk_pricing';

    /** @var string Icon in the layout builder. */
    const ICON = 'fa-solid fa-tags';

    /**
     * Options of the element.
     *
     * @return array
     */
    protected function options(): array {
        return [
            'tk_plans' => ['label' => 'kit_plans', 'items' => [
                'name' => self::text('kit_title'),
                'text' => self::text('kit_text'),
                'monthly' => self::text('kit_pricing_month_price'),
                'yearly' => self::text('kit_pricing_year_price'),
                'period' => self::text('kit_pricing_period'),
                'period_year' => self::text('kit_pricing_period_year'),
                'features' => self::text('kit_lines', '', 'textarea'),
                'button' => self::text('kit_button'),
                'url' => self::text('kit_url'),
                'popular' => self::toggle('kit_pricing_popular', 0),
            ]],
            'tk_monthly' => self::text('kit_pricing_monthly_label'),
            'tk_yearly' => self::text('kit_pricing_yearly_label'),
            'tk_popular' => self::text('kit_pricing_popular_label'),
            'tk_note' => self::text('kit_note'),
        ];
    }
}
