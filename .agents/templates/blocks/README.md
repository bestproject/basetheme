# Template: custom block

Create the block in `.dev/blocks/<block-name>/`, then build it with `npm run wp:build`. The output goes to
`blocks/wp/<block-name>/`, and the block is registered automatically through `blocks/wp/blocks-manifest.php`.

Use the existing blocks (`.dev/blocks/row`, `column`, `container`) as the reference implementation.

```
.dev/blocks/<block-name>/
├── block.json
├── index.js
├── edit.js
├── save.js
├── style.scss     # front end + editor
└── editor.scss    # editor only
```

## block.json
```json
{
    "$schema": "https://schemas.wp.org/trunk/block.json",
    "apiVersion": 3,
    "name": "basetheme/block-name",
    "version": "0.1.0",
    "title": "Block Name",
    "category": "theme",
    "icon": "block-default",
    "description": "Short English description.",
    "example": {},
    "attributes": {
        "variant": {
            "type": "string",
            "default": ""
        }
    },
    "supports": {
        "html": false,
        "anchor": true
    },
    "textdomain": "bestproject",
    "editorScript": "file:./index.js",
    "editorStyle": "file:./index.css",
    "style": "file:./style-index.css"
}
```

## index.js
```js
import { registerBlockType } from '@wordpress/blocks';
import './style.scss';
import './editor.scss';
import Edit from './edit';
import Save from './save';
import metadata from './block.json';

registerBlockType(metadata.name, {
    edit: Edit,
    save: Save,
});
```

## edit.js
```js
import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import { PanelBody, SelectControl } from '@wordpress/components';
import clsx from 'clsx';

export default function Edit({ attributes, setAttributes }) {
    const { variant } = attributes;

    const blockProps = useBlockProps({
        className: clsx({ [`is-variant-${variant}`]: variant }),
    });
    const innerBlocksProps = useInnerBlocksProps(blockProps);

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Settings', 'bestproject')}>
                    <SelectControl
                        label={__('Variant', 'bestproject')}
                        value={variant}
                        options={[
                            { label: __('Default', 'bestproject'), value: '' },
                            { label: __('Highlighted', 'bestproject'), value: 'highlighted' },
                        ]}
                        onChange={(value) => setAttributes({ variant: value })}
                    />
                </PanelBody>
            </InspectorControls>
            <div {...innerBlocksProps} />
        </>
    );
}
```

## save.js
```js
import { useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import clsx from 'clsx';

export default function Save({ attributes }) {
    const { variant } = attributes;

    const blockProps = useBlockProps.save({
        className: clsx({ [`is-variant-${variant}`]: variant }),
    });

    return <div {...useInnerBlocksProps.save(blockProps)} />;
}
```

## After you create it
1. Run `npm run wp:build`.
2. Register JS translations for the `basetheme-block-name-editor-script` handle with `wp_set_script_translations()`, from a
   `src/BaseTheme` class hooked on `init`. Do not edit `src/BestProject`.
3. Run `npm run wp:translate` and `npm run wp:translate:json`.
4. Test in the editor: insert, save, reload with no validation error. Then check the front end.

> Changing `save.js` output invalidates content that was already saved. Add a `deprecated` entry when you change the
> markup of a block that is already in use.
