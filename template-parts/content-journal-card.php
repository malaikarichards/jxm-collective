<?php
/**
 * Journal archive card.
 *
 * @package JXM
 */

$category = jxm_journal_category_name();
$excerpt  = wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 28 );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'min-w-0' ); ?>>
	<a href="<?php the_permalink(); ?>" class="group flex flex-col gap-[5.5px] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent">
		<div class="aspect-video overflow-hidden rounded-sm">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php
				the_post_thumbnail(
					'jxm-card',
					array(
						'class' => 'h-full w-full object-cover',
					)
				);
				?>
			<?php else : ?>
				<div class="h-full w-full bg-secondary" aria-hidden="true"></div>
			<?php endif; ?>
		</div>

		<?php if ( $category ) : ?>
			<p class="text-xs font-semibold uppercase tracking-[1.2px] text-accent"><?php echo esc_html( $category ); ?></p>
		<?php endif; ?>

		<h3 class="pt-3 font-serif text-xl leading-[27.5px] text-primary transition-colors duration-300 group-hover:text-accent">
			<?php the_title(); ?>
		</h3>

		<?php if ( $excerpt ) : ?>
			<p class="line-clamp-2 pt-2.5 text-sm leading-5 text-gray-500"><?php echo esc_html( $excerpt ); ?></p>
		<?php endif; ?>

		<p class="flex items-center gap-4 pt-2.5 text-xs text-gray-400">
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
				<?php echo esc_html( get_the_date( 'M j, Y' ) ); ?>
			</time>
			<span aria-hidden="true">&middot;</span>
			<span><?php echo esc_html( jxm_reading_time() ); ?></span>
		</p>
	</a>
</article>
