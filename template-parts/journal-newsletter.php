<?php
/**
 * Journal newsletter band.
 *
 * @package JXM
 */
?>
<section class="bg-primary px-4 py-20" aria-labelledby="journal-newsletter-title">
	<div class="mx-auto flex w-full max-w-3xl flex-col items-center gap-6 px-8 text-center">
		<h2 id="journal-newsletter-title" class="font-serif text-4xl leading-10 text-white">
			<?php esc_html_e( 'Get Market Insights in Your Inbox', 'jxm' ); ?>
		</h2>
		<p class="font-light text-base leading-6 text-gray-300">
			<?php esc_html_e( "Monthly analysis on South Florida's luxury market, curated by JXM Collective.", 'jxm' ); ?>
		</p>
		<form id="journal-newsletter-form" class="flex w-full max-w-md flex-col gap-3 pt-2 sm:flex-row" novalidate>
			<label class="sr-only" for="journal-email"><?php esc_html_e( 'Email Address', 'jxm' ); ?></label>
			<input
				id="journal-email"
				name="email"
				type="email"
				required
				placeholder="<?php esc_attr_e( 'Email Address', 'jxm' ); ?>"
				autocomplete="email"
				class="h-12 min-w-0 flex-1 rounded-sm border border-white/20 bg-white/5 px-4 text-sm text-white placeholder:text-gray-400 focus:border-accent focus:outline-none"
			>
			<button type="submit" class="h-12 rounded-sm bg-accent px-8 text-base font-semibold tracking-wide text-white transition-opacity hover:opacity-90">
				<?php esc_html_e( 'Subscribe', 'jxm' ); ?>
			</button>
		</form>
		<p id="journal-newsletter-status" class="hidden text-sm text-gray-300" role="status"></p>
		<script>
			(function () {
				const form = document.getElementById('journal-newsletter-form');
				const status = document.getElementById('journal-newsletter-status');
				if (!form) {
					return;
				}

				const showStatus = (message) => {
					if (!status) {
						return;
					}
					status.textContent = message;
					status.classList.remove('hidden');
				};

				form.addEventListener('submit', function (event) {
					event.preventDefault();
					const emailInput = document.getElementById('journal-email');
					const email = emailInput ? emailInput.value.trim() : '';
					if (!emailInput || !emailInput.checkValidity()) {
						emailInput.reportValidity();
						return;
					}

					let input = null;
					let button = null;
					try {
						const iframe = document.getElementById('eh_form_ifrm_4588890795802624');
						const doc = iframe && iframe.contentDocument;
						input = doc && doc.querySelector('input[type="email"], .eb-form-input');
						button = doc && doc.querySelector('.btn, button[type="submit"]');
					} catch (error) {
						input = null;
						button = null;
					}

					if (!input || !button) {
						showStatus('<?php echo esc_js( __( 'The signup form is still loading. Please try again in a moment.', 'jxm' ) ); ?>');
						return;
					}

					input.value = email;
					input.dispatchEvent(new Event('input', { bubbles: true }));
					input.dispatchEvent(new Event('change', { bubbles: true }));
					button.click();
					showStatus('<?php echo esc_js( __( 'Thanks. Please check your inbox to confirm.', 'jxm' ) ); ?>');
					form.reset();
				});
			}());
		</script>
	</div>
</section>
