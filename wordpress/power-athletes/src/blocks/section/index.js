import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { InnerBlocks, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import metadata from './block.json';
import { InspectorControls, PanelBody, ToneControl } from '../../shared';

const TEMPLATE = [
	[ 'power-athletes/section-heading', {} ],
	[ 'power-athletes/cards', {} ],
];

function Edit( { attributes: { tone }, setAttributes } ) {
	const blockProps = useBlockProps( { className: `section section--${ tone }` } );
	const innerBlocksProps = useInnerBlocksProps( { className: 'container' }, { template: TEMPLATE } );
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Diseño', 'power-athletes' ) }>
					<ToneControl value={ tone } onChange={ ( value ) => setAttributes( { tone: value } ) } />
				</PanelBody>
			</InspectorControls>
			<section { ...blockProps }>
				<div { ...innerBlocksProps } />
			</section>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => <InnerBlocks.Content /> } );
