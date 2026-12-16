<?php
/**
 * Class Test_Header
 *
 * @package ystandard
 */

/**
 * Class Test_Header
 */
class HeaderTest extends WP_UnitTestCase {

	/**
	 * ブログ概要テスト
	 */
	function test_get_blog_description() {
		update_option( 'blogdescription', 'Blog Description!!!' );
		$post_id = $this->factory->post->create();
		$this->go_to( home_url( '/' ) );
		ob_start();
		ys_the_blog_description();
		$description = ob_get_clean();
		$this->assertSame(
			'<p class="site-description">Blog Description!!!</p>',
			$description
		);
	}

	/**
	 * ブログ概要 空
	 */
	function test_get_blog_description_none() {
		update_option( 'blogdescription', '' );
		$post_id = $this->factory->post->create();
		$this->go_to( home_url( '/' ) );
		ob_start();
		ys_the_blog_description();
		$description = ob_get_clean();
		$this->assertEmpty( $description );
	}

	/**
	 * ブログ概要 隠す
	 */
	function test_get_blog_description_hide() {
		update_option( 'blogdescription', 'Blog Description!!!' );
		update_option( 'ys_wp_hidden_blogdescription', true );
		$post_id = $this->factory->post->create();
		$this->go_to( home_url( '/' ) );
		ob_start();
		ys_the_blog_description();
		$description = ob_get_clean();
		$this->assertEmpty( $description );
	}

	function test_header_height_css_all() {
		update_option( 'ys_header_fixed_height_pc', 10 );
		update_option( 'ys_header_fixed_height_tablet', 20 );
		update_option( 'ys_header_fixed_height_mobile', 30 );
		$expected = <<<EOD
.site-header {
	height:var(--ys-site-header-height,auto);
}
@media (max-width: 599px) {
	:root {
		--ys-site-header-height:30px;
	}
}
@media (min-width: 600px) {
	:root {
		--ys-site-header-height:20px;
	}
}
@media (min-width: 769px) {
	:root {
		--ys-site-header-height:10px;
	}
}
EOD;
		$actual   = \ystandard\Header::get_header_height_css();
		$this->assertSame(
			\ystandard\Utils\Text::remove_nl_tab_space( $expected ),
			\ystandard\Utils\Text::remove_nl_tab_space( $actual )
		);
	}

	function test_header_height_css_empty() {
		update_option( 'ys_header_fixed_height_pc', 0 );
		update_option( 'ys_header_fixed_height_tablet', 0 );
		update_option( 'ys_header_fixed_height_mobile', 0 );
		$expected = '';
		$actual   = \ystandard\Header::get_header_height_css();
		$this->assertSame(
			\ystandard\Utils\Text::remove_nl_tab_space( $expected ),
			\ystandard\Utils\Text::remove_nl_tab_space( $actual )
		);
	}
	function test_header_height_css_pc() {
		update_option( 'ys_header_fixed_height_pc', 10 );
		update_option( 'ys_header_fixed_height_tablet', 0 );
		update_option( 'ys_header_fixed_height_mobile', 0 );
		$expected = <<<EOD
.site-header {
	height:var(--ys-site-header-height,auto);
}
@media (min-width: 769px) {
	:root {
		--ys-site-header-height:10px;
	}
}
EOD;
		$actual   = \ystandard\Header::get_header_height_css();
		$this->assertSame(
			\ystandard\Utils\Text::remove_nl_tab_space( $expected ),
			\ystandard\Utils\Text::remove_nl_tab_space( $actual )
		);
	}
	function test_header_height_css_tablet() {
		update_option( 'ys_header_fixed_height_pc', 0 );
		update_option( 'ys_header_fixed_height_tablet', 20 );
		update_option( 'ys_header_fixed_height_mobile', 0 );
		$expected = <<<EOD
.site-header {
	height:var(--ys-site-header-height,auto);
}
@media (min-width: 600px) {
	:root {
		--ys-site-header-height:20px;
	}
}
EOD;
		$actual   = \ystandard\Header::get_header_height_css();
		$this->assertSame(
			\ystandard\Utils\Text::remove_nl_tab_space( $expected ),
			\ystandard\Utils\Text::remove_nl_tab_space( $actual )
		);
	}
	function test_header_height_css_mobile() {
		update_option( 'ys_header_fixed_height_pc', 0 );
		update_option( 'ys_header_fixed_height_tablet', 0 );
		update_option( 'ys_header_fixed_height_mobile', 30 );
		$expected = <<<EOD
.site-header {
	height:var(--ys-site-header-height,auto);
}
@media (max-width: 599px) {
	:root {
		--ys-site-header-height:30px;
	}
}
EOD;
		$actual   = \ystandard\Header::get_header_height_css();
		$this->assertSame(
			\ystandard\Utils\Text::remove_nl_tab_space( $expected ),
			\ystandard\Utils\Text::remove_nl_tab_space( $actual )
		);
	}

	/**
	 * 投稿ページではロゴをh1にせず、ページ名だけをh1にすることを確認
	 */
	public function test_posts_page_has_single_h1() {
		$front_id = self::factory()->post->create( [ 'post_type' => 'page' ] );
		$posts_id = self::factory()->post->create(
			[
				'post_type'  => 'page',
				'post_title' => 'お知らせ',
			]
		);
		self::factory()->post->create();
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $front_id );
		update_option( 'page_for_posts', $posts_id );

		// 投稿ページ.
		$this->go_to( get_permalink( $posts_id ) );
		$this->assertTrue( is_home() );
		$output = $this->render_logo_and_archive_header();
		$this->assertSame( 1, substr_count( $output, '<h1' ) );
		$this->assertStringContainsString( '<div class="site-title">', $output );
		$this->assertStringContainsString( '<h1 class="archive__page-title page-title">お知らせ</h1>', $output );

		// 固定ページを指定したフロントページ.
		$this->go_to( home_url( '/' ) );
		$this->assertTrue( is_front_page() );
		$this->assertStringContainsString( '<h1 class="site-title">', $this->render_logo_and_archive_header() );
	}

	/**
	 * 最新の投稿を表示するトップページでは、ロゴだけをh1にすることを確認
	 */
	public function test_latest_posts_front_page_uses_logo_h1() {
		update_option( 'show_on_front', 'posts' );
		self::factory()->post->create();
		$this->go_to( home_url( '/' ) );

		$output = $this->render_logo_and_archive_header();
		$this->assertSame( 1, substr_count( $output, '<h1' ) );
		$this->assertStringContainsString( '<h1 class="site-title">', $output );
	}

	/**
	 * ヘッダーロゴと一覧ヘッダーを描画
	 *
	 * @return string
	 */
	private function render_logo_and_archive_header() {
		ob_start();
		get_template_part( 'template-parts/header/header-logo' );
		get_template_part( 'template-parts/archive/header' );

		return ob_get_clean();
	}
}
