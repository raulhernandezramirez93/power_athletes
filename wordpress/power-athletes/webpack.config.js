// Añade al build por defecto (un bundle por block.json) el script del panel SEO.
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );

module.exports = {
	...defaultConfig,
	entry: () => ( {
		...( typeof defaultConfig.entry === 'function' ? defaultConfig.entry() : defaultConfig.entry ),
		'editor/index': './src/editor/index.js',
	} ),
};
