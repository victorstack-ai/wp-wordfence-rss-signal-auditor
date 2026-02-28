# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.1.0] - 2026-02-28

### Added

- Initial release.
- WP-CLI command `wp wordfence-audit plugins` to audit installed plugins against Wordfence RSS vulnerability signals.
- RSS feed parsing with plugin slug extraction from wordpress.org links.
- Version constraint extraction (max inclusive, range inclusive) from advisory text.
- Severity detection (critical, high, medium, low) from advisory content.
- Multiple output formats: table, json, csv, yaml.
