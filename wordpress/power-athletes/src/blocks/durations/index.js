import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import metadata from './block.json';

const ALLOWED = [ 'power-athletes/duration' ];
const TEMPLATE = Array.from( { length: 3 }, () => [ 'power-athletes/duration' ] );

function Edit() {
	const innerBlocksProps = useInnerBlocksProps( useBlockProps( { className: 'durations' } ), {
		allowedBlocks: ALLOWED,
		template: TEMPLATE,
		orientation: 'horizontal',
		renderAppender: InnerBlocks.ButtonBlockAppender,
	} );
	return <ul { ...innerBlocksProps } />;
}

registerBlockType( metadata.name, { edit: Edit, save: () => <InnerBlocks.Content /> } );
