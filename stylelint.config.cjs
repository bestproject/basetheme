/** @type {import('stylelint').Config} */
export default {
  extends: ['stylelint-config-standard-scss'],
  ignoreFiles: ['**/node_modules/**', '**/vendor/**', '**/dist/**', '**/build/**', '**/*.min.css'],
  rules: {
    // Allow BEM, kebab-case and WordPress/WooCommerce class names
    'selector-class-pattern': null,
    // WordPress and plugins use IDs like #wpadminbar, #place_order
    'selector-id-pattern': null,
    // Noisy with nested SCSS
    'no-descending-specificity': null,
    indentation: 4,
  },
};