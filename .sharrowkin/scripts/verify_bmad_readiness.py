"""Verify artifact integrity separately from semantic readiness; never infer approval.

Structure checked (2026-11-28): Epic 0 (scaffold) + epics PBI-01..16 + PBI-18 split into N.M stories,
one story file per epics.md story, sprint-status keys == story files, AC parity
between epics.md and story files, every legacy PBI AC covered exactly once,
SP per sprint == FSD 4.5 baseline, every story has a team assignee.
Writes a current report. Exit 1 unless integrity, semantic gate, and all stories are ready.
"""
from collections import Counter
from pathlib import Path
import re

ROOT = Path(__file__).resolve().parents[2]
PLAN = ROOT / '_bmad-output/planning-artifacts'
IMPL = ROOT / '_bmad-output/implementation-artifacts'
EXPECTED_EPICS = set(range(0, 17)) | {18}  # Epic 0 = Fondasi Proyek (scaffold, no PBI)
# Implementation sprints 7-11 == FSD 4.5 Sprint 1-5 (Notion board uses 1-6 for research/docs/Figma).
SPRINT_SP = {'7': 34, '8': 39, '9': 26, '10': 29, '11': 21, 'Stabilisasi': 5}
TEAM = ('Alan', 'Vito', 'Faza', 'Sukma', 'Fernandito')
checks = []


def check(name, ok, detail):
    checks.append((name, bool(ok), detail))


def read(path):
    return path.read_text(encoding='utf-8') if path.exists() else ''


def story_criteria(text):
    """AC list from a story file: lines `N. **AC-id** text`."""
    section = re.search(r'(?ms)^## Acceptance Criteria\s*\n(.*?)(?=^## |\Z)', text)
    if not section:
        raise ValueError('Missing Acceptance Criteria section')
    result = re.findall(r'^\d+\.\s+\*\*(AC-[\w.]+)\*\*\s+(.*)$', section.group(1), re.M)
    if not result:
        raise ValueError('Empty AC')
    return result


def epic_stories(epic):
    """{(epic, story): block} for every `### Story N.M:` in epics.md."""
    blocks = {}
    for m in re.finditer(r'(?ms)^### Story (\d+)\.(\d+):.*?(?=^### Story |^## |\Z)', epic):
        blocks[(int(m.group(1)), int(m.group(2)))] = m.group(0)
    return blocks


