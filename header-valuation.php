<?php
/**
 * Header for the home valuation landing page.
 *
 * @package JXM
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<script type="text/javascript">
	(function(c,l,a,r,i,t,y){
		c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
		t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
		y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
	})(window, document, "clarity", "script", "yt60jtqt9a");
	</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'valuation-landing min-h-screen flex flex-col bg-white font-sans text-jxm-black antialiased' ); ?>>
<?php wp_body_open(); ?>

<header class="border-b border-gray-100 bg-white/95 backdrop-blur-sm">
	<div class="container mx-auto flex items-center justify-between gap-4 py-4 lg:h-20">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="block shrink-0">
			<img
				src="<?php echo esc_url( jxm_asset( 'images/tlht-jxmc-horizontal-logo-navy-u.svg' ) ); ?>"
				alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
				class="h-8 w-auto sm:h-9"
			>
		</a>

		<div class="flex items-center gap-3 sm:gap-6">
			<a href="tel:5615550198" class="flex items-center gap-3 text-primary">
				<span class="flex size-9 items-center justify-center rounded-full bg-secondary">
					<img src="<?php echo esc_url( jxm_asset( 'images/valuation/icon-phone.svg' ) ); ?>" alt="">
				</span>
				<span class="hidden sm:block">
					<span class="block text-[10px] font-normal uppercase tracking-[1px] text-gray-400"><?php esc_html_e( 'Call or text', 'jxm' ); ?></span>
					<span class="block text-sm font-semibold leading-5">(561) 555-0198</span>
				</span>
			</a>
			<a class="btn-primary whitespace-nowrap rounded-sm bg-accent px-3 py-2.5 text-xs font-semibold tracking-wide text-white sm:px-6 sm:text-sm" href="#valuation-form">
				<?php esc_html_e( 'Get My Free Valuation', 'jxm' ); ?>
			</a>
		</div>
	</div>
</header>
