<?php
/**
 * Title: Sofeija Контакт форма
 * Slug: jugogradnja/sofeija-contact
 * Categories: jugogradnja
 */
$t     = get_template_directory_uri();
$nonce = wp_create_nonce( 'jg_sofeija_contact' );
?>
<section class="jg-sofeija-contact">
	<div class="jg-sofeija-contact__bg" aria-hidden="true">
		<img src="<?= $t ?>/assets/images/sofeija/section2-bg.jpg" alt="" width="1920" height="1012" loading="lazy">
		<div class="jg-sofeija-contact__overlay"></div>
	</div>
	<div class="jg-sofeija-contact__inner">
		<div class="jg-sofeija-contact__left">
			<h2 class="jg-sofeija-contact__heading"><?= esc_html__( 'Тражите више информација?', 'jugogradnja' ) ?></h2>
			<div class="jg-sofeija-contact__accent"></div>
			<p class="jg-sofeija-contact__body"><?php echo __( 'Слободно нам пошаљите свој упит и детаље пројекта. Контактираћемо вас у року од 24 сата!<br>Више волите директан разговор? Позовите нас на:', 'jugogradnja' ); ?></p>
			<a class="jg-btn jg-btn--gold" href="tel:+381648115880">064 81 15 880</a>
			<span class="jg-sofeija-contact__catalog-label"><?= esc_html__( 'Погледајте целокупну понуду', 'jugogradnja' ) ?></span>
			<a class="jg-btn jg-btn--gold jg-btn--catalog" href="<?= esc_url( jugogradnja_permalink_by_slug( 'katalozi' ) ) ?>"><?= esc_html__( 'Преузмите наш каталог', 'jugogradnja' ) ?></a>

			<div class="jg-sofeija-contact__social">
				<a class="jg-sofeija-contact__social-link" href="https://www.instagram.com/sofeyia.serbia/" target="_blank" rel="noopener" aria-label="Instagram">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="4.2" stroke="currentColor" stroke-width="1.6"/><circle cx="17.3" cy="6.7" r="1.1" fill="currentColor"/></svg>
				</a>
				<a class="jg-sofeija-contact__social-link" href="https://www.facebook.com/p/Sofeyia-Serbia-61595534978079/" target="_blank" rel="noopener" aria-label="Facebook">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15 8.5h2.5V5h-2.5c-2.21 0-4 1.79-4 4v2H9v3.5h2v7h3.5v-7h2.5l.5-3.5h-3v-2c0-.55.45-1 1-1z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg>
				</a>
				<a class="jg-sofeija-contact__social-link" href="https://www.linkedin.com/company/sofeiya/" target="_blank" rel="noopener" aria-label="LinkedIn">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="3" stroke="currentColor" stroke-width="1.6"/><circle cx="7.2" cy="8" r="1.3" fill="currentColor"/><path d="M7.2 11v7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M11.5 18v-4.2c0-1.5 1-2.3 2.2-2.3s2.1.8 2.1 2.3V18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.5 11v7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
				</a>
			</div>
		</div>
		<div class="jg-sofeija-contact__right">
			<?php if ( isset( $_GET['jg_sent'] ) && 'sofeija' === $_GET['jg_sent'] ) : ?>
			<div class="jg-form-notice jg-form-notice--success"><?= esc_html__( 'Хвала! Ваш упит је успешно послат.', 'jugogradnja' ) ?></div>
			<?php elseif ( isset( $_GET['jg_error'] ) && 'sofeija' === $_GET['jg_error'] ) : ?>
			<div class="jg-form-notice jg-form-notice--error"><?= esc_html__( 'Дошло је до грешке. Молимо покушајте поново.', 'jugogradnja' ) ?></div>
			<?php endif; ?>
			<form class="jg-sofeija-form" id="sofeija-form" method="post" action="<?= esc_url( admin_url( 'admin-post.php' ) ) ?>" novalidate>
				<input type="hidden" name="action" value="jg_sofeija">
				<input type="hidden" name="jg_sofeija_nonce" value="<?= esc_attr( $nonce ) ?>">
				<input type="text" name="jg_hp" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;top:-9999px" aria-hidden="true">
				<div class="jg-sofeija-form__row">
					<div class="jg-sofeija-form__field">
						<label class="jg-sofeija-form__label" for="sf-name"><?= esc_html__( 'Ime и презиме', 'jugogradnja' ) ?> <span aria-hidden="true">*</span></label>
						<input class="jg-sofeija-form__input" type="text" id="sf-name" name="sf_name" required autocomplete="name" placeholder="<?= esc_attr__( 'Ime и презиме', 'jugogradnja' ) ?>">
					</div>
					<div class="jg-sofeija-form__field">
						<label class="jg-sofeija-form__label" for="sf-phone"><?= esc_html__( 'Број телефона', 'jugogradnja' ) ?> <span aria-hidden="true">*</span></label>
						<input class="jg-sofeija-form__input" type="tel" id="sf-phone" name="sf_phone" required autocomplete="tel" placeholder="Phone number / WhatsApp">
					</div>
				</div>
				<div class="jg-sofeija-form__row">
					<div class="jg-sofeija-form__field">
						<label class="jg-sofeija-form__label" for="sf-city"><?= esc_html__( 'Град', 'jugogradnja' ) ?> <span aria-hidden="true">*</span></label>
						<input class="jg-sofeija-form__input" type="text" id="sf-city" name="sf_city" required autocomplete="address-level2" placeholder="<?= esc_attr__( 'Град', 'jugogradnja' ) ?>">
					</div>
					<div class="jg-sofeija-form__field">
						<label class="jg-sofeija-form__label" for="sf-company"><?= esc_html__( 'Назив Фирме', 'jugogradnja' ) ?></label>
						<input class="jg-sofeija-form__input" type="text" id="sf-company" name="sf_company" autocomplete="organization" placeholder="<?= esc_attr__( 'Назив', 'jugogradnja' ) ?>">
					</div>
				</div>
				<div class="jg-sofeija-form__field">
					<label class="jg-sofeija-form__label" for="sf-email">E-mail <span aria-hidden="true">*</span></label>
					<input class="jg-sofeija-form__input" type="email" id="sf-email" name="sf_email" required autocomplete="email" placeholder="E-mail">
				</div>
				<div class="jg-sofeija-form__field">
					<label class="jg-sofeija-form__label" for="sf-message"><?= esc_html__( 'Молимо вас да наведете више детаља како бисмо боље разумели ваше пословне потребе.', 'jugogradnja' ) ?></label>
					<textarea class="jg-sofeija-form__textarea" id="sf-message" name="sf_message" rows="4" placeholder="<?= esc_attr__( '(Молимо вас да представите своје пројекте, искуство у индустрији, потребе за производима итд.)', 'jugogradnja' ) ?>"></textarea>
				</div>
				<p class="jg-sofeija-form__note"><?= esc_html__( 'Поља означена са * су обавезна', 'jugogradnja' ) ?></p>
				<button class="jg-sofeija-form__submit" type="submit"><?= esc_html__( 'Пошаљи', 'jugogradnja' ) ?></button>
			</form>
		</div>
	</div>
</section>
