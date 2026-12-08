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
 * LearnLingo core hook registrations for routing and primary navigation.
 *
 * @package theme_learnlingo
 * @copyright 2026 Eduardo Kraus
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use core\hook\after_config;
use core\hook\output\before_footer_html_generation;
use theme_learnlingo\hook_listener;
use theme_learnlingo\hooks\accessibility;
use theme_learnlingo\hooks\primary_extend;

defined('MOODLE_INTERNAL') || die;

$callbacks = [
    [
        'hook' => after_config::class,
        'callback' => [hook_listener::class, 'after_config'],
    ],
    [
        'hook' => \core\hook\navigation\primary_extend::class,
        'callback' => [primary_extend::class, 'callback'],
    ],
    [
        "hook" => before_footer_html_generation::class,
        "callback" => [accessibility::class, "before_footer_html_generation"],
    ],
];
