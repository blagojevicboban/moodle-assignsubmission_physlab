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
 * Restore definition for assignsubmission_physlab.
 *
 * @package    assignsubmission_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */


/**
 * Restore subplugin class for PhysLab assignment submissions.
 *
 * @package    assignsubmission_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class restore_assignsubmission_physlab_subplugin extends restore_subplugin {
    /**
     * Define the paths to restore.
     *
     * @return array
     */
    protected function define_submission_subplugin_structure() {
        $paths = [];
        $elename = $this->get_namefor('submission');
        $elepath = $this->get_pathfor('/submission_physlab');
        $paths[] = new restore_path_element($elename, $elepath);
        return $paths;
    }

    /**
     * Process a restored PhysLab submission record.
     *
     * @param mixed $data
     * @return void
     */
    public function process_assignsubmission_physlab_submission($data) {
        global $DB;
        $data = (object) $data;
        $data->assignment = $this->get_new_parentid('assign');
        $data->submission = $this->get_mappingid('submission', $data->submission);
        $DB->insert_record('assignsubmission_physlab', $data);
    }
}
