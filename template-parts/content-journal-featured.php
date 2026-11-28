<?php
/**
 * Featured article on the journal archive.
 *
 * @package JXM
 */

$category = jxm_journal_category_name();
$excerpt  = wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 36 );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'overflow-hidden rounded-sm bg-secondary' ); ?>>
	<a href="<?php the_permalink(); ?>" class="group flex flex-col focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent lg:flex-row lg:items-stretch lg:gap-10">
		<div class="h-64 overflow-hidden lg:h-[380px] lg:min-h-[380px] lg:flex-1">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php
				the_post_thumbnail(
					'large',
					array(
						'class' => 'h-full w-full object-cover',
					)
				);
				?>
			<?php else : ?>
				<div class="h-full w-full bg-primary/10" aria-hidden="true"></div>
			<?php endif; ?>
		</div>

		<div class="flex flex-1 flex-col justify-center gap-4 px-8 py-10 lg:px-10">
			<p class="text-xs font-semibold uppercase tracking-[1.2px] text-accent">
				<?php
				if ( $category ) {
					echo esc_html(
						sprintf(
							/* translators: %s: article category name. */
							__( 'Featured · %s', 'jxm' ),
							$category
						)
					);
				} else {
					esc_html_e( 'Featured', 'jxm' );
				}
				?>
			</p>

			<h2 class="font-serif text-[30px] leading-[1.375] text-primary transition-colors duration-300 group-hover:text-accent">
				<?php the_title(); ?>
			</h2>

			<?php if ( $excerpt ) : ?>
				<p class="text-base leading-6 text-gray-600"><?php echo esc_html( $excerpt ); ?></p>
			<?php endif; ?>

			<p class="flex flex-wrap items-center gap-4 pt-2 text-sm text-gray-500">
				<span class="inline-flex items-center gap-1">
					<?php jxm_journal_icon( 'journal-calendar.svg', '12.25', '14' ); ?>
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
						<?php echo esc_html( get_the_date( 'M j, Y' ) ); ?>
					</time>
				</span>
				<span class="inline-flex items-center gap-1">
					<?php jxm_journal_icon( 'journal-clock.svg', '14', '14' ); ?>
					<?php echo esc_html( jxm_reading_time() ); ?>
				</span>
			</p>
		</div>
	</a>
</article>
