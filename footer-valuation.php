<?php
/**
 * Footer for the home valuation landing page.
 *
 * @package JXM
 */
?>
	<footer class="mt-auto border-t border-white/10 bg-primary text-gray-400">
		<div class="container mx-auto flex flex-col items-center gap-6 py-10 text-center text-xs lg:flex-row lg:justify-between lg:text-left">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-4">
				<img
					src="<?php echo esc_url( jxm_asset( 'images/jxm-collective-logo-white.svg' ) ); ?>"
					alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
					class="h-7 w-auto"
				>
				<span class="h-6 w-px bg-white/10" aria-hidden="true"></span>
				<img
					src="<?php echo esc_url( jxm_asset( 'images/the-luxury-home-team-logo-white.png' ) ); ?>"
					alt="<?php esc_attr_e( 'The Luxury Home Team', 'jxm' ); ?>"
					class="h-6 w-auto opacity-80"
				>
			</a>

			<p>
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All Rights Reserved.', 'jxm' ); ?>
				<span aria-hidden="true"> · </span>
				<?php esc_html_e( '500 E Las Olas Blvd, Fort Lauderdale, FL 33301', 'jxm' ); ?>
			</p>

			<ul class="flex flex-col items-center gap-4 sm:flex-row sm:gap-6">
				<li>
					<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>" class="text-gray-400 hover:text-white"><?php esc_html_e( 'Privacy Policy', 'jxm' ); ?></a>
				</li>
				<li>
					<a href="https://www.hud.gov/helping-americans/fair-housing-act-overview" class="inline-flex items-center gap-2 text-gray-400 hover:text-white" target="_blank" rel="noopener noreferrer">
						<img src="<?php echo esc_url( jxm_asset( 'images/valuation/icon-housing.svg' ) ); ?>" alt="">
						<?php esc_html_e( 'Equal Housing Opportunity', 'jxm' ); ?>
					</a>
				</li>
			</ul>
		</div>
	</footer>

	<?php wp_footer(); ?>

	<script type="text/javascript">
	var EhAPI = EhAPI || {}; EhAPI.after_load = function(){
	EhAPI.set_account('av5ajeqd3jku45r32t5rp700qv', 'jxmcollective');
	EhAPI.execute('rules');};(function(d,s,f) {
	var sc=document.createElement(s);sc.type='text/javascript';
	sc.async=true;sc.src=f;var m=document.getElementsByTagName(s)[0];
	m.parentNode.insertBefore(sc,m);
	})(document, 'script', '//d2p078bqz5urf7.cloudfront.net/jsapi/ehform.js?v' + new Date().getHours());
	</script>
	<script>
		(function () {
			const sizeValuationFrames = () => {
				document.querySelectorAll('.valuation-form .engage-hub-form-embed iframe').forEach((iframe) => {
					try {
						const doc = iframe.contentDocument;
						if (!doc || !doc.body) {
							return;
						}
						const height = Math.max(doc.body.scrollHeight, doc.documentElement.scrollHeight);
						if (height) {
							iframe.style.height = height + 'px';
						}
					} catch (error) {}
				});
			};
			[300, 800, 1600, 3000].forEach((ms) => window.setTimeout(sizeValuationFrames, ms));
		}());
	</script>
</body>
</html>
