# Plugins

The starter installs `narsil/dxd`, which provides the shared platform, CMS forms, DAM, and PIM, alongside `narsil/demo`. Demo registers its own provider, commands, and renderers; its content is seeded explicitly. Additional content packages can be added as Composer dependencies.

## Content rendering

Packages register a component for a content handle through Base's registry:

```php
$this->app->make(Narsil::class)
    ->contentComponent('custom_listing', 'vendor-extension::contents.custom-listing.custom-listing-root');
```

The host's content renderer checks registered components before its built-in renderers. Registered components receive `contentData`, `nodeId`, and the caller's attributes. Unknown handles render no content when their package is absent. Component names come from trusted provider registrations, never stored page values.

The asset sources scan installed Narsil package views generically. Adding or removing a package does not require a package-specific CSS source or Blade branch in the host.

## PIM selectors

PIM owns and registers the Entity and Collection inputs. CMS uses Base's field registry and reference contracts. Both selectors are available through the bundled PIM provider.
