# Changelog

All notable changes to `laravel-livewire-wizard` will be documented in this file.

## 3.2.3 - 2026-12-15

### Fixed

- Honour `Livewire::withoutLazyLoading()` when testing lazy steps with `testStep()`, whether the flag is set before mounting the wizard or before testing the step. Thanks to @clarkewing in https://github.com/spatie/laravel-livewire-wizard/pull/163.
- Reset the lazy-loading test flag when wizard mounting, step preparation, or step mounting fails, so it does not affect later renders.

Normal lazy rendering and runtime requirements are unchanged.

### Maintenance

- Test PHP 8.6 on Linux and Windows in https://github.com/spatie/laravel-livewire-wizard/pull/162.

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/3.2.2...3.2.3

## 3.2.2 - 2026-11-04

### Fixed

- Report the consuming wizard subclass in `NoPreviousStep` and `NoNextStep` exception messages instead of the package base component, by @CasEbb in https://github.com/spatie/laravel-livewire-wizard/pull/161.
- Cover both navigation boundaries through a consuming wizard subclass with regression assertions for the exception messages.

### Compatibility

Navigation, exception types, public APIs, and runtime requirements are unchanged. PHP 8.4+, Laravel 12 or 13, and Livewire 4.3.4+ remain supported.

### Verification

All four PHP 8.4/8.5 Linux/Windows test jobs and formatting passed on the PR head and merged commit. All 75 tests pass locally (207 assertions). Both message regressions fail with the previous implementation and pass with the fix.

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/3.2.1...3.2.2

## 3.2.1 - 2026-10-22

### Security

- Authenticate dehydrated wizard navigation state before Livewire reconstructs objects, rejecting unsigned or modified synthesized payloads. See https://github.com/spatie/laravel-livewire-wizard/pull/160.
- Preserve plain-array navigation and legitimate nested state, including forms and enums.

### Upgrade Notes

- Reload wizard pages opened before deployment. In-flight navigation events using the old unsigned synthesized format are intentionally rejected.
- Custom code that manually constructs synthesized navigation payloads should use the package's dehydration helper instead.
- State authentication does not replace application authorization or prevent replay of previously issued state.
- Runtime requirements are unchanged: PHP 8.4+, Laravel 12 or 13, and Livewire 4.3.4+.

### Maintenance

- Standardize development dependencies on Pest 5 and Testbench 11, with CI on Laravel 13, PHP 8.4/8.5, and Ubuntu/Windows.
- Normalize HTML snapshot line endings to fix platform-dependent test failures.

### Verification

All four test matrix jobs and the styling check passed before merging. The merged code also passes all 75 tests locally (205 assertions).

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/3.2.0...3.2.1

## 3.2.0 - 2026-10-19

### What's Changed

- Support Livewire 4 single-file and multi-file wizard and step components, including mixed class-based and compiled steps, by @clarkewing in https://github.com/spatie/laravel-livewire-wizard/pull/159.
- Render compiled wizards' own Blade templates and custom layouts.
- Add instance-based testStep() support, preserve mounted wizard state, and synchronize step navigation with Livewire's test snapshot.
- Simplify state testing and view rendering, update documentation, and refresh PHP/Pest compatibility testing.

### Requirements and Compatibility

- Requires PHP 8.4+, Laravel 12 or 13, and Livewire 4.3.4+.
- The wizardClassName step property now contains the wizard's Livewire component name rather than its PHP class name. Custom code inspecting that property should use it as a Livewire component name.
- Existing class-based wizard usage and the static testStep(stepClass: ...) named argument remain supported.

### Verification

All eight PHP 8.4/8.5, Laravel 12/13, Linux/Windows matrix jobs and the styling check passed before merging. The test suite contains 50 passing tests and 130 assertions.

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/3.1.4...3.2.0

## 3.1.4 - 2026-08-07

### What's Changed

* Require livewire/livewire ^4.3.4 by @clarkewing in https://github.com/spatie/laravel-livewire-wizard/pull/156

### New Contributors

* @clarkewing made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/156

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/3.1.3...3.1.4

## 3.1.3 - 2026-08-02

### What's Changed

* Bump dependabot/fetch-metadata from 2.5.0 to 3.0.0 by @dependabot\[bot\] in https://github.com/spatie/laravel-livewire-wizard/pull/150
* Bump dependabot/fetch-metadata from 3.0.0 to 3.1.0 by @dependabot\[bot\] in https://github.com/spatie/laravel-livewire-wizard/pull/152
* Update docblock for steps method return type by @CasEbb in https://github.com/spatie/laravel-livewire-wizard/pull/151
* Bump actions/checkout from 4 to 7 by @dependabot\[bot\] in https://github.com/spatie/laravel-livewire-wizard/pull/153
* Fix: Restore compatibility with Livewire 4.3.4 by @JulianGlueck in https://github.com/spatie/laravel-livewire-wizard/pull/154
* Fix: Pass enum backing value in form state test by @JulianGlueck in https://github.com/spatie/laravel-livewire-wizard/pull/155

### New Contributors

