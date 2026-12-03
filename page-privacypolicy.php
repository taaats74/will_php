<?php
/**
 * Template Name: Privacy Policy
 * Template Post Type: page
 *
 * プライバシーポリシーページ。
 * 本文はテンプレート内に直書き(WP 管理画面ではなくこのファイルで管理)。
 *
 * - header + footer + template-parts/page-hero
 * - トンマナ: page-service-* / page-contact 準拠(Zen Kaku Gothic + 共通余白)
 *
 * @package will-corp
 */
get_header();
?>

<?php
get_template_part( 'template-parts/page-hero', null, [
  'en'    => 'PRIVACY POLICY',
  'title' => 'プライバシーポリシー',
] );
?>

<section class="page-privacypolicy">
  <div class="container">
    <div class="page-privacypolicy__inner">

      <p>合同会社ウィルは、弊社が提供するサービスにおける、お客様の個人情報の取扱いについて、以下のとおりプライバシーポリシーを定めます。</p>

      <h2>第1条(個人情報の取得について)</h2>
      <p>当人は、偽りその他不正の手段によらず適正に個人情報を取得致します。</p>

      <h2>第2条(個人情報の利用について)</h2>
      <p>当人は、偽りその他不正の手段によらず適正に個人情報を取得致します。<br>以下に定めのない目的で個人情報を利用する場合、あらかじめご本人の同意を得た上で行ないます。</p>
      <ul>
        <li>お見積のご依頼・ご相談に対する回答及び資料送付</li>
        <li>ご発注いただきました制作物の作成及びそれに付随する業務</li>
        <li>当人が運営するwebサイトから送信された個人情報や閲覧したwebサイト等のデータ分析および営業活動を通じて入手した名刺情報を利用したセミナー情報、各種商品・サービスに関する情報提供</li>
      </ul>

      <h2>第3条(個人情報の安全管理について)</h2>
      <p>当人は、取り扱う個人情報の漏洩、滅失またはき損の防止その他の個人情報の安全管理のために必要かつ適切な措置を講じます。</p>

      <h2>第4条(個人情報の委託について)</h2>
      <p>当人は、個人情報の取り扱いの全部または一部を第三者に委託する場合は、当該第三者について厳正な調査を行い取り扱いを委託された個人情報の安全管理が図られるよう当該第三者に対する必要かつ適切な監督を行います。<br>また、コンサルティング、プライバシーマーク申請、ISMS申請業務におきまして第三者と共同して業務を遂行する場合に個人情報の取り扱いを委託する場合があります。</p>

      <h2>第5条(個人情報の第三者提供について)</h2>
      <p>当人は、個人情報保護法等の法令に定めのある場合を除き、個人情報をあらかじめご本人の同意を得ることなく、第三者に提供致しません。</p>

      <h2>第6条(個人情報の開示・訂正等について)</h2>
      <p>当人は、ご本人から自己の個人情報についての開示の請求がある場合、速やかに開示を致します。その際、ご本人であることが確認できない場合には、開示に応じません。<br>個人情報の内容に誤りがあり、ご本人から訂正・追加・削除の請求がある場合、調査の上、速やかにこれらの請求に対応致します。その際、ご本人であることが確認できない場合には、これらの請求に応じません。<br>当人の個人情報の取り扱いにつきまして、上記の請求・お問い合わせ等ございましたら、下記までご連絡くださいますようお願い申し上げます。</p>
      <p>【連絡先】<br>E-mail:info@will-corp.co.jp</p>

      <h2>第7条(個人情報の利用停止等)</h2>
      <p>当人は、本人から、個人情報が、利用目的の範囲を超えて取り扱われているという理由、または不正の手段により取得されたものであるという理由により、その利用の停止または消去(以下、「利用停止等」といいます。)を求められた場合には、遅滞なく必要な調査を行い、請求に応じる必要があると判断した場合には、遅滞なく、当該個人情報の利用停止等を行います。<br>ただし、利用停止等に多額の費用を有する場合その他利用停止等を行うことが困難な場合であって、ユーザーの権利利益を保護するために必要なこれに代わるべき措置をとれる場合は、この代替策を講じるものとします。<br>当人は、前項の規定に基づき利用停止等を行った場合、または利用停止等を行わない旨の決定をしたときは、遅滞なく、これをユーザーに通知します。</p>

      <h2>第8条(Cookie等の利用およびアクセス解析・広告配信について)</h2>
      <p>1. 当人のウェブサイトでは、サイトの利用状況の把握、サービスの改善、広告の配信と効果の測定のため、Cookie(クッキー)およびこれに類する技術(ピクセルタグ等)を利用しています。これにより取得する情報には、閲覧したページ、閲覧日時、参照元、ご利用の端末・ブラウザの種類、IPアドレス等が含まれます。これらの情報だけで特定の個人を識別することはありません。</p>
      <p>2. 当人は、次の外部事業者のツールを利用しています。各ツールにより、上記の情報が各事業者に送信され、各事業者のプライバシーポリシーに従って取り扱われます。</p>
      <ul>
        <li>Google LLC が提供する「Google アナリティクス」「Google タグマネージャー」</li>
        <li>HubSpot, Inc. が提供する「HubSpot」</li>
        <li>Meta Platforms, Inc. が提供する「Meta ピクセル」(Facebook・Instagram 等での広告の配信および効果の測定に利用します)</li>
      </ul>
      <p>3. 各事業者による情報の取扱いについては、以下をご確認ください。</p>
      <ul>
        <li>Google:<a href="https://policies.google.com/technologies/partner-sites" target="_blank" rel="noopener">https://policies.google.com/technologies/partner-sites</a></li>
        <li>HubSpot:<a href="https://legal.hubspot.com/privacy-policy" target="_blank" rel="noopener">https://legal.hubspot.com/privacy-policy</a></li>
        <li>Meta:<a href="https://www.facebook.com/privacy/policy/" target="_blank" rel="noopener">https://www.facebook.com/privacy/policy/</a></li>
      </ul>
      <p>4. Cookie の利用は、ブラウザの設定により拒否または削除することができます。また、以下の方法で各ツールによる情報の利用を停止することができます。なお、Cookie を無効にした場合、本サイトの一部の機能がご利用いただけない場合があります。</p>
      <ul>
        <li>Google アナリティクス:Google アナリティクス オプトアウト アドオン(<a href="https://tools.google.com/dlpage/gaoptout" target="_blank" rel="noopener">https://tools.google.com/dlpage/gaoptout</a>)</li>
        <li>Google の広告:マイ アド センター(<a href="https://myadcenter.google.com/" target="_blank" rel="noopener">https://myadcenter.google.com/</a>)</li>
        <li>Meta の広告:他のビジネスからのアクティビティ情報に基づく表示の調整(<a href="https://www.facebook.com/help/568137493302217" target="_blank" rel="noopener">https://www.facebook.com/help/568137493302217</a>)</li>
      </ul>

      <h2>第9条(本方針の変更)</h2>
      <p>本方針の内容は変更されることがあります。<br>変更後の本方針については、当人が別途定める場合を除いて、当サイトに掲載した時から効力を生じるものとします。</p>

      <h2>第10条(お問い合わせ窓口)</h2>
      <p>本ポリシーに関するお問い合わせは、下記の窓口までお願いいたします。</p>

      <div class="corp-info">
        <p>住所:〒812-0011 福岡県福岡市博多区博多駅前1丁目23番2号ParkFront博多駅前1丁目5F-B</p>
        <p>社名:合同会社ウィル</p>
        <p>代表:高橋竜也 岩田あゆみ</p>
        <p>Eメールアドレス:info@will-corp.co.jp</p>
      </div>

      <p class="page-privacypolicy__close">以上</p>

    </div>
  </div>
</section>

<?php get_footer(); ?>
