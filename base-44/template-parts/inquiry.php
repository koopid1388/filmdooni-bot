<?php
/**
 * Project inquiry: the primary conversion surface.
 *
 * @package Base44
 */

$b44_services  = b44_inquiry_service_options();
$b44_file_hint = b44_file_hint_text();
$b44_channels  = b44_contact_channels();
$b44_image     = b44_opt( 'contact_image' ) ? b44_opt( 'contact_image' ) : B44_URI . '/assets/img/work-guidelines.jpg';

$b44_status = isset( $_GET['b44_status'] ) ? sanitize_key( wp_unslash( $_GET['b44_status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$b44_msg    = isset( $_GET['b44_msg'] ) ? sanitize_text_field( rawurldecode( wp_unslash( $_GET['b44_msg'] ) ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

$b44_timelines = array(
	__( 'فوری (کمتر از یک هفته)', 'base-44' ),
	__( 'یک تا دو هفته', 'base-44' ),
	__( 'حدود یک ماه', 'base-44' ),
	__( 'بیش از یک ماه', 'base-44' ),
	__( 'هنوز مشخص نیست', 'base-44' ),
);

$b44_budgets = array(
	__( 'تا ۵ میلیون تومان', 'base-44' ),
	__( '۵ تا ۱۵ میلیون تومان', 'base-44' ),
	__( '۱۵ تا ۳۰ میلیون تومان', 'base-44' ),
	__( 'بیش از ۳۰ میلیون تومان', 'base-44' ),
	__( 'نیاز به مشاوره دارم', 'base-44' ),
);
?>
<section id="contact" class="b44-section b44-section--cream b44-contact" aria-labelledby="contact-title">
	<div class="b44-shell">
		<div class="b44-contact__grid">
			<div class="b44-contact__form-wrap" data-b44-reveal>
				<p class="eyebrow"><?php echo esc_html( b44_opt( 'contact_eyebrow' ) ); ?></p>
				<h2 id="contact-title"><?php echo esc_html( b44_opt( 'contact_title' ) ); ?></h2>
				<p class="b44-section__lead"><?php echo esc_html( b44_opt( 'contact_lead' ) ); ?></p>

				<form class="b44-form" data-b44-form
					action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
					method="post" enctype="multipart/form-data" novalidate>

					<input type="hidden" name="action" value="b44_submit_inquiry">
					<?php wp_nonce_field( 'b44_inquiry', 'b44_inquiry_nonce' ); ?>
					<input type="hidden" name="b44_ts" value="<?php echo esc_attr( time() ); ?>">

					<div class="b44-form__hp" aria-hidden="true">
						<label for="b44_website"><?php esc_html_e( 'وب‌سایت', 'base-44' ); ?></label>
						<input type="text" id="b44_website" name="b44_website" tabindex="-1" autocomplete="off">
					</div>

					<div class="b44-form__row">
						<p class="b44-field">
							<label for="b44_name"><?php esc_html_e( 'نام و نام خانوادگی', 'base-44' ); ?> <span aria-hidden="true">*</span></label>
							<input type="text" id="b44_name" name="b44_name" required autocomplete="name"
								aria-describedby="b44_name_err" data-b44-required>
							<span class="b44-field__error" id="b44_name_err" data-b44-error-for="b44_name"></span>
						</p>

						<p class="b44-field">
							<label for="b44_phone"><?php esc_html_e( 'شماره تماس', 'base-44' ); ?> <span aria-hidden="true">*</span></label>
							<input type="tel" id="b44_phone" name="b44_phone" dir="ltr" autocomplete="tel" required
								placeholder="09xxxxxxxxx" aria-describedby="b44_phone_err" data-b44-required>
							<span class="b44-field__error" id="b44_phone_err" data-b44-error-for="b44_phone"></span>
						</p>
					</div>

					<div class="b44-form__row">
						<p class="b44-field">
							<label for="b44_email"><?php esc_html_e( 'آدرس ایمیل (اختیاری)', 'base-44' ); ?></label>
							<input type="email" id="b44_email" name="b44_email" dir="ltr" autocomplete="email"
								aria-describedby="b44_email_err">
							<span class="b44-field__error" id="b44_email_err" data-b44-error-for="b44_email"></span>
						</p>

						<p class="b44-field">
							<label for="b44_service"><?php esc_html_e( 'نوع خدمات موردنیاز', 'base-44' ); ?> <span aria-hidden="true">*</span></label>
							<select id="b44_service" name="b44_service" required aria-describedby="b44_service_err" data-b44-required>
								<option value=""><?php esc_html_e( 'یک گزینه را انتخاب کنید…', 'base-44' ); ?></option>
								<?php foreach ( $b44_services as $b44_option ) : ?>
									<option value="<?php echo esc_attr( $b44_option ); ?>"><?php echo esc_html( $b44_option ); ?></option>
								<?php endforeach; ?>
							</select>
							<span class="b44-field__error" id="b44_service_err" data-b44-error-for="b44_service"></span>
						</p>
					</div>

					<p class="b44-field">
						<label for="b44_brief"><?php esc_html_e( 'توضیحات پروژه', 'base-44' ); ?> <span aria-hidden="true">*</span></label>
						<textarea id="b44_brief" name="b44_brief" rows="5" required
							placeholder="<?php esc_attr_e( 'درباره برند، مخاطب و آنچه می‌خواهید ساخته شود بنویسید…', 'base-44' ); ?>"
							aria-describedby="b44_brief_err" data-b44-required></textarea>
						<span class="b44-field__error" id="b44_brief_err" data-b44-error-for="b44_brief"></span>
					</p>

					<div class="b44-form__row">
						<p class="b44-field">
							<label for="b44_budget"><?php esc_html_e( 'بودجه تقریبی (اختیاری)', 'base-44' ); ?></label>
							<select id="b44_budget" name="b44_budget">
								<option value=""><?php esc_html_e( 'انتخاب کنید…', 'base-44' ); ?></option>
								<?php foreach ( $b44_budgets as $b44_option ) : ?>
									<option value="<?php echo esc_attr( $b44_option ); ?>"><?php echo esc_html( $b44_option ); ?></option>
								<?php endforeach; ?>
							</select>
						</p>

						<p class="b44-field">
							<label for="b44_timeline"><?php esc_html_e( 'زمان موردنظر برای تحویل (اختیاری)', 'base-44' ); ?></label>
							<select id="b44_timeline" name="b44_timeline">
								<option value=""><?php esc_html_e( 'انتخاب کنید…', 'base-44' ); ?></option>
								<?php foreach ( $b44_timelines as $b44_option ) : ?>
									<option value="<?php echo esc_attr( $b44_option ); ?>"><?php echo esc_html( $b44_option ); ?></option>
								<?php endforeach; ?>
							</select>
						</p>
					</div>

					<div class="b44-field b44-field--file">
						<label for="b44_file"><?php esc_html_e( 'فایل یا تصویر مرجع (اختیاری)', 'base-44' ); ?></label>
						<input type="file" id="b44_file" name="b44_file"
							accept=".jpg,.jpeg,.png,.webp,.pdf,.zip,.mp4,.mov" data-b44-file>
						<span class="b44-field__hint"><?php echo esc_html( $b44_file_hint ); ?></span>
						<span class="b44-field__error" data-b44-error-for="b44_file"></span>
					</div>

					<div class="b44-form__foot">
						<button class="btn-gold" type="submit" data-b44-submit>
							<span data-b44-submit-label><?php echo esc_html( b44_opt( 'contact_submit_label' ) ); ?></span>
							<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</button>
						<p class="b44-form__status" data-b44-status role="status" aria-live="polite">
							<?php if ( $b44_status && $b44_msg ) : ?>
								<span class="b44-form__notice b44-form__notice--<?php echo esc_attr( 'success' === $b44_status ? 'ok' : 'err' ); ?>"><?php echo esc_html( $b44_msg ); ?></span>
							<?php endif; ?>
						</p>
					</div>
				</form>
			</div>

			<aside class="b44-contact__aside" data-b44-reveal>
				<div class="b44-contact__media">
					<img src="<?php echo esc_url( $b44_image ); ?>"
						alt="<?php esc_attr_e( 'دفتر طراحی و نمونه رنگ‌های یک پروژه هویت بصری', 'base-44' ); ?>"
						width="900" height="1125" loading="lazy" decoding="async">

					<div class="b44-contact__card">
						<p class="b44-contact__card-title"><?php esc_html_e( 'ارتباط مستقیم', 'base-44' ); ?></p>

						<?php if ( $b44_channels ) : ?>
							<ul class="b44-contact__channels" role="list">
								<?php foreach ( $b44_channels as $b44_channel ) : ?>
									<li>
										<a href="<?php echo esc_url( $b44_channel['url'] ); ?>"<?php echo ! empty( $b44_channel['external'] ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
											<?php echo b44_icon( $b44_channel['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span dir="<?php echo b44_text_dir( $b44_channel['value'] ); ?>"><?php echo esc_html( $b44_channel['value'] ); ?></span>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php else : ?>
							<p class="b44-contact__note"><?php esc_html_e( 'فرم را پر کنید تا در نخستین فرصت پاسخ بدهم.', 'base-44' ); ?></p>
						<?php endif; ?>
					</div>
				</div>

				<p class="b44-contact__note"><?php echo esc_html( b44_opt( 'contact_note' ) ); ?></p>
			</aside>
		</div>
	</div>
</section>
