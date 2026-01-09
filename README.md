# TitleField

## Getting Started
This module gives you a `TitleField` which has the Text field and a dropdown with the heading levels

## Installation
```sh
composer require dannidickson/silverstripe-title-field
```

## Usage
Add the `DisplayTitleExtension` to hide the TitleLevel field by default 

``` yaml
# config/extensions.yaml
Page:
  extensions:
    - dannidickson\TitleField\Extensions\DisplayTitleExtension
```

Inside your template you use the `DisplayTitleField` include like:
```ss
    <% include DisplayTitleField ExtraClass="cta-block__title" %>
```

It will render like so, assuming the TitleLevel is "Heading 3"
```
<h3 class="h3 cta-block__title">Title</h3>
```

## Documentation

- [Documentation readme](docs/en/README.md)


## Development notes
- If you need to build your css or js and are using components, injector, scss variables, etc from `silverstripe/admin`:
  - Ensure that `silverstripe/admin` is installed with `composer install --prefer-source` instead of the default `--prefer-dist` (you can use `composer reinstall silverstripe/admin --prefer-source` if you already installed it)
  - If you are relying on additional dependencies from `silverstripe/admin` instead of adding them as dependencies in your `package.json` file, you need to install third party dependencies in `silverstripe/admin` by running `yarn install` in the `vendor/silverstripe/admin/` directory.
