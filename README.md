# yStandard

![yStandard](./screenshot.png 'yStandard')

## カスタマイズありきの一風変わったWordPressテーマ「yStandard」

yStandardは「自分色に染めた、自分だけのサイトを作る楽しさ」を感じてもらうために作った一風変わったテーマです

詳しくは公式サイトをご覧ください

[yStandard](https://wp-ystandard.com/)

## 「yStandard」の由来

「標準」といった意味の「Standard」に作者が自作物やハンドルネームによく使う「ys」というフレーズをくっつけて、「yStandard」にしました。

先頭の「y」に意味はなく、発音する必要も無いと思っておりましたが、「yStandard」を「y」の部分まで発音すると「why
standard」に聞こえることから"一風変わった"というコンセプトを掲げています

## 必要な動作環境

- WordPress : 6.5以上
- PHP : 7.4以上

## 変更履歴

### v5.x.x

### v5.0.0 :

#### 計画中の改修案

- 設定：アーカイブ：投稿タイプ別の設定にいれる

#### マニュアルの見直し

- manual/post-layout : 廃止。manual/post_type_layoutに移行
- manual/page-layout : 廃止。manual/post_type_layoutに移行

#### 作成済みの内容

##### 全体・システム

- [変更] クラシックテーマからハイブリッドテーマへの切り替え
- [変更] 動作に必要なWordPressバージョンを6.5に引き上げ
- [変更] ファイル整理。変更内容は「v5.0.0 - ファイル移動表」を参照
- [削除] polyfill削除（`Enqueue_Polyfill`クラスの削除）
- [削除] おすすめプラグイン機能廃止
- [変更] テンプレートパーツ読み込みをWordPressコアの`get_template_part()`へ統一
- [変更] `template-parts/parts/`のテンプレートを意味別ディレクトリへ移動し、旧ディレクトリを廃止
- [削除] Universal Analytics用の`analytics.js`テンプレートを削除し、Google Analytics出力をGA4用の`gtag.js`へ一本化
- [追加] `/block-styles.json`からブロックスタイルを追加できる機能追加.
- [変更] パンくずリストを404ページで表示しないように変更

##### 設定関連

- [変更] フッターの左・中央・右ウィジェットエリアを、ブロックで編集できるフッターテンプレートパーツに置き換え
	- `block-template-parts`テーマサポートを追加し、`parts/footer.html`をフッターパーツとして登録
	- 初期内容は幅広のグループブロックとサイトロゴのみ。上下の内側余白には40pxの余白プリセットを使用
	- 既存のウィジェット内容は自動移行せず、フッターパーツで再設定が必要
	- フッターナビゲーション・コピーライトは独立したパーツとして表示
	- カスタマイザーに横並び選択の「フッターテンプレートパーツの出力」を追加し、「出力する」を初期値に設定
	- フッター本体の内容・色・余白はテンプレートパーツで設定し、従来の色・余白設定を削除
	- サブフッターの機能・設定・テンプレート・CSSを削除
	- `footer.php`は前後のフックとメイン・ナビ・コピーライトの読み込みだけを行い、出力判定は各パーツ内で実施
	- `ys_before_footer_main`フックと旧フッター全体・サブフッター用の補助関数を廃止
	- フッターウィジェット専用の余白設定・CSS・`ys_is_active_footer_widgets()`・`ys_is_active_footer_widgets`フィルターを削除
- [変更] カスタマイザーの色設定をWordPress Componentsの`ColorPalette`へ変更し、不透明度の選択に対応
	- v4から引き継いだ`WP_Customize_Color_Control`の拡張を削除
	- ブロックエディターと同じ色見本付きコントロールからカラーパレットを開くポップオーバー形式へ変更
	- パレットを「テーマ」「デフォルト」「カスタム」の色定義元ごとにグループ表示
	- WordPressのバージョンに依存せずコントロールの境界が表示されるよう調整
	- JSXのimportから生成した`.asset.php`を使用し、依存スクリプトとバージョンを自動反映
	- 保存済みの設定IDと6桁HEX値は引き継ぐ
	- 新しい設定値として4桁・8桁HEXを保存可能
- [変更] カスタマイザーのブロックエディター用カラーパレット設定をユーザー定義色のみに変更
	- テーマ標準のカラーパレットは`theme.json`で提供し、カスタマイザーでは変更不可
	- v4のユーザー定義色3件（`ys-color-palette-ys-user-1`〜`ys-color-palette-ys-user-3`）は設定値を引き継ぐ
	- ユーザー定義色を6件（`ys-color-palette-ys-user-1`〜`ys-color-palette-ys-user-6`）まで拡張
	- カスタマイザーのトップレベルに「[ys]ブロックエディター」セクションとして配置し、1クリックで設定を表示
	- セクション内に背景色付きの「色定義」見出しを表示
- [修正] カスタマイザーの追加色をテンプレートパーツ・パターン編集画面にも反映
	- 投稿・テンプレートパーツ・パターン編集の「カスタム」パレットへ表示し、テーマのプリセットと区別
	- サイトエディターが取得するGlobal Stylesのユーザー設定REST応答にも追加色を反映
	- 保存済みの設定ID・色値・`ys-user-1`〜`ys-user-6`のスラッグは維持
- [追加] カスタマイザーの「[ys]ブロックエディター」に文字サイズプリセット設定を追加
	- 固定値またはfluidを選び、ユーザー定義文字サイズを6件まで登録可能
	- 有効な設定を`ystd-font-size-preset-1`〜`ystd-font-size-preset-6`としてテーマ標準プリセットの先頭へ追加
	- 固定値は単位なしの数値、単位付きの長さ、`calc()`、`clamp()`に対応
	- fluidはremまたはpxを選択し、WordPressのGlobal StylesでCSSを生成
- [追加] カスタマイザーの「[ys]ブロックエディター」に余白プリセット設定を追加
	- ユーザー定義余白を6件まで登録可能
	- 有効な設定を`ystd-spacing-preset-1`〜`ystd-spacing-preset-6`としてテーマ標準プリセットより前へ追加
	- 単位なしの数値、単位付きの長さ、`calc()`、`clamp()`、`min()`、`max()`に対応
	- WordPressのGlobal StylesでCSSカスタムプロパティを生成し、padding、margin、block gapなどの余白設定から選択可能
- [変更] ブロックエディターの文字サイズプリセットを`theme.json`へ一本化
	- `editor-font-sizes`テーマサポートと重複するフロント・エディター用CSS生成を削除
- [変更] カスタマイザー「[ys]デザイン」内の「サイト背景」を、トップレベルの「[ys]サイト背景」へ移動
	- サイト背景色・背景画像の保存値とセクションIDは引き継ぐ
- [変更] 「モバイル表示でサイドバーを非表示にする」を投稿タイプ別設定へ移動
	- 詳細ページとアーカイブページで個別に設定可能
	- v4の`ys_hide_sidebar_mobile`は、新しい設定が保存されるまで互換値として引き継ぐ
	- 旧「モバイル表示」セクションは削除
- [変更] カスタマイザーの「目次」をトップレベルの「[ys]目次」へ移動
	- 投稿タイプ別設定に「目次を自動で作成する」を追加
	- 新設定が未保存の場合はv4の投稿タイプ別無効化設定を参照
	- `[ys_toc]`ショートコードは維持し、目次ウィジェットと旧「[ys]デザイン」パネルは削除
- [削除] カスタマイザーの「[ys]ブログカード」とテーマ独自のEmbed関連機能を削除
	- URLのみの行をブログカードへ自動変換する処理を廃止
	- `[ys_blog_card]`ショートコードとテーマ標準の表示は維持
	- yStandard Blocksの`Card_Block`への描画委譲を廃止
	- 「[ys]高速化」のoEmbed設定と最適化処理を廃止し、WordPress標準動作へ変更
- [変更] 設定初期値変更
	- 色を設定する項目の初期値を初期値なし（空白）に変更
	- デザイン -> 投稿ページ -> ページレイアウト : 1カラムをデフォルトに変更
	- デザイン -> 固定ページ -> ページレイアウト : 1カラムをデフォルトに変更
	- デザイン -> アーカイブページ -> ページレイアウト : 1カラムをデフォルトに変更
- [変更] 「CSSインライン読み込み」オプション削除
- [変更] カスタマイザー 「[ys]デザイン」-> 「サイト背景色」 -> 「本文エリア背景色」仕様変更
	- 投稿・固定ページごとに設定する仕様に変更。本文エリア背景色を設定した場合、全幅ブロックがページいっぱいに広がらない仕様に変更
- [変更] カスタマイザー 「[ys]デザイン」-> 「アーカイブページ」仕様変更
	- 投稿・固定ページごとに設定する仕様に変更。
- [変更] カスタマイザーでの色設定の初期値を無し(空白)に変更
- [追加] グローバルメニュー文字サイズ設定追加(ys_global_nav_font_size).
- [追加] グローバルメニュー ホバー文字太さ設定追加（ys_global_nav_hover_current_text_weight）
- [追加] グローバルメニュー 2層目背景色設定追加（ys_global_nav_sub_menu_background_color）
- [追加] グローバルメニュー 2層目背景色不透明度設定追加（ys_global_nav_sub_menu_background_opacity）
- [追加] グローバルメニュー 2層目文字色設定追加（ys_global_nav_sub_menu_text_color）
- [追加] グローバルメニュー 2層目文字太さ設定追加（ys_global_nav_sub_menu_text_weight）
- [追加] グローバルメニュー 2層目ホバー・カレント文字色設定追加（ys_global_nav_sub_menu_hover_current_text_color）
- [追加] グローバルメニュー 2層目ホバー・カレント文字太さ設定追加（ys_global_nav_sub_menu_hover_current_text_weight）
- [追加] ドロワーメニュー 文字サイズ設定追加(ys_drawer_menu_font_size)
- [追加] ドロワーメニュー サブメニュー文字サイズ設定追加(ys_drawer_menu_sub_menu_font_size)
- [追加] ドロワーメニュー メニュー最大幅設定追加(ys_drawer_menu_width)
- [変更] ドロワーメニュー 文字サイズ・メニュー最大幅設定で、CSSの値に使えない文字を含む値を保存・出力しないように変更
- [追加] アーカイブページ 表示タイプが「シンプル」のときにカテゴリーラベルの文字色・背景色の設定を追加(ys_{$post_type}_archive_simple_layout_category_text_color, ys_{$post_type}_archive_simple_layout_category_background_color)

##### HTML・CSS関連

- [修正] 管理画面用の`ys-admin-css`がブロック編集iframeへ誤って取り込まれる原因を解消
	- スタートページの案内ボタンを専用クラスへ変更し、ボタンの装飾を管理画面CSS内で定義
- [修正] ヘッダーの左右余白を復元
	- コンテナ幅と「100%から左右のガーターを引いた幅」の小さい方を使用
	- 中央・2段表示でも最低ガーター分の左右余白を確保し、幅の計算はヘッダー専用SCSSへ分離
- [修正] ドロワーメニューの幅が画面幅を超え、狭い画面でメニューの内容が表示されない問題を修正
	- 閉じるボタン部分・メニュー部分とも、「100%から左右のガーターを引いた幅」を上限に変更
- [変更] ドロワーメニューのCSSを`ystandard.css`へ統合し、`css/drawer-menu.css`を廃止
- [変更] 本文内のブロック用CSSを`.entry-content`から共通クラス`.block-content`へ移行
	- 投稿・固定ページ・404コンテンツ・フッターパーツ・ブロックウィジェットへ適用
	- ブロックを含む`[ys]パーツ`にも共通クラスを自動追加
	- 投稿本文の`.entry-content`と、パーツの`use_entry_content`指定は継続
	- `[ys]パーツ`のラッパーは`.block-content`だけを付け、`.entry-content`・`.entry__content`は付けない
	- ブロックの幅・余白・スペーサーの指定を共通化し、既存の値は維持
- [修正] フッターナビゲーションの余白設定とCSS変数名の不一致を修正し、横・縦の余白を反映
- [修正] 「ページ先頭へ戻るボタン」の設定と表示が一致しない問題を修正
	- カスタマイザーの初期値をオフに変更し、未保存時の表示とそろえる
	- クリックで先頭へスクロールする処理、縦・横サイズをあわせる設定、読み上げ用ラベルを復元
	- 角丸が未設定の場合は、CSSカスタムプロパティの初期値を使用
- [修正] 投稿ページに指定した固定ページで、ロゴとページ名の両方が`h1`になる問題を修正
	- 投稿ページのロゴは`div`で出力し、ページ名だけを`h1`にする
- [変更] CSSカスタムプロパティ名変更
	- プレフィックスに`ystd`を追加
	- CSSカスタムプロパティ名の変更前・変更後は下記「v5.0.0 - カスタムプロパティ変換表」を参照
- [変更] カスタムプロパティの詳細度を変更 `:root` -> `body:where([class])`
- [変更] `.container`クラスの分解
	- `.content-container`
	- `.header-container`
	- `.footer-nav__container`
	- `.breadcrumbs-container`
	- `.footer-mobile-nav-container`
	- `.info-bar-container`
- [変更] クラス命変更
	- `footer-copy` -> `footer-copyright`：CSSクラス等に影響あり
	- `global-nav__dscr` -> `global-nav__description`：CSSクラス等に影響あり
	- `archive__dscr` -> `archive__description`：CSSクラス等に影響あり
	- `footer-mobile-nav__dscr` -> `footer-mobile-nav__description`：CSSクラス等に影響あり
- [変更] アーカイブ：ページネーションを`archive__main`の外側に移動.
- [追加] ブロックの設定で装飾無しにした場合、その中のテキストも装飾無しにするスタイル指定追加

#### v5.0.0 - カスタムプロパティ変換表

| 変更前                              | 変更後                                           |
|----------------------------------|-----------------------------------------------|
| --ystd-layout-gap                | --ystd--layout-gap                            |
| --ystd-container-margin-vertical | --ystd--container--margin-vertical            |
| --ystd-content-margin-bottom     | --ystd--content--margin-bottom                |
| --ystd-content-horizon-margin    | --ystd--content--margin-horizon               |
| --ystd-content-padding           | --ystd--content--padding                      |
| --ystd-body-padding-top          | --ystd--body--padding-top                     |
| --ystd-container-width           | --ystd--container--width                      |
| --ystd-container-gutter          | --ystd--container--gutter                     |
| --ystd-content-default-width     | --ystd--content--width                        |
| --ystd-content-min-width         | --ystd--content--min-width                    |
| --ystd-sidebar-max-width         | --ystd--sidebar--2col--max-width              |
| --ystd-sidebar-padding           | --ystd--sidebar--padding                      |
| --ystd-archive-gap               | --ystd--archive--gap                          |
| --ystd-archive-padding           | --ystd--archive--padding                      |
| --ystd-archive-item-width        | --ystd--archive--item--width                  |
| --ystd-archive-thumbnail-width   | --ystd--archive--thumbnail--width             |
| --ystd-block-gap                 | --ystd--block-gap                             |
| --font-family                    | --ystd--font-family                           |
| --font-family-code               | --ystd--font-family--code                     |
| --font-color                     | --ystd--text-color                            |
| --font-white                     | --ystd--text-color--white                     |
| --font-gray                      | --ystd--text-color--gray                      |
| --site-bg                        | --ystd--site--background                      |
| --site-bg-gray                   | --ystd--site--background--gray                |
| --site-bg-light-gray             | --ystd--site--background--light-gray          |
| --site-border-gray               | --ystd--site--border-color--gray              |
| --site-border-gray-light         | --ystd--site--border-color--light-gray        |
| --link-text                      | --ystd--link--text-color                      |
| --link-text-hover                | --ystd--link--text-color--hover               |
| --header-bg                      | --ystd--header--background                    |
| --header-text                    | --ystd--header--text-color                    |
| --header-dscr                    | --ystd--header--description-color             |
| --header-shadow                  | --ystd--header--shadow                        |
| --global-nav-search-cover        | --ystd--global-nav--search--cover--background |
| --global-nav-margin              | --ystd--global-nav--gap                       |
| --global-nav-bold                | --ystd--global-nav--font-weight               |
| --mobile-nav-container-padding   | --ystd--drawer-menu--container--padding-y     |
| --mobile-global-nav-width        | --ystd--drawer-menu--width                    |
| --mobile-nav-bg                  | --ystd--drawer-menu--background               |
| --mobile-nav-text                | --ystd--drawer-menu--text-color               |
| --mobile-nav-open                | --ystd--drawer-menu--button-color--open       |
| --mobile-nav-close               | --ystd--drawer-menu--button-color--close      |
| --breadcrumbs-text               | --ystd--breadcrumbs--text-color               |
| --info-bar-bg                    | --ystd--info-bar--background                  |
| --info-bar-text                  | --ystd--info-bar--text-color                  |
| --content-bg                     | --ystd--content--background                   |
| --content-meta                   | --ystd--content--meta--color                  |
| --ystd-archive-category-bg-color | --ystd--archive--category--background         |
| --post-paging-text               | --ystd--post-paging--text-color               |
| --pagination-text                | --ystd--pagination--text-color                |
| --advertisement-title            | --ystd--advertisement--title--text-color      |
| --toc-text                       | --ystd--toc--text-color                       |
| --toc-bg                         | --ystd--toc--background                       |
| --toc-border                     | --ystd--toc--border-color                     |
| --toc-list-border                | --ystd--toc--list--border-color               |
| --tagcloud-bg                    | --ystd--tagcloud--background                  |
| --tagcloud-text                  | --ystd--tagcloud--text-color                  |
| --tagcloud-icon                  | --ystd--tagcloud--icon                        |
| --fixed-sidebar-top              | --ystd--sidebar--fixed-position--top          |
| --mobile-footer-text             | --ystd--mobile-footer--text-color             |
| --mobile-footer-bg               | --ystd--mobile-footer--background             |
| --form-text                      | --ystd--form--text-color                      |
| --form-bg-white                  | --ystd--form--background                      |
| --form-border-gray               | --ystd--form--border-color                    |
| --ystd-button-text-color         | --ystd--button--color--text                   |
| --ystd-button-background-color   | --ystd--button--color--background             |
| --ystd-button-display            | --ystd--button--display                       |
| --ystd-button-padding            | --ystd--button--spacing--padding--x / --y     |
| --ystd-button-border-width       | --ystd--button--border--width                 |
| --ystd-button-border-style       | --ystd--button--border--style                 |
| --ystd-button-border-color       | --ystd--button--border--color                 |
| --ystd-button-border-radius      | --ystd--button--border--radius                |
| --ystd-button-font-size          | --ystd--button--typography--font-size         |
| --ystd-button-hover-text-color   | --ystd--button--hover--color--text            |
| --ystd-posts-item-gap            | --ystd--posts-item--gap                       |
| --ystd-posts-item-width          | --ystd--posts-item--width                     |
| --ystd-posts-inner-gap           | --ystd--posts--gap--inner                     |
| --ystd-posts-item-border         | --ystd--posts-item--border-color              |
| --ystd-posts-thumbnail-width     | --ystd--posts--thumbnail--width               |
| --ystd-posts-content-gap         | --ystd--posts--content--gap                   |
| --z-index-header                 | --ystd--z-index--header                       |
| --z-index-global-nav             | --ystd--z-index--drawer-nav                   |
| --z-index-global-nav-button      | --ystd--z-index--global-nav--button           |
| --z-index-global-nav-sub-menu    | --ystd--z-index--global-nav--sub-menu         |
| --z-index-mobile-footer          | --ystd--z-index--mobile-footer                |
| --z-index-back-to-top            | --ystd--z-index--back-to-top                  |
| --sns-color-\*                   | --ystd--sns--color--\*                        |

#### v5.0.0 - 廃止されたカスタムプロパティ

- `--ystd--footer--background`
- `--ystd--footer--text-color`
- `--ystd--footer--text-color--gray`
- `--ystd--footer--padding-top`
- `--ystd--footer--padding-bottom`
- `--ystd--footer--content--gap`
- `--ystd--footer--widget--column-gap`
- `--ystd--footer--widget--content-gap`
- `--ystd--sub-footer--background`
- `--ystd--sub-footer--text-color`
- `--ystd--sub-footer--padding`
- --ystd-content-align-wide-width
- --ystd-sidebar-width
- --mobile-nav-toggle-top
- --ystd-button-box-shadow

#### v5.0.0 - 廃止されたオプション

- `ys_color_footer_font`：フッター本体の文字色
- `ys_color_footer_text_gray`：フッター本体のグレー文字色
- `ys_color_footer_bg`：フッター本体の背景色
- `ys_footer_main_padding_top`：フッター本体の上余白
- `ys_footer_main_padding_bottom`：フッター本体の下余白
- `ys_footer_main_content_gap`：フッターパーツとナビゲーション間の余白
- `ys_footer_widget_column_gap`：フッターウィジェット間の余白
- `ys_color_sub_footer_bg`：サブフッター背景色
- `ys_color_sub_footer_text`：サブフッター文字色
- `ys_footer_sub_content`：サブフッターに表示するパーツ
- `ys_sub_footer_padding`：サブフッター上下余白
- ys_drawer_menu_toggle_top：メニュー開閉ボタンの縦位置調整
- `ys-color-palette-ys-{標準色スラッグ}`：テーマ標準色を個別に変更する設定（ユーザー定義色の`ys-color-palette-ys-user-1`〜`ys-color-palette-ys-user-6`は継続）
- ys_color_content_bg：本文エリア背景色（投稿・固定ページ別の設定に変更）
- ys_show\_{post_type}\_header_category：投稿上部 カテゴリー情報の表示設定（表示するタクソノミーの選択に変更 ys\_{post_type}\_header_taxonomy）
- ys_share_button_type_header：シェアボタン表示設定（投稿タイプ別の設定に変更 ys\_{post_type}\_share_button_type_header）
- ys_share_button_type_footer：シェアボタン表示設定（投稿タイプ別の設定に変更 ys\_{post_type}\_share_button_type_footer）
- ys_show\_{post_type}\_category：記事下カテゴリー表示（投稿タイプ別に表示するタクソノミーの選択方式に変更）
- `ys_blog_card_create_card_auto`：URLのみの行をブログカードへ自動変換する設定
- `ys_option_disable_wp_oembed`：WordPressのoEmbedを無効化する設定
- `ys_ga_tracking_type`：Google Analyticsのトラッキングコード種別設定（GA4用の`gtag.js`へ一本化）

#### v5.0.0 - 廃止された関数・クラスメソッド

- `ys_is_active_footer_main_contents()`・`\ystandard\Footer::is_active_main_contents()`：フッター全体の一括表示判定を廃止
- `ys_get_sub_footer_contents()`・`\ystandard\Footer::get_footer_sub_contents()`：サブフッターを廃止
- `\ystandard\Footer::add_css_var_footer_main()`・`\ystandard\Footer::add_css_var_footer_sub()`：本体のデザインをテンプレートパーツへ一本化
- `ys_get_template_part()`：WordPressコアの`get_template_part()`へ移行
- `\ystandard\Template::get_template_part()`：WordPressコアの`get_template_part()`へ移行
- 独自APIが追加していた投稿タイプ・タクソノミー別テンプレート候補と絶対パス読み込みも廃止
- `\ystandard\Embed`：テーマ独自のEmbed表示を廃止
- `ys_embed_content()`：WordPressコアのEmbed表示へ移行
- `\ystandard\Blog_Card::embed_register_handler()`：URLのみの行を自動変換する処理を廃止
- `\ystandard\Blog_Card::blog_card_handler()`：URLのみの行を自動変換する処理を廃止
- `\ystandard\Blog_Card::get_admin_blog_card()`：エディター用のEmbed展開を廃止
- `\ystandard\Blog_Card::customize_register()`：ブログカード設定を廃止

#### v5.0.0 - 廃止されたフック

- `ys_before_footer_main`：フッターメイン直前のアクション
- `ys_is_active_footer_widgets`：フッターウィジェットの表示を変更するフィルター
- `ys_get_template_part_slug`：テンプレートパーツのスラグを変更するフィルター
- `ys_get_template_part_name`：テンプレートパーツの名前を変更するフィルター
- `ys_get_template_part_args`：テンプレートパーツへ渡す引数を変更するフィルター
- `ys_customizer_color_palette`：カラーパレット設定への項目追加アクション
- `ys_customizer_custom_color_palette`：テーマ標準のカラーパレット設定出力を停止するフィルター
- `ys_editor_color_palette`：ブロックエディター用カラーパレットを変更するフィルター
- `ys_get_color_palette_css_types`：カラーパレット用CSSの出力形式を変更するフィルター
- `ys_is_enqueue_color_pallet`：フロント用カラーパレットCSSの出力状態を示すフィルター
- `ys_is_enqueue_block_editor_color_pallet`：ブロックエディター用カラーパレットCSSの出力状態を示すフィルター
- `ys_editor_font_sizes`：ブロックエディター用文字サイズプリセットを変更するフィルター
- `ys_is_enqueue_font_size`：フロント用文字サイズCSSの出力状態を示すフィルター
- `ys_is_enqueue_block_editor_font_size`：ブロックエディター用文字サイズCSSの出力状態を示すフィルター
- `ys_use_blogcard`：URLのみの行をブログカードへ自動変換するか変更するフィルター
- `ys_use_blogcard_admin`：管理画面でURLのみの行をブログカードへ変換するか変更するフィルター
- `ys_use_ystdb_card`：`[ys_blog_card]`の描画をyStandard Blocksへ委譲するか変更するフィルター
- `ys_editor_blog_card_embed_css`：エディター用ブログカードのCSSを変更するフィルター
- `ys_cache_count_key__blog_card`：ブログカードのキャッシュ件数確認に使用するキーを変更するフィルター
- `ys_cache_delete_key__blog_card`：ブログカードのキャッシュ削除に使用するキーを変更するフィルター

#### v5.0.0 - ファイル移動表

| 変更前                                              | 変更後                                                     |
|--------------------------------------------------|---------------------------------------------------------|
| template-parts/footer/footer-copy.php            | template-parts/copyright/copyright.php                  |
| template-parts/header/global-nav.php             | template-parts/navigation/global-nav.php                |
| template-parts/header/global-nav-search-form.php | template-parts/navigation/global-nav-search-form.php    |
| template-parts/parts/share-button.php            | template-parts/sns-share-button/share-button.php        |
| template-parts/parts/share-button-circle.php     | template-parts/sns-share-button/share-button-circle.php |
| template-parts/parts/share-button-icon.php       | template-parts/sns-share-button/share-button-icon.php   |
| template-parts/parts/share-button-official.php   | template-parts/sns-share-button/share-button-icon.php   |
| template-parts/parts/share-button-square.php     | template-parts/sns-share-button/share-button-icon.php   |
| template-parts/parts/author.php                  | template-parts/author/author-box.php                    |
| template-parts/parts/blog-card.php               | template-parts/blog-card/blog-card.php                  |
| template-parts/parts/ga-analytics.php            | 削除（Universal Analytics対応終了）                     |
| template-parts/parts/ga-gtag.php                 | template-parts/google-analytics/gtag.php                |
| template-parts/parts/header-thumbnail.php        | template-parts/header/header-thumbnail.php              |
| template-parts/parts/info-bar.php                | template-parts/info-bar/info-bar.php                    |
| template-parts/parts/pagination.php              | template-parts/archive/pagination.php                   |
| template-parts/parts/post-date.php               | template-parts/post/post-date.php                       |
| template-parts/parts/post-paging.php             | template-parts/post/post-paging.php                     |
| template-parts/parts/post-taxonomy.php           | template-parts/post/post-taxonomy.php                   |
| template-parts/parts/post-thumbnail.php          | template-parts/post/post-thumbnail.php                  |
| template-parts/parts/post-title.php              | template-parts/post/post-title.php                      |
| template-parts/parts/recent-posts.php            | template-parts/recent-posts/recent-posts.php            |
| template-parts/parts/recent-posts-simple.php     | template-parts/recent-posts/recent-posts-simple.php     |

### v4以前の変更履歴

v4以前の変更履歴は以下をご確認ください。
[https://github.com/yosiakatsuki/ystandard/tree/master/docs/release-note/v4.md](https://github.com/yosiakatsuki/ystandard/tree/master/docs/release-note/v4.md)

## Third-party resources

### Simple Icons

License: CC0 - 1.0  
Source : <https://github.com/simple-icons/simple-icons>

### Feather

License: MIT  
Source : <https://github.com/feathericons/feather>

### Theme Update Checker Library

License: MIT License  
Source : <https://github.com/YahnisElsts/plugin-update-checker>

### \_decimal.scss

License: MIT License  
Source : <https://gist.github.com/terkel/4373420>