def main():
    checks.clear()
    prds = list((PLAN / 'prds').glob('*/prd.md'))
    spines = list((PLAN / 'architecture').glob('*/ARCHITECTURE-SPINE.md'))
    epic = read(PLAN / 'epics.md')
    status = read(IMPL / 'sprint-status.yaml')
    semantic = read(PLAN / 'implementation-readiness.md')
    stories = {tuple(map(int, p.name.split('-')[:2])): p for p in (IMPL / 'stories').glob('*.md')}

    check('Canonical planning artifacts', len(prds) == len(spines) == 1 and bool(epic), 'one PRD/spine/epics')
    check('Official framework/config', (ROOT / '_bmad/_config/manifest.yaml').exists(), '_bmad official manifest')
    check('FSD provenance', all('FSD_Kelompok4.pdf' in read(p) for p in prds + spines), 'source referenced')
    epics = set(map(int, re.findall(r'^## Epic (\d+):', epic, re.M)))
    check('Epic 0 + PBI-01..16 + PBI-18, no PBI-17', epics == EXPECTED_EPICS, str(sorted(epics)))

    blocks = epic_stories(epic)
    check('Story files == epics.md stories', set(blocks) == set(stories), f'{len(blocks)} in epics / {len(stories)} files')
    tracking = dict(re.findall(r'^  (\d+-\d+-[^:]+):\s*(\S+)', status, re.M))
    check('Sprint-status keys == story files', set(tracking) == {p.stem for p in stories.values()}, f'{len(tracking)} statuses')

    all_ready, ac_ids, sprint_sp, members = True, Counter(), Counter(), Counter()
    for key in sorted(stories):
        path, label = stories[key], f'{key[0]}.{key[1]}'
        text = read(path)
        current = (re.search(r'^status:\s*(\S+)', text, re.M) or [None, 'missing'])[1]
        check(f'Status sync {label}', tracking.get(path.stem) == current, current)
        try:
            ac = story_criteria(text)
        except ValueError as exc:
            check(f'AC present {label}', False, str(exc))
            continue
        ac_ids.update(a for a, _ in ac)
        epic_ac = re.findall(r'^- \*\*(AC-[\w.]+):\*\* (.*)$', blocks.get(key, ''), re.M)
        check(f'AC parity {label}', ac == epic_ac, f'{len(ac)} AC')
        sp = re.search(r'^estimate:\s*(\d+)', text, re.M)
        sprint = re.search(r'^sprint:\s*"([^"]+)"', text, re.M)
        assignee = re.search(r'^assignee:\s*"([^"—]+?) —', text, re.M)
        if sp and sprint:
            sprint_sp[sprint.group(1)] += int(sp.group(1))
        check(f'Assignee {label}', assignee and assignee.group(1) in TEAM, assignee.group(1) if assignee else 'missing')
        if assignee:
            members[assignee.group(1)] += 1
        ready = current in ('ready-for-dev', 'in-progress', 'review', 'done') and 'readiness: ready' in text and 'DoR PASS' in text
        all_ready = all_ready and ready
        check(f'Honest readiness {label}', ready or current in ('backlog', 'in-progress', 'review', 'done'), current)

    legacy = [a for a in ac_ids if re.fullmatch(r'AC-\d+\.\d+', a)]
    dup = [a for a, n in ac_ids.items() if n > 1]
    check('Legacy PBI AC covered once', not dup and len(legacy) == 133, f'{len(legacy)} legacy AC, duplicates={dup}')
    check('SP per sprint == FSD 4.5 baseline', dict(sprint_sp) == SPRINT_SP, str(dict(sprint_sp)))
    check('Every team member assigned', set(members) == set(TEAM), str(dict(members)))
    check('Semantic review recorded', bool(re.search(r'^## Verdict: (PASS|FAIL|CONCERNS)$', semantic, re.M)), 'artifact-based semantic review')

    integrity = all(ok for _, ok, _ in checks)
    semantic_pass = bool(re.search(r'^## Verdict: PASS$', semantic, re.M))
    ready = integrity and semantic_pass and all_ready
    lines = ['# BMAD Implementation Readiness — current verification', '',
             f'**Artifact integrity: {"PASS" if integrity else "FAIL"}**',
             f'**Ready for development: {"PASS" if ready else "FAIL"}**', '',
             f'{len(stories)} stories; {sum(ac_ids.values())} AC. Mechanical integrity is not semantic approval.',
             'Semantic findings: [planning gate](../planning-artifacts/implementation-readiness.md). Team plan: [team-sprint-plan.md](team-sprint-plan.md).', '',
             '| Check | Result | Evidence |', '|---|---|---|']
    lines += [f'| {n} | {"PASS" if ok else "FAIL"} | {d} |' for n, ok, d in checks]
    lines += ['', 'PBI-17 remains Won\'t. No application build/runtime test is claimed by this script.']
    (IMPL / 'implementation-readiness.md').write_text('\n'.join(lines) + '\n', encoding='utf-8')
    print(f'Artifact integrity: {"PASS" if integrity else "FAIL"}; stories={len(stories)}; AC={sum(ac_ids.values())}')
    print(f'BMAD readiness: {"PASS" if ready else "FAIL"}; semantic gate={"PASS" if semantic_pass else "FAIL"}; all_ready={all_ready}')
    for n, ok, d in checks:
        if not ok:
            print(f'  FAIL {n}: {d}')
    return 0 if ready else 1


if __name__ == '__main__':
    raise SystemExit(main())
