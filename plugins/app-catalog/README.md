# App Catalog

Display a catalog of apps using the ordinary RosettaCMS page editor. No database migration or theme-specific configuration is needed with the standard Rosetta theme.

## Installation

1. Use a RosettaCMS build that provides the three editor and rendering hooks listed below.
2. Download [app-catalog.zip](https://github.com/RosetteDev/RosettaCMS-Plugins/releases/download/app-catalog-v1.0.0/app-catalog.zip) and extract it into the CMS root’s `plugins/` directory. Check for `plugins/app-catalog/app-catalog.php`.
3. Sign in as an administrator and open Plugins. Activate App Catalog in the WordPress-compatible plugin list.

## Setup

In the page editor, choose **Catalog overview** for the page that will list your apps. You can make this your homepage or publish it anywhere. For each product, choose **App · Coming Soon** or **App · Available Now**. Supply a title, short excerpt, featured image and optional store URLs. Put screenshots and support or privacy links in the page body.

The plugin groups published apps on the same site by availability. Store buttons appear only for available apps. Switching back to Coming Soon retains the links. Deactivation preserves page data. Choosing **Standard page** and saving removes that page’s catalog settings.

Themes should render the page’s `rendered_content` or, when using a separate block layout, append `$page->withExtensions('')` once after the blocks. A theme that builds a separate list from its own files will need its content migrated to Pages.

## Compatibility

Requires `rosetta_editor_sidebar`, `rosetta_editor_extensions` and `rosetta_rendered_content`. The plugin runs in RosettaCMS using its WordPress compatibility layer. It requires RosettaCMS models and Blade.

## Testing

With the plugin installed in a development copy of RosettaCMS, run this from the CMS root with the path to the collection adjusted as needed.

```sh
vendor/bin/phpunit ../RosettaCMS-Plugins/tests/AppCatalogTest.php
```
