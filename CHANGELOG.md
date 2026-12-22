# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Changed

- **Breaking:** Requires Flarum 2.0.
- **Breaking:** The `datlechin-signup-button.forum.sign_up` translation key is now `datlechin-signup-button.forum.index.sign_up_button`.
- The button is hidden from 768px wide, where the header shows its own Sign Up link, instead of from 801px.

### Fixed

- The button was shown when sign up was closed.
- The Start a Discussion button no longer had the log in icon for guests.

[Unreleased]: https://github.com/datlechin/flarum-signup-button/compare/v2.0.0-beta.1...HEAD
