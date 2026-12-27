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
 * Unit tests for assignsubmission_physlab.
 *
 * @package    assignsubmission_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace assignsubmission_physlab;

use assign_submission_physlab;
use assignsubmission_physlab\privacy\provider;
use core_privacy\local\metadata\collection;
use mod_assign_test_generator;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/assign/tests/generator.php');

/**
 * Unit tests for the PhysLab assignment submission plugin.
 *
 * @package    assignsubmission_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \assign_submission_physlab
 */
final class locallib_test extends \advanced_testcase {
    use mod_assign_test_generator;

    /**
     * Saving, viewing, copying, removing and deleting submissions work as expected.
     */
    public function test_save_copy_remove_and_oversized(): void {
        $this->resetAfterTest();

        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $assign = $this->create_instance($course, ['assignsubmission_physlab_enabled' => 1]);
        $plugin = $assign->get_submission_plugin_by_type('physlab');

        $this->setUser($student);
        $submission = $assign->get_user_submission($student->id, true);
        $this->assertTrue($plugin->is_empty($submission));

        // Oversized payload is rejected with a clear error message instead of silently saving empty.
        $notes = str_repeat('a', assign_submission_physlab::MAX_BYTES + 100);
        $toobig = (object) [assign_submission_physlab::FIELD => json_encode(['notes' => $notes])];
        $this->assertFalse($plugin->save($submission, $toobig));
        $this->assertNotEmpty($plugin->get_error());

        // Valid payload with measurement rows and notes is saved and summarised.
        $payload = json_encode([
            'schema' => 'physlab-submission-v1',
            'preset' => 'lab-g-pendulum',
            'seed' => 42,
            'rows' => [['L' => 0.5, 't10' => 14.2], ['L' => 0.7, 't10' => 16.8]],
            'notes' => 'g = 9.81 m/s^2',
        ]);
        $this->assertTrue($plugin->save($submission, (object) [assign_submission_physlab::FIELD => $payload]));
        $this->assertFalse($plugin->is_empty($submission));

        $showlink = false;
        $summary = $plugin->view_summary($submission, $showlink);
        $this->assertTrue($showlink);
        $this->assertStringContainsString('2', $summary);

        // Copy submission to a new attempt.
        $dest = $assign->get_user_submission($student->id, true, 1);
        $this->assertTrue($plugin->copy_submission($submission, $dest));
        $this->assertFalse($plugin->is_empty($dest));

        // Remove single submission.
        $this->assertTrue($plugin->remove($dest));
        $this->assertTrue($plugin->is_empty($dest));

        // Delete instance removes remaining records.
        $this->assertTrue($plugin->delete_instance());
        $this->assertTrue($plugin->is_empty($submission));
    }

    /**
     * Preset options return grouped labs, POE and simulation presets and preserve custom IDs.
     */
    public function test_preset_options(): void {
        $groups = assign_submission_physlab::preset_options('custom-exercise');
        $this->assertCount(3, $groups);
        $flat = array_merge(...array_values($groups));
        $this->assertArrayHasKey('lab-g-pendulum', $flat);
        $this->assertArrayHasKey('newton-tube', $flat);
        $this->assertArrayHasKey('custom-exercise', $flat);
    }

    /**
     * Privacy provider describes the assignsubmission_physlab table.
     */
    public function test_privacy_metadata(): void {
        $collection = new collection('assignsubmission_physlab');
        $collection = provider::get_metadata($collection);
        $this->assertNotEmpty($collection->get_collection());
    }
}
