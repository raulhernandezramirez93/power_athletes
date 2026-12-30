/**
 * Componentes compartidos del editor.
 * Pintan el mismo HTML que los render.php para que el editor sea fiel a la web.
 */
import { __ } from '@wordpress/i18n';
import {
	RichText,
	MediaUpload,
	MediaUploadCheck,
	URLInput,
	InspectorControls,
} from '@wordpress/block-editor';
import {
	Button,
	PanelBody,
	SelectControl,
	TextareaControl,
	TextControl,
	ToggleControl,
	FocalPointPicker,
	BaseControl,
} from '@wordpress/components';
import icons from '../../assets/icons.json';

export const TONES = [
	{ label: __( 'Oscuro', 'power-athletes' ), value: 'dark' },
	{ label: __( 'Grafito', 'power-athletes' ), value: 'graphite' },
	{ label: __( 'Claro', 'power-athletes' ), value: 'light' },
	{ label: __( 'Blanco', 'power-athletes' ), value: 'white' },
];

export const ICON_OPTIONS = [
	{ label: __( '— Sin icono —', 'power-athletes' ), value: '' },
	...Object.entries( icons )
		.filter( ( [ , icon ] ) => icon.label )
		.map( ( [ value, icon ] ) => ( { label: icon.label, value } ) ),
];

export function Icon( { name, className = '' } ) {
	if ( ! name || ! icons[ name ] ) {
		return null;
	}
	return (
		<svg
			className={ `pa-icon ${ className }`.trim() }
			xmlns="http://www.w3.org/2000/svg"
			viewBox="0 0 24 24"
			fill="none"
			stroke="currentColor"
			strokeWidth="2"
			strokeLinecap="round"
			strokeLinejoin="round"
			aria-hidden="true"
			focusable="false"
			dangerouslySetInnerHTML={ { __html: icons[ name ].svg } }
		/>
	);
}

const focalStyle = ( image ) =>
	image?.focalPoint
		? {
				objectPosition: `${ image.focalPoint.x * 100 }% ${
					image.focalPoint.y * 100
				}%`,
		  }
		: undefined;

/**
 * Imagen editable en el lienzo: clic para elegir o cambiar.
 */
export function MediaEdit( { image, onChange } ) {
	const pick = ( media ) =>
		onChange( {
			id: media.id,
			url: media.sizes?.large?.url || media.url,
			alt: media.alt || '',
			focalPoint: image?.focalPoint,
		} );

	return (
		<MediaUploadCheck
			fallback={
				<div className="media media--placeholder" />
			}
		>
			<MediaUpload
				onSelect={ pick }
				allowedTypes={ [ 'image' ] }
				value={ image?.id }
				render={ ( { open } ) =>
					image?.url ? (
						<div className="media pa-media-edit">
							<img src={ image.url } alt={ image.alt || '' } style={ focalStyle( image ) } />
							<Button
								className="pa-media-edit__button"
								variant="secondary"
								onClick={ open }
							>
								{ __( 'Cambiar imagen', 'power-athletes' ) }
							</Button>
						</div>
					) : (
						<div className="media media--placeholder pa-media-edit">
							<Button
								className="pa-media-edit__button is-empty"
								variant="primary"
								onClick={ open }
							>
								{ __( 'Elegir imagen', 'power-athletes' ) }
							</Button>
						</div>
					)
				}
			/>
		</MediaUploadCheck>
	);
}

/**
 * Panel lateral de imagen: punto focal, texto alternativo y quitar.
 */
export function ImagePanel( { image, onChange, title } ) {
	return (
		<PanelBody title={ title || __( 'Imagen', 'power-athletes' ) } initialOpen>
			{ image?.url ? (
				<>
					<FocalPointPicker
						__nextHasNoMarginBottom
						label={ __( 'Punto de enfoque al recortar', 'power-athletes' ) }
						url={ image.url }
						value={ image.focalPoint || { x: 0.5, y: 0.5 } }
						onChange={ ( focalPoint ) => onChange( { ...image, focalPoint } ) }
					/>
					<TextareaControl
						__nextHasNoMarginBottom
						label={ __( 'Texto alternativo (SEO y accesibilidad)', 'power-athletes' ) }
						help={ __( 'Describe la foto: quién aparece y qué hace.', 'power-athletes' ) }
						value={ image.alt || '' }
						onChange={ ( alt ) => onChange( { ...image, alt } ) }
					/>
					<Button variant="link" isDestructive onClick={ () => onChange( {} ) }>
						{ __( 'Quitar imagen', 'power-athletes' ) }
					</Button>
				</>
			) : (
				<p>{ __( 'Haz clic en "Elegir imagen" en el bloque.', 'power-athletes' ) }</p>
			) }
		</PanelBody>
	);
}

/**
 * Campo de enlace con buscador de páginas.
 */
export function LinkField( { label, value, onChange, help } ) {
	return (
		<BaseControl __nextHasNoMarginBottom label={ label } help={ help }>
			<URLInput
				__nextHasNoMarginBottom
				value={ value || '' }
				onChange={ ( url ) => onChange( url ) }
				placeholder={ __( 'Busca una página o pega una URL', 'power-athletes' ) }
			/>
		</BaseControl>
	);
}

export function ToneControl( { value, onChange } ) {
	return (
		<SelectControl
			__nextHasNoMarginBottom
			__next40pxDefaultSize
			label={ __( 'Fondo de la sección', 'power-athletes' ) }
			value={ value }
			options={ TONES }
			onChange={ onChange }
		/>
	);
}

/**
 * Encabezado editable de Deportistas, Reseñas e Instagram (igual que pa_feed_head()).
 */
export function FeedHead( { attributes: a, setAttributes, level = 'h2', center = false } ) {
	return (
		<div className={ `section-head feed-head${ center ? ' section-head--center' : '' }` }>
			{ ! a.eyebrow && <span className="accent-bar" aria-hidden="true" /> }
			<RichText tagName="p" className="eyebrow" value={ a.eyebrow } onChange={ ( eyebrow ) => setAttributes( { eyebrow } ) } placeholder={ __( 'Antetítulo (opcional)', 'power-athletes' ) } allowedFormats={ [] } />
			<RichText tagName={ level } value={ a.title } onChange={ ( title ) => setAttributes( { title } ) } placeholder={ __( 'Título', 'power-athletes' ) } allowedFormats={ [] } />
			<RichText tagName="p" className="lead" value={ a.text } onChange={ ( text ) => setAttributes( { text } ) } placeholder={ __( 'Subtítulo (opcional)', 'power-athletes' ) } allowedFormats={ [ 'core/bold', 'core/link' ] } />
		</div>
	);
}

export { InspectorControls, PanelBody, SelectControl, TextControl, ToggleControl, TextareaControl };
