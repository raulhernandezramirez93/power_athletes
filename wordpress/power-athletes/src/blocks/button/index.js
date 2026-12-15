import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { RichText, useBlockProps } from '@wordpress/block-editor';
import metadata from './block.json';
import { InspectorControls, PanelBody, SelectControl, ToggleControl, LinkField, Icon } from '../../shared';

function Edit( { attributes: a, setAttributes } ) {
	const set = ( key ) => ( value ) => setAttributes( { [ key ]: value } );
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Botón', 'power-athletes' ) }>
					<LinkField label={ __( 'Enlace', 'power-athletes' ) } value={ a.url } onChange={ set( 'url' ) } />
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Estilo', 'power-athletes' ) }
						value={ a.variant }
						options={ [
							{ label: __( 'Azul (principal)', 'power-athletes' ), value: 'primary' },
							{ label: __( 'Transparente (sobre fondo oscuro)', 'power-athletes' ), value: 'secondary' },
							{ label: __( 'Con borde (sobre fondo claro)', 'power-athletes' ), value: 'outline' },
						] }
						onChange={ set( 'variant' ) }
					/>
					<ToggleControl __nextHasNoMarginBottom label={ __( 'Flecha', 'power-athletes' ) } checked={ a.arrow } onChange={ set( 'arrow' ) } />
					<ToggleControl __nextHasNoMarginBottom label={ __( 'Abrir en otra pestaña', 'power-athletes' ) } checked={ a.newTab } onChange={ set( 'newTab' ) } />
				</PanelBody>
			</InspectorControls>
			<span { ...useBlockProps( { className: `btn btn--${ a.variant }` } ) }>
				<RichText tagName="span" value={ a.label } onChange={ set( 'label' ) } placeholder={ __( 'Texto del botón', 'power-athletes' ) } allowedFormats={ [] } />
				{ a.arrow && <Icon name="arrow-right" /> }
			</span>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
