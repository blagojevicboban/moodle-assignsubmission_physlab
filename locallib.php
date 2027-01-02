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
 * PhysLab submission plugin for Moodle Assignments.
 *
 * @package    assignsubmission_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */


/**
 * Library class for the PhysLab submission plugin.
 *
 * @package    assignsubmission_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class assign_submission_physlab extends assign_submission_plugin {
    /** @var string Name of the form field holding the serialized submission payload. */
    const FIELD = 'assignsubmission_physlab_data';

    /** @var int Maximum serialized submission size in bytes (256 KB). */
    const MAX_BYTES = 262144;

    /** @var string[] Laboratory exercise presets. */
    private const LAB_PRESETS = [
        'lab-g-pendulum', 'lab-energy-pendulum', 'lab-reaction-time', 'lab-salt-freezing',
        'lab-mixing-water', 'lab-ohm', 'lab-tangent-galvanometer', 'lab-laser-divergence',
        'measure-ruler', 'measure-stopwatch',
    ];

    /** @var string[] Predict-observe-explain presets. */
    private const POE_PRESETS = [
        'newton-second', 'newton-third', 'weightlessness', 'loop-the-loop', 'newton-tube',
        'archimedes', 'thermal-expansion', 'water-anomaly', 'faraday-cage', 'motor-commutator',
        'induction-speed', 'spring-period', 'pendulum-period', 'half-life-prediction',
    ];

    /** @var string[] All sandbox, demonstration and project presets for open lab reports. */
    private const SIM_PRESETS = [
        'units-convert', 'vector-add',
        'uniform-motion', 'accelerated-motion', 'braking', 'relative-velocity',
        'friction-horizontal', 'inclined-plane', 'forces-diagram', 'lift-weight',
        'energy-pendulum', 'lever', 'inclined-plane-machine',
        'projectile', 'gravitation',
        'atmospheric-pressure', 'buoyancy', 'capillarity',
        'temperature-scales', 'calorimeter', 'phase-changes', 'house-insulation', 'greenhouse-effect',
        'first-law', 'heat-engine', 'project-led-lamp', 'project-house-insulation',
        'coulomb-law', 'field-lines', 'potential-voltage', 'electroscope', 'lightning-rod',
        'magnet-field', 'oersted', 'electromagnet', 'charged-particle', 'electric-motor',
        'faraday-induction', 'ac-generator', 'dc-generator', 'transformer', 'power-transmission',
        'project-war-of-currents',
        'spring-oscillator', 'resonance',
        'wave-types', 'sound-tone', 'doppler', 'noise-level',
        'refraction', 'total-reflection', 'plane-mirror', 'curved-mirror', 'thin-lens', 'magnifying-glass',
        'prism-dispersion', 'human-eye',
        'photoelectric-effect', 'hydrogen-spectrum', 'xray-tube', 'laser-emission',
        'binding-energy', 'half-life', 'radiation-shielding', 'alpha-paper', 'project-nuclear-safety',
        'kepler-laws', 'solar-system-model', 'hubble-law', 'hr-diagram',
    ];

    /**
     * Build grouped preset options with localized titles from filter_physlab.
     *
     * @param string $current Currently saved preset ID, if any.
     * @return array[]
     */
    public static function preset_options(string $current = ''): array {
        $label = static function (string $id): string {
            $key = 'preset_' . $id . '_title';
            if (get_string_manager()->string_exists($key, 'filter_physlab')) {
                return get_string($key, 'filter_physlab') . ' (' . $id . ')';
            }
            return $id;
        };
        $groups = [
            get_string('group_labs', 'assignsubmission_physlab') => array_combine(
                self::LAB_PRESETS,
                array_map($label, self::LAB_PRESETS)
            ),
            get_string('group_poe', 'assignsubmission_physlab') => array_combine(
                self::POE_PRESETS,
                array_map($label, self::POE_PRESETS)
            ),
            get_string('group_simulations', 'assignsubmission_physlab') => array_combine(
                self::SIM_PRESETS,
                array_map($label, self::SIM_PRESETS)
            ),
        ];
        if ($current !== '' && !in_array($current, array_merge(self::LAB_PRESETS, self::POE_PRESETS, self::SIM_PRESETS), true)) {
            $groups[get_string('group_simulations', 'assignsubmission_physlab')][$current] = $label($current);
        }
        return $groups;
    }

    /**
     * Get the name of the submission plugin.
     *
     * @return string
     */
    public function get_name() {
        return get_string('pluginname', 'assignsubmission_physlab');
    }

    /**
     * Fetch the submission record from assignsubmission_physlab.
     *
     * @param int $submissionid
     * @return stdClass|false
     */
    private function get_record(int $submissionid) {
        global $DB;
        return $DB->get_record('assignsubmission_physlab', ['submission' => $submissionid]);
    }

    /**
     * Validate and count items in the submitted payload.
     *
     * @param string $raw
     * @return array [string $cleanpayload, int $count]
     */
    protected function parse_payload(string $raw): array {
        $trimmed = trim($raw);
        if ($trimmed === '' || strlen($trimmed) > self::MAX_BYTES) {
            return ['', 0];
        }
        $decoded = json_decode($trimmed, true);
        if (!is_array($decoded)) {
            return ['', 0];
        }
        $rows = is_array($decoded['rows'] ?? null) ? count($decoded['rows']) : 0;
        $haspred = !empty($decoded['prediction']);
        $hasnotes = trim((string) ($decoded['notes'] ?? '')) !== '';
        if ($rows === 0 && !$haspred && !$hasnotes) {
            return ['', 0];
        }
        return [$trimmed, max(1, $rows)];
    }

    /**
     * Settings for this submission plugin in the assignment form.
     *
     * @param MoodleQuickForm $mform
     * @return void
     */
    public function get_settings(MoodleQuickForm $mform) {
        $current = (string) ($this->get_config('preset') ?: 'lab-g-pendulum');
        $mform->addElement(
            'selectgroups',
            'assignsubmission_physlab_preset',
            get_string('preset', 'assignsubmission_physlab'),
            self::preset_options($current)
        );
        $mform->addHelpButton('assignsubmission_physlab_preset', 'preset', 'assignsubmission_physlab');
        $mform->setDefault('assignsubmission_physlab_preset', $current);
        $mform->hideIf('assignsubmission_physlab_preset', 'assignsubmission_physlab_enabled', 'notchecked');

        $mform->addElement(
            'text',
            'assignsubmission_physlab_seed',
            get_string('seed', 'assignsubmission_physlab'),
            ['size' => 12]
        );
        $mform->setType('assignsubmission_physlab_seed', PARAM_INT);
        $mform->addHelpButton('assignsubmission_physlab_seed', 'seed', 'assignsubmission_physlab');
        $mform->setDefault('assignsubmission_physlab_seed', (int) $this->get_config('seed'));
        $mform->hideIf('assignsubmission_physlab_seed', 'assignsubmission_physlab_enabled', 'notchecked');
    }

    /**
     * Save the settings for the PhysLab submission plugin.
     *
     * @param stdClass $data
     * @return bool
     */
    public function save_settings(stdClass $data) {
        $this->set_config('preset', trim((string) ($data->assignsubmission_physlab_preset ?? 'lab-g-pendulum')));
        $this->set_config('seed', (int) ($data->assignsubmission_physlab_seed ?? 0));
        return true;
    }

    /**
     * Add form elements for the student submission editor.
     *
     * @param mixed $submission
     * @param MoodleQuickForm $mform
     * @param stdClass $data
     * @return bool
     */
    public function get_form_elements($submission, MoodleQuickForm $mform, stdClass $data) {
        global $PAGE;
        $stored = '';
        if ($submission) {
            $rec = $this->get_record((int) $submission->id);
            if ($rec && !empty($rec->payload)) {
                $stored = (string) $rec->payload;
            }
        }
        $mform->addElement('hidden', self::FIELD, $stored);
        $mform->setType(self::FIELD, PARAM_RAW);
        $hostid = 'assignsubmission_physlab_editor_' . ($submission ? (int) $submission->id : 0);
        global $USER;
        $seed = (int) $this->get_config('seed');
        if ($seed === 0) {
            $userid = $submission && !empty($submission->userid) ? (int) $submission->userid : (int) $USER->id;
            $seed = abs(crc32($this->assignment->get_instance()->id . ':' . $userid)) % 999999 + 1;
        }
        $mform->addElement(
            'static',
            'assignsubmission_physlab_host',
            get_string('submissionlabel', 'assignsubmission_physlab'),
            html_writer::div('', 'assignsubmission_physlab_container', [
                'id' => $hostid,
                'data-settings' => json_encode([
                    'preset' => (string) ($this->get_config('preset') ?: 'lab-g-pendulum'),
                    'seed' => $seed,
                ]),
            ])
        );
        $PAGE->requires->js_call_amd('assignsubmission_physlab/editor', 'initEditor', [$hostid, self::FIELD]);
        return true;
    }

    /**
     * Save the student's submission.
     *
     * @param stdClass $submission
     * @param stdClass $data
     * @return bool
     */
    public function save(stdClass $submission, stdClass $data) {
        global $DB;
        $raw = (string) ($data->{self::FIELD} ?? '');
        if (strlen(trim($raw)) > self::MAX_BYTES) {
            $this->set_error(get_string('error_toolarge', 'assignsubmission_physlab', (int) (self::MAX_BYTES / 1024)));
            return false;
        }
        [$payload, $count] = $this->parse_payload($raw);
        $existing = $this->get_record((int) $submission->id);
        if ($existing) {
            $existing->payload = $payload;
            $existing->summarycount = $count;
            return $DB->update_record('assignsubmission_physlab', $existing);
        }
        $rec = (object) [
            'assignment' => (int) $this->assignment->get_instance()->id,
            'submission' => (int) $submission->id,
            'payload' => $payload,
            'summarycount' => $count,
        ];
        return $DB->insert_record('assignsubmission_physlab', $rec) > 0;
    }

    /**
     * Short summary in the grading table (links to the full interactive view).
     *
     * @param stdClass $submission
     * @param bool $showviewlink
     * @return string
     */
    public function view_summary(stdClass $submission, &$showviewlink) {
        $rec = $this->get_record((int) $submission->id);
        if (!$rec || empty($rec->payload) || (int) $rec->summarycount === 0) {
            return '';
        }
        $showviewlink = true;
        return get_string('summarycount', 'assignsubmission_physlab', (int) $rec->summarycount);
    }

    /**
     * Full interactive view for the teacher (in Grader) and the student.
     *
     * @param stdClass $submission
     * @return string
     */
    public function view(stdClass $submission) {
        global $PAGE;
        $rec = $this->get_record((int) $submission->id);
        if (!$rec || empty($rec->payload)) {
            return '';
        }
        $hostid = 'assignsubmission_physlab_view_' . (int) $submission->id;
        $PAGE->requires->js_call_amd('assignsubmission_physlab/editor', 'initViewer', [$hostid]);
        return html_writer::div('', 'assignsubmission_physlab_container', [
                'id' => $hostid,
                'data-payload' => (string) $rec->payload,
                'data-settings' => json_encode([
                    'preset' => (string) ($this->get_config('preset') ?: 'lab-g-pendulum'),
                ]),
            ]);
    }

    /**
     * Whether the submission is empty.
     *
     * @param stdClass $submission
     * @return bool
     */
    public function is_empty(stdClass $submission) {
        $rec = $this->get_record((int) $submission->id);
        return !$rec || empty($rec->payload) || (int) $rec->summarycount === 0;
    }

    /**
     * Copy submission data to a new attempt.
     *
     * @param stdClass $sourcesubmission
     * @param stdClass $destsubmission
     * @return bool
     */
    public function copy_submission(stdClass $sourcesubmission, stdClass $destsubmission) {
        global $DB;
        $rec = $this->get_record((int) $sourcesubmission->id);
        if ($rec) {
            unset($rec->id);
            $rec->submission = (int) $destsubmission->id;
            $DB->insert_record('assignsubmission_physlab', $rec);
        }
        return true;
    }

    /**
     * Remove a single submission record.
     *
     * @param stdClass $submission
     * @return bool
     */
    public function remove(stdClass $submission) {
        global $DB;
        $DB->delete_records('assignsubmission_physlab', ['submission' => (int) $submission->id]);
        return true;
    }

    /**
     * Delete all records when the assignment instance is deleted.
     *
     * @return bool
     */
    public function delete_instance() {
        global $DB;
        $DB->delete_records('assignsubmission_physlab', ['assignment' => (int) $this->assignment->get_instance()->id]);
        return true;
    }
}
