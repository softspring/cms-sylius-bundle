# CMS Sylius integration

- Support the Sylius 1 admin (Semantic UI, template events) and the Sylius 2 admin (Bootstrap 5, Twig Hooks).
- Detect the Sylius version when the container is built and expose it as the `sfs_cms_sylius.admin_ui` parameter and the `sfs_cms_sylius_bundle.admin_ui` Twig global (`sylius1` or `sylius2`).
- Add CMS content, routes, blocks, menus, media, and optional sections to the Sylius admin navigation. Use Semantic UI icons for Sylius 1 and Tabler icons for Sylius 2.
- Provide Sylius 1 Twig overrides (Semantic UI) for CMS and media administration.
- Provide a Sylius 2 admin layout for the Bootstrap 5 CMS and media pages, and set the `sfs_components_theme` Twig global to `bootstrap5` for the Sylius 2 admin.
- Load the CMS admin Encore entries `admin-entry-cms` and `admin-entry-cms-content` when they exist. The `sfs_cms_sylius_encore_build` Twig global selects the Encore build (default `admin`) in the Sylius 2 layout.
- Load CMS collection translations into the Sylius theme translation provider, including projects with empty element directories.
- Publish browser assets for Symfony AssetMapper when it is available.

The bundle integrates an installed CMS with Sylius. Applications still configure their routes, permissions, sites, media storage, content definitions, and admin asset entries.
