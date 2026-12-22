# Changelog

All notable changes to this project are documented here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and versions follow [Semantic Versioning](https://semver.org/).

## [1.0.1] - 2026-12-22

If you use 1.0.0, please update: the media it imported has no files behind it and must be uploaded again.

### Fixed

- Imported files are now copied to the uploads directory. In 1.0.0 the media library entries pointed to temporary files that were deleted right after the import.
- The "Maximum ZIP File Size" and "Auto-Organize Uploads" settings are now applied on the server.
- The results show the totals for the whole archive instead of the last batch only.
- Metadata files that macOS adds to archives (`__MACOSX`, `._*`) are ignored.
- The Settings link on the Plugins page opens the settings page.

### Security

- The import request accepts only the ID of an archive that the same user uploaded. In 1.0.0 it accepted any path on the server, and deleted that ZIP file after the import.
- The content of every file is checked against its extension.
- File names from the archive are shown as text, never as HTML.

### Changed

- Files are extracted as streams, so large videos are no longer loaded into memory.
- Archives left behind by cancelled uploads are removed after a day.
- The source code is now in the repository instead of a ZIP file.

### Removed

- Unused code: the media processor and test classes, and the front-end script and stylesheet.

## [1.0.0] - 2025-03-31

- First release.

[1.0.1]: https://github.com/nimafadaei/nifa-bulk-media-uploader/releases/tag/v1.0.1
