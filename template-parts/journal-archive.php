<?php
/**
 * Luxury Market Insights archive.
 *
 * @package JXM
 */

$journal_url  = jxm_journal_url();
$categories   = jxm_journal_categories();
$current_term = is_category() ? get_queried_object_id() : 0;
$pill_base    = 'inline-flex items-center rounded-full px-5 text-sm font-medium transition-colors duration-300';
$pill_active  = 'bg-primary py-2 text-white';
$pill_idle    = 'border border-gray-200 py-[9px] text-gray-600 hover:border-primary hover:text-primary';
?>
<main>
	<section class="bg-secondary py-16 lg:py-20">
		<div class="container mx-auto flex flex-col items-center gap-3 text-center">
			<p class="text-sm font-semibold uppercase tracking-[1.4px] text-accent">
				<?php esc_html_e( 'The Journal', 'jxm' ); ?>
			</p>
			<h1 class="font-serif text-4xl leading-none text-primary lg:text-5xl lg:leading-[48px]">
				<?php esc_html_e( 'Luxury Market Insights', 'jxm' ); ?>
			</h1>
			<p class="max-w-2xl pt-1 text-lg font-light leading-7 text-gray-600">
				<?php esc_html_e( "Data-driven analysis, design inspiration, and lifestyle guides for South Florida's most discerning buyers and sellers.", 'jxm' ); ?>
			</p>
		</div>
	</section>

	<nav class="border-b border-gray-100" aria-label="<?php esc_attr_e( 'Article categories', 'jxm' ); ?>">
		<div class="container mx-auto flex flex-wrap items-center justify-center gap-3 py-10">
			<a
				class="<?php echo esc_attr( $pill_base . ' ' . ( is_home() ? $pill_active : $pill_idle ) ); ?>"
				href="<?php echo esc_url( $journal_url ); ?>"
				<?php echo is_home() ? 'aria-current="page"' : ''; ?>
			>
				<?php esc_html_e( 'All Articles', 'jxm' ); ?>
			</a>
			<?php foreach ( $categories as $category ) : ?>
				<?php $is_current = (int) $current_term === (int) $category->term_id; ?>
				<a
					class="<?php echo esc_attr( $pill_base . ' ' . ( $is_current ? $pill_active : $pill_idle ) ); ?>"
					href="<?php echo esc_url( get_category_link( $category ) ); ?>"
					<?php echo $is_current ? 'aria-current="page"' : ''; ?>
				>
					<?php echo esc_html( $category->name ); ?>
				</a>
			<?php endforeach; ?>
		</div>
	</nav>

	<section class="container mx-auto flex flex-col gap-14 pb-14 pt-10 lg:gap-16 lg:pt-14">
		<?php if ( have_posts() ) : ?>
			<?php if ( ! is_paged() ) : ?>
				<?php
				the_post();
				get_template_part( 'template-parts/content', 'journal-featured' );
				?>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>
				<div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-3">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'journal-card' );
					endwhile;
					?>
				</div>
			<?php endif; ?>

			<?php
			the_posts_pagination(
				array(
					'class'      => 'pagination journal-pagination',
					'mid_size'   => 1,
					'prev_text'  => '<img src="' . esc_url( jxm_asset( 'images/journal-chevron-left.svg' ) ) . '" alt="' . esc_attr__( 'Previous page', 'jxm' ) . '" width="7.5" height="12" decoding="async">',
					'next_text'  => '<img src="' . esc_url( jxm_asset( 'images/journal-chevron-right.svg' ) ) . '" alt="' . esc_attr__( 'Next page', 'jxm' ) . '" width="7.5" height="12" decoding="async">',
					'aria_label' => __( 'Articles', 'jxm' ),
				)
			);
			?>
		<?php else : ?>
			<p class="py-16 text-center text-base text-gray-500">
				<?php esc_html_e( 'No articles have been published in this category yet.', 'jxm' ); ?>
			</p>
		<?php endif; ?>
	</section>

	<?php get_template_part( 'template-parts/journal', 'newsletter' ); ?>
</main>
