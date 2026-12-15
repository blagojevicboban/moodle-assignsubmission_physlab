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

namespace assignsubmission_physlab\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;
use mod_assign\privacy\assign_plugin_request_data;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/assign/locallib.php');

/**
 * Privacy provider for assignsubmission_physlab.
 *
 * @package    assignsubmission_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \mod_assign\privacy\assignsubmission_provider,
    \mod_assign\privacy\assignsubmission_user_provider {
    /**
     * Describe personal data stored by this plugin.
     *
     * @param collection $collection
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table('assignsubmission_physlab', [
            'assignment' => 'privacy:metadata:assignmentid',
            'submission' => 'privacy:metadata:submissionpurpose',
            'payload' => 'privacy:metadata:payloadpurpose',
            'summarycount' => 'privacy:metadata:summarycountpurpose',
        ], 'privacy:metadata:tablepurpose');
        return $collection;
    }

    /**
     * Contexts are handled by mod_assign.
     *
     * @param int $userid
     * @param contextlist $contextlist
     * @return void
     */
    public static function get_context_for_userid_within_submission(int $userid, contextlist $contextlist) {
        return;
    }

    /**
     * Student user ids are handled by mod_assign.
     *
     * @param \mod_assign\privacy\useridlist $useridlist
     * @return void
     */
    public static function get_student_user_ids(\mod_assign\privacy\useridlist $useridlist) {
        return;
    }

    /**
     * User ids are handled by mod_assign.
     *
     * @param userlist $userlist
     * @return void
     */
    public static function get_userids_from_context(userlist $userlist) {
        return;
    }

    /**
     * Export the submitted work for a user.
     *
     * @param assign_plugin_request_data $exportdata
     * @return void
     */
    public static function export_submission_user_data(assign_plugin_request_data $exportdata) {
        global $DB;
        if ($exportdata->get_user() !== null) {
            return;
        }
        $submission = $exportdata->get_pluginobject();
        $rec = $DB->get_record('assignsubmission_physlab', ['submission' => $submission->id]);
        if ($rec) {
            $context = $exportdata->get_context();
            $path = array_merge($exportdata->get_subcontext(), [get_string('pluginname', 'assignsubmission_physlab')]);
            writer::with_context($context)->export_data($path, (object) [
                'summarycount' => (int) $rec->summarycount,
                'payload' => (string) $rec->payload,
            ]);
        }
    }

    /**
     * Delete all submission records for an assignment context.
     *
     * @param assign_plugin_request_data $requestdata
     * @return void
     */
    public static function delete_submission_for_context(assign_plugin_request_data $requestdata) {
        global $DB;
        $DB->delete_records('assignsubmission_physlab', ['assignment' => $requestdata->get_assign()->get_instance()->id]);
    }

    /**
     * Delete submission data for a single user.
     *
     * @param assign_plugin_request_data $exportdata
     * @return void
     */
    public static function delete_submission_for_userid(assign_plugin_request_data $exportdata) {
        global $DB;
        $DB->delete_records('assignsubmission_physlab', [
            'assignment' => $exportdata->get_assign()->get_instance()->id,
            'submission' => $exportdata->get_pluginobject()->id,
        ]);
    }

    /**
     * Delete submission data for multiple submissions.
     *
     * @param assign_plugin_request_data $deletedata
     * @return void
     */
    public static function delete_submissions(assign_plugin_request_data $deletedata) {
        global $DB;
        if (empty($deletedata->get_submissionids())) {
            return;
        }
        [$insql, $params] = $DB->get_in_or_equal($deletedata->get_submissionids(), SQL_PARAMS_NAMED);
        $params['assignment'] = $deletedata->get_assign()->get_instance()->id;
        $DB->delete_records_select('assignsubmission_physlab', "assignment = :assignment AND submission {$insql}", $params);
    }
}
