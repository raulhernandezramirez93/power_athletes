import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { RichText, useBlockProps } from '@wordpress/block-editor';
import metadata from './block.json';

function Edit( { attributes: a, setAttributes } ) {
	return (
		<li { ...useBlockProps( { className: 'duration' } ) }>
			<RichText tagName="p" className="duration__label" value={ a.title } onChange={ ( title ) => setAttributes( { title } ) } placeholder={ __( '8 semanas', 'power-athletes' ) } allowedFormats={ [] } />
			<RichText tagName="p" className="duration__text" value={ a.text } onChange={ ( text ) => setAttributes( { text } ) } placeholder={ __( 'Descripción', 'power-athletes' ) } allowedFormats={ [ 'core/bold', 'core/italic' ] } />
		</li>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
