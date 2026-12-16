# RosettaCMS Plugins

Optional extensions for [RosettaCMS](https://github.com/RosetteDev/RosettaCMS). Each folder under [plugins](plugins/) is a separate plugin. Download just the ZIP you need and extract it into your CMS installation’s `plugins/` directory.

| Plugin | What it does | Download |
| --- | --- | --- |
| [App Catalog](plugins/app-catalog/) | Groups published app pages by availability and displays App Store and Google Play buttons. | [Version 1.0.0](https://github.com/RosetteDev/RosettaCMS-Plugins/releases/download/app-catalog-v1.0.0/app-catalog.zip) |

## Compatibility

App Catalog 1.0.0 requires the [homepage editor and plugin hooks](https://github.com/RosetteDev/RosettaCMS/tree/codex/homepage-editor). Check the plugin’s README before installing on an older CMS version.

## Adding a plugin

Use one directory per plugin under `plugins/<slug>/`. Include the entry point, assets and installation instructions in that directory. Keep integration tests under `tests/`. Package the individual folder as a ZIP with a single top-level directory and tag its release with `<slug>-v<version>`.

Distributed under [GPL v3](LICENSE).
