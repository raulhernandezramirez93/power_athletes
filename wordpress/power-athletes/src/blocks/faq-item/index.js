import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { RichText, useBlockProps } from '@wordpress/block-editor';
import metadata from './block.json';
import { InspectorControls, PanelBody, ToggleControl, Icon } from '../../shared';

function Edit( { attributes: a, setAttributes } ) {
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Opciones', 'power-athletes' ) }>
					<ToggleControl __nextHasNoMarginBottom label={ __( 'Abierta al cargar la página', 'power-athletes' ) } checked={ a.open } onChange={ ( open ) => setAttributes( { open } ) } />
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps( { className: 'faq__item' } ) }>
				<div className="faq__button">
					<RichText tagName="span" className="faq__question" value={ a.question } onChange={ ( question ) => setAttributes( { question } ) } placeholder={ __( 'Escribe la pregunta', 'power-athletes' ) } allowedFormats={ [] } />
					<Icon name="plus" className="faq__icon" />
				</div>
				<div className="faq__answer">
					<RichText tagName="p" value={ a.answer } onChange={ ( answer ) => setAttributes( { answer } ) } placeholder={ __( 'Escribe la respuesta', 'power-athletes' ) } allowedFormats={ [ 'core/bold', 'core/italic', 'core/link' ] } />
				</div>
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
