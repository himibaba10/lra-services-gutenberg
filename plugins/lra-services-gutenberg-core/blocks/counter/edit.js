import { InspectorControls, RichText, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

export default function Edit({ attributes, setAttributes }) {
    const { value, from, suffix, label, duration } = attributes;
    const blockProps = useBlockProps({ className: 'lra-counter' });
    const number = (name) => (next) => setAttributes({ [name]: Number(next) || 0 });

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Counter', 'lra-services-gutenberg-core')}>
                    <TextControl __nextHasNoMarginBottom __next40pxDefaultSize type="number" step="any"
                        label={__('Number', 'lra-services-gutenberg-core')} value={value} onChange={number('value')} />
                    <TextControl __nextHasNoMarginBottom __next40pxDefaultSize
                        label={__('Symbol after the number', 'lra-services-gutenberg-core')} value={suffix}
                        onChange={(next) => setAttributes({ suffix: next })} />
                    <TextControl __nextHasNoMarginBottom __next40pxDefaultSize type="number" step="any"
                        label={__('Count from', 'lra-services-gutenberg-core')} value={from} onChange={number('from')} />
                    <TextControl __nextHasNoMarginBottom __next40pxDefaultSize type="number" min="0" step="100"
                        label={__('Duration (milliseconds)', 'lra-services-gutenberg-core')} value={duration} onChange={number('duration')} />
                </PanelBody>
            </InspectorControls>

            <div {...blockProps}>
                <p className="lra-counter__number">{value.toLocaleString('en-GB', { maximumFractionDigits: 2 })}{suffix}</p>
                <RichText tagName="p" className="lra-counter__label" value={label} allowedFormats={[]}
                    placeholder={__('Label…', 'lra-services-gutenberg-core')}
                    onChange={(next) => setAttributes({ label: next })} />
            </div>
        </>
    );
}
