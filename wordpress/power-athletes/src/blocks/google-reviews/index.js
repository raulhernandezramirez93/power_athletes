import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { RichText, useBlockProps } from '@wordpress/block-editor';
import ServerSideRender from '@wordpress/server-side-render';
import metadata from './block.json';
import { FeedHead, InspectorControls, PanelBody } from '../../shared';

function Edit( { attributes: a, setAttributes } ) {
	return (
		<>
			<InspectorControls>
				<PanelBody title="Google">
					<p>{ __( 'La conexión se configura en Ajustes › Power Athletes.', 'power-athletes' ) }</p>
				</PanelBody>
			</InspectorControls>
			<section { ...useBlockProps( { className: 'section section--light reviews' } ) }>
				<div className="container">
					<FeedHead attributes={ a } setAttributes={ setAttributes } center />
					<ServerSideRender block={ metadata.name } attributes={ { onlyBody: true } } />
					<div className="section-actions section-actions--center">
						<RichText tagName="span" className="btn btn--accent" value={ a.buttonLabel } onChange={ ( buttonLabel ) => setAttributes( { buttonLabel } ) } placeholder={ __( 'Texto del botón', 'power-athletes' ) } allowedFormats={ [] } />
					</div>
				</div>
			</section>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
