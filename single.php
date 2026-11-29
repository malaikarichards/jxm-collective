<?php
/**
 * Single journal article.
 *
 * @package JXM
 */

get_header();

while ( have_posts() ) :
	the_post();

	$category   = jxm_journal_category_name();
	$permalink  = get_permalink();
	$share_url  = rawurlencode( $permalink );
	$share_text = rawurlencode( get_the_title() );
	$tags       = get_the_tags();
	$author_src = jxm_asset( 'images/journal-author.png' );
	$related    = new WP_Query(
		array(
			'post_type'           => 'post',
			'posts_per_page'      => 3,
			'post__not_in'        => array( get_the_ID() ),
			'ignore_sticky_posts' => true,
			'category__in'        => wp_get_post_categories( get_the_ID() ),
		)
	);

	if ( ! $related->have_posts() ) {
		$related = new WP_Query(
			array(
				'post_type'           => 'post',
				'posts_per_page'      => 3,
				'post__not_in'        => array( get_the_ID() ),
				'ignore_sticky_posts' => true,
			)
		);
	}
	?>
<main>
	<nav class="mx-auto flex w-full max-w-3xl flex-wrap items-center gap-x-2 px-5 pt-8 text-xs leading-4 text-gray-400 lg:px-8" aria-label="<?php esc_attr_e( 'Breadcrumb', 'jxm' ); ?>">
		<a class="hover:text-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'jxm' ); ?></a>
		<span aria-hidden="true">/</span>
		<a class="hover:text-primary" href="<?php echo esc_url( jxm_journal_url() ); ?>"><?php esc_html_e( 'Blog', 'jxm' ); ?></a>
		<span aria-hidden="true">/</span>
		<span class="text-gray-600"><?php the_title(); ?></span>
	</nav>

	<header class="mx-auto flex w-full max-w-3xl flex-col gap-5 px-5 pb-10 pt-10 lg:px-8">
		<?php if ( $category ) : ?>
			<p class="text-xs font-semibold uppercase tracking-[1.2px] text-accent"><?php echo esc_html( $category ); ?></p>
		<?php endif; ?>

		<h1 class="font-serif text-4xl font-normal leading-none text-primary lg:text-5xl lg:leading-[48px]"><?php the_title(); ?></h1>

		<div class="flex flex-wrap items-center gap-4 border-b border-gray-100 pb-8">
			<img
				src="<?php echo esc_url( $author_src ); ?>"
				alt="<?php esc_attr_e( 'JXM Collective', 'jxm' ); ?>"
				width="48"
				height="48"
				class="size-12 rounded-full object-cover"
			>
			<div>
				<p class="text-sm font-semibold leading-5 text-primary"><?php esc_html_e( 'JXM Collective', 'jxm' ); ?></p>
				<p class="text-xs leading-4 text-gray-400">
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></time>
					<span aria-hidden="true"> · </span>
					<?php echo esc_html( jxm_reading_time() ); ?>
				</p>
			</div>
			<div class="ml-auto flex items-center gap-3 text-gray-400">
				<button type="button" class="journal-share inline-flex py-1" data-copy-url="<?php echo esc_url( $permalink ); ?>" aria-label="<?php esc_attr_e( 'Copy link', 'jxm' ); ?>">
					<?php jxm_journal_icon( 'journal-share-link.svg', '15.4688', '15.4688' ); ?>
				</button>
				<a class="inline-flex py-1" href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $share_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on Facebook', 'jxm' ); ?>">
					<?php jxm_journal_icon( 'journal-share-facebook.svg', '10', '16' ); ?>
				</a>
				<a class="inline-flex py-1" href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . $share_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on LinkedIn', 'jxm' ); ?>">
					<?php jxm_journal_icon( 'journal-share-linkedin.svg', '14', '16' ); ?>
				</a>
				<a class="inline-flex py-1" href="<?php echo esc_url( 'https://twitter.com/intent/tweet?url=' . $share_url . '&text=' . $share_text ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on X', 'jxm' ); ?>">
					<?php jxm_journal_icon( 'journal-share-x.svg', '20', '16' ); ?>
				</a>
			</div>
		</div>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="mx-auto h-[280px] w-full max-w-[960px] overflow-hidden rounded-sm px-5 sm:h-[420px] lg:px-0">
			<?php the_post_thumbnail( 'full', array( 'class' => 'h-full w-full object-cover' ) ); ?>
		</div>
	<?php endif; ?>

	<div class="mx-auto flex w-full max-w-3xl flex-col gap-10 px-5 py-14 lg:px-8">
		<div class="journal-entry entry-content">
			<?php the_content(); ?>
		</div>

		<?php if ( $tags ) : ?>
			<ul class="flex flex-wrap gap-2 border-t border-gray-100 pt-8">
				<?php foreach ( $tags as $tag ) : ?>
					<li>
						<a class="inline-flex rounded-full bg-secondary px-4 py-1.5 text-xs font-medium leading-4 text-primary" href="<?php echo esc_url( get_tag_link( $tag ) ); ?>">
							<?php echo esc_html( $tag->name ); ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<aside class="flex flex-col items-start gap-6 rounded-sm bg-secondary p-8 sm:flex-row sm:items-center">
			<img
				src="<?php echo esc_url( $author_src ); ?>"
				alt="<?php esc_attr_e( 'JXM Collective', 'jxm' ); ?>"
				width="80"
				height="80"
				class="size-20 shrink-0 rounded-full object-cover"
			>
			<div>
				<p class="font-serif text-lg leading-7 text-primary"><?php esc_html_e( 'Written by JXM Collective', 'jxm' ); ?></p>
				<p class="mt-1 max-w-xl text-sm leading-[22.75px] text-gray-600">
					<?php esc_html_e( 'A husband-and-wife luxury real estate team affiliated with The Luxury Home Team, specializing in waterfront estates across Fort Lauderdale, Boca Raton, and Palm Beach.', 'jxm' ); ?>
				</p>
			</div>
		</aside>
	</div>

	<?php if ( $related->have_posts() ) : ?>
		<section class="bg-secondary px-5 py-16 lg:py-20">
			<div class="mx-auto flex w-full max-w-7xl flex-col gap-10">
				<h2 class="font-serif text-[30px] font-normal leading-9 text-primary"><?php esc_html_e( 'Continue Reading', 'jxm' ); ?></h2>
				<div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
					<?php
					while ( $related->have_posts() ) :
						$related->the_post();
						$related_category = jxm_journal_category_name();
						?>
						<a class="flex min-w-0 flex-col overflow-hidden rounded-sm bg-white shadow-soft" href="<?php the_permalink(); ?>">
							<div class="aspect-video overflow-hidden">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'jxm-card', array( 'class' => 'h-full w-full object-cover' ) ); ?>
								<?php else : ?>
									<div class="h-full w-full bg-white" aria-hidden="true"></div>
								<?php endif; ?>
							</div>
							<div class="flex flex-col gap-2.5 px-5 pb-5 pt-6">
								<?php if ( $related_category ) : ?>
									<p class="text-xs font-semibold uppercase tracking-[1.2px] text-accent"><?php echo esc_html( $related_category ); ?></p>
								<?php endif; ?>
								<h3 class="font-serif text-base font-normal leading-[22px] text-primary"><?php the_title(); ?></h3>
							</div>
						</a>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>
<script>
	document.querySelectorAll('[data-copy-url]').forEach((button) => {
		button.addEventListener('click', async () => {
			const url = button.getAttribute('data-copy-url');
			try {
				await navigator.clipboard.writeText(url);
				button.setAttribute('aria-label', '<?php echo esc_js( __( 'Link copied', 'jxm' ) ); ?>');
			} catch (error) {
				window.prompt('<?php echo esc_js( __( 'Copy this link', 'jxm' ) ); ?>', url);
			}
		});
	});
</script>
	<?php
endwhile;

get_footer();
