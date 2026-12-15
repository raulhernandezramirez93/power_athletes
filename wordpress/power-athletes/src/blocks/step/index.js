import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { RichText, useBlockProps } from '@wordpress/block-editor';
import metadata from './block.json';

function Edit( { attributes: a, setAttributes } ) {
	return (
		<li { ...useBlockProps( { className: 'step' } ) }>
			<span className="step__num" aria-hidden="true" />
			<RichText tagName="h3" className="step__title" value={ a.title } onChange={ ( title ) => setAttributes( { title } ) } placeholder={ __( 'Título del paso', 'power-athletes' ) } allowedFormats={ [] } />
			<RichText tagName="p" className="step__text" value={ a.text } onChange={ ( text ) => setAttributes( { text } ) } placeholder={ __( 'Descripción', 'power-athletes' ) } allowedFormats={ [ 'core/bold', 'core/italic' ] } />
		</li>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
