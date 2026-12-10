module.exports = {
	plugins: [
		require( 'autoprefixer' ),
		// cssnano 10からは、プリセットの配列ではなくdisableとoptionsで個別に設定する
		require( 'cssnano' )( {
			disable: [ 'colormin' ],
			options: {
				minifyFontValues: { removeQuotes: false },
			},
		} ),
		require( 'css-declaration-sorter' )( { order: 'smacss' } ),
	],
};
