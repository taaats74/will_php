<?php
/*
  Template Name: ウィルグローv2 LP
  Template Post Type: page
*/

/* ============================================================
   v1（page-willgrow.php / will-grow-v1-assets）と並列運用する v2。
   CSSは wg2- プレフィックスで名前空間を分離し、v1のCSS/JSは読み込まない。

   ▼ 切り替え時にやること（1箇所だけ変える）
   $wg2_noindex = false; にすると
     - noindex,nofollow が外れる
     - 構造化データ（Service / Offer / FAQPage）が出力される
   ※ noindex 期間中は JSON-LD も評価されないため、意図的に出力を止めている
   ============================================================ */
$wg2_noindex = false;

/* robots は WordPress コアの wp_robots 経由で出す。
   テーマの SEO 機能（inc/seo/meta.php）も同じフィルターを使うため、meta タグが二重に出ない（後勝ちで noindex を確定させる） */
if ( $wg2_noindex ) {
    add_filter( 'wp_robots', function( $robots ) {
        unset( $robots['index'], $robots['follow'], $robots['max-image-preview'], $robots['max-snippet'], $robots['max-video-preview'] );
        $robots['noindex']  = true;
        $robots['nofollow'] = true;
        return $robots;
    }, 99 );
}

// 主CTA（無料診断）／従CTA（お問い合わせ＝ページ内 HubSpot フォーム）
$wg2_diagnosis_url = home_url( '/diagnosis/' );
$wg2_consult_url   = '#wg2-contact';

/**
 * v2 LP 用アイコン（インライン SVG / stroke は currentColor）
 * 出典スタイル: Lucide 系の 24x24 ストロークアイコンを手書きで最小化したもの
 */
