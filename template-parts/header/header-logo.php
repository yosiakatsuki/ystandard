<?php
/**
 * ヘッダーロゴ
 *
 * @package ystandard
 * @author  yosiakatsuki
 * @license GPL-2.0+
 */

defined( 'ABSPATH' ) || die();
?>
<div class="site-branding">
	<?php
	do_action( 'ys_site_branding_prepend' );
	/**
	 * ヘッダーロゴ
	 */
	$logo = ys_get_header_logo();
	// 投稿ページは一覧ヘッダーがページ名をh1で出力するため、ロゴをh1にする対象に含めない.
	if ( is_front_page() || is_404() ) {
		printf( '<h1 class="site-title">%s</h1>', $logo );
	} else {
		// 本文側にh1があるページでは、見出しの重複を避ける.
		printf( '<div class="site-title">%s</div>', $logo );
	}
	/**
	 * 概要
	 */
	ys_the_blog_description();
	do_action( 'ys_site_branding_append' );
	?>
</div>
