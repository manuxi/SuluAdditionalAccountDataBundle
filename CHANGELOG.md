# Changelog

Earlier versions are described in the [releases on GitHub](https://github.com/manuxi/SuluAdditionalAccountDataBundle/releases) and in the commit history.

## 3.0.1 (2026-12-23)

> Applications that configure `framework.default_locale` now get their own value; before, the bundle silently forced `en`. Check locale dependent output after updating.

### Fixed

- The bundle no longer overwrites `framework.default_locale` of the project with `en`. It only adds its translation path now, as prepended config, so the project's own `framework` config keeps winning.

### Changed

- composer.json: removed the `version` field, the version comes from the git tag