* @CasEbb made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/151
* @JulianGlueck made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/154

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/3.1.2...3.1.3

## 3.1.2 - 2026-02-27

Add support for Laravel 13

## 3.0.2 - 2026-02-23

### What's Changed

* tests: handle dotted keys during entire lifecycle by @ju5t in https://github.com/spatie/laravel-livewire-wizard/pull/147
* Fix component resolution for namespaced names in Livewire 4 by @timvandijck

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/3.0.1...3.0.2

## 3.0.1 - 2026-02-22

### What's Changed

* Resolve #143 Previous step state is getting reset to the initialState() values in later steps by @NankoPrinzhorn in https://github.com/spatie/laravel-livewire-wizard/pull/145

### New Contributors

* @NankoPrinzhorn made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/145

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/3.1.0...3.0.1

## 3.1.0 - 2026-02-09

### What's Changed

* Add support for passing extra parameters to the wizard's `mount` method via `testStep` by @babeuloula in https://github.com/spatie/laravel-livewire-wizard/pull/140

### New Contributors

* @babeuloula made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/140

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/3.0.0...3.1.0

## 3.0.0 - 2026-01-29

### What's Changed

* Update issue template by @AlexVanderbist in https://github.com/spatie/laravel-livewire-wizard/pull/136
* Bump stefanzweifel/git-auto-commit-action from 6 to 7 by @dependabot\[bot\] in https://github.com/spatie/laravel-livewire-wizard/pull/137
* Bump dependabot/fetch-metadata from 2.4.0 to 2.5.0 by @dependabot\[bot\] in https://github.com/spatie/laravel-livewire-wizard/pull/141
* Feature/livewire v4 by @ainesophaur in https://github.com/spatie/laravel-livewire-wizard/pull/142

### New Contributors

* @AlexVanderbist made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/136
* @ainesophaur made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/142

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/2.4.3...3.0.0

## 2.4.3 - 2025-07-22

### What's Changed

* Bump dependabot/fetch-metadata from 2.3.0 to 2.4.0 by @dependabot\[bot\] in https://github.com/spatie/laravel-livewire-wizard/pull/129
* Added support for synthisizable objects in StepComponents by @blazery in https://github.com/spatie/laravel-livewire-wizard/pull/134
* Bump stefanzweifel/git-auto-commit-action from 4 to 6 by @dependabot\[bot\] in https://github.com/spatie/laravel-livewire-wizard/pull/130
* Add missing use statement to documentation example by @bilfeldt in https://github.com/spatie/laravel-livewire-wizard/pull/128

### New Contributors

* @blazery made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/134
* @bilfeldt made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/128

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/2.4.2...2.4.3

## 2.4.2 - 2025-02-21

### What's Changed

* Bump dependabot/fetch-metadata from 2.2.0 to 2.3.0 by @dependabot in https://github.com/spatie/laravel-livewire-wizard/pull/126
* Laravel 12.x Compatibility by @laravel-shift in https://github.com/spatie/laravel-livewire-wizard/pull/127

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/2.4.1...2.4.2

## 2.4.1 - 2025-01-17

### What's Changed

* Make nullable parameter type hint explicitly nullable by @nimah79 in https://github.com/spatie/laravel-livewire-wizard/pull/125

### New Contributors

* @nimah79 made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/125

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/2.4.0...2.4.1

## 2.4.0 - 2024-12-16

### What's Changed

* Bump dependabot/fetch-metadata from 2.0.0 to 2.1.0 by @dependabot in https://github.com/spatie/laravel-livewire-wizard/pull/114
* Bump dependabot/fetch-metadata from 2.1.0 to 2.2.0 by @dependabot in https://github.com/spatie/laravel-livewire-wizard/pull/120
* Add alternative package to README by @satoved in https://github.com/spatie/laravel-livewire-wizard/pull/122
* Add `Component::testStep` to allow easy testing of wizard StepComponents by @musa11971 in https://github.com/spatie/laravel-livewire-wizard/pull/123

### New Contributors

* @satoved made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/122
* @musa11971 made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/123

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/2.3.0...2.4.0

## 2.3.0 - 2024-04-22

### What's Changed

* merge initialStep with allStepState by @bangnokia in https://github.com/spatie/laravel-livewire-wizard/pull/112
* Bump dependabot/fetch-metadata from 1.6.0 to 2.0.0 by @dependabot in https://github.com/spatie/laravel-livewire-wizard/pull/111

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/2.2.0...2.3.0

## 2.2.0 - 2024-03-08

### What's Changed

* Laravel 11.x Compatibility by @laravel-shift in https://github.com/spatie/laravel-livewire-wizard/pull/109

### New Contributors

* @laravel-shift made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/109

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/2.1.0...2.2.0

## 2.1.0 - 2024-02-21

### What's Changed

* add forStepClass method to get state more convenient by @bangnokia in https://github.com/spatie/laravel-livewire-wizard/pull/108

### New Contributors

* @bangnokia made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/108

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/2.0.1...2.1.0

## 2.0.1 - 2023-09-13

### What's Changed

