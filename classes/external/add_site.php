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

namespace local_soluttolxpmt\external;

use external_api;
use external_description;
use external_function_parameters;
use external_multiple_structure;
use external_single_structure;
use external_value;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/externallib.php');

/**
 * External function 'local_soluttolxpmt_add_site' implementation.
 *
 * @package     local_soluttolxpmt
 * @category    external
 * @copyright   2022 Gilson Ricnón <gilson.rincon@soluttoconsulting.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class add_site extends external_api {

    /**
     * Describes parameters of the {@see self::execute()} method.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {

        return new external_function_parameters([
            'site_name' => new external_value(PARAM_TEXT, 'The name of the external site'),
            'url' => new external_value(PARAM_URL, 'The url of the external site.'),
        ]);
    }

    /**
     * TODO describe what the function actually does.
     *
     * @param string $site_name
     * @param mixed $url
     * @return mixed TODO document
     */
    public static function execute(string $site_name, $url) {

        // Re-validate parameters in rare case this method was called directly.
        [
            'site_name' => $site_name,
            'url' => $url,
        ] = self::validate_parameters(self::execute_parameters(), [
            'site_name' => $site_name,
            'url' => $url,
        ]);

        // Set up and validate appropriate context.
        // TODO Check and eventually replace system context with a different one as needed.
        $context = \context_system::instance();
        self::validate_context($context);

        // Check capabilities.
        require_capability('local/soluttolxpmt:example', $context);

        // TODO Implement the function and return the expected value.
    }

    /**
     * Describes the return value of the {@see self::execute()} method.
     *
     * @return external_description
     */
    public static function execute_returns(): external_description {

        return new external_single_structure([
            'id' => new external_value(PARAM_INT, 'Identifier of the site.'),
            'public_token' => new external_value(PARAM_RAW, 'The public part of the token; this is something that should be present in the external site.'),
        ]);
    }
}
