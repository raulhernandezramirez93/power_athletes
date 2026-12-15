import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { InnerBlocks, useBlockProps, useInnerBlocksProps, BlockControls, JustifyContentControl } from '@wordpress/block-editor';
import metadata from './block.json';

const ALLOWED = [ 'power-athletes/button' ];
const TEMPLATE = [ [ 'power-athletes/button', { arrow: true } ] ];

function Edit( { attributes: { justify }, setAttributes } ) {
	const innerBlocksProps = useInnerBlocksProps(
		useBlockProps( { className: `btn-row pa-buttons${ justify === 'center' ? ' pa-buttons--center' : '' }` } ),
		{ allowedBlocks: ALLOWED, template: TEMPLATE, orientation: 'horizontal', renderAppender: false }
	);
	return (
		<>
			<BlockControls group="block">
				<JustifyContentControl
					allowedControls={ [ 'left', 'center' ] }
					value={ justify }
					onChange={ ( value ) => setAttributes( { justify: value || 'left' } ) }
				/>
			</BlockControls>
			<div { ...innerBlocksProps } />
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => <InnerBlocks.Content /> } );
