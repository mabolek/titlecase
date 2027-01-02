# TitleCase

Adds a button to headings and titles in TYPO3 that converts them to title case: "the history of TYPO3" becomes "The History of TYPO3".

- Short words, such as "of" and "the", stay lowercase unless they are first, last, or follow a colon.
- Names, versions, and addresses stay as they are, such as TYPO3, iPhone, v14, and example.com.

The rules are for English.

## Installation

You need TYPO3 v14.3.11 or later.

```bash
ddev composer require mabolek/titlecase
ddev typo3 extension:setup
ddev typo3 cache:flush
```

In the extension configuration, `tablesAndFields` contains the fields with the button, such as `tt_content.header, pages.title`.

## One Class

This extension is also an example for [Highlevel](https://github.com/mabolek/highlevel). It shows when a PHP class is a better choice than YAML: the rules need a loop and some logic. Everything is in [Classes/ConvertToTitleCase.php](Classes/ConvertToTitleCase.php).

The class is also a value, so other extensions can use it in their own `Configuration/Highlevel.yaml`:

```yaml
integrations:
  tidyUpHeading: !FieldButton
    field: tt_content.header
    label: 'Tidy Up Heading'
    value: !Steps
      - !StripHtml
      - !Trim
      - !TitleCase { lowercase: [a, an, and, of, the, with] }
```

## Run the Tests

```bash
ddev composer install
ddev composer ci:static
ddev composer ci:tests
```

## License

GPL-2.0-or-later, see [LICENSE](LICENSE).
