import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { RichText, useBlockProps } from '@wordpress/block-editor';
import ServerSideRender from '@wordpress/server-side-render';
import metadata from './block.json';
import { FeedHead, InspectorControls, LinkField, PanelBody, SelectControl } from '../../shared';

function Edit( { attributes: a, setAttributes } ) {
	const all = a.mode === 'all';
	const blockProps = useBlockProps( { className: 'section section--dark athletes' } );
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Deportistas', 'power-athletes' ) }>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Mostrar', 'power-athletes' ) }
						value={ a.mode }
						options={ [
							{ label: __( 'Destacados (portada)', 'power-athletes' ), value: 'featured' },
							{ label: __( 'Todos, con buscador y filtros', 'power-athletes' ), value: 'all' },
						] }
						onChange={ ( mode ) => setAttributes( { mode } ) }
					/>
					{ ! all && (
						<>
							<SelectControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								label={ __( 'Máximo de tarjetas', 'power-athletes' ) }
								value={ String( a.limit ) }
								options={ [ '4', '8', '12' ].map( ( value ) => ( { label: value, value } ) ) }
								onChange={ ( limit ) => setAttributes( { limit: Number( limit ) } ) }
							/>
							<LinkField label={ __( 'Enlace del botón', 'power-athletes' ) } value={ a.buttonUrl } onChange={ ( buttonUrl ) => setAttributes( { buttonUrl } ) } />
						</>
					) }
					<p>{ __( 'Los deportistas se añaden y ordenan en el menú Deportistas del panel.', 'power-athletes' ) }</p>
				</PanelBody>
			</InspectorControls>
			<section { ...blockProps }>
				<div className="container">
					<FeedHead attributes={ a } setAttributes={ setAttributes } level={ all ? 'h1' : 'h2' } />
					<ServerSideRender block={ metadata.name } attributes={ { mode: a.mode, limit: a.limit, onlyBody: true } } />
					{ ! all && (
						<div className="section-actions section-actions--center">
							<RichText tagName="span" className="btn btn--accent" value={ a.buttonLabel } onChange={ ( buttonLabel ) => setAttributes( { buttonLabel } ) } placeholder={ __( 'Texto del botón', 'power-athletes' ) } allowedFormats={ [] } />
						</div>
					) }
				</div>
			</section>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
