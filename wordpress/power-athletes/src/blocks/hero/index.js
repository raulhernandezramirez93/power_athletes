import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { RichText, useBlockProps } from '@wordpress/block-editor';
import metadata from './block.json';
import { InspectorControls, PanelBody, SelectControl, MediaEdit, ImagePanel, LinkField } from '../../shared';

function Edit( { attributes: a, setAttributes } ) {
	const blockProps = useBlockProps( { className: `hero hero--${ a.variant }` } );
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Diseño', 'power-athletes' ) }>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Tamaño', 'power-athletes' ) }
						value={ a.variant }
						options={ [
							{ label: __( 'Portada (grande)', 'power-athletes' ), value: 'home' },
							{ label: __( 'Página interior', 'power-athletes' ), value: 'interior' },
							{ label: __( 'Compacta', 'power-athletes' ), value: 'compact' },
						] }
						onChange={ ( variant ) => setAttributes( { variant } ) }
					/>
				</PanelBody>
				<ImagePanel image={ a.image } onChange={ ( image ) => setAttributes( { image } ) } title={ __( 'Foto de fondo', 'power-athletes' ) } />
				<PanelBody title={ __( 'Botones', 'power-athletes' ) }>
					<LinkField label={ __( 'Enlace del botón principal', 'power-athletes' ) } value={ a.primaryUrl } onChange={ ( primaryUrl ) => setAttributes( { primaryUrl } ) } />
					<LinkField label={ __( 'Enlace del botón secundario', 'power-athletes' ) } value={ a.secondaryUrl } onChange={ ( secondaryUrl ) => setAttributes( { secondaryUrl } ) } help={ __( 'Deja el texto del botón vacío para ocultarlo.', 'power-athletes' ) } />
				</PanelBody>
			</InspectorControls>
			<section { ...blockProps }>
				<div className="hero__media">
					<MediaEdit image={ a.image } onChange={ ( image ) => setAttributes( { image } ) } />
				</div>
				<div className="hero__overlay" aria-hidden="true" />
				<div className="container hero__content">
					<div className="hero__text">
						<RichText tagName="p" className="eyebrow" value={ a.eyebrow } onChange={ ( eyebrow ) => setAttributes( { eyebrow } ) } placeholder={ __( 'Antetítulo (opcional)', 'power-athletes' ) } allowedFormats={ [] } />
						<RichText tagName="h1" value={ a.title } onChange={ ( title ) => setAttributes( { title } ) } placeholder={ __( 'Título principal de la página', 'power-athletes' ) } allowedFormats={ [] } />
						<RichText tagName="p" className="lead" value={ a.text } onChange={ ( text ) => setAttributes( { text } ) } placeholder={ __( 'Texto de introducción', 'power-athletes' ) } allowedFormats={ [ 'core/bold', 'core/italic' ] } />
						<div className="btn-row">
							<RichText tagName="span" className="btn btn--primary" value={ a.primaryLabel } onChange={ ( primaryLabel ) => setAttributes( { primaryLabel } ) } placeholder={ __( 'Botón principal', 'power-athletes' ) } allowedFormats={ [] } />
							<RichText tagName="span" className="btn btn--secondary" value={ a.secondaryLabel } onChange={ ( secondaryLabel ) => setAttributes( { secondaryLabel } ) } placeholder={ __( 'Botón secundario', 'power-athletes' ) } allowedFormats={ [] } />
						</div>
					</div>
				</div>
			</section>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
