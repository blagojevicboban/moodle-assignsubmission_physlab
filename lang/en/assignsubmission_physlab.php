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
 * English strings for assignsubmission_physlab.
 *
 * @package    assignsubmission_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['default'] = 'Enabled by default';
$string['default_help'] = 'If set, this submission method will be enabled by default for all new assignments.';
$string['enabled'] = 'PhysLab experiment';
$string['enabled_help'] = 'If enabled, students can run an interactive physics simulation, record measurements and submit their findings.';
$string['error_toolarge'] = 'The PhysLab submission exceeds the {$a} KB size limit.';
$string['group_labs'] = 'Laboratory exercises';
$string['group_poe'] = 'Predict, observe, explain (POE)';
$string['group_simulations'] = 'Simulations and projects';
$string['noteslabel'] = 'Lab notes / conclusion';
$string['pluginname'] = 'PhysLab experiment';
$string['preset'] = 'Simulation preset ID';
$string['preset_help'] = 'Built-in PhysLab preset identifier (for example lab-g-pendulum, lab-energy-pendulum, uniform-motion).';
$string['privacy:metadata:assignmentid'] = 'Assignment ID.';
$string['privacy:metadata:payloadpurpose'] = 'The PhysLab experiment data submitted by the student.';
$string['privacy:metadata:submissionpurpose'] = 'The submission ID that links to submissions for the user.';
$string['privacy:metadata:summarycountpurpose'] = 'Number of items in the submitted work.';
$string['privacy:metadata:tablepurpose'] = 'Stores the PhysLab experiment work submitted for each assignment attempt.';
$string['seed'] = 'Random seed';
$string['seed_help'] = 'Fixed integer seed, or 0 to generate a deterministic per-student seed.';
$string['submissionlabel'] = 'PhysLab experiment';
$string['summarycount'] = '{$a} measurements';
