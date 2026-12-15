import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { InnerBlocks, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import { RangeControl } from '@wordpress/components';
import metadata from './block.json';
import { InspectorControls, PanelBody, SelectControl } from '../../shared';

const ALLOWED = [ 'power-athletes/card' ];
const TEMPLATE = [ [ 'power-athletes/card' ], [ 'power-athletes/card' ], [ 'power-athletes/card' ] ];

function Edit( { attributes: { columns, layout }, setAttributes } ) {
	const blockProps = useBlockProps( { className: `grid grid--${ columns }`} );
	const innerBlocksProps = useInnerBlocksProps( blockProps, {
		allowedBlocks: ALLOWED,
		template: TEMPLATE,
		orientation: 'horizontal',
		renderAppender: InnerBlocks.ButtonBlockAppender,
	} );
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Diseño', 'power-athletes' ) }>
					<RangeControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Columnas', 'power-athletes' ) }
						min={ 2 }
						max={ 4 }
						value={ columns }
						onChange={ ( value ) => setAttributes( { columns: value } ) }
					/>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Estilo de tarjeta', 'power-athletes' ) }
						value={ layout }
						options={ [
							{ label: __( 'Foto arriba', 'power-athletes' ), value: 'default' },
							{ label: __( 'Foto a la izquierda', 'power-athletes' ), value: 'row' },
						] }
						onChange={ ( value ) => setAttributes( { layout: value } ) }
					/>
				</PanelBody>
			</InspectorControls>
			<ul { ...innerBlocksProps } />
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => <InnerBlocks.Content /> } );
