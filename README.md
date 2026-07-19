# J51 Layer Slideshow for Joomla 6

An unofficial community-maintained migration of the Joomla51 **Layer Slideshow** module for native use with Joomla 6.

> [!IMPORTANT]
> This repository contains **only the Layer Slideshow module**. It does not include the Emani template, other Joomla51 modules, a quickstart package, demo installation, demo content, or commercial support.

Other Joomla51 companion modules are being migrated and tested separately. They will be published one by one as independent repositories and installable packages.

## Compatibility

- Joomla 6.x
- PHP 8.3 or newer recommended
- Designed to run without the Joomla **Behaviour – Backward Compatibility** plugin
- Current module version: **2.0.3**
- Standalone CSS and JavaScript assets; no mandatory dependency on the Emani template

Version 2.0.3 has been tested on Joomla 6.1.2 with PHP 8.3.31. It was installed as an update over an existing module instance while retaining the module ID, position, menu assignment, parameters, and slide content.

## Installation and updates

1. Create a complete backup of the website and database.
2. Test the package on a staging copy first.
3. Download the Joomla installation ZIP from the repository's **Releases** section. Do not use GitHub's automatically generated “Source code” archive as a Joomla installation package.
4. Install the ZIP through **System → Install → Extensions**.
5. For an update, install the new package over the existing module. Do not uninstall the existing module first if its instances and parameters must be retained.
6. Verify the module configuration, slides, module assignment, frontend output, browser console, and Joomla/PHP logs.

## Joomla 6 migration

The module uses Joomla's namespaced service-provider and dispatcher structure, namespaced custom form fields, and the Web Asset Manager. Known files from the legacy module structure are removed by the update script.

The frontend behavior and visual design are intended to remain compatible with existing Joomla 5 module configurations. The module also supports the Emani template override used by the companion Joomla 6 migration.

## Package scope

Included:

- Layer Slideshow module source
- Joomla 6 service provider and dispatcher
- module-specific JavaScript and CSS assets
- custom form fields
- update script and changelog

Not included:

- Emani or any other Joomla51 template
- News, Icons, Image Hover, Inline Icons, Numbers, Call to Action, or other modules
- demo content, images, database data, or a quickstart installation

## Disclaimer

**Download, installation, updates, and use are entirely at your own risk.**

This software is provided “as is”, without warranty of any kind. The maintainers are not liable for data loss, downtime, security incidents, incompatibilities, lost revenue, or any other direct or indirect damage. Always keep a tested backup and validate the package on a staging system before using it in production.

## License and third-party rights

The module manifest declares the software as **GNU General Public License version 2 or later**. See [`License.txt`](License.txt).

The original Layer Slideshow module and its branding originate from Joomla51. This repository is an independent migration project and is not affiliated with or endorsed by Joomla51 or the Joomla Project. Rights to third-party code, fonts, images, trademarks, and other assets remain with their respective owners.

Joomla! is a registered trademark of Open Source Matters, Inc.
