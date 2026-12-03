<?php
/**
 * 検索結果（/?s=語）
 *
 * ブログ記事の検索（/?s=語&post_type=post・記事一覧の入力欄から来る）だけを記事カードで出す。
 * それ以外の検索は、search.php が無かったときと同じ index.php の出し方のまま（ブログの外の動きを変えない）。
 * 設計は will-site-system の docs/pages/blog-list-design.md §7。結果ページは noindex（inc/seo/context.php）。
 *
 * @package will-corp
 */

if ( ! will_blog_is_post_search() ) {
	require get_template_directory() . '/index.php';
	return;
}

get_header();

global $wp_query;
$will_blog_found = (int) $wp_query->found_posts;

get_template_part( 'template-parts/page-hero', null, [
	'en'    => 'BLOG',
	'title' => '記事の検索結果',
	'lead'  => sprintf( '“%s” の検索結果（%d件）', esc_html( get_search_query( false ) ), $will_blog_found ),
] );
?>

<section class="blog-archive">
	<div class="blog-container">
		<?php will_blog_category_nav( -1 ); ?>
		<?php will_blog_search_form(); ?>

		<?php if ( have_posts() ) : ?>
			<div class="blog-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					will_blog_card( get_post() );
				endwhile;
				?>
			</div>
			<?php get_template_part( 'template-parts/blog-pagination' ); ?>
		<?php else : ?>
			<p class="blog-empty">“<?php echo esc_html( get_search_query( false ) ); ?>” に当てはまる記事は見つかりませんでした。<br>言葉を変えて探すか、下の記事やカテゴリからお探しください。</p>
			<?php $will_blog_fallback = will_blog_fallback_posts( 6 ); ?>
			<?php if ( $will_blog_fallback ) : ?>
				<h2 class="blog-search__sub">よく読まれている記事</h2>
				<div class="blog-grid">
					<?php
					foreach ( $will_blog_fallback as $will_blog_post ) {
						will_blog_card( $will_blog_post );
					}
					?>
				</div>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