- Bump actions/checkout from 3 to 4 by @dependabot in https://github.com/spatie/laravel-livewire-wizard/pull/92
- Fixes step navigation when there are multiple wizards on a page by @OrangeJuiced in https://github.com/spatie/laravel-livewire-wizard/pull/94

### New Contributors

- @OrangeJuiced made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/94

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/2.0.0...2.0.1

## 2.0.0 - 2023-08-25

### What's Changed

- Fixed bug where tests would fail by @Bird87ZA in https://github.com/spatie/laravel-livewire-wizard/pull/79
- Update to Livewire 3 by @fredericlesueurs in https://github.com/spatie/laravel-livewire-wizard/pull/87

### New Contributors

- @mabdullahsari made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/84
- @fredericlesueurs made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/87

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/1.2.0...2.0.0

## 1.2.0 - 2023-04-05

### What's Changed

- Add missing comma in example code by @astersnake in https://github.com/spatie/laravel-livewire-wizard/pull/72
- add missing colon (:) by @Enaah in https://github.com/spatie/laravel-livewire-wizard/pull/73
- Add has step checks by @Bird87ZA in https://github.com/spatie/laravel-livewire-wizard/pull/78

### New Contributors

- @astersnake made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/72
- @Enaah made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/73
- @Bird87ZA made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/78

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/1.1.5...1.2.0

## 1.1.5 - 2023-03-01

### What's Changed

- Bump dependabot/fetch-metadata from 1.3.5 to 1.3.6 by @dependabot in https://github.com/spatie/laravel-livewire-wizard/pull/68
- Fix `Creation of dynamic property` warning in PHP 8.2 by @JayBizzle in https://github.com/spatie/laravel-livewire-wizard/pull/71

### New Contributors

- @JayBizzle made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/71

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/1.1.4...1.1.5

## 1.1.4 - 2023-01-25

- allow L10

## 1.1.3 - 2022-06-09

- allow initial step to be overridden

## 1.1.2 - 2022-06-06

### What's Changed

- tests: fetch state for steps without state by @ju5t in https://github.com/spatie/laravel-livewire-wizard/pull/31

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/1.1.1...1.1.2

## 1.1.1 - 2022-06-03

### What's Changed

- fix: move EventEmitter to src by @ju5t in https://github.com/spatie/laravel-livewire-wizard/pull/30

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/1.1.0...1.1.1

## 1.1.0 - 2022-06-03

### What's Changed

- feat: make wizards testable by @ju5t in https://github.com/spatie/laravel-livewire-wizard/pull/29

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/1.0.3...1.1.0

## 1.0.3 - 2022-05-30

### What's Changed

- Fix typo by @damms005 in https://github.com/spatie/laravel-livewire-wizard/pull/20
- Fix typo by @damms005 in https://github.com/spatie/laravel-livewire-wizard/pull/21
- Fix typo by @damms005 in https://github.com/spatie/laravel-livewire-wizard/pull/22
- chore: remove old code by @ju5t in https://github.com/spatie/laravel-livewire-wizard/pull/23
- refactor: move logic into dedicated method by @ju5t in https://github.com/spatie/laravel-livewire-wizard/pull/26

### New Contributors

- @damms005 made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/20

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/1.0.2...1.0.3

## 1.0.2 - 2022-05-25

## What's Changed

- Update creating-your-first-wizard.md by @nickfls in https://github.com/spatie/laravel-livewire-wizard/pull/18
- Fix memory leak (@freekmurze)

## New Contributors

- @nickfls made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/18

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/1.0.1...1.0.2

## 1.0.1 - 2022-05-23

- remove buddy skip step functionality

## 1.0.0 - 2022-05-21

- stable release

## 0.0.8 - 2022-05-21

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/0.0.7...0.0.8

## 0.0.7 - 2022-05-21

## What's Changed

- Code review by @riasvdv in https://github.com/spatie/laravel-livewire-wizard/pull/11

## New Contributors

- @riasvdv made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/11

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/0.0.6...0.0.7

## 0.0.6 - 2022-05-17

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/0.0.5...0.0.6

## 0.0.5 - 2022-05-17

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/0.0.4...0.0.5

## 0.0.4 - 2022-05-16

## What's Changed

- feat: add support for initial state by @ju5t in https://github.com/spatie/laravel-livewire-wizard/pull/7

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/0.0.3...0.0.4

## 0.0.3 - 2022-05-16

## What's Changed

- info function should be stepInfo by @xHeinrich in https://github.com/spatie/laravel-livewire-wizard/pull/1
- feat: skip step functionality by @ju5t in https://github.com/spatie/laravel-livewire-wizard/pull/3
- tests: add complete tests for shouldSkip by @ju5t in https://github.com/spatie/laravel-livewire-wizard/pull/5

## New Contributors

- @xHeinrich made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/1
- @ju5t made their first contribution in https://github.com/spatie/laravel-livewire-wizard/pull/3

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/0.0.2...0.0.3

## 0.0.2 - 2022-05-15

**Full Changelog**: https://github.com/spatie/laravel-livewire-wizard/compare/0.0.1...0.0.2
