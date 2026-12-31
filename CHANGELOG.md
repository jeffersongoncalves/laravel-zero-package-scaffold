# Changelog

All notable changes to `laravel-zero-package-scaffold` will be documented in this file.

## 1.1.3 - 2026-12-31

### Changed

- Generated workflows now pin `shivammathur/setup-php` to the 2.41.0 release. The previous commit no longer exists upstream (#17).
- Generated workflows use `actions/checkout` v7.0.1, the current `git-auto-commit-action` v7 and `changelog-updater-action` v1.13.4 (#17).

**Full Changelog**: https://github.com/jeffersongoncalves/laravel-zero-package-scaffold/compare/1.1.2...1.1.3

## 1.1.2 - 2026-12-03

### Fixed

- The generated `update-changelog.yml` now checks out and commits to the release target branch instead of a fixed `main`, so it works on multi-branch repos (`1.x`/`2.x`/`3.x`) (#14).

**Full Changelog**: https://github.com/jeffersongoncalves/laravel-zero-package-scaffold/compare/1.1.1...1.1.2

## 1.1.1 - 2026-12-01

### Changed

- `Scaffold::workflowDependabotAutoMerge()` now emits `gh pr merge --squash --delete-branch --match-head-commit`, matching the approved template: the Dependabot branch is deleted after the auto-merge (#13).

## 1.1.0 - 2026-11-18

### Features

- `Scaffold::workflowDependabotAutoMerge()`: the approved `dependabot-auto-merge.yml` (github-actions minor/patch only, single-commit PRs opened by `dependabot[bot]`, merged with `--match-head-commit`).

### CI

- PHPStan runs on PHP 8.4.

## 1.0.2 - 2026-09-10

Fix: gitignore() now accepts a trackComposerLock flag so project-type consumers (laravel-zero-cli) can commit composer.lock instead of ignoring it, matching bb-cli/repos-cli convention.

## 1.0.1 - 2026-09-10

Fix: drop unused /build/ line from scaffolded .gitignore template.

## 1.0.0 - 2026-09-08

Initial release: the 12 byte-identical Scaffold templates extracted from laravel-package-cli and filament-plugin-cli, plus Namespaces reading slug casing from \~/.package/vendornamespace.json.
