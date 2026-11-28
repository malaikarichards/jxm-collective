	<footer class="mt-auto border-t border-white/10 bg-primary text-white">
		<div class="container mx-auto px-5 py-12 lg:py-16">
			<div class="flex flex-col lg:flex-row lg:justify-between gap-10">
				<div>
					
					<div class="flex items-center gap-4 mb-8">
					<a class="flex gap-4" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<img
							src="<?php echo esc_url( jxm_asset( 'images/the-luxury-home-team-logo-white.png' ) ); ?>"
							
							alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
							class="h-16 w-auto border-r border-white pr-4"
						>
						<img 
						    src="<?php echo esc_url( jxm_asset( 'images/jxm-collective-logo-white.svg' ) ); ?>"
							alt="<?php esc_attr_e( 'The Luxury Home Team', 'jxm' ); ?>"
							class="h-16 w-auto"
						>
						</a>
					</div>
					<p class="text-white text-sm max-w-md mb-4">
					South Florida's premier luxury real estate agents, guiding discerning clients through exceptional properties.
					</p>
					<p>Affiliated with <a href="https://luxuryhometeamfl.com/" target="_blank" class="text-white">The Luxury Home Team</a></p>
				</div>

				<div class="">
					<p class="text-white font-bold uppercase tracking-widest mb-4">
						Quick Links
</p>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => '',
							'fallback_cb'    => false,
							'depth'          => 1,
						)
					);
					?>
				</div>
				<div class="">
					<p class="text-white font-bold uppercase tracking-widest">
						Connect
</p>
					<ul class="flex items-center gap-4 my-4">
						<li class="block"><a href="https://www.instagram.com/jxmcollective/" target="_blank" class="text-white bg-supporting rounded-full p-2"><i class="fa-brands fa-instagram"></i></a></li>
						<li class="block"><a href="https://www.facebook.com/jxmcollective/" target="_blank" class="text-white bg-supporting rounded-full p-2"><i class="fa-brands fa-facebook-f"></i></a></li>
					</ul>
					<p class="text-white font-bold uppercase tracking-widest mt-10 mb-4">
						Stay in the Loop
					</p>
					<div class="engage-hub-form-embed" id="eh_form_5262549812248576" data-id="5262549812248576"></div>
				</div>
			</div>

			<div class="mt-10 pt-6 border-t border-white text-sm text-center lg:text-left text-white flex flex-col lg:flex-row justify-between">
				<p class="mb-4 lg:mb-0">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'jxm' ); ?></p>
				<ul class="flex items-center gap-4 flex-col lg:flex-row">
					<li><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>" class="text-white">Privacy Policy</a></li>
					<li><a href="https://www.hud.gov/helping-americans/fair-housing-act-overview" target="_blank" class="text-white"><i class="fa-solid fa-house text-accent"></i> Equal Housing Opportunity</a></li>
				</ul>
			</div>
		</div>
	</footer>

	<?php wp_footer(); ?>

	<script type="text/javascript" >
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
			const sizeNewsletterFrames = () => {
				document.querySelectorAll('.engage-hub-form-embed iframe').forEach((iframe) => {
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
			[300, 800, 1600, 3000].forEach((ms) => window.setTimeout(sizeNewsletterFrames, ms));
		}());
	</script>
</body>
</html>
