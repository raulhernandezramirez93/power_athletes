/**
 * Panel "SEO" en la barra lateral del documento (páginas y entradas).
 */
import { registerPlugin } from '@wordpress/plugins';
import { PluginDocumentSettingPanel } from '@wordpress/editor';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { TextControl, TextareaControl, ToggleControl } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';

function SeoPanel() {
	const postType = useSelect( ( select ) => select( 'core/editor' ).getCurrentPostType(), [] );
	const [ meta, setMeta ] = useEntityProp( 'postType', postType, 'meta' );

	if ( ! [ 'page', 'post' ].includes( postType ) || ! meta ) {
		return null;
	}

	const title = meta.pa_seo_title || '';
	const description = meta.pa_seo_description || '';
	const counter = ( value, ideal ) =>
		sprintf(
			/* translators: 1: caracteres usados, 2: máximo recomendado */
			__( '%1$d / %2$d caracteres recomendados', 'power-athletes' ),
			value.length,
			ideal
		);

	return (
		<PluginDocumentSettingPanel name="power-athletes-seo" title={ __( 'SEO', 'power-athletes' ) }>
			<TextControl
				__nextHasNoMarginBottom
				__next40pxDefaultSize
				label={ __( 'Título para Google', 'power-athletes' ) }
				help={ `${ counter( title, 60 ) }. ${ __( 'Vacío = título de la página. Se añade " | Power Athletes" salvo en la portada.', 'power-athletes' ) }` }
				value={ title }
				onChange={ ( value ) => setMeta( { ...meta, pa_seo_title: value } ) }
			/>
			<TextareaControl
				__nextHasNoMarginBottom
				label={ __( 'Descripción para Google', 'power-athletes' ) }
				help={ counter( description, 155 ) }
				value={ description }
				onChange={ ( value ) => setMeta( { ...meta, pa_seo_description: value } ) }
			/>
			<ToggleControl
				__nextHasNoMarginBottom
				label={ __( 'Ocultar en Google (noindex)', 'power-athletes' ) }
				help={ __( 'Para páginas legales o de agradecimiento.', 'power-athletes' ) }
				checked={ !! meta.pa_noindex }
				onChange={ ( value ) => setMeta( { ...meta, pa_noindex: value } ) }
			/>
		</PluginDocumentSettingPanel>
	);
}

registerPlugin( 'power-athletes-seo', { render: SeoPanel } );
