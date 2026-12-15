import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { RichText, useBlockProps } from '@wordpress/block-editor';
import metadata from './block.json';
import { InspectorControls, PanelBody, TextControl, MediaEdit, ImagePanel, LinkField, Icon } from '../../shared';

function Edit( { attributes: a, setAttributes, context } ) {
	const row = context[ 'power-athletes/cardsLayout' ] === 'row';
	const blockProps = useBlockProps();
	const set = ( key ) => ( value ) => setAttributes( { [ key ]: value } );
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Enlace', 'power-athletes' ) }>
					<LinkField
						label={ __( 'Enlace de la tarjeta', 'power-athletes' ) }
						help={ __( 'Vacío = tarjeta informativa sin enlace.', 'power-athletes' ) }
						value={ a.url }
						onChange={ set( 'url' ) }
					/>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Texto del botón (opcional)', 'power-athletes' ) }
						help={ __( 'Si lo rellenas, la tarjeta muestra un botón azul en vez del enlace con flecha (como en Periodos transitorios).', 'power-athletes' ) }
						value={ a.buttonLabel }
						onChange={ set( 'buttonLabel' ) }
					/>
				</PanelBody>
				<PanelBody title={ __( 'Datos extra', 'power-athletes' ) } initialOpen={ false }>
					<TextControl __nextHasNoMarginBottom __next40pxDefaultSize label={ __( 'Duración / dato con calendario', 'power-athletes' ) } value={ a.meta } onChange={ set( 'meta' ) } />
					<TextControl __nextHasNoMarginBottom __next40pxDefaultSize label={ __( 'Objetivo', 'power-athletes' ) } value={ a.objective } onChange={ set( 'objective' ) } />
					<TextControl __nextHasNoMarginBottom __next40pxDefaultSize label={ __( 'Fechas', 'power-athletes' ) } value={ a.dates } onChange={ set( 'dates' ) } />
				</PanelBody>
				<ImagePanel image={ a.image } onChange={ set( 'image' ) } />
			</InspectorControls>
			<li { ...blockProps }>
				<div className={ `card${ row ? ' card--row' : '' }` }>
					<div className="card__media">
						<MediaEdit image={ a.image } onChange={ set( 'image' ) } />
					</div>
					<div className="card__body">
						<RichText tagName="h3" className="card__title" value={ a.title } onChange={ set( 'title' ) } placeholder={ __( 'Título', 'power-athletes' ) } allowedFormats={ [] } />
						<RichText tagName="p" className="card__text" value={ a.text } onChange={ set( 'text' ) } placeholder={ __( 'Texto de la tarjeta', 'power-athletes' ) } allowedFormats={ [ 'core/bold', 'core/italic' ] } />
						{ a.meta && (
							<p className="card__meta">
								<Icon name="calendar-days" />
								{ a.meta }
							</p>
						) }
						{ ( a.objective || a.dates ) && (
							<dl className="period-objective">
								{ a.objective && ( <><dt>{ __( 'Objetivo', 'power-athletes' ) }</dt><dd>{ a.objective }</dd></> ) }
								{ a.dates && ( <><dt>{ __( 'Fechas', 'power-athletes' ) }</dt><dd>{ a.dates }</dd></> ) }
							</dl>
						) }
						{ a.buttonLabel ? (
							<div className="card__footer"><span className="btn btn--primary">{ a.buttonLabel }</span></div>
						) : (
							a.url && (
								<div className="card__footer">
									<span className="card__arrow">
										<RichText tagName="span" value={ a.linkLabel } onChange={ set( 'linkLabel' ) } allowedFormats={ [] } placeholder={ __( 'Saber más', 'power-athletes' ) } />
										<Icon name="arrow-right" />
									</span>
								</div>
							)
						) }
					</div>
				</div>
			</li>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
