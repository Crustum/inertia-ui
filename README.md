# CakePHP InertiaUI Plugin

The **InertiaUI** plugin is the bake-and-scaffold companion to the InertiaCakephp protocol adapter (`crustum/inertia-cakephp`). It generates Inertia controllers with DTO type-hints and matching Vue or React pages from your tables, and scaffolds a minimal frontend runtime (entry, layout, helpers, types, demo page, Vite + TypeScript setup) into the host application.

Baked pages bind to server-built links and the shared form row pattern, while baked controllers declare only queries, DTO type-hints, and components — the layout, the validation-failure status, and the paginated table payload live in shared behavior. Auth pages come from the scaffold itself, served by opt-in starter routes pointing at the host `UsersController`.

## Requirements

* PHP 8.4+
* `crustum/inertia-cakephp`
* `crustum/viator`
* `cakedc/users`

See [Versions.md](docs/Versions.md) for the supported CakePHP versions.

## Documentation

For documentation, as well as tutorials, see the [docs](docs/index.md) directory of this repository.

## License

Licensed under the [MIT](http://www.opensource.org/licenses/mit-license.php) License. Redistributions of the source code included in this repository must retain the copyright notice found in each file.
