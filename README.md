# Nifa Bulk Media Uploader

[![CI](https://github.com/nimafadaei/nifa-bulk-media-uploader/actions/workflows/ci.yml/badge.svg)](https://github.com/nimafadaei/nifa-bulk-media-uploader/actions/workflows/ci.yml)
[![Release](https://img.shields.io/github/v/release/nimafadaei/nifa-bulk-media-uploader)](https://github.com/nimafadaei/nifa-bulk-media-uploader/releases/latest)
[![License: GPL v2+](https://img.shields.io/badge/license-GPL--2.0--or--later-blue)](LICENSE)

A WordPress plugin that adds every image and video in a ZIP file to the media library.

[راهنمای فارسی](README.fa.md)

![The upload page in the WordPress admin](docs/screenshot.png)

## Features

- Drag and drop a ZIP file, with progress shown for upload and import
- Imports in batches, so large archives do not hit the server's time limit
- Checks the content of every file, not just its extension
- Settings for the maximum ZIP size, allowed file types, batch size and year/month folders

## Requirements

- WordPress 5.0 or later
- PHP 7.2 or later with the ZipArchive extension

## Installation

1. Download `nifa-bulk-media-uploader-x.y.z.zip` from the [latest release](https://github.com/nimafadaei/nifa-bulk-media-uploader/releases/latest).
2. In WordPress, go to **Plugins > Add New > Upload Plugin**, choose the file and activate the plugin.

## Usage

1. Open **Bulk Media Uploader** in the admin menu.
2. Drop your ZIP file on the page, or click to choose it.
3. Click **Upload and Process** and keep the page open until the results appear.

Anyone who can upload files can use the page. Only administrators can change the settings.

The server's own `upload_max_filesize` and `post_max_size` limits still apply. If a ZIP file under the plugin's limit is rejected, raise those in PHP or split the archive.

## Development

Clone the repository into `wp-content/plugins/nifa-bulk-media-uploader`. There is no build step.

| Path | Purpose |
| --- | --- |
| `nifa-bulk-media-uploader.php` | Plugin header and activation hooks |
| `includes/class-nifa-bulk-media-uploader.php` | Settings and AJAX endpoints |
| `includes/class-nifa-bulk-media-uploader-admin.php` | Admin pages |
| `includes/class-nifa-bulk-media-uploader-zip-handler.php` | Upload, extraction and import |

To release, update the version in the plugin header, `NIFA_BMU_VERSION`, `readme.txt` and `CHANGELOG.md`, then push a `v*` tag.

Bug reports and pull requests are welcome in [Issues](https://github.com/nimafadaei/nifa-bulk-media-uploader/issues). Report security problems [privately](https://github.com/nimafadaei/nifa-bulk-media-uploader/security/advisories/new).

## License

[GPL-2.0-or-later](LICENSE) © [Nima Fadaei](https://nifaweb.site)
