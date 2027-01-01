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
 * PhysLab assignment submission editor and review viewer.
 *
 * @module     assignsubmission_physlab/editor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {init as initPhysLab} from 'filter_physlab/viewer';
import {getString} from 'core/str';

/**
 * Parse a physlab-submission-v1 JSON string.
 *
 * @param {string} raw
 * @returns {Object}
 */
const parseRecord = (raw) => {
    if (!raw) {
        return {};
    }
    try {
        const obj = JSON.parse(raw);
        return obj && typeof obj === 'object' ? obj : {};
    } catch (e) {
        return {};
    }
};

/**
 * Build the data-physlab embed div with restored rows/prediction.
 *
 * @param {string} preset
 * @param {number} seed
 * @param {Object} state
 * @param {boolean} [readonly]
 * @returns {HTMLDivElement}
 */
const createEmbedDiv = (preset, seed, state, readonly = false) => {
    const div = document.createElement('div');
    div.className = 'physlab-embed';
    div.dataset.physlab = '1';
    div.dataset.preset = state.preset || preset;
    if (readonly) {
        div.dataset.readonly = '1';
    }
    if (state.seed || seed) {
        div.dataset.seed = String(state.seed || seed);
    }
    if (Array.isArray(state.rows) && state.rows.length) {
        div.dataset.rows = JSON.stringify(state.rows);
    }
    if (state.prediction !== undefined && state.prediction !== null) {
        div.dataset.prediction = String(state.prediction);
    }
    return div;
};

/**
 * Mount the interactive PhysLab simulation inside the submission form.
 *
 * @param {string} hostId
 * @param {string} fieldName
 */
export const initEditor = async(hostId, fieldName) => {
    const host = document.getElementById(hostId);
    const input = document.querySelector(`input[name="${fieldName}"]`);
    if (!host || !input) {
        return;
    }
    const {preset = 'lab-g-pendulum', seed = 1} = JSON.parse(host.dataset.settings || '{}');
    const saved = parseRecord(input.value);
    const state = {
        schema: 'physlab-submission-v1',
        preset: saved.preset || preset,
        seed: saved.seed || seed,
        rows: Array.isArray(saved.rows) ? saved.rows : [],
        prediction: saved.prediction ?? null,
        observed: Boolean(saved.observed),
        notes: typeof saved.notes === 'string' ? saved.notes : '',
    };
    const sync = () => {
        input.value = JSON.stringify(state);
    };

    host.textContent = '';
    const embed = createEmbedDiv(preset, seed, state);
    embed.addEventListener('physlab:table', (e) => {
        state.rows = (e.detail && Array.isArray(e.detail.rows)) ? e.detail.rows : [];
        sync();
    });
    embed.addEventListener('physlab:prediction', (e) => {
        state.prediction = e.detail ? e.detail.prediction : null;
        sync();
    });
    embed.addEventListener('physlab:observed', () => {
        state.observed = true;
        sync();
    });

    const notesWrap = document.createElement('div');
    notesWrap.className = 'assignsubmission_physlab_notes';
    const label = document.createElement('label');
    label.className = 'assignsubmission_physlab_notes_label';
    label.textContent = await getString('noteslabel', 'assignsubmission_physlab');
    const textarea = document.createElement('textarea');
    textarea.className = 'form-control';
    textarea.rows = 3;
    textarea.value = state.notes;
    textarea.addEventListener('input', () => {
        state.notes = textarea.value;
        sync();
    });
    notesWrap.append(label, textarea);
    host.append(embed, notesWrap);
    initPhysLab();
};

/**
 * Mount the PhysLab review viewer for grading and student review.
 *
 * @param {string} hostId element with data-payload and data-settings
 */
export const initViewer = async(hostId) => {
    const host = document.getElementById(hostId);
    const payload = host?.dataset.payload;
    if (!payload) {
        return;
    }
    const {preset: defaultPreset = 'lab-g-pendulum'} = JSON.parse(host.dataset.settings || '{}');
    const state = parseRecord(payload);
    host.textContent = '';
    const embed = createEmbedDiv(defaultPreset, state.seed || 1, state, true);
    host.appendChild(embed);
    if (state.notes) {
        const notesWrap = document.createElement('div');
        notesWrap.className = 'assignsubmission_physlab_notes';
        const label = document.createElement('div');
        label.className = 'assignsubmission_physlab_notes_label';
        label.textContent = await getString('noteslabel', 'assignsubmission_physlab');
        const box = document.createElement('div');
        box.className = 'border rounded p-2 bg-light';
        box.textContent = state.notes;
        notesWrap.append(label, box);
        host.appendChild(notesWrap);
    }
    initPhysLab();
};
