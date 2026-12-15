import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { InnerBlocks, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import metadata from './block.json';
import { InspectorControls, PanelBody, SelectControl, ToggleControl, ToneControl, MediaEdit, ImagePanel } from '../../shared';

const TEMPLATE = [
	[ 'power-athletes/section-heading', { eyebrow: '', title: '' } ],
	[ 'power-athletes/buttons', {}, [ [ 'power-athletes/button', { arrow: true } ] ] ],
];

function Edit( { attributes: a, setAttributes } ) {
	const contained = a.layout === 'contained';
	const blockProps = useBlockProps( { className: contained ? `section section--${ a.tone }` : `section--${ a.tone }` } );
	const innerBlocksProps = useInnerBlocksProps( { className: contained ? 'split-contained__content' : 'split__content' }, { template: TEMPLATE } );
	const media = <MediaEdit image={ a.image } onChange={ ( image ) => setAttributes( { image } ) } />;
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Diseño', 'power-athletes' ) }>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Formato', 'power-athletes' ) }
						value={ a.layout }
						options={ [
							{ label: __( 'Foto a sangre (mitad de pantalla)', 'power-athletes' ), value: 'bleed' },
							{ label: __( 'Foto dentro del contenedor', 'power-athletes' ), value: 'contained' },
						] }
						onChange={ ( layout ) => setAttributes( { layout } ) }
					/>
					<ToggleControl __nextHasNoMarginBottom label={ __( 'Foto a la derecha', 'power-athletes' ) } checked={ a.reverse } onChange={ ( reverse ) => setAttributes( { reverse } ) } />
					<ToneControl value={ a.tone } onChange={ ( tone ) => setAttributes( { tone } ) } />
				</PanelBody>
				<ImagePanel image={ a.image } onChange={ ( image ) => setAttributes( { image } ) } />
			</InspectorControls>
			<section { ...blockProps }>
				{ contained ? (
					<div className="container">
						<div className={ `split-contained${ a.reverse ? ' split-contained--reverse' : '' }` }>
							<div className="split-contained__media">{ media }</div>
							<div { ...innerBlocksProps } />
						</div>
					</div>
				) : (
					<div className={ `split${ a.reverse ? ' split--reverse' : '' }` }>
						<div className="split__media">{ media }</div>
						<div { ...innerBlocksProps } />
					</div>
				) }
			</section>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => <InnerBlocks.Content /> } );
