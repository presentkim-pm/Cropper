# Changelog

## 2.2.0 (2026-12-01)

### ✨ Features
- Replanting a crop now plays the block planting sound and shows a small burst of green (happy villager) particles at
  the crop, so you can see it was replanted. The break effects still come from the harvest itself and are not repeated.

## 2.1.0 (2026-12-01)

### ✨ Features
- Nether wart and cocoa are harvested and replanted too. Cocoa is replanted on the same side of the jungle log.
- `cropper.use` permission (default: everyone) for right-click harvesting and automatic replanting.

### 🐛 Fixes
- Right-click harvesting ignored the held tool, so fortune had no effect. The drops now follow the held tool's
  enchantments, and the tool does not lose durability.

## 2.0.0 (2026-11-27)

The Poggit plugin version for the original [pmmp/PocketMine-MP](https://github.com/pmmp/PocketMine-MP) 5.x is kept on the
[`legacy/pmmp-5.44`](https://github.com/presentkim-pm/cropper/tree/legacy/pmmp-5.44) branch.

### ⚠️ Breaking changes
- Targets [axolotl-pm/PocketMine-MP](https://github.com/axolotl-pm/PocketMine-MP) `5.51` (BedrockProtocol 64,
  Bedrock `1.26.60`) and **PHP 8.4+**.
- Distributed as a phar from GitHub Releases instead of Poggit.

### 🔄 Changes
- Bundles [presentkim/remove-plugin-data-folder](https://packagist.org/packages/presentkim/remove-plugin-data-folder) `^2.0` through Composer instead of the Poggit virion.
- `Main` is `final`, and `onEnable()` is `protected` like the `PluginBase` method it overrides.
- `composer.json` added (Composer is only used for development, testing and bundling libraries); `plugin.yml` has
  `src-namespace-prefix`, and the source files moved from `src/kim/present/cropper/` to `src/`.

### 🐛 Fixes
- The seed taken out of the drops was only removed from the item objects: the drops list of `BlockBreakEvent` is now updated, so other plugins see the same drops that are dropped.
