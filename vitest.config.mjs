import { transformWithOxc } from 'vite';
import { defineConfig } from 'vitest/config';

/**
 * src/js配下の.jsをJSXとして変換するプラグイン
 *
 * ソースとテストは拡張子.jsのままJSXを書いている。
 * Viteは.jsをJSXとして扱わないため、テスト時だけ先に変換する。
 */
const jsxInJs = {
	name: 'ystandard:jsx-in-js',
	enforce: 'pre',
	async transform( code, id ) {
		// テーマのJSソース以外（依存パッケージなど）は変換しない
		if ( ! /\/src\/js\/.*\.js$/.test( id ) ) {
			return null;
		}
		const result = await transformWithOxc( code, id, { lang: 'jsx' } );
		return { code: result.code, map: result.map };
	},
};

export default defineConfig( {
	plugins: [ jsxInJs ],
	test: {
		// エディター用コンポーネントをDOMへ描画して確かめるため、jsdomで実行する
		environment: 'jsdom',
		globals: false,
		include: [ 'src/js/**/test/**/*.test.js' ],
	},
} );
