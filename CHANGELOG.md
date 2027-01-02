# Changelog

## 0.2.2 (2027-01-02)

- Expanded the grouped preset picker to all 94 PhysLab exercises (10 labs, 14 POE and 70 simulations and projects).
- Added German, Spanish, French, Italian, Polish and Portuguese UI translations (excluded from release archive for AMOS).
- Added Behat smoke test for the assignment submission workspace.
- Requires `filter_physlab` 1.1.0 (`2027010200`).

## 0.2.1 (2027-01-01)

- Fixed (#1): the saved work and the settings of the exercise reach JavaScript as data attributes of the element, not as js_call_amd arguments, which Moodle limits to 1024 characters. A developer debugging notice on the submission pages is gone.

## 0.2.0 - 2026-12-27

- The experiment is chosen from a list grouped into laboratory exercises, predict-observe-explain and simulations.
- The submission is read-only in the grader.
- A submission may have 256 KB; a larger one is refused with a message (before, it was saved empty without a word).
- Unit tests. Requires filter_physlab 0.9.0. Maturity: beta.

## 0.1.0 (2026-12-15)

- First release: PhysLab as an assignment submission type. Students run an interactive physics experiment, record measurements and write a conclusion directly in the assignment.
- The teacher opens every submission in the Moodle grader next to the rubric and the feedback.
- Settings of the assignment: pick the experiment preset and the seed.
- Backup and restore, the Privacy API (export and deletion), copy of a submission, remove and delete of an assignment.
- Strings in English, Serbian Latin and Serbian Cyrillic.
- Requires filter_physlab 2026120801.
