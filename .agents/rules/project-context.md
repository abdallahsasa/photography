---
trigger: always_on
description: Always read and maintain PROJECT_CONTEXT.md as the living architectural knowledge base for this repository.
---

# Project Context & Navigation Rules

Follow these rules in every session working on this repository:

1. **Read `PROJECT_CONTEXT.md` first** before starting any task, planning, or making code edits.
2. **Locate relevant files through the Feature-to-File Index** in `PROJECT_CONTEXT.md` instead of searching blindly.
3. **Avoid full repository scanning** unless `PROJECT_CONTEXT.md` does not cover the area you need.
4. **Always read the actual relevant source files** before editing them.
5. **Preserve existing architecture, conventions, database denominations (Old SYP base), localization (AR/EN/TR), and design system.** Do not rebuild existing features from scratch.
6. **Update `PROJECT_CONTEXT.md` after every meaningful modification** (new/modified files, migrations, routes, commands, settings, or behavior changes).
7. **Keep the directory tree, feature-to-file index, and development changelog synchronized** in `PROJECT_CONTEXT.md`.
8. **Treat actual source code as authoritative** whenever `PROJECT_CONTEXT.md` and source code differ, and fix any drift in `PROJECT_CONTEXT.md`.
