# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [Unreleased]

### Added
- Support for Laravel 12 and 13.
- Test suite based on Orchestra Testbench and PHPUnit.

### Fixed
- `migrate-data:install` was registered as `migrate:install` on Laravel 13, shadowing Laravel's own command.
- `migrate-data` failed on Laravel 13 when the parent command read options the package does not declare.

### Removed
- **Breaking:** support for Laravel 8 and 9, and for PHP below 8.1. Release this as a new major version.

### Changed
- README compatibility table and corrected install command (`composer require`).
