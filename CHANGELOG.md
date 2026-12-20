# Changelog

All notable changes to this project are documented here.
The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [Semantic Versioning](https://semver.org/).

## [1.0.0] - Unreleased

### Added
- Installable Laravel package (`bachiroudev/decoupage-territorial-benin`) with auto-discovered service provider.
- Migrations for departements, communes, arrondissements and quartiers, with foreign keys and configurable table names.
- Eloquent models with relations in both directions (`hasMany`, `belongsTo`, `hasManyThrough`).
- Seed data for the 12 departments and 77 communes of Benin, and the `php artisan decoupage:seed` command.
- Test suite (Orchestra Testbench) and GitHub Actions CI for Laravel 11, 12 and 13.
- MIT license, English README with a French section, contributing guide.

### Changed
- Replaced the earlier Laravel 10 application skeleton (2024) with a standalone package.
- Columns renamed to Laravel conventions (`id`, `name`, `slug`, `departement_id`, ...).

### Fixed
- Migrations no longer declare the primary key twice.
- Model relations point to the right classes.
