=== Nifa Bulk Media Uploader ===
Contributors: nimafadaei
Tags: media, bulk upload, zip, images, videos
Requires at least: 5.0
Requires PHP: 7.2
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Upload many images and videos to the media library at once from a single ZIP file.

== Description ==

Drop a ZIP file on the plugin's page and every image and video inside it is added to the media library. Files are processed in batches, so large archives do not hit the server's time limit.

== Installation ==

1. Go to Plugins > Add New > Upload Plugin and choose the plugin's ZIP file.
2. Activate the plugin.
3. Open Bulk Media Uploader in the admin menu.

The ZipArchive PHP extension is required.

== Changelog ==

= 1.0.1 =
* Fixed: imported media pointed to temporary files that had already been deleted.
* Security: only archives uploaded by the current user are processed.

= 1.0.0 =
* First release.
