<?php
/**
 * Template Name: Home Valuation
 *
 * Complimentary home valuation landing page.
 *
 * @package JXM
 */

get_header( 'valuation' );

$val     = 'images/valuation/';
$star_lg = jxm_asset( $val . 'icon-star-lg.svg' );
$arrow    = jxm_asset( $val . 'icon-arrow.svg' );
?>

<main>
	<section class="relative overflow-hidden" aria-labelledby="valuation-heading">
		<img
			src="<?php echo esc_url( jxm_asset( $val . 'hero.png' ) ); ?>"
			alt=""
			class="absolute inset-0 h-full w-full object-cover object-center"
			fetchpriority="high"
		>
		<div class="absolute inset-0 bg-gradient-to-r from-primary/95 via-primary/80 to-primary/40"></div>

		<div class="container relative mx-auto grid items-center gap-12 py-16 lg:min-h-[820px] lg:grid-cols-12 lg:gap-12 lg:py-20">
			<div class="lg:col-span-7">
				<div class="mb-6 flex items-center gap-3">
					<span class="h-px w-8 bg-accent" aria-hidden="true"></span>
					<p class="text-sm font-semibold uppercase tracking-[2.8px] text-accent"><?php esc_html_e( 'Complimentary Home Valuation', 'jxm' ); ?></p>
				</div>

				<h1 id="valuation-heading" class="font-serif text-4xl font-medium leading-none text-white sm:text-5xl lg:text-[60px] lg:leading-[60px]">
					<?php esc_html_e( 'What Is Your Home', 'jxm' ); ?><br>
					<span class="italic text-accent"><?php esc_html_e( 'Worth', 'jxm' ); ?></span> <?php esc_html_e( "in Today's Market?", 'jxm' ); ?>
				</h1>

				<p class="mt-6 max-w-xl text-lg font-light leading-7 text-gray-200 sm:text-xl">
					<?php esc_html_e( "Your home is one of your biggest investments. Let's find out what it's worth.", 'jxm' ); ?>
				</p>

				<ul class="mt-8 flex max-w-2xl flex-col gap-4 sm:flex-row">
					<li class="flex flex-1 items-center gap-3 rounded-sm border border-white/10 bg-white/5 px-4 py-3 text-sm font-medium text-white">
						<img src="<?php echo esc_url( jxm_asset( $val . 'icon-check.svg' ) ); ?>" alt="">
						<?php esc_html_e( 'Complimentary', 'jxm' ); ?>
					</li>
					<li class="flex flex-1 items-center gap-3 rounded-sm border border-white/10 bg-white/5 px-4 py-3 text-sm font-medium text-white">
						<img src="<?php echo esc_url( jxm_asset( $val . 'icon-obligation.svg' ) ); ?>" alt="">
						<?php esc_html_e( 'No Obligation', 'jxm' ); ?>
					</li>
					<li class="flex flex-1 items-center gap-3 rounded-sm border border-white/10 bg-white/5 px-4 py-3 text-sm font-medium text-white">
						<img src="<?php echo esc_url( jxm_asset( $val . 'icon-lock.svg' ) ); ?>" alt="">
						<?php esc_html_e( '100% Confidential', 'jxm' ); ?>
					</li>
				</ul>
			</div>

			<div id="valuation-form" class="valuation-form scroll-mt-8 lg:col-span-5">
				<div class="overflow-hidden rounded-sm bg-white shadow-[0_24px_60px_-12px_rgba(15,33,56,0.35)]">
					<div class="h-1 bg-accent"></div>
					<div class="p-6 sm:p-8">
						<p class="text-[11px] font-semibold uppercase tracking-[2.2px] text-accent"><?php esc_html_e( 'Free Comparative Market Analysis', 'jxm' ); ?></p>
						<h2 class="mt-2 font-serif text-2xl leading-snug text-primary"><?php esc_html_e( 'Tell us about your property', 'jxm' ); ?></h2>
						<div class="mt-4">
							<div class="engage-hub-form-embed" id="eh_form_6269869698580480" data-id="6269869698580480"></div>
						</div>
						<p class="mt-4 flex items-center justify-center gap-1 text-center text-[11px] leading-relaxed text-gray-400">
							<img src="<?php echo esc_url( jxm_asset( $val . 'icon-lock-sm.svg' ) ); ?>" alt="">
							<?php esc_html_e( 'Your information is kept strictly confidential and never shared.', 'jxm' ); ?>
						</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="bg-white" aria-labelledby="cma-heading">
		<div class="container mx-auto flex flex-col items-center gap-16 py-16 lg:flex-row lg:gap-20 lg:py-28">
			<div class="relative w-full lg:w-1/2 lg:pb-8 lg:pr-10">
				<img
					src="<?php echo esc_url( jxm_asset( $val . 'estate.png' ) ); ?>"
					alt="<?php esc_attr_e( 'Mid-century modern South Florida estate with a reflecting pool', 'jxm' ); ?>"
					class="aspect-[4/5] w-full rounded-sm object-cover"
					width="1024"
					height="1280"
				>
				<div class="relative z-10 mx-4 -mt-16 rounded-sm bg-white p-6 shadow-[0_24px_60px_-12px_rgba(15,33,56,0.35)] sm:mx-8 lg:absolute lg:-bottom-8 lg:-right-10 lg:mx-0 lg:mt-0 lg:w-80">
					<div class="flex items-center justify-between">
						<p class="text-[10px] font-semibold uppercase tracking-[1px] text-gray-400"><?php esc_html_e( 'Market Analysis', 'jxm' ); ?></p>
						<p class="text-[10px] font-semibold uppercase tracking-[1px] text-accent"><?php esc_html_e( 'Sample', 'jxm' ); ?></p>
					</div>
					<p class="mt-4 text-xs text-gray-500"><?php esc_html_e( 'Estimated Market Value', 'jxm' ); ?></p>
					<p class="font-serif text-3xl leading-9 text-primary">$2.4M <span class="text-gray-300">–</span> $2.6M</p>
					<dl class="mt-4 text-xs">
						<div class="flex items-center justify-between border-t border-gray-100 pt-3">
							<dt class="text-gray-500"><?php esc_html_e( 'Comparable sales', 'jxm' ); ?></dt>
							<dd class="font-semibold text-primary"><?php esc_html_e( '6 homes', 'jxm' ); ?></dd>
						</div>
						<div class="mt-3 flex items-center justify-between border-t border-gray-100 pt-3">
							<dt class="text-gray-500"><?php esc_html_e( 'Avg. days on market', 'jxm' ); ?></dt>
							<dd class="font-semibold text-primary"><?php esc_html_e( '38 days', 'jxm' ); ?></dd>
						</div>
						<div class="mt-3 flex items-center justify-between border-t border-gray-100 pt-3">
							<dt class="text-gray-500"><?php esc_html_e( 'List-to-sale ratio', 'jxm' ); ?></dt>
							<dd class="font-semibold text-primary">98.2%</dd>
						</div>
					</dl>
				</div>
			</div>

			<div class="w-full lg:w-1/2">
				<p class="text-sm font-semibold uppercase tracking-[1.4px] text-accent"><?php esc_html_e( 'Comparative Market Analysis', 'jxm' ); ?></p>
				<h2 id="cma-heading" class="mt-4 font-serif text-4xl leading-tight text-primary lg:text-[44px] lg:leading-[48px]">
					<?php esc_html_e( "Curious what your home could sell for in today's real estate market?", 'jxm' ); ?>
				</h2>
				<div class="mt-6 space-y-4 text-lg font-light leading-[1.625] text-gray-600">
					<p><?php esc_html_e( 'Get a complimentary, no-obligation Comparative Market Analysis prepared using recent comparable home sales, current market activity, and the unique features of your property.', 'jxm' ); ?></p>
					<p><?php esc_html_e( "Whether you're thinking about selling soon or simply exploring your options, I'll help you understand your home's potential market value and what buyers may be willing to pay.", 'jxm' ); ?></p>
				</div>

				<ul class="my-8 flex flex-col gap-5">
					<li class="flex items-start gap-5">
						<span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-secondary">
							<img src="<?php echo esc_url( jxm_asset( $val . 'icon-sales.svg' ) ); ?>" alt="">
						</span>
						<span>
							<h3 class="font-serif text-lg leading-7 text-primary"><?php esc_html_e( 'Recent Comparable Sales', 'jxm' ); ?></h3>
							<p class="text-sm leading-5 text-gray-500"><?php esc_html_e( 'Homes like yours that have recently sold in your neighborhood.', 'jxm' ); ?></p>
						</span>
					</li>
					<li class="flex items-start gap-5">
						<span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-secondary">
							<img src="<?php echo esc_url( jxm_asset( $val . 'icon-activity.svg' ) ); ?>" alt="">
						</span>
						<span>
							<h3 class="font-serif text-lg leading-7 text-primary"><?php esc_html_e( 'Current Market Activity', 'jxm' ); ?></h3>
							<p class="text-sm leading-5 text-gray-500"><?php esc_html_e( 'Active and pending listings, inventory, and buyer demand right now.', 'jxm' ); ?></p>
						</span>
					</li>
					<li class="flex items-start gap-5">
						<span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-secondary">
							<img src="<?php echo esc_url( jxm_asset( $val . 'icon-features.svg' ) ); ?>" alt="">
						</span>
						<span>
							<h3 class="font-serif text-lg leading-7 text-primary"><?php esc_html_e( "Your Property's Unique Features", 'jxm' ); ?></h3>
							<p class="text-sm leading-5 text-gray-500"><?php esc_html_e( 'Upgrades, views, waterfront access, and the details that set your home apart.', 'jxm' ); ?></p>
						</span>
					</li>
				</ul>

				<a class="btn-primary inline-flex items-center gap-3 rounded-sm bg-accent px-8 py-4 text-sm font-semibold uppercase tracking-[1.68px] text-white" href="#valuation-form">
					<?php esc_html_e( 'Get My Free Home Valuation', 'jxm' ); ?>
					<img src="<?php echo esc_url( $arrow ); ?>" alt="">
				</a>
			</div>
		</div>
	</section>

	<section class="hidden bg-secondary" aria-label="<?php esc_attr_e( 'Client results', 'jxm' ); ?>">
		<div class="container mx-auto flex flex-col items-center gap-12 py-16 lg:flex-row lg:gap-16 lg:py-24">
			<div class="grid w-full grid-cols-3 gap-4 sm:gap-8 lg:w-5/12">
				<div>
					<p class="font-serif text-4xl leading-none text-primary sm:text-5xl">25+</p>
					<p class="mt-2 text-[11px] uppercase tracking-[1.2px] text-gray-500 sm:text-xs"><?php esc_html_e( 'Years Experience', 'jxm' ); ?></p>
				</div>
				<div>
					<p class="font-serif text-4xl leading-none text-primary sm:text-5xl">$1.2B</p>
					<p class="mt-2 text-[11px] uppercase tracking-[1.2px] text-gray-500 sm:text-xs"><?php esc_html_e( 'Career Sales', 'jxm' ); ?></p>
				</div>
				<div>
					<p class="font-serif text-4xl leading-none text-primary sm:text-5xl">400+</p>
					<p class="mt-2 text-[11px] uppercase tracking-[1.2px] text-gray-500 sm:text-xs"><?php esc_html_e( 'Homes Sold', 'jxm' ); ?></p>
				</div>
			</div>

			<blockquote class="w-full rounded-sm bg-white p-8 shadow-soft lg:w-7/12 lg:p-10">
				<img src="<?php echo esc_url( jxm_asset( $val . 'icon-quote.svg' ) ); ?>" alt="">
				<p class="mt-5 font-serif text-xl leading-8 text-primary sm:text-2xl">
					<?php esc_html_e( '"Their market analysis was spot-on. Our Palm Beach home sold above asking in under three weeks — their pricing strategy and negotiation skills are simply unmatched."', 'jxm' ); ?>
				</p>
				<footer class="mt-6 flex flex-wrap items-center gap-4">
					<img
						src="<?php echo esc_url( jxm_asset( $val . 'james-t.png' ) ); ?>"
						alt="<?php esc_attr_e( 'James T.', 'jxm' ); ?>"
						class="size-12 rounded-full object-cover"
						width="96"
						height="96"
					>
					<div>
						<cite class="text-base font-semibold not-italic text-primary"><?php esc_html_e( 'James T.', 'jxm' ); ?></cite>
						<p class="text-xs text-gray-400"><?php esc_html_e( 'Palm Beach Seller', 'jxm' ); ?></p>
					</div>
					<div class="ml-auto flex items-center gap-1" aria-label="<?php esc_attr_e( '5 star rating', 'jxm' ); ?>">
						<?php for ( $i = 0; $i < 5; $i++ ) : ?>
							<img src="<?php echo esc_url( $star_lg ); ?>" alt="">
						<?php endfor; ?>
					</div>
				</footer>
			</blockquote>
		</div>
	</section>

	<section class="relative flex min-h-[460px] items-center justify-center overflow-hidden px-5 py-20 text-center" aria-labelledby="closing-heading">
		<img
			src="<?php echo esc_url( jxm_asset( $val . 'cta.png' ) ); ?>"
			alt=""
			class="absolute inset-0 h-full w-full object-cover object-center"
		>
		<div class="absolute inset-0 bg-primary/85"></div>
		<div class="relative max-w-4xl">
			<span class="mx-auto mb-8 block h-px w-12 bg-accent" aria-hidden="true"></span>
			<h2 id="closing-heading" class="font-serif text-4xl leading-none text-white sm:text-5xl lg:text-[60px] lg:leading-[60px]">
				<?php esc_html_e( 'Your Home. Your Market.', 'jxm' ); ?><br>
				<span class="italic text-accent"><?php esc_html_e( 'Your Next Move.', 'jxm' ); ?></span>
			</h2>
			<a class="btn-primary mt-10 inline-flex items-center gap-3 rounded-sm bg-accent px-8 py-5 text-sm font-semibold uppercase tracking-[1.68px] text-white sm:px-10" href="#valuation-form">
				<?php esc_html_e( 'Get My Free Home Valuation', 'jxm' ); ?>
				<img src="<?php echo esc_url( $arrow ); ?>" alt="">
			</a>
			<p class="mt-6 text-xs text-gray-400"><?php esc_html_e( 'Complimentary  •  No obligation  •  Strictly confidential', 'jxm' ); ?></p>
		</div>
	</section>
</main>

<?php
get_footer( 'valuation' );
