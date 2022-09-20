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
 * External functions and services provided by the plugin are declared here.
 *
 * @package     local_soluttolxpmt
 * @category    external
 * @copyright   2022 Gilson Ricnón <gilson.rincon@soluttoconsulting.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [

    'local_soluttolxpmt_list_sites' => [
        'classname' => '\local_soluttolxpmt\external\list_sites',
        'methodname' => 'execute',
        'description' => 'Returns a paginated list of registered sites.',
        'type' => 'read',
        'ajax' => true,
        'loginrequired' => true,
        'readonlysession' => false,
    ],

    'local_soluttolxpmt_add_site' => [
        'classname' => '\local_soluttolxpmt\external\add_site',
        'methodname' => 'execute',
        'description' => 'Adds a new external site.',
        'type' => 'write',
        'ajax' => true,
        'loginrequired' => true,
        'readonlysession' => false,
    ],
];

$services = [
    'External sites management' => [
        'functions' => [
            'local_soluttolxpmt_list_sites',
            'local_soluttolxpmt_add_site',
        ],
        'shortname' => 'external_sites_management',
        'requiredcapability' => 'local/soluttolxpmt:manage',
        'enabled' => true,
        'downloadfiles' => false,
        'uploadfiles' => false,
    ],
];
