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
 * Shared validation of custom SCSS from administration, JSON and MCP.
 *
 * @package    theme_learnlingo
 * @copyright  2026 Eduardo Kraus
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_learnlingo;

use ScssPhp\ScssPhp\Compiler;
use ScssPhp\ScssPhp\Exception\SassException;

/**
 * Validate the same SCSS snippet independently of the submission channel.
 */
final class scss_validator {
    /**
     * Validate custom SCSS without changing the original value.
     *
     * @param string $name Canonical setting name (without the plugin prefix).
     * @param string $data Submitted SCSS.
     * @param bool $compile Whether to compile the snippet in isolation.
     * @return string|null Localized validation error or null on success.
     */
    public static function error(string $name, string $data, bool $compile = true): ?string {
        if (str_contains($data, '<?') || str_contains($data, "\0")) {
            return get_string('jsonvalidateexecutable', 'theme_learnlingo');
        }
        if (preg_match('~@import\s+(?:url\s*\(|[\x22\x27]https?://)~i', $data)) {
            return get_string('jsonvalidateremoteimport', 'theme_learnlingo');
        }
        if (in_array($name, ['homepagescss', 'footerscss'], true) &&
            preg_match('~@(at-root|import|use|forward|extend|keyframes|font-face|charset|namespace|property)\b~i',
                $data)) {
            return get_string('jsonvalidatescssdirective', 'theme_learnlingo');
        }
        if (!$compile || trim($data) === '') {
            return null;
        }

        // Syntactic validation: compile the snippet in isolation.
        // The wrapper matches the admin editor and allows component-relative & selectors.
        // Newlines prevent a trailing Sass line comment from swallowing the closing brace.
        try {
            $compiler = new Compiler();
            $compiler->setImportPaths([__DIR__ . '/../scss']);
            $compiler->compileString(".teste {\n{$data}\n}");
        } catch (SassException $e) {
            return get_string('error_invalidscss', 'theme_learnlingo', $e->getMessage());
        }
        return null;
    }
}
