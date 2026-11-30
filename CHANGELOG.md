
# Change Log

All notable changes to this project will be documented in this file.
This project adheres to [Semantic Versioning](https://semver.org/).

## [Unreleased](https://github.com/KongHack/ORM/commits/master)


## [6.5.1](https://github.com/KongHack/ORM/releases/tag/6.5.1)

### Added

- Added opt-in transactional auditing for model saves on the same connection.

### Changed

- Reduced Dependabot version checks for Composer and GitHub Actions from weekly
  to monthly.

### Fixed

- Prevented missing audit tables from triggering schema changes inside active
  transactions.
- Updated locked Symfony and Twig dependencies to address Composer audit
  advisories.


## [6.5.0](https://github.com/KongHack/ORM/releases/tag/6.5.0)

### Added

- Added a Docker Compose development environment using the same KongHack PHP
  image family as CI.
- Added Composer scripts for syntax checks, PHPStan, PHPCS, PHPUnit, and the
  combined quality suite.
- Added PHPStan level 6, PSR-12, and PHPUnit configuration with regression
  coverage for field-name conversion, audit data, model-save exceptions, and
  generated field metadata.
- Added GitHub Actions quality checks on PHP 8.4 and 8.5, strict Composer
  validation, dependency auditing, release metadata validation, and
  tag-driven GitHub Release creation.
- Added weekly Dependabot checks for Composer lockfile and non-major GitHub
  Actions updates.

### Changed

- Raised the minimum supported PHP version to 8.4 and refreshed the Composer
  dependency graph and lockfile.
- Removed `gcworld/code_sniffer_contrib` in favor of upstream PHP_CodeSniffer.
- Applied PSR-12 formatting across the package and documented iterable value
  types throughout the public interfaces and implementations.
- Replaced the standalone release workflow with a quality-gated release
  workflow shared with pull requests and branch builds.
- Expanded the README with installation, configuration, generation, runtime,
  caching, auditing, development, and release documentation.

### Fixed

- Removed Composer lifecycle references to the deleted Git hook setup script,
  restoring clean dependency installation in CI and fresh checkouts.



## [6.4.34](https://github.com/KongHack/ORM/releases/tag/6.4.34)
- @GameCharmer Update Composer Dependencies



## [6.4.33](https://github.com/KongHack/ORM/releases/tag/6.4.33)
- @GameCharmer Patch UuidInterface again



## [6.4.32](https://github.com/KongHack/ORM/releases/tag/6.4.32)
- @GameCharmer Swap hard `Uuid` for `UuidInterface`



## [6.4.31](https://github.com/KongHack/ORM/releases/tag/6.4.31)
- @GameCharmer Overarching cleanup, bug patching, and code fixes



## [6.4.30](https://github.com/KongHack/ORM/releases/tag/6.4.30)
- @GameCharmer Update Dependencies, add `AsObject` method for UUIDs



## [6.4.29](https://github.com/KongHack/ORM/releases/tag/6.4.29)
- @GameCharmer Add reflection backing type if available to getter generation



## [6.4.28](https://github.com/KongHack/ORM/releases/tag/6.4.28)
- @GameCharmer Patch included Audit class



## [6.4.27](https://github.com/KongHack/ORM/releases/tag/6.4.27)
- @GameCharmer remove exception if attempting to set the primary key to a value. Apparently this is used somewhere



## [6.4.26](https://github.com/KongHack/ORM/releases/tag/6.4.26)
- @GameCharmer Set `_cacheName` to `default` to align with Common, remove nullable 



## [6.4.25](https://github.com/KongHack/ORM/releases/tag/6.4.25)
- @GameCharmer patch missing `array` on `dbInfo` in `DirectSingle`



## [6.4.24](https://github.com/KongHack/ORM/releases/tag/6.4.24)
- @GameCharmer Add types to generated code



## [6.4.23](https://github.com/KongHack/ORM/releases/tag/6.4.23)
- @GameCharmer Cleanup and Modernization



## [6.4.22](https://github.com/KongHack/ORM/releases/tag/6.4.22)
- @GameCharmer Patch cacheable in Direct Single



## [6.4.21](https://github.com/KongHack/ORM/releases/tag/6.4.21)
- @GameCharmer Update `_dbName` in DirectSingle



## [6.4.20](https://github.com/KongHack/ORM/releases/tag/6.4.20)
- @GameCharmer Add `_dbName` to generated files



## [6.4.19](https://github.com/KongHack/ORM/releases/tag/6.4.19)
- @GameCharmer Add exception for non-existent columns having config values set via yml



## [6.4.18](https://github.com/KongHack/ORM/releases/tag/6.4.18)
- @GameCharmer use defined nullable field option instead of SQL result



## [6.4.17](https://github.com/KongHack/ORM/releases/tag/6.4.17)
- @GameCharmer Add Nullable support to `saveTest` buildout



## [6.4.16](https://github.com/KongHack/ORM/releases/tag/6.4.16)
- @GameCharmer Fix Typo



## [6.4.15](https://github.com/KongHack/ORM/releases/tag/6.4.15)
- @GameCharmer Begin testing for Version Field



## [6.4.14](https://github.com/KongHack/ORM/releases/tag/6.4.14)
- @GameCharmer Patch getKeys method in Core



## [6.4.13](https://github.com/KongHack/ORM/releases/tag/6.4.13)
- @GameCharmer Testing auto-release



## [6.4.12](https://github.com/KongHack/ORM/releases/tag/6.4.12)
- @GameCharmer add missing quotes to string
- @GameCharmer add github release on tag workflow



## [6.4.11](https://github.com/KongHack/ORM/releases/tag/6.4.11)
- @GameCharmer Attempt alternate config files, sub-namespaces, and alternative databases



## [6.4.10](https://github.com/KongHack/ORM/releases/tag/6.4.10)
- @GameCharmer MERGE!



## [6.4.9](https://github.com/KongHack/ORM/releases/tag/6.4.9)
- @GameCharmer BROKEN



## [6.4.8](https://github.com/KongHack/ORM/releases/tag/6.4.8)
- @GameCharmer More PHP 8.4 Cleanup



## [6.4.7](https://github.com/KongHack/ORM/releases/tag/6.4.7)
- @GameCharmer Adjust Builder for PHP 8.4



## [6.4.6](https://github.com/KongHack/ORM/releases/tag/6.4.6)
- @GameCharmer Adjust DirectSingle for PHP 8.4



## [6.4.5](https://github.com/KongHack/ORM/releases/tag/6.4.5)
- @GameCharmer Update composer dependencies for 8.4



## [6.4.4](https://github.com/KongHack/ORM/releases/tag/6.4.4)
- @GameCharmer Update Form Config



## [6.4.3](https://github.com/KongHack/ORM/releases/tag/6.4.3)
- @GameCharmer Update Composer Dependencies



## [6.4.2](https://github.com/KongHack/ORM/releases/tag/6.4.2)
- @GameCharmer Update Nette PHP Generator



## [6.4.1](https://github.com/KongHack/ORM/releases/tag/6.4.1)
- @GameCharmer Update composer/composer



## [6.4.0](https://github.com/KongHack/ORM/releases/tag/6.4.0)
- @GameCharmer Update to PHP 8.1



## [6.3.7](https://github.com/KongHack/ORM/releases/tag/6.3.7)
- @GameCharmer Update `nette/php-generator` from `4.0.5` to `4.1.2`
  - NOTE: 4.1.2 breaks aliases, so those have been replaced with full class names.



## [6.3.6](https://github.com/KongHack/ORM/releases/tag/6.3.6)
- @GameCharmer Update Composer Dependencies (Dependabot)



## [6.3.5](https://github.com/KongHack/ORM/releases/tag/6.3.5)
- @GameCharmer Addition of `ORM_ENUMS` Constant to models that use enums for fields



## [6.3.4](https://github.com/KongHack/ORM/releases/tag/6.3.4)
- @GameCharmer Add exception if config is completely empty



## [6.3.3](https://github.com/KongHack/ORM/releases/tag/6.3.3)
- @GameCharmer Implement Enum Support for factory methods (PARTIAL)



## [6.3.2](https://github.com/KongHack/ORM/releases/tag/6.3.2)
- @GameCharmer isset check in AuditUtilities



## [6.3.1](https://github.com/KongHack/ORM/releases/tag/6.3.1)
- @GameCharmer Update composer installers dependency



## [6.3.0](https://github.com/KongHack/ORM/releases/tag/6.3.0)
- @GameCharmer New Description System



## [6.2.6](https://github.com/KongHack/ORM/releases/tag/6.2.6)
- @GameCharmer Update Core to not include ? in return type in code



## [6.2.5](https://github.com/KongHack/ORM/releases/tag/6.2.5)
- @GameCharmer Update Common, Update Yaml



## [6.2.4](https://github.com/KongHack/ORM/releases/tag/6.2.4)
- @GameCharmer Trust Cache option
- @GameCharmer Updates to example config and documentation



## [6.2.3](https://github.com/KongHack/ORM/releases/tag/6.2.3)
- @GameCharmer Really support backed enums this time



## [6.2.2](https://github.com/KongHack/ORM/releases/tag/6.2.2)
- @GameCharmer Support backed enums



## [6.2.1](https://github.com/KongHack/ORM/releases/tag/6.2.1)
- @GameCharmer Patch config array issue



## [6.2.0](https://github.com/KongHack/ORM/releases/tag/6.2.0)
- @GameCharmer Table definitions can now be defined as individual files per table via `table_dir` option.



## [6.1.5](https://github.com/KongHack/ORM/releases/tag/6.1.5)
- @GameCharmer Update Composer Dependencies



## [6.1.4](https://github.com/KongHack/ORM/releases/tag/6.1.4)
- @GameCharmer Add back auto-convert.  Did not realize how heavily that was used



## [6.1.3](https://github.com/KongHack/ORM/releases/tag/6.1.3)
- @GameCharmer Remove UUID auto-convert, handle null/blank UUID



## [6.1.2](https://github.com/KongHack/ORM/releases/tag/6.1.2)
- @GameCharmer patch audit utilities again



## [6.1.1](https://github.com/KongHack/ORM/releases/tag/6.1.1)
- @GameCharmer patch audit utilities base64 encode on null



## [6.1.0](https://github.com/KongHack/ORM/releases/tag/6.1.0)
- @GameCharmer Support for 8.1 jsonSerialize



## [6.0.4](https://github.com/KongHack/ORM/releases/tag/6.0.4)
- @GameCharmer patch issue with find unique



## [6.0.3](https://github.com/KongHack/ORM/releases/tag/6.0.3)
- @GameCharmer patch issue with properties



## [6.0.2](https://github.com/KongHack/ORM/releases/tag/6.0.2)
- @GameCharmer fix issue with null params array



## [6.0.1](https://github.com/KongHack/ORM/releases/tag/6.0.1)
- @GameCharmer Update Trait Usage



## [6.0.0](https://github.com/KongHack/ORM/releases/tag/6.0.0)
- @GameCharmer Updated PHP Generator from 3.6.7 to 4.0.4
- @GameCharmer Added support for null params in unique based factory method generation



## [5.7.3](https://github.com/KongHack/ORM/releases/tag/5.7.3)
- @GameCharmer Update `_cache` docblock for `DirectSingle`



## [5.7.2](https://github.com/KongHack/ORM/releases/tag/5.7.2)
- @GameCharmer Move Audit Ignore logic to clean data utility



## [5.7.1](https://github.com/KongHack/ORM/releases/tag/5.7.1)
- @GameCharmer Patch Config Path



## [5.7.0](https://github.com/KongHack/ORM/releases/tag/5.7.0)
- @GameCharmer Audit alternative class system



## [5.6.5](https://github.com/KongHack/ORM/releases/tag/5.6.5)
- @GameCharmer Fix Interfaces



## [5.6.4](https://github.com/KongHack/ORM/releases/tag/5.6.4)
- @GameCharmer Update Database



## [5.6.3](https://github.com/KongHack/ORM/releases/tag/5.6.3)
- @GameCharmer Tweak DirectSingle to hopefully pacify PHPStan



## [5.6.2](https://github.com/KongHack/ORM/releases/tag/5.6.2)
- @GameCharmer Implement new Common Interface



## [5.6.1](https://github.com/KongHack/ORM/releases/tag/5.6.1)
- @GameCharmer Update Database



## [5.6.0](https://github.com/KongHack/ORM/releases/tag/5.6.0)
- @GameCharmer Common Core Update



## [5.5.5](https://github.com/KongHack/ORM/releases/tag/5.5.5)
- @GameCharmer Composer Update



## [5.5.4](https://github.com/KongHack/ORM/releases/tag/5.5.4)
- @GameCharmer Wrap up external issue with generation



## [5.5.3](https://github.com/KongHack/ORM/releases/tag/5.5.3)
- @GameCharmer Adjust UUID Detection



## [5.5.2](https://github.com/KongHack/ORM/releases/tag/5.5.2)
- @GameCharmer Update Nette PHP-Generator version



## [5.5.1](https://github.com/KongHack/ORM/releases/tag/5.5.1)
- @GameCharmer doThrow method



## [5.5.0](https://github.com/KongHack/ORM/releases/tag/5.5.0)
- @GameCharmer Bump required PHP version from 7.3 to 8.0
- @GameCharmer Add `SQL_NO_CACHE` when using a Redis cache to single select queries



## [5.4.7](https://github.com/KongHack/ORM/releases/tag/5.4.7)
- @GameCharmer Cache after Purge toggle in config



## [5.4.6](https://github.com/KongHack/ORM/releases/tag/5.4.6)
- @GameCharmer Cache TTL (TESTING)



## [5.4.5](https://github.com/KongHack/ORM/releases/tag/5.4.5)
- @GameCharmer Audit Key Patch



## [5.4.4](https://github.com/KongHack/ORM/releases/tag/5.4.4)
- @GameCharmer Update Composer



## [5.4.3](https://github.com/KongHack/ORM/releases/tag/5.4.3)
- @GameCharmer Integrate audit switch into builder



## [5.4.2](https://github.com/KongHack/ORM/releases/tag/5.4.2)
- @GameCharmer DANGER: Version Update: Overall Audit Switch



## [5.4.1](https://github.com/KongHack/ORM/releases/tag/5.4.1)
- @GameCharmer DANGER: Untested audit changes


## [5.4.0](https://github.com/KongHack/ORM/releases/tag/5.4.0)
- @GameCharmer Update UUID Library


## [5.3.5](https://github.com/KongHack/ORM/releases/tag/5.3.5)
- @GameCharmer Switch from array_key_exists to isset check



## [5.3.4](https://github.com/KongHack/ORM/releases/tag/5.3.4)
- @GameCharmer proper interface to eliminate double-catches



## [5.3.3](https://github.com/KongHack/ORM/releases/tag/5.3.3)
- @GameCharmer Update Composer Dependencies



## [5.3.2](https://github.com/KongHack/ORM/releases/tag/5.3.2)
- @GameCharmer Remove save from the direct single interface



## [5.3.1](https://github.com/KongHack/ORM/releases/tag/5.3.1)
- @GameCharmer Get Last Changed method for post-save processing



## [5.3.0](https://github.com/KongHack/ORM/releases/tag/5.3.0)
- @GameCharmer Direct Single Interface



## [5.2.5](https://github.com/KongHack/ORM/releases/tag/5.2.5)
- @GameCharmer add `_getChanged()` method to DirectSingle



## [5.2.4](https://github.com/KongHack/ORM/releases/tag/5.2.4)
- @GameCharmer Optimize setting table comment



## [5.2.3](https://github.com/KongHack/ORM/releases/tag/5.2.3)
- @GameCharmer set up some null defaults in Audit constructor



## [5.2.2](https://github.com/KongHack/ORM/releases/tag/5.2.2)
- @GameCharmer Handle no auditing system in audit builder



## [5.2.1](https://github.com/KongHack/ORM/releases/tag/5.2.1)
- @GameCharmer disable primary alter statement in audit system



## [5.2.0](https://github.com/KongHack/ORM/releases/tag/5.2.0)
- @GameCharmer Remove Multi Primary Support
- @GameCharmer Update Docs



## [5.1.6](https://github.com/KongHack/ORM/releases/tag/5.1.6)
- @GameCharmer Move save_hook into individual model definitions



## [5.1.5](https://github.com/KongHack/ORM/releases/tag/5.1.5)
- @GameCharmer Fix issue with Before/After returning null/false instead of arrays



## [5.1.4](https://github.com/KongHack/ORM/releases/tag/5.1.4)
- @GameCharmer Add getExceptions method to ModelSaveExceptions



## [5.1.3](https://github.com/KongHack/ORM/releases/tag/5.1.3)
- @GameCharmer patch up bad code suggestion



## [5.1.2](https://github.com/KongHack/ORM/releases/tag/5.1.2)
- @GameCharmer Save Hook System



## [5.1.1](https://github.com/KongHack/ORM/releases/tag/5.1.1)
- @GameCharmer Add Nullable Support



## [5.1.0](https://github.com/KongHack/ORM/releases/tag/5.1.0)
- @GameCharmer Yaml Cache



## [5.0.12](https://github.com/KongHack/ORM/releases/tag/5.0.12)
- @GameCharmer Update Globals



## [5.0.11](https://github.com/KongHack/ORM/releases/tag/5.0.11)
- @GameCharmer allow nullable UUID in setters



## [5.0.10](https://github.com/KongHack/ORM/releases/tag/5.0.10)
- @GameCharmer Fix audit_ignore in fields



## [5.0.9](https://github.com/KongHack/ORM/releases/tag/5.0.9)
- @GameCharmer Composer Update, revert back to nulls since those work again...



## [5.0.8](https://github.com/KongHack/ORM/releases/tag/5.0.8)
- @GameCharmer Set some defaults I guess.  I'm curious as to WTF changed...



## [5.0.7](https://github.com/KongHack/ORM/releases/tag/5.0.7)
- @GameCharmer Remove null argument from addParameter



## [5.0.6](https://github.com/KongHack/ORM/releases/tag/5.0.6)
- @GameCharmer handle null primary key



## [5.0.5](https://github.com/KongHack/ORM/releases/tag/5.0.5)
- @GameCharmer implement git hooks for added cleanliness 



## [5.0.4](https://github.com/KongHack/ORM/releases/tag/5.0.4)
- @GameCharmer Fix missed primary



## [5.0.3](https://github.com/KongHack/ORM/releases/tag/5.0.3)
- @GameCharmer Required indicator on fields as an override to current required system



## [5.0.2](https://github.com/KongHack/ORM/releases/tag/5.0.2)
- @GameCharmer Add missing param doc block for factory all method



## [5.0.1](https://github.com/KongHack/ORM/releases/tag/5.0.1)
- @GameCharmer various fixes to removals I thought I had wrong but were actually correct :P



## [5.0.0](https://github.com/KongHack/ORM/releases/tag/5.0.0)
- @GameCharmer Core Rewrite to use Nette PHP Generator
- @GameCharmer new saveTest method for pre-generating repetitive exceptions



## [4.3.0](https://github.com/KongHack/ORM/releases/tag/4.3.0)
- @GameCharmer auto-generate factory methods for uniques
- @GameCharmer all classes are now abstract
- @GameCharmer all constants now have public visibility defined



## [4.2.9](https://github.com/KongHack/ORM/releases/tag/4.2.9)
- @GameCharmer Fix Null Caching Issue...



## [4.2.8](https://github.com/KongHack/ORM/releases/tag/4.2.8)
- @GameCharmer Fix Caching Issues!



## [4.2.7](https://github.com/KongHack/ORM/releases/tag/4.2.7)
- @GameCharmer adjust monolog requirement



## [4.2.6](https://github.com/KongHack/ORM/releases/tag/4.2.6)
- @GameCharmer Added logging for DirectSingle



## [4.2.5](https://github.com/KongHack/ORM/releases/tag/4.2.5)
- @GameCharmer Standardize setCacheData for DirectSingle



## [4.2.4](https://github.com/KongHack/ORM/releases/tag/4.2.4)
- @GameCharmer Patch on unserialize for oddly empty arrays (may need additional work)



## [4.2.3](https://github.com/KongHack/ORM/releases/tag/4.2.3)
- @GameCharmer Downgrade to YAML 4 due to composer "Something's changed, looking at all rules again" bug

 
 
## [4.2.2](https://github.com/KongHack/ORM/releases/tag/4.2.2)
- @GameCharmer Support for YAML 4 - 5 due to composer meltdown



## [4.2.1](https://github.com/KongHack/ORM/releases/tag/4.2.1)
- @GameCharmer Support for YAML 4 or 5



## [4.2.0](https://github.com/KongHack/ORM/releases/tag/4.2.0)
- @GameCharmer Updated min php version from 7.1 to 7.2.5
- @GameCharmer Updated Composer Dependencies

- symfony/debug removed (installed version was v4.4.0)

- nikic/php-parser removed (installed version was v3.1.5)

- nette/utils removed (installed version was v3.0.2)

- nette/schema removed (installed version was v1.0.1)

- nette/robot-loader removed (installed version was v3.2.0)

- nette/php-generator removed (installed version was v3.3.1)

- nette/neon removed (installed version was v3.0.0)

- nette/finder removed (installed version was v2.5.1)

- nette/di removed (installed version was v3.0.1)

- nette/caching removed (installed version was v3.0.1)

- nette/bootstrap removed (installed version was v3.0.1)

- symfony/polyfill-ctype updated from v1.12.0 to v1.13.1
   See changes: https://github.com/symfony/polyfill-ctype/compare/v1.12.0...v1.13.1
   Release notes: https://github.com/symfony/polyfill-ctype/releases/tag/v1.13.1

- symfony/yaml updated from v3.4.35 to v5.0.3
   See changes: https://github.com/symfony/yaml/compare/v3.4.35...v5.0.3
   Release notes: https://github.com/symfony/yaml/releases/tag/v5.0.3

- gcworld/interfaces updated from 3.3.1 to 3.3.2
   See changes: https://github.com/KongHack/Interfaces/compare/3.3.1...3.3.2
   Release notes: https://github.com/KongHack/Interfaces/releases/tag/3.3.2

- symfony/process updated from v4.4.0 to v4.4.3
   See changes: https://github.com/symfony/process/compare/v4.4.0...v4.4.3
   Release notes: https://github.com/symfony/process/releases/tag/v4.4.3

- symfony/finder updated from v3.4.35 to v4.4.3
   See changes: https://github.com/symfony/finder/compare/v3.4.35...v4.4.3
   Release notes: https://github.com/symfony/finder/releases/tag/v4.4.3

- symfony/filesystem updated from v4.4.0 to v4.4.3
   See changes: https://github.com/symfony/filesystem/compare/v4.4.0...v4.4.3
   Release notes: https://github.com/symfony/filesystem/releases/tag/v4.4.3

- symfony/polyfill-mbstring updated from v1.12.0 to v1.13.1
   See changes: https://github.com/symfony/polyfill-mbstring/compare/v1.12.0...v1.13.1
   Release notes: https://github.com/symfony/polyfill-mbstring/releases/tag/v1.13.1

- symfony/service-contracts updated from v2.0.0 to v2.0.1
   See changes: https://github.com/symfony/service-contracts/compare/v2.0.0...v2.0.1
   Release notes: https://github.com/symfony/service-contracts/releases/tag/v2.0.1

- symfony/polyfill-php73 installed in version v1.13.1
   Release notes: https://github.com/symfony/polyfill-php73/releases/tag/v1.13.1

- symfony/console updated from v3.4.35 to v4.4.3
   See changes: https://github.com/symfony/console/compare/v3.4.35...v4.4.3
   Release notes: https://github.com/symfony/console/releases/tag/v4.4.3

- seld/phar-utils updated from 1.0.1 to 1.0.2
   See changes: https://github.com/Seldaek/phar-utils/compare/1.0.1...1.0.2
   Release notes: https://github.com/Seldaek/phar-utils/releases/tag/1.0.2

- composer/semver updated from 1.5.0 to 1.5.1
   See changes: https://github.com/composer/semver/compare/1.5.0...1.5.1
   Release notes: https://github.com/composer/semver/releases/tag/1.5.1

- composer/ca-bundle updated from 1.2.4 to 1.2.6
   See changes: https://github.com/composer/ca-bundle/compare/1.2.4...1.2.6
   Release notes: https://github.com/composer/ca-bundle/releases/tag/1.2.6

- composer/composer updated from 1.9.1 to 1.9.2
   See changes: https://github.com/composer/composer/compare/1.9.1...1.9.2
   Release notes: https://github.com/composer/composer/releases/tag/1.9.2

- gcworld/database updated from 2.3.13 to 2.3.14
   See changes: https://github.com/KongHack/Database/compare/2.3.13...2.3.14
   Release notes: https://github.com/KongHack/Database/releases/tag/2.3.14

- gcworld/common updated from 2.4.3 to 2.5.0
   See changes: https://github.com/KongHack/Common/compare/2.4.3...2.5.0
   Release notes: https://github.com/KongHack/Common/releases/tag/2.5.0

- phpstan/phpstan updated from 0.6.4 to 0.12.7
   See changes: https://github.com/phpstan/phpstan/compare/0.6.4...0.12.7
   Release notes: https://github.com/phpstan/phpstan/releases/tag/0.12.7

- ramsey/uuid updated from 3.8.0 to 3.9.2
   See changes: https://github.com/ramsey/uuid/compare/3.8.0...3.9.2
   Release notes: https://github.com/ramsey/uuid/releases/tag/3.9.2

- symfony/config updated from v4.4.0 to v5.0.3
   See changes: https://github.com/symfony/config/compare/v4.4.0...v5.0.3
   Release notes: https://github.com/symfony/config/releases/tag/v5.0.3

- symfony/dependency-injection updated from v4.4.0 to v5.0.3
   See changes: https://github.com/symfony/dependency-injection/compare/v4.4.0...v5.0.3
   Release notes: https://github.com/symfony/dependency-injection/releases/tag/v5.0.3

- pdepend/pdepend updated from 2.5.2 to 2.6.1
   See changes: https://github.com/pdepend/pdepend/compare/2.5.2...2.6.1
   Release notes: https://github.com/pdepend/pdepend/releases/tag/2.6.1

- phpmd/phpmd updated from 2.7.0 to 2.8.1
   See changes: https://github.com/phpmd/phpmd/compare/2.7.0...2.8.1
   Release notes: https://github.com/phpmd/phpmd/releases/tag/2.8.1



## [4.1.2](https://github.com/KongHack/ORM/releases/tag/4.1.2)
- @GameCharmer delete keys that return bad data



## [4.1.1](https://github.com/KongHack/ORM/releases/tag/4.1.1)
- @GameCharmer Try/Catch for unserialize exceptions



## [4.1.0](https://github.com/KongHack/ORM/releases/tag/4.1.0)
- @GameCharmer Convert from json_encode to serialize to handle binary data (like UUIDs)



## [4.0.5](https://github.com/KongHack/ORM/releases/tag/4.0.5)
- @GameCharmer Composer Update

- seld/cli-prompt removed (installed version was 1.0.3)

- composer/installers updated from v1.4.0 to v1.7.0  
   See changes: https://github.com/composer/installers/compare/v1.4.0...v1.7.0  
   Release notes: https://github.com/composer/installers/releases/tag/v1.7.0

- symfony/polyfill-ctype updated from v1.11.0 to v1.12.0  
   See changes: https://github.com/symfony/polyfill-ctype/compare/v1.11.0...v1.12.0  
   Release notes: https://github.com/symfony/polyfill-ctype/releases/tag/v1.12.0

- symfony/yaml updated from v3.3.18 to v3.4.35  
   See changes: https://github.com/symfony/yaml/compare/v3.3.18...v3.4.35  
   Release notes: https://github.com/symfony/yaml/releases/tag/v3.4.35

- kint-php/kint installed in version 3.3  
   Release notes: https://github.com/kint-php/kint/releases/tag/3.3

- gcworld/errorhandlers installed in version 1.2.1  
   Release notes: https://github.com/KongHack/Error-Handlers/releases/tag/1.2.1

- symfony/finder updated from v3.3.10 to v3.4.35  
   See changes: https://github.com/symfony/finder/compare/v3.3.10...v3.4.35  
   Release notes: https://github.com/symfony/finder/releases/tag/v3.4.35

- symfony/polyfill-mbstring updated from v1.6.0 to v1.12.0  
   See changes: https://github.com/symfony/polyfill-mbstring/compare/v1.6.0...v1.12.0  
   Release notes: https://github.com/symfony/polyfill-mbstring/releases/tag/v1.12.0

- psr/log updated from 1.0.2 to 1.1.2  
   See changes: https://github.com/php-fig/log/compare/1.0.2...1.1.2  
   Release notes: https://github.com/php-fig/log/releases/tag/1.1.2

- symfony/debug updated from v3.3.10 to v4.4.0  
   See changes: https://github.com/symfony/debug/compare/v3.3.10...v4.4.0  
   Release notes: https://github.com/symfony/debug/releases/tag/v4.4.0

- symfony/console updated from v3.3.10 to v3.4.35  
   See changes: https://github.com/symfony/console/compare/v3.3.10...v3.4.35  
   Release notes: https://github.com/symfony/console/releases/tag/v3.4.35

- seld/jsonlint updated from 1.6.1 to 1.7.2  
   See changes: https://github.com/Seldaek/jsonlint/compare/1.6.1...1.7.2  
   Release notes: https://github.com/Seldaek/jsonlint/releases/tag/1.7.2

- justinrainbow/json-schema updated from 5.2.5 to 5.2.9  
   See changes: https://github.com/justinrainbow/json-schema/compare/5.2.5...5.2.9  
   Release notes: https://github.com/justinrainbow/json-schema/releases/tag/5.2.9

- composer/spdx-licenses updated from 1.1.6 to 1.5.2  
   See changes: https://github.com/composer/spdx-licenses/compare/1.1.6...1.5.2  
   Release notes: https://github.com/composer/spdx-licenses/releases/tag/1.5.2

- composer/semver updated from 1.4.2 to 1.5.0  
   See changes: https://github.com/composer/semver/compare/1.4.2...1.5.0  
   Release notes: https://github.com/composer/semver/releases/tag/1.5.0

- composer/ca-bundle updated from 1.0.8 to 1.2.4  
   See changes: https://github.com/composer/ca-bundle/compare/1.0.8...1.2.4  
   Release notes: https://github.com/composer/ca-bundle/releases/tag/1.2.4

- symfony/process updated from v3.3.10 to v4.4.0  
   See changes: https://github.com/symfony/process/compare/v3.3.10...v4.4.0  
   Release notes: https://github.com/symfony/process/releases/tag/v4.4.0

- symfony/filesystem updated from v3.3.10 to v4.4.0  
   See changes: https://github.com/symfony/filesystem/compare/v3.3.10...v4.4.0  
   Release notes: https://github.com/symfony/filesystem/releases/tag/v4.4.0

- symfony/service-contracts installed in version v2.0.0  
   Release notes: https://github.com/symfony/service-contracts/releases/tag/v2.0.0

- composer/xdebug-handler installed in version 1.4.0  
   Release notes: https://github.com/composer/xdebug-handler/releases/tag/1.4.0

- composer/composer updated from 1.5.2 to 1.9.1  
   See changes: https://github.com/composer/composer/compare/1.5.2...1.9.1  
   Release notes: https://github.com/composer/composer/releases/tag/1.9.1

- gcworld/interfaces updated from 3.1.3 to 3.3.1  
   See changes: https://github.com/KongHack/Interfaces/compare/3.1.3...3.3.1  
   Release notes: https://github.com/KongHack/Interfaces/releases/tag/3.3.1

- gcworld/database updated from 2.3.6 to 2.3.13  
   See changes: https://github.com/KongHack/Database/compare/2.3.6...2.3.13  
   Release notes: https://github.com/KongHack/Database/releases/tag/2.3.13

- gcworld/common updated from 2.2.2 to 2.4.3  
   See changes: https://github.com/KongHack/Common/compare/2.2.2...2.4.3  
   Release notes: https://github.com/KongHack/Common/releases/tag/2.4.3

- nette/utils updated from v2.4.8 to v3.0.2  
   See changes: https://github.com/nette/utils/compare/v2.4.8...v3.0.2  
   Release notes: https://github.com/nette/utils/releases/tag/v3.0.2

- nette/schema installed in version v1.0.1  
   Release notes: https://github.com/nette/schema/releases/tag/v1.0.1

- nette/finder updated from v2.4.1 to v2.5.1  
   See changes: https://github.com/nette/finder/compare/v2.4.1...v2.5.1  
   Release notes: https://github.com/nette/finder/releases/tag/v2.5.1

- nette/robot-loader updated from v3.0.2 to v3.2.0  
   See changes: https://github.com/nette/robot-loader/compare/v3.0.2...v3.2.0  
   Release notes: https://github.com/nette/robot-loader/releases/tag/v3.2.0

- nette/php-generator updated from v3.0.1 to v3.3.1  
   See changes: https://github.com/nette/php-generator/compare/v3.0.1...v3.3.1  
   Release notes: https://github.com/nette/php-generator/releases/tag/v3.3.1

- nette/neon updated from v2.4.2 to v3.0.0  
   See changes: https://github.com/nette/neon/compare/v2.4.2...v3.0.0  
   Release notes: https://github.com/nette/neon/releases/tag/v3.0.0

- nette/di updated from v2.4.10 to v3.0.1  
   See changes: https://github.com/nette/di/compare/v2.4.10...v3.0.1  
   Release notes: https://github.com/nette/di/releases/tag/v3.0.1

- nette/bootstrap updated from v2.4.5 to v3.0.1  
   See changes: https://github.com/nette/bootstrap/compare/v2.4.5...v3.0.1  
   Release notes: https://github.com/nette/bootstrap/releases/tag/v3.0.1

- nette/caching updated from v2.5.6 to v3.0.1  
   See changes: https://github.com/nette/caching/compare/v2.5.6...v3.0.1  
   Release notes: https://github.com/nette/caching/releases/tag/v3.0.1

- nikic/php-parser updated from v3.1.1 to v3.1.5  
   See changes: https://github.com/nikic/PHP-Parser/compare/v3.1.1...v3.1.5  
   Release notes: https://github.com/nikic/PHP-Parser/releases/tag/v3.1.5

- symfony/config updated from v3.3.10 to v4.4.0  
   See changes: https://github.com/symfony/config/compare/v3.3.10...v4.4.0  
   Release notes: https://github.com/symfony/config/releases/tag/v4.4.0

- symfony/dependency-injection updated from v3.3.10 to v4.4.0  
   See changes: https://github.com/symfony/dependency-injection/compare/v3.3.10...v4.4.0  
   Release notes: https://github.com/symfony/dependency-injection/releases/tag/v4.4.0

- pdepend/pdepend updated from 2.5.0 to 2.5.2  
   See changes: https://github.com/pdepend/pdepend/compare/2.5.0...2.5.2  
   Release notes: https://github.com/pdepend/pdepend/releases/tag/2.5.2

- phpmd/phpmd updated from 2.6.0 to 2.7.0  
   See changes: https://github.com/phpmd/phpmd/compare/2.6.0...2.7.0  
   Release notes: https://github.com/phpmd/phpmd/releases/tag/2.7.0

- squizlabs/php_codesniffer updated from 2.9.1 to 2.9.2  
   See changes: https://github.com/squizlabs/PHP_CodeSniffer/compare/2.9.1...2.9.2  
   Release notes: https://github.com/squizlabs/PHP_CodeSniffer/releases/tag/2.9.2


## [4.0.4](https://github.com/KongHack/ORM/releases/tag/4.0.4)
- @GameCharmer Fix `_changed` functionality so that it clears post-save in all cases



## [4.0.3](https://github.com/KongHack/ORM/releases/tag/4.0.3)
- @GameCharmer Handle setting UUID to blank



## [4.0.2](https://github.com/KongHack/ORM/releases/tag/4.0.2)
- @GameCharmer Fix namespace usage with UuidException



## [4.0.1](https://github.com/KongHack/ORM/releases/tag/4.0.1)
- @GameCharmer Core now excludes VIRTUAL columns until I can figure out what to do with them



## [4.0.0](https://github.com/KongHack/ORM/releases/tag/4.0.0)
- @GameCharmer Brand new config layout with built in upgrade system!
- @GameCharmer support for binary(16) uuid fields
- @GameCharmer override support for uuid fields
- @GameCharmer override support to ignore getters and setters (respectively)
- @GameCharmer removed ini to yml contrib file
- @GameCharmer Deprecated DirectMulti.  This one is drastically out of date and will be removed in 5.0.0



## [3.8.0](https://github.com/KongHack/ORM/releases/tag/3.8.0)
- @GameCharmer Updated Audit to handle binary data in the audit
 
- symfony/polyfill-ctype installed in version v1.11.0  
   Release notes: https://github.com/symfony/polyfill-ctype/releases/tag/v1.11.0  
 
- paragonie/random_compat installed in version v9.99.99  
   Release notes: https://github.com/paragonie/random_compat/releases/tag/v9.99.99  
 
- ramsey/uuid installed in version 3.8.0  
   Release notes: https://github.com/ramsey/uuid/releases/tag/3.8.0  



## [3.7.8](https://github.com/KongHack/ORM/releases/tag/3.7.8)
- @GameCharmer Update Builder to handle inbound schema name



## [3.7.7](https://github.com/KongHack/ORM/releases/tag/3.7.7)
- @GameCharmer Extra checks against empty in DirectSingle



## [3.7.6](https://github.com/KongHack/ORM/releases/tag/3.7.6)
- @GameCharmer Switch from SHOW TABLES to selecting from INFORMATION_SCHEMA to only get BASE TABLES



## [3.7.5](https://github.com/KongHack/ORM/releases/tag/3.7.5)
- @GameCharmer Add some docs, fix some SQL



## [3.7.4](https://github.com/KongHack/ORM/releases/tag/3.7.4)
- @GameCharmer Add patch to handle audit_pk_set field



## [3.7.3](https://github.com/KongHack/ORM/releases/tag/3.7.3)
- @GameCharmer patching up issues with the builder script



## [3.7.2](https://github.com/KongHack/ORM/releases/tag/3.7.2)
- @GameCharmer eliminate audit master class



## [3.7.1](https://github.com/KongHack/ORM/releases/tag/3.7.1)
- @GameCharmer prevent recursion, update config pointers



## [3.7.0](https://github.com/KongHack/ORM/releases/tag/3.7.0)
- @GameCharmer ***WARNING*** Experimental branch for audit builder system



## [3.6.5](https://github.com/KongHack/ORM/releases/tag/3.6.5)
- @GameCharmer Strict `\PDO::FETCH_ASSOC` enforcement for Audits



## [3.6.4](https://github.com/KongHack/ORM/releases/tag/3.6.4)
- @GameCharmer Change config pathing to relative
- symfony/yaml updated from v3.3.13 to v3.3.18
   See changes: https://github.com/symfony/yaml/compare/v3.3.13...v3.3.18
   Release notes: https://github.com/symfony/yaml/releases/tag/v3.3.18



## [3.6.3](https://github.com/KongHack/ORM/releases/tag/3.6.3)
- @GameCharmer Add support for protecting generated setter functions



## [3.6.2.1](https://github.com/KongHack/ORM/releases/tag/3.6.2.1)
- @GameCharmer Fix for real this time
 
 
 
## [3.6.2](https://github.com/KongHack/ORM/releases/tag/3.6.2)
- @GameCharmer Fix Composer Installer



## [3.6.1](https://github.com/KongHack/ORM/releases/tag/3.6.1)
 **BROKEN, DO NOT USE**
- @GameCharmer remove inline ini handling, move to contrib file



## [3.6.0](https://github.com/KongHack/ORM/releases/tag/3.6.0)
 **BROKEN, DO NOT USE**
- @GameCharmer Convert to YML



## [3.5.0.2](https://github.com/KongHack/ORM/releases/tag/3.5.0.2)
- @GameCharmer audit master fix.



## [3.5.0.1](https://github.com/KongHack/ORM/releases/tag/3.5.0.1)
- @GameCharmer quick fix to master.sql.  If you've already used 3.5.0, delete the table it creates and run it again



## [3.5.0](https://github.com/KongHack/ORM/releases/tag/3.5.0)
- @GameCharmer New Audit Master system for better version control of tables



## [3.4.2](https://github.com/KongHack/ORM/releases/tag/3.4.2)
- @GameCharmer Update Database to fix backtick issue



## [3.4.1](https://github.com/KongHack/ORM/releases/tag/3.4.1) 
- @GameCharmer Resolve Backtick Issue on new table create



## [3.4.0](https://github.com/KongHack/ORM/releases/tag/3.4.0)
- @GameCharmer COMMON CONFIG HAS CHANGED!



## [3.3.2](https://github.com/KongHack/ORM/releases/tag/3.3.2)
- @GameCharmer Audit Static Member ID Override System
 

## [3.3.1](https://github.com/KongHack/ORM/releases/tag/3.3.1)
- @GameCharmer added $_canCacheAfterPurge to DirectSingle to auto-reload caches **!!WARNING!!** Defaults to true
 


## [3.3.0](https://github.com/KongHack/ORM/releases/tag/3.3.0)
- @GameCharmer New option ``type_hinting``
- @GameCharmer New type hinting override system (see docs)



## [3.2.0](https://github.com/KongHack/ORM/releases/tag/3.2.0)
- @GameCharmer bump to PHP 7.1 for the new PEX stuff



## [3.1.0](https://github.com/KongHack/ORM/releases/tag/3.1.0)
- @GameCharmer Audit Ignore system



## [3.0.1.1](https://github.com/KongHack/ORM/releases/tag/3.0.1.1)
- @GameCharmer bug fix, switch to this one instead of 3.0.1



## [3.0.1](https://github.com/KongHack/ORM/releases/tag/3.0.1)
- @GameCharmer code cleaning, phpcs & phpstan
- @GameCharmer WARNING: parameter order changed in storeLog, so if you're using it outside of stock, move member ID to the end



## [3.0.0](https://github.com/KongHack/ORM/releases/tag/3.0.0)
- @GameCharmer WARNING, WILL TRASH YOUR CONFIG FILE
- @GameCharmer new config structure
- @GameCharmer override feature for class constructors


## [2.8.1.4](https://github.com/KongHack/ORM/releases/tag/2.8.1.4)
- @GameCharmer have DirectSingle compensate for 0 as the primary id



## [2.8.1.3](https://github.com/KongHack/ORM/releases/tag/2.8.1.3)
- @GameCharmer compensate for "CURRENT_TIMESTAMP" as a default value



## [2.8.1.2](https://github.com/KongHack/ORM/releases/tag/2.8.1.2)
- @GameCharmer cleanup echos and spacing



## [2.8.1.1](https://github.com/KongHack/ORM/releases/tag/2.8.11)
- @GameCharmer strip out data type parameters when type checking (ex. BIGINT(20) UNSIGNED becomes just BIGINT)



## [2.8.1](https://github.com/KongHack/ORM/releases/tag/2.8.1)
- @GameCharmer defaults_override_null Option
- @GameCharmer added a config documentation file & updated the readme



## [2.8.0](https://github.com/KongHack/ORM/releases/tag/2.8.0)
- @GameCharmer Use Default Option
- @GameCharmer Updated Composer



## [2.7.4](https://github.com/KongHack/ORM/releases/tag/2.7.4)
- @GameCharmer Updated Composer



## [2.7.3](https://github.com/KongHack/ORM/releases/tag/2.7.3)
- @GameCharmer added the _hasChanged function to both abstract classes



## [2.7.2](https://github.com/KongHack/ORM/releases/tag/2.7.2)
- @GameCharmer improve the auditing system for DirectSingle



## [2.7.1](https://github.com/KongHack/ORM/releases/tag/2.7.1)
- @GameCharmer Prevent (something got cut off?)



## [2.5.5](https://github.com/KongHack/ORM/releases/tag/2.5.5)
- @GameCharmer **New Config Value:** get_set_funcs (Toggle auto-generation of getters/setters)
- @GameCharmer **New Config Value:** var_visibility (Define public/protected state of generated properties)



## [2.4.4](https://github.com/KongHack/ORM/releases/tag/2.4.4)
- @GameCharmer Implement Doc Blocks on DBInfo array
- @GameCharmer Implement Doc Blocks on generated properties



## [2.4.3](https://github.com/KongHack/ORM/releases/tag/2.4.3)
- @GameCharmer Start of changelog tracking
- @GameCharmer Added a UserLoader class **(and config requirement)** to streamline loading singleton user classes.
- @GameCharmer NOTE: user config option will not be fully required until 3.0
