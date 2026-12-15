import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import metadata from './block.json';
import { InspectorControls, PanelBody, TextareaControl, TextControl, Icon } from '../../shared';

const parse = ( options ) =>
	options
		.split( '\n' )
		.map( ( line ) => line.split( '|' ).map( ( s ) => s.trim() ) )
		.filter( ( [ v ] ) => v )
		.map( ( [ value, label ] ) => ( { value, label: label || value } ) );

function Edit( { attributes: a, setAttributes } ) {
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Formulario', 'power-athletes' ) }>
					<TextareaControl
						__nextHasNoMarginBottom
						rows={ 12 }
						label={ __( 'Opciones de "Servicio de interés"', 'power-athletes' ) }
						help={ __( 'Una por línea: valor | Texto visible. El valor es el que usan los enlaces ?servicio=valor para dejarla preseleccionada.', 'power-athletes' ) }
						value={ a.options }
						onChange={ ( options ) => setAttributes( { options } ) }
					/>
					<TextControl __nextHasNoMarginBottom __next40pxDefaultSize label={ __( 'Texto del botón', 'power-athletes' ) } value={ a.submitLabel } onChange={ ( submitLabel ) => setAttributes( { submitLabel } ) } />
					<TextControl __nextHasNoMarginBottom __next40pxDefaultSize label={ __( 'Ayuda del campo Mensaje', 'power-athletes' ) } value={ a.messagePlaceholder } onChange={ ( messagePlaceholder ) => setAttributes( { messagePlaceholder } ) } />
					<p>{ __( 'El email de destino se configura en Ajustes › Power Athletes.', 'power-athletes' ) }</p>
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				<div className="form" inert="">
					<div className="field"><label>{ __( 'Nombre y apellidos *', 'power-athletes' ) }</label><input type="text" /></div>
					<div className="field"><label>{ __( 'Email *', 'power-athletes' ) }</label><input type="email" /></div>
					<div className="field"><label>{ __( 'Teléfono *', 'power-athletes' ) }</label><input type="tel" /></div>
					<div className="field">
						<label>{ __( 'Servicio de interés *', 'power-athletes' ) }</label>
						<select>
							<option>{ __( 'Selecciona una opción', 'power-athletes' ) }</option>
							{ parse( a.options ).map( ( o ) => <option key={ o.value }>{ o.label }</option> ) }
						</select>
					</div>
					<div className="field form__full"><label>{ __( 'Mensaje *', 'power-athletes' ) }</label><textarea placeholder={ a.messagePlaceholder } /></div>
					<label className="checkbox form__full"><input type="checkbox" /><span>{ __( 'He leído y acepto la política de privacidad. *', 'power-athletes' ) }</span></label>
					<div className="form__full"><span className="btn btn--primary">{ a.submitLabel }<Icon name="arrow-right" /></span></div>
				</div>
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
