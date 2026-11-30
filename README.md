# SmokyTheme

A fast, lightweight WordPress theme by SmokySystems.

- Classic theme + `theme.json`, block editor friendly
- Theme CSS printed inline (about 9 KB), no stylesheet request
- No jQuery; mobile menu under 1 KB of inline JavaScript

## Development

```
npm install
npm run build      # minifies assets/css/src into assets/css/dist (commit the result)
composer install   # PHPCS + WordPress Coding Standards
composer lint
```

Licensed under GPL-2.0-or-later.
