import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { RichText, useBlockProps } from '@wordpress/block-editor';
import metadata from './block.json';
import { InspectorControls, PanelBody, MediaEdit, ImagePanel, LinkField, Icon } from '../../shared';

function Edit( { attributes: a, setAttributes } ) {
	const set = ( key ) => ( value ) => setAttributes( { [ key ]: value } );
	const hasImage = !! a.image?.url;
	const blockProps = useBlockProps( { className: `cta-final${ hasImage ? ' cta-final--image' : '' }` } );
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Botones', 'power-athletes' ) }>
					<LinkField label={ __( 'Enlace del botón principal', 'power-athletes' ) } value={ a.primaryUrl } onChange={ set( 'primaryUrl' ) } />
					<LinkField label={ __( 'Enlace del botón secundario', 'power-athletes' ) } value={ a.secondaryUrl } onChange={ set( 'secondaryUrl' ) } help={ __( 'Deja el texto del botón vacío para ocultarlo.', 'power-athletes' ) } />
				</PanelBody>
				<ImagePanel image={ a.image } onChange={ set( 'image' ) } title={ __( 'Foto de fondo (opcional)', 'power-athletes' ) } />
			</InspectorControls>
			<section { ...blockProps }>
				<div className="cta-final__media">
					<MediaEdit image={ a.image } onChange={ set( 'image' ) } />
				</div>
				<div className="container">
					<div className="cta-final__inner">
						<RichText tagName="h2" value={ a.title } onChange={ set( 'title' ) } placeholder={ __( '¿Hablamos de tu objetivo?', 'power-athletes' ) } allowedFormats={ [] } />
						<RichText tagName="p" className="lead" value={ a.text } onChange={ set( 'text' ) } placeholder={ __( 'Texto', 'power-athletes' ) } allowedFormats={ [ 'core/bold', 'core/italic' ] } />
						<div className="btn-row">
							<span className="btn btn--primary">
								<RichText tagName="span" value={ a.primaryLabel } onChange={ set( 'primaryLabel' ) } placeholder={ __( 'Botón principal', 'power-athletes' ) } allowedFormats={ [] } />
								<Icon name="arrow-right" />
							</span>
							<RichText tagName="span" className="btn btn--secondary" value={ a.secondaryLabel } onChange={ set( 'secondaryLabel' ) } placeholder={ __( 'Botón secundario', 'power-athletes' ) } allowedFormats={ [] } />
						</div>
					</div>
				</div>
			</section>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
