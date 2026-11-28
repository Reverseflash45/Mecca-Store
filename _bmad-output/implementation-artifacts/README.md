# BMAD Implementation Artifacts

Canonical BMM implementation planning outputs.

- Story files (57, dikerjakan tim): `stories/`
- Penugasan 5 anggota per sprint: `team-sprint-plan.md`
- Sprint tracking: `sprint-status.yaml`
- Referensi detail PBI asli (tasks, dev notes; bukan story aktif): `pbi-source/`
- Readiness gate: `../planning-artifacts/implementation-readiness.md` — **PASS** (2026-11-28)

`implementation-readiness.md` di folder ini adalah laporan mekanis dari `python .sharrowkin/scripts/verify_bmad_readiness.py` (struktur 57 story, paritas AC, SP per sprint, penugasan). Jalankan ulang setiap kali story atau sprint-status berubah; test-nya: `python -m unittest test_bmad_artifacts` dari folder skrip.
