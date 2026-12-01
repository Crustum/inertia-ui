# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0]

Initial release of `crustum/inertia-ui` (`Crustum\InertiaUI`).

CakePHP Inertia starter: bake scripts and a Vue/React frontend scaffold on top of `crustum/inertia-cakephp`.

### Added

- `inertia scaffold` command: minimal frontend runtime per platform (`--platform vue|react`, `--force`, `--path`), with entry, layout, helpers, types, demo page, `package.json`, `vite.config.ts`, and `tsconfig.json`; never overwrites without `--force`
- `bake inertia-controller`: new-style actions with DTO type-hints, form-protection component wiring, server-built pagination, and a test skeleton
- `bake inertia-template`: Vue `.vue` / React `.tsx` pages per action, bound to actions with server-built links and the shared form row pattern (`--platform`, `--index-columns`, `--list-limit`, `--path`)
- Shared bake plumbing mirroring core bake (model introspection, action defaults, Twig `Bake.*` helpers), with host-overridable templates under `templates/bake/`
- `Controller\InertiaControllerTrait`: shared Inertia layout, `422` on validation errors, and paginated table payloads over the stock paginator
- `Controller\Component\NavigationComponent`: shares the filtered `navigation` prop (`menus` config, per-menu and per-role caching)
- Renderless `Navigation` tree builder with authorizer filtering (`Menu`, `Node`, `MenuBuilderInterface`)
- `Routing\ScaffoldRoutes::register()`: opt-in starter and auth routes (welcome, dashboard, settings, profile, login, logout, register, password and email flows)
- `Manifest\InertiaUIManifest` standalone manifest provider
