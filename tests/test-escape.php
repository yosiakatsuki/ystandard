<?php
/**
 * Class EscapeTest
 *
 * @package ystandard
 */

/**
 * ショートコードの属性やURLなど、外部から指定できる値の出力エスケープのテスト
 */
class EscapeTest extends WP_UnitTestCase {

	/**
	 * 属性値を抜け出してイベントハンドラーを追加する文字列
	 */
	const ATTR_PAYLOAD = 'x" onmouseover="alert(1)';

	/**
	 * タグとして解釈させる文字列
	 */
	const TAG_PAYLOAD = '<img src=x onerror=alert(1)>';

	/**
	 * Test: 記事一覧ショートコードの表示タイプ・画像比率がエスケープされる
	 */
	function test_recent_posts_escape_attributes() {
		self::factory()->post->create();

		$html = do_shortcode(
			"[ys_recent_posts list_type='" . self::ATTR_PAYLOAD . "' thumbnail_ratio='" . self::ATTR_PAYLOAD . "']"
		);

		$this->assertNotEmpty( $html );
		$this->assertStringNotContainsString( self::ATTR_PAYLOAD, $html );
		$this->assertStringContainsString( esc_attr( self::ATTR_PAYLOAD ), $html );
	}

	/**
	 * Test: ブログカードのタイトル・リンクの開き方がエスケープされる
	 */
	function test_blog_card_escape_attributes() {
		$post_id = self::factory()->post->create();
		$url     = get_permalink( $post_id );

		$html = do_shortcode(
			"[ys_blog_card url='{$url}' title='" . self::TAG_PAYLOAD . "' target='" . self::ATTR_PAYLOAD . "']"
		);

		$this->assertStringContainsString( 'ys-blog-card', $html );
		$this->assertStringNotContainsString( self::TAG_PAYLOAD, $html );
		$this->assertStringNotContainsString( self::ATTR_PAYLOAD, $html );
	}

	/**
	 * Test: URLとして正しくない値のテキストリンクがエスケープされる
	 */
	function test_blog_card_text_link_escape_url() {
		$html = do_shortcode( "[ys_blog_card url='" . self::ATTR_PAYLOAD . "']" );

		$this->assertStringContainsString( 'ys-blog-card__text-link', $html );
		$this->assertStringNotContainsString( self::ATTR_PAYLOAD, $html );
	}

	/**
	 * Test: SNSアイコンのタイトルがエスケープされる
	 */
	function test_sns_icon_escape_title() {
		$html = do_shortcode( "[ys_sns_icon name='facebook' title='" . self::TAG_PAYLOAD . "']" );

		$this->assertStringContainsString( '<svg', $html );
		$this->assertStringNotContainsString( self::TAG_PAYLOAD, $html );
		$this->assertStringContainsString( esc_html( self::TAG_PAYLOAD ), $html );
	}

	/**
	 * Test: アイコン名にパスの区切りなどを含む場合はアイコンを読み込まない
	 */
	function test_icon_reject_invalid_name() {
		$this->assertNotEmpty( \ystandard\Icon::get_icon( 'search' ) );
		$this->assertSame( '', \ystandard\Icon::get_icon( '../feather/search' ) );
		$this->assertSame( '', do_shortcode( "[ys_icon name='../feather/search']" ) );
	}

	/**
	 * Test: OGPの値がエスケープされる
	 */
	function test_ogp_escape_value() {
		$ogp_meta_param = function () {
			return [ 'og:url' => 'http://example.org/?s=' . self::ATTR_PAYLOAD ];
		};
		add_filter( 'ys_ogp_meta_param', $ogp_meta_param );

		$reflection = new ReflectionClass( \ystandard\OGP::class );
		$ogp        = $reflection->newInstanceWithoutConstructor();
		ob_start();
		$ogp->ogp_meta();
		$html = ob_get_clean();

		remove_filter( 'ys_ogp_meta_param', $ogp_meta_param );

		$this->assertStringContainsString( '<meta property="og:url"', $html );
		$this->assertStringNotContainsString( self::ATTR_PAYLOAD, $html );
	}

	/**
	 * Test: Googleアナリティクスの測定IDがJavaScriptの文字列として出力される
	 */
	function test_google_analytics_escape_tracking_id() {
		$tracking_id = "G-TEST');alert(1);//";
		update_option( 'ys_ga_tracking_id', $tracking_id );

		$reflection = new ReflectionClass( \ystandard\Google_Analytics::class );
		$analytics  = $reflection->newInstanceWithoutConstructor();
		ob_start();
		$analytics->google_analytics();
		$html = ob_get_clean();

		delete_option( 'ys_ga_tracking_id' );

		$this->assertStringContainsString( 'gtag(', $html );
		$this->assertStringNotContainsString( $tracking_id, $html );
	}
}
