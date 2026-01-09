# SilverStripe Title Field

A custom Title form field to allow you to set the Title and its sematic heading level in one field. It includes h1 - h6, paragraph and option to not display the Title

![Screenshot of the TitleField on a CTA block](./docs//images/screenshot.png)

## Usage
Install as a private composer repository by including it in the `composer.json` file like:

```json
    "repositories": {
        "TitleField": {
            "type": "git",
            "url": "git@github.com:dannidickson/silverstripe-title-field.git"
        }
    },
```

Then require the module 
```bash
composer require dannidickson/silverstripe-title-field
```

### Basic Implementation

Add the `DisplayTitleExtension` to your DataObject or Page:

```yaml
# app/_config/extensions.yml
Page:
  extensions:
    - dannidickson\TitleField\Extensions\DisplayTitleExtension
```

Replace the existing Title text field, with the `TitleField`

```php
use dannidickson\TitleField\Forms\TitleField;
public function getCMSFields()
{
    $fields = parent::getCMSFields();
    
    // Note: there is a TitleLevel field, which is removed via the DisplayTitleExtension
    $fields->removeByName(['Title']);

    $fields->addFieldsToTab('Root.Main', [
        TitleField::create('Title', 'Page Title')
    ]);

    return $fields;
}
```

### Template Usage

Use the `DisplayTitleField` include in your templates:

```ss
<% include DisplayTitleField %>
```

With custom CSS classes:

```ss
<% include DisplayTitleField ExtraClass="cta-block__title" %>
```

This renders like so (assuming the Heading is set as a `h3`)
```html
<h3 class="h3 cta-block__title">Your Title Here</h3>
```

#### Restricting Heading Levels
You can limit the heading levels like:

```php
TitleField::create('Title', 'CTA Block Title')
    ->disallowedLevels(['h1', 'paragraph', 'hidden'])
```

This will only display the h2-h6 options

## Development
- Building Frontend Assets `yarn build`
- Dev assets `yarn watch`
- PHP unit tests `vendor/bin/phpunit`
- Javascript tests `yarn test`

### Development Notes
If you're making any changes, this module does include changes

`TODO, the styles are minor enough to not warrant the webpack build`

If building CSS/JS with dependencies from `silverstripe/admin`:

* Install `silverstripe/admin` with source files:
  ```bash
  composer reinstall silverstripe/admin --prefer-source
  ```

* Install third-party dependencies in `silverstripe/admin`:
  ```bash
  cd vendor/silverstripe/admin/
  yarn install
  ```
