# Hooks registered by the theme

`functions.php` is the source of truth. Feature classes register more filters internally.

## Adding a hook
1. Add a static method to `src/ThemeName/<Block,Customize,Feature,Helper,Plugin,Security>/<class-name>.php`.
2. Register the hook in the matching section of `functions.php`.
