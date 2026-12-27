# Changelog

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
