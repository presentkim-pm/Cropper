<!-- PROJECT BADGES -->
<div align="center">

![Version][version-badge]
[![Stars][stars-badge]][stars-url]
[![License][license-badge]][license-url]

</div>


<!-- PROJECT LOGO -->
<br />
<div align="center">
  <img src="https://raw.githubusercontent.com/presentkim-pm/cropper/main/assets/icon.png" alt="Logo" width="80" height="80">
  <h3>Cropper</h3>
  <p align="center">
    A plugin that harvests crops while preserving their roots with right-click! (axolotl-pm/PocketMine-MP 5.x)

[Contact to me][author-discord] · [Report a bug][issues-url] · [Request a feature][issues-url]

  </p>
</div>


<!-- ABOUT THE PROJECT -->

### Overview

There are a lot of players who are bothered to plant seeds every time they harvest a crop.
This plugin is for those players.

- Right-click a fully grown crop to harvest it; one seed is taken from the drops (or from the player's inventory) and replanted automatically.
- Supports those crops: wheat, carrot, potato, beetroot, nether wart and cocoa.
- The held tool's fortune enchantment applies to right-click harvesting, and the tool does not lose durability.
- Only for survival players, and not while sneaking. Harvesting by right-click costs a little hunger, like mining.
- A planting sound and a small burst of green particles show that the crop was replanted.
- Breaking a fully grown crop in the usual way replants it as well.
- No commands or configuration.

### Permissions

| Permission    | Default  | Description                                              |
|---------------|----------|----------------------------------------------------------|
| `cropper.use` | everyone | Harvest crops by right-click and replant them automatically |

---

### Installation & Requirements

- **Server**
  - [axolotl-pm/PocketMine-MP](https://github.com/axolotl-pm/PocketMine-MP) `5.51` or higher (`plugin.yml` `api: [5.51.0]`),
    which uses BedrockProtocol 64 (Bedrock `1.26.60`).
  - PHP `8.4` or higher.
- **Installation**
  - Download `Cropper.phar` from [GitHub Releases][releases-url] and place it into your server's `plugins` directory.
  - Restart the server; the plugin will load automatically according to `plugin.yml`.
- **Old versions**
  - The version for the original [pmmp/PocketMine-MP](https://github.com/pmmp/PocketMine-MP) `5.x` (up to `5.44`,
    Poggit releases) is kept on the [`legacy/pmmp-5.44`](https://github.com/presentkim-pm/cropper/tree/legacy/pmmp-5.44) branch.
- **Development**
  - `composer install` then `composer test` runs the PHPUnit tests.

---

### License

Distributed under the **LGPL 3.0**. See [LICENSE][license-url] for more information

-----

[author-discord]: https://discordapp.com/users/345772340279508993

[version-badge]: https://img.shields.io/github/v/release/presentkim-pm/cropper?display_name=tag&style=for-the-badge&label=VERSION

[release-badge]: https://img.shields.io/github/downloads/presentkim-pm/cropper/total?style=for-the-badge&label=GITHUB%20

[stars-badge]: https://img.shields.io/github/stars/presentkim-pm/cropper.svg?style=for-the-badge

[license-badge]: https://img.shields.io/github/license/presentkim-pm/cropper.svg?style=for-the-badge

[stars-url]: https://github.com/presentkim-pm/cropper/stargazers

[releases-url]: https://github.com/presentkim-pm/cropper/releases

[issues-url]: https://github.com/presentkim-pm/cropper/issues

[license-url]: https://github.com/presentkim-pm/cropper/blob/main/LICENSE

[project-icon]: https://raw.githubusercontent.com/presentkim-pm/cropper/main/assets/icon.png
