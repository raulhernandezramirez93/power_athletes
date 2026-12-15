import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { InnerBlocks, RichText, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import metadata from './block.json';
import { InspectorControls, PanelBody, ToneControl } from '../../shared';

const ALLOWED = [ 'power-athletes/faq-item' ];
const TEMPLATE = [ [ 'power-athletes/faq-item', { open: true } ], [ 'power-athletes/faq-item' ], [ 'power-athletes/faq-item' ] ];

function Edit( { attributes: a, setAttributes } ) {
	const set = ( key ) => ( value ) => setAttributes( { [ key ]: value } );
	const blockProps = useBlockProps( { className: `section section--${ a.tone }` } );
	const innerBlocksProps = useInnerBlocksProps( { className: 'faq' }, { allowedBlocks: ALLOWED, template: TEMPLATE, renderAppender: InnerBlocks.ButtonBlockAppender } );
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Diseño', 'power-athletes' ) }>
					<ToneControl value={ a.tone } onChange={ set( 'tone' ) } />
				</PanelBody>
			</InspectorControls>
			<section { ...blockProps }>
				<div className="container faq-layout">
					<div className="section-head">
						<RichText tagName="p" className="eyebrow" value={ a.eyebrow } onChange={ set( 'eyebrow' ) } placeholder={ __( 'Antetítulo', 'power-athletes' ) } allowedFormats={ [] } />
						<RichText tagName="h2" value={ a.title } onChange={ set( 'title' ) } placeholder={ __( 'Preguntas frecuentes', 'power-athletes' ) } allowedFormats={ [] } />
						<RichText tagName="p" className="lead" value={ a.text } onChange={ set( 'text' ) } placeholder={ __( 'Texto (opcional)', 'power-athletes' ) } allowedFormats={ [ 'core/bold', 'core/italic', 'core/link' ] } />
					</div>
					<div { ...innerBlocksProps } />
				</div>
			</section>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => <InnerBlocks.Content /> } );
