import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import metadata from './block.json';

const ALLOWED = [ 'power-athletes/step' ];
const TEMPLATE = Array.from( { length: 4 }, () => [ 'power-athletes/step' ] );

function Edit() {
	const innerBlocksProps = useInnerBlocksProps( useBlockProps( { className: 'steps' } ), {
		allowedBlocks: ALLOWED,
		template: TEMPLATE,
		orientation: 'horizontal',
		renderAppender: InnerBlocks.ButtonBlockAppender,
	} );
	return <ol { ...innerBlocksProps } />;
}

registerBlockType( metadata.name, { edit: Edit, save: () => <InnerBlocks.Content /> } );
