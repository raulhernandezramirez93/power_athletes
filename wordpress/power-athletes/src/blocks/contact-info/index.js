import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import ServerSideRender from '@wordpress/server-side-render';
import metadata from './block.json';
import { InspectorControls, PanelBody, SelectControl, ToggleControl } from '../../shared';

function Edit( { attributes, setAttributes } ) {
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Diseño', 'power-athletes' ) }>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Estilo', 'power-athletes' ) }
						value={ attributes.layout }
						options={ [
							{ label: __( 'Lista con iconos grandes', 'power-athletes' ), value: 'points' },
							{ label: __( 'Lista compacta (pie de página)', 'power-athletes' ), value: 'footer' },
						] }
						onChange={ ( layout ) => setAttributes( { layout } ) }
					/>
					<ToggleControl __nextHasNoMarginBottom label={ __( 'Enlace al formulario de contacto', 'power-athletes' ) } checked={ attributes.showFormLink } onChange={ ( showFormLink ) => setAttributes( { showFormLink } ) } />
					<p>{ __( 'Los datos se editan en Ajustes › Power Athletes.', 'power-athletes' ) }</p>
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				<ServerSideRender block={ metadata.name } attributes={ attributes } />
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
