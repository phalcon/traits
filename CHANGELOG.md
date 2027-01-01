# Changelog

## [4.3.1](https://github.com/phalcon/traits/releases/tag/4.3.1) (xxxx-xx-xx)

### Added

### Changed

-   Changed the documented type of `$context` in `Phalcon\Traits\Support\Helper\Str\InterpolateTrait::toInterpolate()` to accept numbers, booleans, `null` and `Stringable` objects

### Removed

### Fixed


## [4.3.0](https://github.com/phalcon/traits/releases/tag/4.3.0) (2026-12-23)

### Added

-   Added the optional parameters `length` and `depth` to `Phalcon\Traits\Support\Helper\Str\DirFromFileTrait::toDirFromFile()` [#17842](https://github.com/phalcon/cphalcon/issues/17842)

### Changed

### Removed

### Fixed


## [4.2.0](https://github.com/phalcon/traits/releases/tag/4.2.0) (2026-10-30)

### Added

### Changed

-   Changed `Phalcon\Traits\Php\Base64Trait::doDecodeUrl()` to decode without `=` padding (faster, same result)

### Removed

### Fixed


## [4.1.0](https://github.com/phalcon/traits/releases/tag/4.1.0) (2026-09-04)

### Added

-   Added `Phalcon\Traits\Php\FileTrait::phpIsDir` and `Phalcon\Traits\Php\FileTrait::phpMkDir`

### Changed

### Removed

### Fixed


## [4.0.0](https://github.com/phalcon/traits/releases/tag/4.0.0) (2026-07-10)

### Added

-   Added `Phalcon\Traits\Support\Helper\Json\EncodeTrait` and `Phalcon\Traits\Support\Helper\Json\DecodeTrait`, `json_encode()` / `json_decode()` wrappers that throw the native `\JsonException` on failure
-   Added `Phalcon\Traits\Php\Base64Trait`, wrappers for the `base64_*` functions (Base64 URL encode/decode plus `phpBase64Encode()` / `phpBase64Decode()`), split out of `Php\UrlTrait`

### Changed

-   Moved the helper traits from `Phalcon\Traits\Helper\*` to `Phalcon\Traits\Support\Helper\*`, matching the `Phalcon\Support\Helper` namespace used by the framework (**BC break**)
-   Replaced the `staticToX()` / `staticPhpX()` static delegate methods (e.g. `staticToCamelize()`, `staticToLower()`, `staticPhpIniGet()`) with a single `protected static` method per trait (**BC break**)
-   Reduced `Phalcon\Traits\Php\UrlTrait` to the URL wrappers only (`phpParseUrl()`, `phpRawUrlDecode()`, `phpRawUrlEncode()`); the Base64 helpers moved to the new `Php\Base64Trait` (**BC break**)
-   Simplified `Phalcon\Traits\Php\MbCaseTrait::phpMbConvertCase()` to `(string $input, int $mode)`, dropping the `$fallback` parameter and the `utf8_decode()` fallback (`mbstring` is a required extension) (**BC break**)
-   Changed the default `$scannerMode` of `Phalcon\Traits\Php\IniTrait::phpParseIniFile()` to `0` (`INI_SCANNER_NORMAL`)
-   Widened the `Phalcon\Traits\Php\FileTrait` wrappers to the full parameter sets of their underlying `file_*` functions
-   Modernized the test setup: switched to the Talon runner, enforced 100% code coverage, and added Infection mutation testing

### Removed

-   Removed `Phalcon\Traits\Php\JsonTrait`; the thin `json_encode()` / `json_decode()` wrapper is superseded by the throwing `Support\Helper\Json\EncodeTrait` / `DecodeTrait` (**BC break**)

### Fixed

-   Reimplemented `Phalcon\Traits\Support\Helper\Str\CamelizeTrait` and `UncamelizeTrait` as byte-based ASCII conversions matching the cphalcon builtin
-   Rewrote `Phalcon\Traits\Support\Helper\Str\EndsWithTrait` and `StartsWithTrait` on `str_ends_with()` / `str_starts_with()` with multibyte-aware case folding and empty-string guards
-   Restored the `filesystemSafe` parameter and the `.` → `-` replacement on `Phalcon\Traits\Support\Helper\Str\DirFromFileTrait`
-   Corrected the PHPDoc on `Phalcon\Traits\Factory\FactoryTrait` (`class-string<\Throwable>` exception class, removed the spurious `@property` tags)

## [3.0.0](https://github.com/phalcon/traits/releases/tag/3.0.0) (2025-02-11)


### Changed

-   Changed minimum PHP version to 8.1

### Added

-   Added `getCachedInstance` to the FactoryTrait to return the same object once instantiated

## [2.0.4](https://github.com/phalcon/traits/releases/tag/2.0.4) (2024-12-28)


### Fixed

-   Added return types to all methods
-   Enabled PHP Codesniffer in the CI run
-   Enabled PHPStan with max configuration and made necessary adjustments
-   Enabled Sonarqube in the CI run
-   Added quality badges from Sonarqube

## [2.0.3](https://github.com/phalcon/traits/releases/tag/2.0.3) (2023-05-01)

### Fixed

-   Added `staticToCamelize()` for calling `toCamelize()` statically. [#41](https://github.com/phalcon/traits/pull/41)
-   Added `staticToLower()` for calling `toLower()` statically. [#41](https://github.com/phalcon/traits/pull/41)
-   Added `staticToUncamelize()` for calling `toUncamelize()` statically. [#41](https://github.com/phalcon/traits/pull/41)
-   Added `staticToUpper()` for calling `toUpper()` statically. [#41](https://github.com/phalcon/traits/pull/41)
-   Added `staticPhpIniGet()` for calling `phpIniGet()` statically. [#41](https://github.com/phalcon/traits/pull/41)
-   Added `staticPhpIniGetBool()` for calling `phpIniGetBool()` statically. [#41](https://github.com/phalcon/traits/pull/41)
-   Added `staticPhpIniGetInt()` for calling `phpIniGetInt()` statically. [#41](https://github.com/phalcon/traits/pull/41)
-   Added `staticPhpParseIniFile()` for calling `phpParseIniFile()` statically. [#41](https://github.com/phalcon/traits/pull/41)

## [2.0.2](https://github.com/phalcon/traits/releases/tag/2.0.2) (2023-01-15)

### Fixed

-   Added missing `use` statements [#40](https://github.com/phalcon/traits/pull/40)

## [2.0.1](https://github.com/phalcon/traits/releases/tag/2.0.1) (2023-01-03)

### Fixed

-   Minor optimization for `Phalcon\Traits\Php\JsonTrait` [#17](https://github.com/phalcon/traits/pull/17)
-   Corrected `CHANGELOG.md` to an easier to read format [#35](https://github.com/phalcon/traits/issues/35)

## [2.0.0](https://github.com/phalcon/traits/releases/tag/2.0.0) (2023-01-01)

### Added

-   Added `Phalcon\Traits\Php\IniTrait` [#34](https://github.com/phalcon/traits/issues/34)

## [1.3.0](https://github.com/phalcon/traits/releases/tag/1.3.0) (2022-10-04)

### Added

-   Added `Phalcon\Traits\Helper\Str\CamelizeTrait` [#33](https://github.com/phalcon/traits/issues/33)
-   Added `Phalcon\Traits\Helper\Str\UncamelizeTrait` [#33](https://github.com/phalcon/traits/issues/33)

## [1.2.1](https://github.com/phalcon/traits/releases/tag/1.2.1) (2021-11-17)

## [1.2.0](https://github.com/phalcon/traits/releases/tag/1.2.0) (2021-11-06)

### Changed

-   Changed `Phalcon\Php\FileTrait::phpFclose` visibility to `protected` [#32](https://github.com/phalcon/traits/issues/32)

### Removed

-   Removed `Phalcon\Factory\Factory` constructor [#32](https://github.com/phalcon/traits/issues/32)

## [1.1.0](https://github.com/phalcon/traits/releases/tag/1.1.0) (2021-10-30)

### Fixed

-   Corrected PDS structure by public folder [#30](https://github.com/phalcon/traits/issues/30)

### Added

-   Added `Phalcon\Traits\Php\UrlTrait` [#31](https://github.com/phalcon/traits/issues/31)

## [1.0.0](https://github.com/phalcon/traits/releases/tag/1.0.0) (2021-10-27)

### Fixed

-   Fixed `Phalcon\Traits\Php` added stricter types
-   Fixed `Phalcon\Traits\Php\FileTrait` corrected namespace

### Added

-   Added `Phalcon\Traits\Helper\Str\DirSeparatorTrait` [#29](https://github.com/phalcon/traits/issues/29)
-   Added `Phalcon\Traits\Helper\Str\DirFromFileTrait` [#28](https://github.com/phalcon/traits/issues/28)
-   Added `Phalcon\Traits\Php\InfoTrait` [#27](https://github.com/phalcon/traits/issues/27)
-   Added `Phalcon\Traits\Php\JsonTrait` [#26](https://github.com/phalcon/traits/issues/26)
-   Added `Phalcon\Traits\Php\FileTrait` [#25](https://github.com/phalcon/traits/issues/25)
-   Added `Phalcon\Traits\Helper\Str\InterpolateTrait` [#24](https://github.com/phalcon/traits/issues/24)
-   Added `Phalcon\Traits\Helper\Str\UpperTrait` [#23](https://github.com/phalcon/traits/issues/23)
-   Added `Phalcon\Traits\Helper\Str\LowerTrait` [#22](https://github.com/phalcon/traits/issues/22)
-   Added `Phalcon\Traits\Helper\Str\StartsWithTrait` [#21](https://github.com/phalcon/traits/issues/21)
-   Added `Phalcon\Traits\Helper\Str\EndsWithTrait` [#20](https://github.com/phalcon/traits/issues/20)
-   Added `Phalcon\Traits\Arr\FilterTrait` [#19](https://github.com/phalcon/traits/issues/19)
-   Added `Phalcon\Traits\Factory\FactoryTrait` [#18](https://github.com/phalcon/traits/issues/18)
