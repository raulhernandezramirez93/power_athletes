import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { InnerBlocks, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import metadata from './block.json';
import { InspectorControls, PanelBody, SelectControl } from '../../shared';

const ALLOWED = [ 'power-athletes/feature' ];
const TEMPLATE = [ [ 'power-athletes/feature', { icon: 'target' } ], [ 'power-athletes/feature', { icon: 'zap' } ], [ 'power-athletes/feature', { icon: 'trending-up' } ] ];

export const featuresClass = ( layout, columns ) =>
	( {
		grid: `features features--${ columns }`,
		list: 'point-list',
		inline: 'inline-features',
		check: 'check-list',
	} )[ layout ] || `features features--${ columns }`;

function Edit( { attributes: { columns, layout }, setAttributes } ) {
	const blockProps = useBlockProps( { className: featuresClass( layout, columns ) } );
	const innerBlocksProps = useInnerBlocksProps( blockProps, {
		allowedBlocks: ALLOWED,
		template: TEMPLATE,
		orientation: layout === 'grid' || layout === 'inline' ? 'horizontal' : 'vertical',
		renderAppender: InnerBlocks.ButtonBlockAppender,
	} );
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Diseño', 'power-athletes' ) }>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Estilo', 'power-athletes' ) }
						value={ layout }
						options={ [
							{ label: __( 'Rejilla con iconos', 'power-athletes' ), value: 'grid' },
							{ label: __( 'Lista con iconos', 'power-athletes' ), value: 'list' },
							{ label: __( 'En línea (solo títulos)', 'power-athletes' ), value: 'inline' },
							{ label: __( 'Lista con checks', 'power-athletes' ), value: 'check' },
						] }
						onChange={ ( value ) => setAttributes( { layout: value } ) }
					/>
					{ layout === 'grid' && (
						<SelectControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'Columnas', 'power-athletes' ) }
							value={ String( columns ) }
							options={ [
								{ label: '3', value: '3' },
								{ label: '4', value: '4' },
								{ label: '6', value: '6' },
							] }
							onChange={ ( value ) => setAttributes( { columns: Number( value ) } ) }
						/>
					) }
				</PanelBody>
			</InspectorControls>
			<ul { ...innerBlocksProps } />
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => <InnerBlocks.Content /> } );