if ( ! function_exists( 'wg2_icon' ) ) {
    function wg2_icon( $name ) {
        $paths = array(
            'arrow-right'  => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
            'close'        => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
            'check'        => '<path d="M20 6 9 17l-5-5"/>',
            'check-circle' => '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
            'minus-circle' => '<circle cx="12" cy="12" r="10"/><path d="M8 12h8"/>',
            'layers'       => '<path d="m12 2 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5"/><path d="m3 17 9 5 9-5"/>',
            'users'        => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
            'target'       => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
            'building'     => '<rect width="16" height="20" x="4" y="2" rx="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M8 10h.01"/><path d="M16 10h.01"/><path d="M8 14h.01"/><path d="M16 14h.01"/>',
            'briefcase'    => '<rect width="20" height="14" x="2" y="7" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
            'search'       => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
            'wrench'       => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76Z"/>',
            'trending-up'  => '<path d="M22 7 13.5 15.5 8.5 10.5 2 17"/><path d="M16 7h6v6"/>',
            'award'        => '<circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>',
            'list-checks'  => '<path d="m3 17 2 2 4-4"/><path d="m3 7 2 2 4-4"/><path d="M13 6h8"/><path d="M13 12h8"/><path d="M13 18h8"/>',
            'mail'         => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
            'message'      => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
            'monitor'      => '<rect width="20" height="14" x="2" y="3" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/>',
            'bar-chart'    => '<path d="M3 3v18h18"/><rect width="4" height="7" x="7" y="10" rx="1"/><rect width="4" height="12" x="15" y="5" rx="1"/>',
            'alert'        => '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/>',
            'clipboard'    => '<rect width="8" height="4" x="8" y="2" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/>',
            'refresh'      => '<path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M3 21v-5h5"/>',
            'wallet'       => '<path d="M19 7V5a2 2 0 0 0-2-2H5a2 2 0 0 0 0 4h14a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5"/><path d="M17 12h.01"/>',
            'zap'          => '<path d="M4 14h7l-3 8 12-12h-7l3-8z"/>',
            'send'         => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
        );

        if ( ! isset( $paths[ $name ] ) ) {
            return '';
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head prefix="og: https://ogp.me/ns#">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- robots（noindex,nofollow）は上部の wp_robots フィルター経由で wp_head() が出力 -->
  <!-- title / description / OGP / Twitter Card は inc/seo/ が wp_head() で出力（値は編集画面の「SEO設定」で入力） -->

  <!-- ========== preconnect ========== -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://js-na2.hsforms.net" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700;900&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="<?php echo esc_url( will_asset_url( 'will-grow-v2-assets/style.css' ) ); ?>">


  <?php wp_head(); ?>
</head>
<body>
<?php wp_body_open(); ?>

  <!-- ============ ローディング（ウィルサポ LP と同仕様） ============ -->
  <div class="wg2-loader" id="wg2Loader" aria-hidden="true">
    <div class="wg2-loader__inner">
      <img class="wg2-loader__logo" src="<?php echo esc_url( will_asset_url( 'will-grow-v2-assets/images/hero-logotype.webp' ) ); ?>" alt="" width="1130" height="240" decoding="async">
    </div>
  </div>

  <!-- ============ ヘッダー（主CTA=無料診断を常時配置） ============ -->
  <header class="wg2-header" id="wg2Header">
    <div class="wg2-container wg2-header__inner">
      <a href="#wg2-hero" class="wg2-header__logo">
        <img class="wg2-header__logo-img" src="<?php echo esc_url( will_asset_url( 'will-grow-v2-assets/images/header-logo.webp' ) ); ?>" alt="ウィルグロー" width="495" height="107" decoding="async">
      </a>
      <nav class="wg2-header__nav" aria-label="主要導線">
        <ul class="wg2-header__links">
          <li><a href="#wg2-service" class="wg2-header__link">ウィルグローとは</a></li>
          <li><a href="#wg2-price" class="wg2-header__link">料金プラン</a></li>
          <li><a href="#wg2-choose" class="wg2-header__link">活用例</a></li>
          <li><a href="#wg2-faq" class="wg2-header__link">よくあるご質問</a></li>
          <li><a href="#wg2-contact" class="wg2-header__link wg2-header__link--cta" data-cta-type="consult" data-cta-position="header">お問い合わせ</a></li>
          <li><a href="<?php echo esc_url( $wg2_diagnosis_url ); ?>" class="wg2-header__link wg2-header__link--cta" data-cta-type="diagnosis" data-cta-position="header">無料診断</a></li>
        </ul>
      </nav>
      <button class="wg2-burger" id="wg2Burger" type="button" aria-label="メニューを開く" aria-expanded="false" aria-controls="wg2Drawer">
        <span></span><span></span><span></span>
      </button>
    </div>
    <nav class="wg2-drawer" id="wg2Drawer" aria-label="モバイルメニュー">
      <ul class="wg2-drawer__links">
        <li><a href="#wg2-service">ウィルグローとは</a></li>
        <li><a href="#wg2-price">料金プラン</a></li>
        <li><a href="#wg2-choose">活用例</a></li>
        <li><a href="#wg2-faq">よくあるご質問</a></li>
      </ul>
      <div class="wg2-drawer__actions">
        <a href="#wg2-contact" class="wg2-btn wg2-btn--ghost wg2-btn--block" data-cta-type="consult" data-cta-position="drawer">お問い合わせ<?php echo wg2_icon( 'arrow-right' ); ?></a>
        <a href="<?php echo esc_url( $wg2_diagnosis_url ); ?>" class="wg2-btn wg2-btn--primary wg2-btn--block" data-cta-type="diagnosis" data-cta-position="drawer">無料診断<?php echo wg2_icon( 'arrow-right' ); ?></a>
      </div>
    </nav>
  </header>

  <main>

    <!-- ============ 01. ファーストビュー（v1を踏襲） ============ -->
    <section class="wg2-hero" id="wg2-hero">
      <div class="wg2-container">
        <div class="wg2-hero__grid">
          <div class="wg2-hero__content">
            <p class="wg2-hero__eyebrow">BtoBマーケティング伴走支援</p>

            <h1 class="wg2-hero__logotype" data-section="wg2-hero">
              <img class="wg2-hero__logotype-img" src="<?php echo esc_url( will_asset_url( 'will-grow-v2-assets/images/hero-logotype.webp' ) ); ?>" alt="ウィルグロー" width="1130" height="240" fetchpriority="high" decoding="async">
              <span class="wg2-vh">｜BtoB企業の集客・問い合わせ獲得から育成・商談化までを仕組み化する伴走支援サービス</span>
            </h1>

            <ul class="wg2-hero__badges">
              <li class="wg2-hero__badge">お問い合わせ<br>獲得</li>
              <li class="wg2-hero__badge">見込み顧客の<br>育成</li>
              <li class="wg2-hero__badge">商談を増やす</li>
            </ul>
          </div>

          <div class="wg2-hero__visual">
            <img class="wg2-hero__illust" src="<?php echo esc_url( will_asset_url( 'will-grow-v2-assets/images/hero-illust.webp' ) ); ?>" alt="BtoBマーケティングの数値を見ながら打ち合わせをするチームのイラスト" width="775" height="543" fetchpriority="high" decoding="async">
          </div>
        </div>

        <p class="wg2-hero__lead">
          御社のマーケティング部門として問い合わせの獲得から育成・商談化までを仕組み化。<br class="wg2-br-pc">安定した見込み顧客の創出を実現します。
        </p>
      </div>
    </section>

    <!-- ============ 02. こんなお悩みはありませんか ============ -->
    <section class="wg2-section wg2-section--pale" id="wg2-problem">
      <div class="wg2-container">
        <div class="wg2-head">
          <span class="wg2-eyebrow">PROBLEM</span>
          <h2 class="wg2-title" data-section="wg2-problem">こんなお悩みは<br class="wg2-br-sp">ありませんか</h2>
        </div>

        <div class="wg2-problem">
          <div class="wg2-problem__visual">
            <img src="<?php echo esc_url( will_asset_url( 'will-grow-v2-assets/images/problem.webp' ) ); ?>" alt="" width="900" height="1185" loading="lazy" decoding="async">
          </div>
          <div class="wg2-problem__list">
          <ul class="wg2-checklist">
            <li>売上を伸ばしたいが、打ち手が見つからない</li>
            <li>新規開拓の入口が、紹介と展示会しかない</li>
            <li>主要な取引先への依存度が高く、先細りに不安がある</li>
            <li>売上が、営業担当の人数と頑張りに比例している</li>
            <li>相見積になると価格で比べられ、技術や品質が伝わらない</li>
            <li>社内リソースが足りず、マーケ施策が回せない</li>
          </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ 03. ご安心ください ============ -->
    <section class="wg2-section wg2-section--watermark" id="wg2-solution">
      <img class="wg2-watermark" src="<?php echo esc_url( will_asset_url( 'will-grow-v2-assets/images/solution-bg.webp' ) ); ?>" alt="" width="1200" height="1028" loading="lazy" decoding="async" aria-hidden="true">
      <div class="wg2-container">
        <div class="wg2-head">
          <span class="wg2-eyebrow">SOLUTION</span>
          <h2 class="wg2-title" data-section="wg2-solution">ご安心ください、<br class="wg2-br-sp">ウィルグローが<em>すべて解決</em>いたします</h2>
        </div>

        <ol class="wg2-solution">
          <li class="wg2-solution__item">
            <span class="wg2-icon wg2-icon--lg"><?php echo wg2_icon( 'layers' ); ?></span>
            <p class="wg2-solution__text">戦略から実行まで、<br>全てわたしたちが行います。</p>
          </li>
          <li class="wg2-solution__item">
            <span class="wg2-icon wg2-icon--lg"><?php echo wg2_icon( 'users' ); ?></span>
            <p class="wg2-solution__text">BtoBの営業プロセスを<br>理解した上で設計します。</p>
          </li>
          <li class="wg2-solution__item">
            <span class="wg2-icon wg2-icon--lg"><?php echo wg2_icon( 'target' ); ?></span>
            <p class="wg2-solution__text">問い合わせの先、商談になるか<br>どうかまで見て改善します。</p>
          </li>
        </ol>
      </div>
    </section>

    <!-- ============ 04. ウィルグローとは？ ============ -->
    <section class="wg2-section wg2-section--pale" id="wg2-service">
      <div class="wg2-container">
        <div class="wg2-head">
          <span class="wg2-eyebrow">SERVICE</span>
          <span class="wg2-kicker">そもそも</span>
          <h2 class="wg2-title" data-section="wg2-service">ウィルグローとは？</h2>
        </div>

        <p class="wg2-define">
          ウィルグローは、<br class="wg2-br-sp"><em class="wg2-define__key">BtoB特化・月額制の<br class="wg2-br-sp">マーケティング支援</em>の<br class="wg2-br-sp">サービスです。<br>
          マーケティング担当が<br class="wg2-br-sp">いなくても、<br>
          <em class="wg2-define__key">問い合わせと<br class="wg2-br-sp">商談が生まれる</em>状態を、<br>
          <em class="wg2-define__key">設計から運用まで<br class="wg2-br-sp">まるごと</em>お任せいただけます。
        </p>

        <!-- 図解（画像ではなく HTML＋CSS）
             左に御社、右にウィルグロー。往復の矢印で「依頼」と「成果」を表す -->
        <div class="wg2-diagram">
          <div class="wg2-diagram__node wg2-diagram__node--you">
            <div class="wg2-diagram__head">
              <img class="wg2-diagram__illust" src="<?php echo esc_url( will_asset_url( 'will-grow-v2-assets/images/diagram-you.webp' ) ); ?>" alt="" width="600" height="787" loading="lazy" decoding="async">
              <span>
                <span class="wg2-diagram__label">御社</span>
                <span class="wg2-diagram__name">マーケ担当のいないBtoB企業</span>
              </span>
            </div>
          </div>

          <div class="wg2-diagram__flow">
            <p class="wg2-diagram__arrow wg2-diagram__arrow--to">
              <span class="wg2-diagram__arrow-label">まるごとお任せ</span>
              <span class="wg2-diagram__arrow-line" aria-hidden="true"></span>
            </p>
            <p class="wg2-diagram__arrow wg2-diagram__arrow--back">
              <span class="wg2-diagram__arrow-label">問い合わせ・商談</span>
              <span class="wg2-diagram__arrow-line" aria-hidden="true"></span>
            </p>
          </div>

          <div class="wg2-diagram__node wg2-diagram__node--wg">
            <div class="wg2-diagram__head">
              <span>
                <img class="wg2-diagram__logo" src="<?php echo esc_url( will_asset_url( 'will-grow-v2-assets/images/hero-logotype.webp' ) ); ?>" alt="ウィルグロー" width="1130" height="240" loading="lazy" decoding="async">
                <span class="wg2-diagram__name">御社のマーケティング部門</span>
              </span>
            </div>
            <ul class="wg2-diagram__items">
              <li><?php echo wg2_icon( 'check' ); ?><span>現状分析と、施策の優先順位づけ</span></li>
              <li><?php echo wg2_icon( 'check' ); ?><span>広告で、いま探している会社に届ける</span></li>
              <li><?php echo wg2_icon( 'check' ); ?><span>SNSで、認知と信頼を積み上げる</span></li>
              <li><?php echo wg2_icon( 'check' ); ?><span>検索から見つけてもらう記事づくり</span></li>
              <li><?php echo wg2_icon( 'check' ); ?><span>問い合わせしやすいサイトへの改善</span></li>
              <li><?php echo wg2_icon( 'check' ); ?><span>MAで見込み客を追いかけ、商談につなげる</span></li>
              <li><?php echo wg2_icon( 'check' ); ?><span>毎月の効果測定と、施策の配分の見直し</span></li>
            </ul>
          </div>
        </div>

        <div class="wg2-service__closing">
          <p><span class="wg2-service__punch">御社専属のマーケティングチームが、<br class="wg2-br-sp">問い合わせと商談を生み出します。</span></p>
        </div>
      </div>
    </section>

    <!-- ============ 05. ココが違う（このLPの核） ============ -->
    <section class="wg2-section" id="wg2-why">
      <div class="wg2-container">
        <div class="wg2-head">
          <span class="wg2-eyebrow">WHY WILLGROW</span>
          <h2 class="wg2-title" data-section="wg2-why">ウィルグローは<br class="wg2-br-sp">他のサービスとここが違う</h2>
        </div>

        <div class="wg2-why">
          <article class="wg2-why__card">
            <div class="wg2-why__visual">
              <img src="<?php echo esc_url( will_asset_url( 'will-grow-v2-assets/images/why-01.webp' ) ); ?>" alt="" width="1200" height="1496" loading="lazy" decoding="async">
            </div>
            <div class="wg2-why__content">
            <span class="wg2-why__num">1</span>
            <span class="wg2-icon wg2-icon--lg wg2-why__icon"><?php echo wg2_icon( 'target' ); ?></span>
            <p class="wg2-why__text">BtoBの営業とマーケティングを<span class="wg2-marker">実務でやってきたチーム</span>が設計するため、「問い合わせの数」だけでなく<span class="wg2-marker">「商談になる数」からも逆算</span>できる。</p>
            </div>
          </article>
          <article class="wg2-why__card">
            <div class="wg2-why__visual">
              <img src="<?php echo esc_url( will_asset_url( 'will-grow-v2-assets/images/why-02.webp' ) ); ?>" alt="" width="1200" height="1107" loading="lazy" decoding="async">
            </div>
            <div class="wg2-why__content">
            <span class="wg2-why__num">2</span>
            <span class="wg2-icon wg2-icon--lg wg2-why__icon"><?php echo wg2_icon( 'refresh' ); ?></span>
            <p class="wg2-why__text">お問い合わせの獲得だけでなく、<span class="wg2-marker">失注後の追客や掘り起こしまで仕組み</span>にするため、営業が<span class="wg2-marker">本当に追うべき会社に集中</span>できる。</p>
            </div>
          </article>
          <article class="wg2-why__card">
            <div class="wg2-why__visual">
              <img src="<?php echo esc_url( will_asset_url( 'will-grow-v2-assets/images/why-03.webp' ) ); ?>" alt="" width="1200" height="1205" loading="lazy" decoding="async">
            </div>
            <div class="wg2-why__content">
            <span class="wg2-why__num">3</span>
            <span class="wg2-icon wg2-icon--lg wg2-why__icon"><?php echo wg2_icon( 'wallet' ); ?></span>
            <p class="wg2-why__text">記事の本数や作業量で区切らない<span class="wg2-marker">月額固定</span>のため、その都度の見積もりや稟議を待たずに、記事の追加も、サイトの改善も、<span class="wg2-marker">必要なだけ進められる</span>。</p>
            </div>
          </article>
        </div>
      </div>
    </section>


    <!-- ============ 06. 料金プラン ============ -->
    <section class="wg2-section wg2-section--pale" id="wg2-price">
      <div class="wg2-container">
        <div class="wg2-head">
          <span class="wg2-eyebrow">PRICE</span>
          <h2 class="wg2-title" data-section="wg2-price">料金プラン</h2>
        </div>

        <!-- SPは縦積み（横スワイプにしない） -->
        <div class="wg2-plans">
          <article class="wg2-plan">
            <div class="wg2-plan__head">
              <h3 class="wg2-plan__name">ライトプラン</h3>
              <p class="wg2-plan__price"><small>月額</small>10万円</p>
              <p class="wg2-plan__hours wg2-plan__hours--none">分析と改善提案のみ</p>
            </div>
            <div class="wg2-plan__body">
              <p class="wg2-plan__catch">何が問題で、何をすべきかを明らかにします</p>
              <ul class="wg2-checkitems wg2-plan__list">
                <li>現状分析（アクセス・検索順位・サイト診断）</li>
                <li>競合調査</li>
                <li>ターゲットと訴求の設計</li>
                <li>獲得すべきキーワードの選定</li>
                <li>施策の優先順位づけ</li>
                <li>改善提案書のご提出</li>
                <li>月1回の打ち合わせ</li>
              </ul>
              <p class="wg2-note">
                ※実行は御社で行っていただきます<br>
                　社内に動ける方がいる企業向けのプランです<br>
                　実行までお任せいただく場合は、スタンダードプラン以上をご検討ください
              </p>
            </div>
          </article>

          <article class="wg2-plan wg2-plan--recommend">
            <div class="wg2-plan__head">
              <span class="wg2-plan__ribbon">★おすすめ</span>
              <h3 class="wg2-plan__name">スタンダードプラン</h3>
              <p class="wg2-plan__price"><small>月額</small>30万円</p>
              <p class="wg2-plan__hours"><small>稼働時間の目安</small>月<strong>40</strong>時間</p>
            </div>
            <div class="wg2-plan__body">
              <p class="wg2-plan__catch">月40時間を目安に、<br>施策の実行まで私たちが担います</p>
              <p class="wg2-plan__inherit">ライトプランの内容すべて ＋</p>
              <ul class="wg2-checkitems wg2-plan__list">
                <li>コンテンツSEO（記事の企画・執筆・リライト）</li>
                <li>広告運用</li>
                <li>SNS運用</li>
                <li>サイト改修（導線・フォーム・文章の改善）</li>
                <li>MAの構築・運用</li>
                <li>集客施策の企画立案</li>
                <li>計測環境の構築と運用改善全般</li>
                <li>月次レポートと改善提案</li>
              </ul>
              <p class="wg2-plan__punch"><?php echo wg2_icon( 'check-circle' ); ?><span>優先度の高い施策から、着実に進めます</span></p>
            </div>
          </article>

          <article class="wg2-plan">
            <div class="wg2-plan__head">
              <h3 class="wg2-plan__name">プレミアムプラン</h3>
              <p class="wg2-plan__price"><small>月額</small>50万円</p>
              <p class="wg2-plan__hours"><small>稼働時間の目安</small>月<strong>80</strong>時間</p>
            </div>
            <div class="wg2-plan__body">
              <p class="wg2-plan__catch">月80時間を目安に、<br>複数の施策を同時に動かします</p>
              <p class="wg2-plan__inherit">ライトプランの内容すべて ＋</p>
              <ul class="wg2-checkitems wg2-plan__list">
                <li>コンテンツSEO（記事の企画・執筆・リライト）</li>
                <li>広告運用</li>
                <li>SNS運用</li>
                <li>サイト改修（導線・フォーム・文章の改善）</li>
                <li>MAの構築・運用</li>
                <li>集客施策の企画立案</li>
                <li>計測環境の構築と運用改善全般</li>
                <li>月次レポートと改善提案</li>
              </ul>
              <p class="wg2-note">※スタンダードプランと同じ内容を、2倍の稼働時間を目安に進めます</p>
              <p class="wg2-plan__punch"><?php echo wg2_icon( 'check-circle' ); ?><span>広告・SNS・MAまで、並行して手を打てます</span></p>
            </div>
          </article>
        </div>
        <p class="wg2-note" style="text-align: center; margin-top: 24px;">※広告費（広告媒体へお支払いいただく費用）は、プラン料金に含まれません。</p>
        <p class="wg2-note" style="text-align: center; margin-top: 8px;">最終更新日：<?php echo will_seo_updated_html(); ?></p>

        <!-- オプション -->
        <div class="wg2-option">
          <div class="wg2-card">
            <span class="wg2-option__tag">オプション</span>
            <h3 class="wg2-option__name"><?php echo wg2_icon( 'monitor' ); ?>ウィルサポ｜サブスク型 ホームページ制作・運用</h3>
            <p>サイトそのものを作り直したほうが早い場合は、弊社のウィルサポをご案内しています。制作から運用までを月額でお任せいただけます。</p>
            <a class="wg2-option__link" href="<?php echo esc_url( home_url( '/willsupport/' ) ); ?>" target="_blank" rel="noopener">ウィルサポの詳細ページへ<?php echo wg2_icon( 'arrow-right' ); ?></a>
          </div>
        </div>

      </div>
    </section>

    <!-- ============ 中間CTA（ウィルサポの CTA デザインを踏襲した全幅バンド） ============ -->
    <section class="wg2-ctaband">
      <div class="wg2-container wg2-ctaband__inner">

        <div class="wg2-ctaband__head">
          <span class="wg2-ctaband__eyebrow">CONTACT</span>
          <h2 class="wg2-ctaband__title" data-section="wg2-cta-mid">どのプランが合うか分からない、<br class="wg2-br-pc">という段階で構いません。</h2>
          <p class="wg2-ctaband__lead">初期費用0円・契約期間の縛りなし。<br>現状をお聞きしたうえで、必要なプランをお伝えします。</p>
        </div>

        <div class="wg2-ctaband__grid">

          <div class="wg2-ctaband__panel">
            <h3 class="wg2-ctaband__panel-title">まずはお気軽にご相談ください<br>（お問い合わせ）</h3>
            <p class="wg2-ctaband__panel-text">オンラインで30〜60分。現状をお聞きしたうえで、必要なプランと進め方をお伝えします。ご予算に見合わないと判断した場合は、その旨も正直にお伝えします。</p>
            <a href="<?php echo esc_url( $wg2_consult_url ); ?>" class="wg2-ctaband__btn" data-cta-type="consult" data-cta-position="sec06">お問い合わせはこちら</a>
          </div>

          <div class="wg2-ctaband__panel">
            <h3 class="wg2-ctaband__panel-title">まずは現状を把握したい方へ<br>（無料診断）</h3>
            <p class="wg2-ctaband__panel-text">3つの質問に答えるだけ・約1分。いまの取り組みのどこに課題がありそうかを整理して、レポートをお送りします。費用はかかりません。</p>
            <a href="<?php echo esc_url( $wg2_diagnosis_url ); ?>" class="wg2-ctaband__btn" data-cta-type="diagnosis" data-cta-position="sec06" target="_blank" rel="noopener noreferrer" aria-label="無料診断（約1分）を試す（別ページで開きます）">無料診断（約1分）を試す</a>
          </div>

        </div>
      </div>
    </section>

    <!-- ============ 07. プランの選び方 ============ -->
    <section class="wg2-section wg2-section--imgright" id="wg2-choose">
      <img class="wg2-sideimage wg2-sideimage--br" src="<?php echo esc_url( will_asset_url( 'will-grow-v2-assets/images/choose-bg.webp' ) ); ?>" alt="" width="1100" height="1382" loading="lazy" decoding="async" aria-hidden="true">
      <div class="wg2-container">
        <div class="wg2-head">
          <span class="wg2-eyebrow">HOW TO CHOOSE</span>
          <h2 class="wg2-title" data-section="wg2-choose">ウィルグロー活用例</h2>
        </div>

        <div class="wg2-plancards">
          <button type="button" class="wg2-plancard" data-wg2-modal-open="wg2-modal-design">
            <span class="wg2-plancard__icon"><?php echo wg2_icon( 'clipboard' ); ?></span>
            <span class="wg2-plancard__name">ライトプラン</span>
            <span class="wg2-plancard__price">月10万円</span>
            <span class="wg2-plancard__hours">分析と改善提案のみ</span>
            <span class="wg2-plancard__more">活用例を見る<?php echo wg2_icon( 'arrow-right' ); ?></span>
          </button>

          <button type="button" class="wg2-plancard wg2-plancard--recommend" data-wg2-modal-open="wg2-modal-inquiry">
            <span class="wg2-plancard__badge">★おすすめ</span>
            <span class="wg2-plancard__icon"><?php echo wg2_icon( 'mail' ); ?></span>
            <span class="wg2-plancard__name">スタンダードプラン</span>
            <span class="wg2-plancard__price">月30万円</span>
            <span class="wg2-plancard__hours">稼働時間の目安 月40時間</span>
            <span class="wg2-plancard__more">活用例を見る<?php echo wg2_icon( 'arrow-right' ); ?></span>
          </button>

          <button type="button" class="wg2-plancard" data-wg2-modal-open="wg2-modal-meeting">
            <span class="wg2-plancard__icon"><?php echo wg2_icon( 'briefcase' ); ?></span>
            <span class="wg2-plancard__name">プレミアムプラン</span>
            <span class="wg2-plancard__price">月50万円</span>
            <span class="wg2-plancard__hours">稼働時間の目安 月80時間</span>
            <span class="wg2-plancard__more">活用例を見る<?php echo wg2_icon( 'arrow-right' ); ?></span>
          </button>
        </div>


        <!-- <div class="wg2-honest">
          <h3 class="wg2-honest__title"><?php echo wg2_icon( 'alert' ); ?>正直にお伝えします｜こんな場合は、他の方法をおすすめします</h3>
          <dl class="wg2-honest__list">
            <div>
              <dt>今月中に問い合わせが必要な場合</dt>
              <dd>検索から見つけてもらう方法は、効果が出るまで数ヶ月かかります。急ぐ場合は広告のほうが確実です。</dd>
            </div>
            <div>
              <dt>一般消費者向けの商品・サービスの場合</dt>
              <dd>私たちは企業間取引に特化しています。別の会社をご紹介できる場合もありますので、ご相談ください。</dd>
            </div>
            <div>
              <dt>一件あたりの取引額が小さい場合</dt>
              <dd>費用に見合わない可能性があります。その場合は、その旨を最初にお伝えします。</dd>
            </div>
          </dl>
        </div> -->
      </div>
    </section>

    <!-- ============ 08. 始まってからの6ヶ月 ============ -->
    <section class="wg2-section wg2-section--pale" id="wg2-flow">
      <div class="wg2-container">
        <div class="wg2-head">
          <span class="wg2-eyebrow">FLOW</span>
          <h2 class="wg2-title" data-section="wg2-flow">ご利用の流れと<br class="wg2-br-sp">期待できる効果</h2>
        </div>

        <ol class="wg2-flow">
          <li class="wg2-flow__item">
            <span class="wg2-flow__period">1ヶ月目</span>
            <h3 class="wg2-flow__title">分析と、施策の優先順位づけ</h3>
            <div class="wg2-flow__block">
              <span class="wg2-flow__label"><?php echo wg2_icon( 'list-checks' ); ?>やること</span>
              <p>御社のサイトと同業他社を調べ、「どんな会社が、どこで、どんな言葉で探しているか」を洗い出します。そのうえで、広告・SNS・記事・サイト改修・メールのうち、どれから、どれだけの時間をかけて進めるかを決めます。数字を正しく見るための計測設定も、ここで整えます。</p>
            </div>
            <div class="wg2-flow__block">
              <span class="wg2-flow__label"><?php echo wg2_icon( 'trending-up' ); ?>見込める効果</span>
              <p>何が足りていなかったのか、どこに時間を使うべきかがはっきりします。実行計画にご合意いただいてから、次に進みます。</p>
            </div>
          </li>

          <li class="wg2-flow__item">
            <span class="wg2-flow__period">2〜3ヶ月目</span>
            <h3 class="wg2-flow__title">早く効く施策から動かす</h3>
            <div class="wg2-flow__block">
              <span class="wg2-flow__label"><?php echo wg2_icon( 'list-checks' ); ?>やること</span>
              <p>問い合わせフォームまでの導線を作り直し、広告の配信を始めます。並行して、SNSの投稿と記事の制作も始めます。</p>
            </div>
            <div class="wg2-flow__block">
              <span class="wg2-flow__label"><?php echo wg2_icon( 'trending-up' ); ?>見込める効果</span>
              <p>導線の改善と広告は、早い段階で問い合わせや反応につながりやすい施策です。「どの言葉・どの訴求に反応があるか」が、数字で分かりはじめます。</p>
              <p>記事はまだ検索の上位に出ません。評価が定まるまでに、数ヶ月かかります。</p>
            </div>
          </li>

          <li class="wg2-flow__item">
            <span class="wg2-flow__period">4〜6ヶ月目</span>
            <h3 class="wg2-flow__title">数字を見て、配分を組み替える</h3>
            <div class="wg2-flow__block">
              <span class="wg2-flow__label"><?php echo wg2_icon( 'list-checks' ); ?>やること</span>
              <p>毎月の数字をもとに、反応のよい広告や投稿に時間を寄せ、成果の薄い打ち手は切り替えます。読まれはじめた記事は書き足し、届いていない記事は書き直します。問い合わせや名刺交換をした会社へ、メールで情報を届ける仕組みも整えます。</p>
            </div>
            <div class="wg2-flow__block">
              <span class="wg2-flow__label"><?php echo wg2_icon( 'trending-up' ); ?>見込める効果</span>
              <p>広告で分かった「反応する言葉」を、記事やサイトの文章に生かせます。</p>
              <p>記事が検索結果に表示されはじめ、広告以外の入口が増えていきます。</p>
            </div>
          </li>

          <li class="wg2-flow__item">
            <span class="wg2-flow__period">6ヶ月目以降</span>
            <h3 class="wg2-flow__title">広告だけに頼らない集客の柱をつくる</h3>
            <div class="wg2-flow__block">
              <span class="wg2-flow__label"><?php echo wg2_icon( 'list-checks' ); ?>やること</span>
              <p>成果の出ているテーマや訴求を広げます。一度接点を持った会社へ定期的に情報を届け、関心が高まった会社を営業へお渡しします。問い合わせの中身を見ながら、狙う相手そのものも調整します。</p>
            </div>
            <div class="wg2-flow__block">
              <span class="wg2-flow__label"><?php echo wg2_icon( 'trending-up' ); ?>見込める効果</span>
              <p>記事やSNSの投稿は、積み上がるほど入口が増えていきます。広告に使う費用を絞っても、問い合わせが途切れにくくなります。</p>
              <p>ここから先は、問い合わせの「数」だけでなく、「商談につながる質」を上げる段階に入ります。</p>
            </div>
          </li>
        </ol>

        <p class="wg2-note">
          ※上記は一般的な進み方です。業種・競合の状況・現在のサイトの状態、ご契約のプランによって前後します。<br>
          　施策の配分は毎月の打ち合わせで決めます。成果をお約束するものではありませんが、うまくいかない場合は、その都度打ち手を変えていきます。
        </p>
      </div>
    </section>

    <!-- ============ 09. 私たちについて ============ -->
    <section class="wg2-section" id="wg2-about">
      <div class="wg2-container">
        <div class="wg2-head">
          <span class="wg2-eyebrow">ABOUT US</span>
          <h2 class="wg2-title" data-section="wg2-about">マーケティングと営業を、<br class="wg2-br-sp">切り離さない</h2>
        </div>

        <div class="wg2-message">
          <figure class="wg2-message__photo">
            <img src="<?php echo esc_url( will_asset_url( 'img/page-top2-logo-bg.webp' ) ); ?>" alt="" width="754" height="383" loading="lazy" decoding="async">
          </figure>

          <div class="wg2-message__body">
          <p>BtoBマーケティングで大切なのは、問い合わせの「数」だけではありません。温度感の低い問い合わせをいくら増やしても、売上にはつながらないからです。ウィルが目指すのは、<strong>「商談につながる見込み客を生み出し、売上につなげること」</strong>です。マーケティングと営業の両方を10年以上経験してきたからこそ、<strong>集客の先にある商談・売上まで見据えて</strong>設計できます。そして、<strong>「誰に、何を、どう伝えるか」</strong>を整理し、伝わる言葉とデザインに落とし込む。<strong>「伝わる」ことで「選ばれる」マーケティング</strong>をつくる。それが、ウィルグローです。</p>
          </div>
        </div>

        <div class="wg2-members">
          <div class="wg2-member">
            <div class="wg2-member__photo">
              <img src="<?php echo esc_url( will_asset_url( 'will-grow-v2-assets/images/member-takahashi.webp' ) ); ?>" alt="高橋 竜也" width="1170" height="1165" loading="lazy" decoding="async">
            </div>
            <div>
              <h3 class="wg2-member__name">高橋 竜也<span>マーケティング戦略・実行</span></h3>
              <p class="wg2-member__text">BtoBマーケティング歴10年以上。<br>インサイドセールスチームの立ち上げとマネジメントを経験。<br>マーケティングと営業プロセスを繋いで、全体を設計します。</p>
            </div>
          </div>
          <div class="wg2-member">
            <div class="wg2-member__photo">
              <img src="<?php echo esc_url( will_asset_url( 'will-grow-v2-assets/images/member-iwata.webp' ) ); ?>" alt="岩田 あゆみ" width="1170" height="1065" loading="lazy" decoding="async">
            </div>
            <div>
              <h3 class="wg2-member__name">岩田 あゆみ<span>デザイン・ブランディング</span></h3>
              <p class="wg2-member__text">技術や品質が、初めて訪れた人に伝わるか。<br>読んでいる途中で迷わないか。<br>専門的な内容を、直感的に伝わる形に落とします。</p>
            </div>
          </div>
        </div>

        <?php if ( false ) : // 「わたしたちで実践しています」は一旦非表示（2026-11-28） ?>
        <div class="wg2-facts">
          <h3 class="wg2-facts__title"><?php echo wg2_icon( 'bar-chart' ); ?>わたしたちで実践しています</h3>
          <ul class="wg2-facts__list">
            <li><?php echo wg2_icon( 'trending-up' ); ?><span>記事の公開を始めて半年で、アクセス数 約2.5倍</span></li>
            <li><?php echo wg2_icon( 'search' ); ?><span>現在、サイト訪問の約6割が検索経由</span></li>
            <li><?php echo wg2_icon( 'mail' ); ?><span>問い合わせ導線を直した翌月、Web経由の問い合わせが2倍</span></li>
          </ul>
          <p class="wg2-facts__source">（すべて自社サイトの実数です／GA4・MAツールによる計測）</p>
        </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- ============ 10. よくあるご質問 ============ -->
    <section class="wg2-section wg2-section--pale" id="wg2-faq">
      <div class="wg2-container wg2-container--narrow">
        <div class="wg2-head">
          <span class="wg2-eyebrow">FAQ</span>
          <h2 class="wg2-title" data-section="wg2-faq">よくあるご質問</h2>
        </div>

        <div class="wg2-faq">
          <details class="wg2-faq__item">
            <summary class="wg2-faq__q">どこまでがプラン内で、どこからが別料金ですか？</summary>
            <div class="wg2-faq__a">
              <p>いまあるページに手を入れる作業はプラン内、新しくつくるものは別途お見積りのケースが多いです。</p>
              <table class="wg2-table">
                <tbody>
                  <tr><th scope="row">プラン内</th><td>記事の制作・書き直し／広告運用／SNS運用／サイト内の文章修正／問い合わせ導線の改善／フォーム改善／MAの構築・運用／計測設定</td></tr>
                  <tr><th scope="row">別途お見積り</th><td>新規ページ・LPの制作／撮影・動画／システム開発／サイトのリニューアル</td></tr>
                  <tr><th scope="row">別途ご負担</th><td>広告費（広告媒体へお支払いいただく費用）</td></tr>
                </tbody>
              </table>
              <p>実際には、御社のサイトの状態によって変わります。<br>別途お見積りとなる場合は、必ず事前に金額をお伝えし、ご了承いただいてから着手します。<br>知らないうちに費用が増えることはありません。</p>
            </div>
          </details>

          <details class="wg2-faq__item">
            <summary class="wg2-faq__q">成果が出るまで、どのくらいかかりますか？</summary>
            <div class="wg2-faq__a">
              <p>施策によって、表れる時期が違います。</p>
              <p>問い合わせ導線の改善と広告は、比較的早く効果が出ます。いまサイトに来ている方からの問い合わせを拾いやすくし、広告で新しい訪問者を呼び込むためです。</p>
              <p>SNSは、投稿を続けるうちに、少しずつ反応が積み上がっていきます。</p>
              <p>一方、記事は公開してすぐ検索の上位に出るわけではありません。評価が定まるまでに、数ヶ月かかります。ご契約から4〜6ヶ月目ごろに検索からの訪問が増えはじめ、そこから少し遅れて、問い合わせという形で表れてきます。</p>
              <p>そのため、はじめは早く効く施策で反応を取りながら、時間のかかる施策を並行して育てていきます。業種や競合の状況によって前後します。</p>
            </div>
          </details>

          <details class="wg2-faq__item">
            <summary class="wg2-faq__q">契約期間や解約の縛りはありますか？</summary>
            <div class="wg2-faq__a">
              <p>ありません。</p>
              <p>初期費用は0円、最低契約期間もありません。<br>月単位の自動更新なので、合わないと感じられた時点で終了できます。</p>
              <p>長期契約で縛らないのは、続けたいと思っていただける成果を出すことが、私たちの仕事だと考えているからです。</p>
              <p class="wg2-note">※解約をご希望の場合は、1ヶ月前までにご連絡ください</p>
            </div>
          </details>

          <details class="wg2-faq__item">
            <summary class="wg2-faq__q">社内にWebやマーケに詳しい人がいなくても大丈夫ですか？</summary>
            <div class="wg2-faq__a">
              <p>はい、問題ございません。<br>そのような会社のためにつくったサービスです。</p>
              <p>御社にお願いするのは、月に一度の打ち合わせと、事業のことを教えていただくことだけです。<br>記事を書くのも、サイトを直すのも、数字を見るのも私たちが行います。</p>
              <p>ご報告に専門用語は使いません。<br>決めていただくのは、方針だけです。</p>
              <p class="wg2-note">
                ※ライトプラン（月10万円）のみ、実行は御社で行っていただきます。<br>
                　動ける方が社内にいない場合は、スタンダードプラン以上をお選びください。
              </p>
            </div>
          </details>

          <details class="wg2-faq__item">
            <summary class="wg2-faq__q">いまお願いしている会社で、成果が出ていません。何か変わりますか？</summary>
            <div class="wg2-faq__a">
              <p>まず、うまくいっていない原因を確かめるところから始めます。</p>
              <p>成果が出ない理由は、いくつかに分かれます。<br>狙う相手や言葉がずれている。実行が途中で止まっている。<br>そもそも何が起きているかを測れていない。<br>サイトの構造そのものに問題がある。</p>
              <p>原因が分からないまま依頼先だけを変えても、同じことが繰り返されます。</p>
              <p class="wg2-faq__strong">まずは無料診断からお試しください</p>
              <p>3つの質問に答えるだけ、約1分です。<br>いまの取り組みのどこに課題がありそうかを整理して、レポートをお送りします。</p>
              <p>費用はかかりません。<br>そのまま切り替えを検討する必要もありません。</p>
              <p>もう少し詳しく見てほしいという場合は、無料相談で実際のサイトを拝見してお伝えします。<br>その時点で私たちに向かないと判断した場合は、正直にそう申し上げます。</p>
              <p><a href="<?php echo esc_url( $wg2_diagnosis_url ); ?>" data-cta-type="diagnosis" data-cta-position="faq-q6">無料診断へ<?php echo wg2_icon( 'arrow-right' ); ?></a></p>
              <p class="wg2-faq__strong">ご依頼いただいた場合も、進め方は毎月見直します</p>
              <p>方針を決めて終わりにはしません。<br>毎月、何が起きたかをご報告し、効いていない施策は切り替えます。<br>3ヶ月ごとには、方向そのものを見直します。</p>
              <p>契約の縛りもありませんので、合わないと感じられた時点で終了していただけます。</p>
            </div>
          </details>

          <details class="wg2-faq__item">
            <summary class="wg2-faq__q">もし成果が出なかったら、どうなりますか？</summary>
            <div class="wg2-faq__a">
              <p>成果をお約束することはできません。</p>
              <p>私たちがお約束するのは、成果が出るまで打ち手を変え続けることです。</p>
              <p>毎月、何をして何が起きたかをご報告します。<br>3ヶ月ごとに分析をまとめ、方向そのものを見直すこともあります。<br>効いていない施策を、そのまま続けることはありません。</p>
              <p>そのうえで、投資に見合わないと私たちが判断した場合は、その旨も正直にお伝えします。<br>契約の縛りはありませんので、いつでも終了していただけます。</p>
            </div>
          </details>
        </div>
      </div>
    </section>

    <!-- ============ 11. お問い合わせ ============ -->
    <section class="wg2-section" id="wg2-contact">
      <div class="wg2-container">
        <div class="wg2-head">
          <span class="wg2-eyebrow">CONTACT</span>
          <h2 class="wg2-title" data-section="wg2-contact">お問い合わせ</h2>
        </div>


        <div class="wg2-form">
          <!-- HubSpot 埋め込みフォーム -->
          <div class="hs-form-frame" data-region="na2" data-form-id="0c0451c8-6e90-4f30-a2ec-7e6f83ec71fc" data-portal-id="48153453"></div>
        </div>

        <!-- TODO(未確定): フッター直前の資料ダウンロード導線は設置可否が未判断のため保留 -->
      </div>
    </section>

    <!-- ============ 活用例モーダル ============ -->
      <dialog class="wg2-modal" id="wg2-modal-design" aria-labelledby="wg2-modal-design-title">
        <div class="wg2-modal__inner">
          <div class="wg2-modal__head">
            <h3 class="wg2-modal__title" id="wg2-modal-design-title"><?php echo wg2_icon( 'clipboard' ); ?>ライトプラン｜月10万円</h3>
            <button type="button" class="wg2-modal__close" data-wg2-modal-close aria-label="閉じる"><?php echo wg2_icon( 'close' ); ?></button>
          </div>
          <div class="wg2-modal__body wg2-choose__body">
                  <h4 class="wg2-choose__subtitle">こんな会社に向いています</h4>
                  <ul class="wg2-checkitems">
                    <li>社内に、Webを触れる人・動ける人がいる</li>
                    <li>ホームページはあるが、成果が出ているのか分からない</li>
                    <li>何から手をつけるべきか、順番を知りたい</li>
                    <li>大きな予算を決める前に、まず現状を確かめたい</li>
                  </ul>

                  <h4 class="wg2-choose__subtitle">使い方のイメージ</h4>
                  <div class="wg2-choose__flow">
                    <p>まず、御社のホームページと同業他社のサイトを調べ、いま何が起きているのかを整理します。</p>
                    <p>そのうえで、「どんな会社が、どんな言葉で探しているか」を洗い出し、打つべき手を、効果の大きさと手間の両面から順番に並べます。</p>
                    <p>最後に「どのテーマを、どの順番で書くべきか」を一覧にしてお渡しします。</p>
                    <p>月に一度の打ち合わせで、進め方のご質問にもお答えします。</p>
                  </div>
                  <p class="wg2-note">
                    ※実際に手を動かすのは御社です。お渡しした一覧に沿って、社内で進めていただく形になります。<br>
                    　動かす方がいない場合は、次のプランをご覧ください。
                  </p>
          </div>
        </div>
      </dialog>

      <dialog class="wg2-modal" id="wg2-modal-inquiry" aria-labelledby="wg2-modal-inquiry-title">
        <div class="wg2-modal__inner">
          <div class="wg2-modal__head">
            <h3 class="wg2-modal__title" id="wg2-modal-inquiry-title"><?php echo wg2_icon( 'mail' ); ?>スタンダードプラン｜月30万円</h3>
            <button type="button" class="wg2-modal__close" data-wg2-modal-close aria-label="閉じる"><?php echo wg2_icon( 'close' ); ?></button>
          </div>
          <div class="wg2-modal__body wg2-choose__body">
                  <h4 class="wg2-choose__subtitle">こんな会社に向いています</h4>
                  <ul class="wg2-checkitems">
                    <li>新規のお客様を、紹介と展示会以外からも増やしたい</li>
                    <li>やるべきことは何となく分かるが、動ける人が社内にいない</li>
                    <li>営業は動けている。会える相手の数が足りない</li>
                    <li>ホームページから問い合わせが、ほとんど来ていない</li>
                  </ul>

                  <h4 class="wg2-choose__subtitle">月40時間でできることの目安</h4>
                  <ul class="wg2-hours">
                    <li class="wg2-hours__item">
                      <div class="wg2-hours__text">
                        <p class="wg2-hours__name">SNS運用（Instagramなど）</p>
                        <p class="wg2-hours__desc">投稿3本（フィード・リール）の企画・制作・投稿、反応の分析</p>
                      </div>
                      <p class="wg2-hours__time">約<strong>16</strong>時間</p>
                    </li>
                    <li class="wg2-hours__item">
                      <div class="wg2-hours__text">
                        <p class="wg2-hours__name">広告運用</p>
                        <p class="wg2-hours__desc">Meta・リスティング広告の設定・改善、週次の確認</p>
                      </div>
                      <p class="wg2-hours__time">約<strong>10</strong>時間</p>
                    </li>
                    <li class="wg2-hours__item">
                      <div class="wg2-hours__text">
                        <p class="wg2-hours__name">SEOコンテンツ制作</p>
                        <p class="wg2-hours__desc">業種別ページまたは記事1本の企画・キーワード設計・構成設計・執筆・公開後の分析</p>
                      </div>
                      <p class="wg2-hours__time">約<strong>4</strong>時間</p>
                    </li>
                    <li class="wg2-hours__item">
                      <div class="wg2-hours__text">
                        <p class="wg2-hours__name">クリエイティブ制作</p>
                        <p class="wg2-hours__desc">広告バナー・SNS用画像などの制作</p>
                      </div>
                      <p class="wg2-hours__time">約<strong>5</strong>時間</p>
                    </li>
                    <li class="wg2-hours__item">
                      <div class="wg2-hours__text">
                        <p class="wg2-hours__name">Webサイトの導線改善</p>
                        <p class="wg2-hours__desc">CTA・フォーム・内部リンクの改善、文言の修正</p>
                      </div>
                      <p class="wg2-hours__time">約<strong>5</strong>時間</p>
                    </li>
                  </ul>
                  <p class="wg2-note">
                    ※上記は配分の一例です。実際の配分は、毎月はじめの打ち合わせで御社と決めます。<br>
                    　サイトと各施策の分析、翌月の改善案・施策のご提案、月次の打ち合わせは全プラン共通の業務のため、稼働時間の目安には含みません。
                  </p>
          </div>
        </div>
      </dialog>

      <dialog class="wg2-modal" id="wg2-modal-meeting" aria-labelledby="wg2-modal-meeting-title">
        <div class="wg2-modal__inner">
          <div class="wg2-modal__head">
            <h3 class="wg2-modal__title" id="wg2-modal-meeting-title"><?php echo wg2_icon( 'briefcase' ); ?>プレミアムプラン｜月50万円</h3>
            <button type="button" class="wg2-modal__close" data-wg2-modal-close aria-label="閉じる"><?php echo wg2_icon( 'close' ); ?></button>
          </div>
          <div class="wg2-modal__body wg2-choose__body">
                  <h4 class="wg2-choose__subtitle">こんな会社に向いています</h4>
                  <ul class="wg2-checkitems">
                    <li>問い合わせは来ている。でも受注につながっていない</li>
                    <li>過去に名刺交換した会社が、そのままになっている</li>
                    <li>検討期間が長く、一度断られたきり連絡が途切れてしまう</li>
                    <li>営業の人数は増やせない。会う相手の質を上げたい</li>
                  </ul>

                  <h4 class="wg2-choose__subtitle">月80時間でできることの目安</h4>
                  <ul class="wg2-hours">
                    <li class="wg2-hours__item">
                      <div class="wg2-hours__text">
                        <p class="wg2-hours__name">スタンダードプランの内容</p>
                        <p class="wg2-hours__desc">SNS・広告・SEOコンテンツ制作・クリエイティブ・導線改善</p>
                      </div>
                      <p class="wg2-hours__time">約<strong>40</strong>時間</p>
                    </li>
                    <li class="wg2-hours__item">
                      <div class="wg2-hours__text">
                        <p class="wg2-hours__name">法人向けの追客メール</p>
                        <p class="wg2-hours__desc">配信設計、月2本の文面作成、反応の確認、営業へのお渡し</p>
                      </div>
                      <p class="wg2-hours__time">約<strong>15</strong>時間</p>
                    </li>
                    <li class="wg2-hours__item">
                      <div class="wg2-hours__text">
                        <p class="wg2-hours__name">メールマガジン・LINE配信</p>
                        <p class="wg2-hours__desc">月2〜4本の企画・制作・配信・分析</p>
                      </div>
                      <p class="wg2-hours__time">約<strong>15</strong>時間</p>
                    </li>
                    <li class="wg2-hours__item">
                      <div class="wg2-hours__text">
                        <p class="wg2-hours__name">SEO・SNS・導線改善の増量</p>
                        <p class="wg2-hours__desc">記事を月2本（企画・設計・執筆・分析を含む）、投稿を月5本に。導線改善の範囲も広げます</p>
                      </div>
                      <p class="wg2-hours__time">約<strong>10</strong>時間</p>
                    </li>
                  </ul>
                  <p class="wg2-note">
                    ※上記は配分の一例です。実際の配分は、毎月はじめの打ち合わせで御社と決めます。<br>
                    　サイトと各施策の分析、翌月の改善案・施策のご提案、月次の打ち合わせは全プラン共通の業務のため、稼働時間の目安には含みません。
                  </p>
          </div>
        </div>
      </dialog>

  </main>

  <!-- ============ フッター（コーポレートサイト共通） ============ -->
  <?php get_template_part( 'template-parts/footer-common' ); ?>

  <!-- ============ 追従CTA（SP=下部固定／PC=右下） ============ -->
  <div class="wg2-sticky" id="wg2Sticky">
    <button class="wg2-sticky__close" id="wg2StickyClose" type="button" aria-label="閉じる">×</button>
    <p class="wg2-sticky__title"><?php echo wg2_icon( 'clipboard' ); ?><span>3問に答えるだけ。<br>無料でレポートをお送りします</span></p>
    <p class="wg2-sticky__text">所要時間は約1分です。ホームページへの集客、サイト内の導線、問い合わせの受け皿という3点を見て、どこに手をつけるべきかをまとめます。</p>
    <ul class="wg2-sticky__features">
      <li>全3問</li>
      <li>約1分</li>
      <li>費用なし</li>
    </ul>
    <a href="<?php echo esc_url( home_url( '/diagnosis/' ) ); ?>" class="wg2-btn wg2-btn--primary wg2-btn--block" data-cta-type="diagnosis" data-cta-position="sticky" target="_blank" rel="noopener noreferrer">無料診断を試す（約1分）<?php echo wg2_icon( 'arrow-right' ); ?></a>
  </div>

  <!-- HubSpot 埋め込みフォーム -->
  <script src="https://js-na2.hsforms.net/forms/embed/48153453.js" defer></script>
  <script src="<?php echo esc_url( will_asset_url( 'will-grow-v2-assets/js/main.js' ) ); ?>" defer></script>
  <?php wp_footer(); ?>
</body>
</html>
