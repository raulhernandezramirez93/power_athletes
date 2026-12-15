import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { RichText, useBlockProps } from '@wordpress/block-editor';
import metadata from './block.json';
import { InspectorControls, PanelBody, SelectControl, Icon, ICON_OPTIONS } from '../../shared';

function Edit( { attributes: a, setAttributes, context } ) {
	const layout = context[ 'power-athletes/featuresLayout' ] || 'grid';
	const set = ( key ) => ( value ) => setAttributes( { [ key ]: value } );
	const title = ( className ) => (
		<RichText tagName={ layout === 'inline' ? 'span' : 'h3' } className={ className } value={ a.title } onChange={ set( 'title' ) } placeholder={ __( 'Título', 'power-athletes' ) } allowedFormats={ [] } />
	);
	const text = ( className ) =>
		layout !== 'inline' && (
			<RichText tagName={ layout === 'check' ? 'span' : 'p' } className={ className } value={ a.text } onChange={ set( 'text' ) } placeholder={ __( 'Texto', 'power-athletes' ) } allowedFormats={ [ 'core/bold', 'core/italic', 'core/link' ] } />
		);

	const views = {
		grid: (
			<>
				<Icon name={ a.icon } className="feature__icon" />
				{ title( 'feature__title' ) }
				{ text( 'feature__text' ) }
			</>
		),
		list: (
			<>
				<span className="point__icon"><Icon name={ a.icon } /></span>
				<div>
					{ title( 'point__title' ) }
					{ text( 'point__text' ) }
				</div>
			</>
		),
		inline: (
			<>
				<Icon name={ a.icon } />
				{ title( '' ) }
			</>
		),
		check: (
			<>
				<Icon name="check" />
				<span>
					<strong>{ title( '' ) }</strong> { text( '' ) }
				</span>
			</>
		),
	};
	const className = { grid: 'feature', list: 'point' }[ layout ] || '';
	const blockProps = useBlockProps( { className } );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Icono', 'power-athletes' ) }>
					<SelectControl __nextHasNoMarginBottom __next40pxDefaultSize label={ __( 'Icono', 'power-athletes' ) } value={ a.icon } options={ ICON_OPTIONS } onChange={ set( 'icon' ) } />
					<div style={ { display: 'grid', gridTemplateColumns: 'repeat(6, 1fr)', gap: 6, marginTop: 12 } }>
						{ ICON_OPTIONS.filter( ( o ) => o.value ).map( ( o ) => (
							<button
								key={ o.value }
								type="button"
								title={ o.label }
								onClick={ () => setAttributes( { icon: o.value } ) }
								style={ {
									padding: 6,
									border: `1px solid ${ a.icon === o.value ? '#005cb9' : '#ddd' }`,
									background: a.icon === o.value ? '#e6f0fa' : '#fff',
									borderRadius: 4,
									cursor: 'pointer',
								} }
							>
								<Icon name={ o.value } />
							</button>
						) ) }
					</div>
				</PanelBody>
			</InspectorControls>
			<li { ...blockProps }>{ views[ layout ] || views.grid }</li>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
