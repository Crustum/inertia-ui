# Versions and branches

| CakePHP | InertiaUI Plugin | Tag | Notes |
| :-------------: | :------------------------: | :--: | :---- |
| ^5.4 | [1.0](https://github.com/Crustum/InertiaUI/tree/1.x) | 1.0.0 | in development (#INERTIA-UI-CAKE-001) |

## NPM packages (one repo, separately published — kinetics model)

| NPM package | Framework | Notes |
|-------------|-----------|-------|
| `@crustum/inertia-ui-vue` | Vue 3 | ships in v1 |
| `@crustum/inertia-ui-react` | React | ships in v1 (`.jsx` vs `.tsx` open — see plan) |
| `@crustum/inertia-ui-svelte` | Svelte | ships in v1 (renderer-neutral contract day one) |
| `@crustum/inertia-ui-core` (internal) | shared | `route()`/`current()` + `crustum.ui.v1` types; consumed by the three renderers |

## JS peer baselines (U2+, decide in U6 manifests)

- `vue` + `@inertiajs/vue3` v2 adapter (v3 event `router.on('flash')` only if adapter bumped — see bake-platform-plan gap #3).
- `react` + `@inertiajs/react`; `svelte` + `@inertiajs/svelte`.
- `@inertiajs/vite` resolver in scaffold entries (manual glob only as Vite 5 fallback).
