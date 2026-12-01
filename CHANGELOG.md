# Changelog

## 2.2.5 - 2026-11-25

- Reorganized theme SCSS into Moodle component partials and kept the primary and accent RGB colour tokens synchronized in light and dark modes.
- Refined activity icon styling across course listings and activity headers, login styling, responsive layout and dark-mode surfaces.
- Removed the theme-specific editing switch template and updated administration URLs.
- Added an explicit empty capability definition file to clear stale theme-owned MCP capabilities during upgrades; MCP capabilities remain owned by `local_mcp`.
- Updated regression tests and resolved code-checker issues after the SCSS refactor.

**Comparison:** [2.2.4...2.2.5](https://github.com/EduardoKrausME/moodle-theme_learnlingo/compare/2.2.4...2.2.5)

## 2.2.4 - 2026-11-23

- Preserved the configured Moodle site logo during LearnLingo installation and added regression coverage for logo preservation.
- Restored context page headers and the native Moodle editing switch label in the navbar.
- Added course activity rendering templates and refined course card, section title, activity icon and navbar styles.

**Comparison:** [2.2.3...2.2.4](https://github.com/EduardoKrausME/moodle-theme_learnlingo/compare/2.2.3...2.2.4)

## 2.2.3 - 2026-11-22

- Added bilingual theme documentation and copy-and-paste setup guides.
- Refined course card styling, drawer templates and accessibility toolbar styles, with course card regression tests.

**Comparison:** [2.2.2...2.2.3](https://github.com/EduardoKrausME/moodle-theme_learnlingo/compare/2.2.2...2.2.3)

## 2.2.2 - 2026-11-21

- Added an accessibility toolbar with display controls, settings, language strings and bundled assets.
- Added accessibility logging and privacy-provider support, database changes and regression tests.

**Comparison:** [2.2.1...2.2.2](https://github.com/EduardoKrausME/moodle-theme_learnlingo/compare/2.2.1...2.2.2)

This changelog records verified changes in published GitHub releases. Each entry compares the release tag with the immediately preceding published release; changes made after the tag are excluded. Earlier releases are available in GitHub's release history.

## 2.2.1 - 2026-11-16

- Improved export of public theme colors and the configured Moodle logo to mobile application builders, with validation against the stored logo file.
- Added a public mobile branding endpoint and regression coverage for branding.
- Adjusted navbar, drawer control and page layout SCSS.

**Comparison:** [2.2.0...2.2.1](https://github.com/EduardoKrausME/moodle-theme_learnlingo/compare/2.2.0...2.2.1)

## 2.2.0 - 2026-11-15

- Removed the standalone visual editor and obsolete editor references while retaining MCP-related links.
- Exposed LearnLingo brand colors and navbar tokens to Kopere Mobile.
- Updated mobile branding tests and Moodle coding-standard compatibility.

**Comparison:** [2.1.1...2.2.0](https://github.com/EduardoKrausME/moodle-theme_learnlingo/compare/2.1.1...2.2.0)

## 2.1.1 - 2026-11-14

- Moved visual editor asset listing and deletion to Moodle external services.
- Fixed dark-mode homepage color-scheme inheritance and aligned the generated JavaScript asset and PHP tests.
- Added third-party library attribution, localized footer text and PHP file headers.

**Comparison:** [2.1.0...2.1.1](https://github.com/EduardoKrausME/moodle-theme_learnlingo/compare/2.1.0...2.1.1)

## 2.1.0 - 2026-11-14

- Added content editor guidance to page forms and improved branding JSON administration styling.
- Updated navbar customization guidance for MCP clients and theme rendering/layout controls.
- Revised bundled fonts and associated theme styles.

**Comparison:** [2.0.3...2.1.0](https://github.com/EduardoKrausME/moodle-theme_learnlingo/compare/2.0.3...2.1.0)
