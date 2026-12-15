import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { RichText, useBlockProps } from '@wordpress/block-editor';
import metadata from './block.json';
import { InspectorControls, PanelBody, SelectControl } from '../../shared';

function Edit( { attributes: a, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: `section-head${ a.layout !== 'stack' ? ` section-head--${ a.layout }` : '' }`,
	} );
	const H = `h${ a.level }`;
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Diseño', 'power-athletes' ) }>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Disposición', 'power-athletes' ) }
						value={ a.layout }
						options={ [
							{ label: __( 'Apilado', 'power-athletes' ), value: 'stack' },
							{ label: __( 'Título a la izquierda, texto a la derecha', 'power-athletes' ), value: 'split' },
							{ label: __( 'Centrado', 'power-athletes' ), value: 'center' },
						] }
						onChange={ ( layout ) => setAttributes( { layout } ) }
					/>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Nivel del título (SEO)', 'power-athletes' ) }
						help={ __( 'H2 para secciones. Solo la cabecera lleva H1.', 'power-athletes' ) }
						value={ String( a.level ) }
						options={ [
							{ label: 'H2', value: '2' },
							{ label: 'H3', value: '3' },
						] }
						onChange={ ( level ) => setAttributes( { level: Number( level ) } ) }
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<div>
					<RichText tagName="p" className="eyebrow" value={ a.eyebrow } onChange={ ( eyebrow ) => setAttributes( { eyebrow } ) } placeholder={ __( 'Antetítulo (opcional)', 'power-athletes' ) } allowedFormats={ [] } />
					<RichText tagName={ H } value={ a.title } onChange={ ( title ) => setAttributes( { title } ) } placeholder={ __( 'Título de la sección', 'power-athletes' ) } allowedFormats={ [] } />
				</div>
				<RichText tagName="p" className="lead" value={ a.text } onChange={ ( text ) => setAttributes( { text } ) } placeholder={ __( 'Entradilla (opcional)', 'power-athletes' ) } allowedFormats={ [ 'core/bold', 'core/italic', 'core/link' ] } />
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
