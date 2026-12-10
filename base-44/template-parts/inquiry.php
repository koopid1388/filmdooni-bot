<?php
/**
 * "Inquiry Canvas" — order form plus the direct Telegram / e-mail pulse card.
 *
 * @package Base44
 */

$b44_telegram  = b44_telegram_url();
$b44_email     = b44_email();
$b44_services  = b44_inquiry_service_options();
$b44_file_hint = b44_file_hint_text();
$b44_channels  = b44_contact_channels();

$b44_status    = isset( $_GET['b44_status'] ) ? sanitize_key( wp_unslash( $_GET['b44_status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$b44_msg       = isset( $_GET['b44_msg'] ) ? sanitize_text_field( rawurldecode( wp_unslash( $_GET['b44_msg'] ) ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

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
<section id="inquiry" class="b44-section b44-inquiry" aria-labelledby="inquiry-title">
	<div class="b44-shell">
		<header class="b44-section__head b44-inquiry__head">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'سفارش و تماس', 'base-44' ); ?></p>
				<h2 id="inquiry-title"><?php esc_html_e( 'پروژه‌تان را برایم بفرستید', 'base-44' ); ?></h2>
			</div>
			<p class="lead b44-section__lead">
				<?php esc_html_e( 'فرم را پر کنید تا با یک برآورد زمانی و پیشنهاد مسیر شروع پاسخ بدهم. اگر عجله دارید، مستقیم در تلگرام پیام دهید.', 'base-44' ); ?>
			</p>
		</header>

		<div class="b44-inquiry__grid">
			<div class="b44-inquiry__canvas" data-b44-reveal>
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
							<label for="b44_email"><?php esc_html_e( 'ایمیل', 'base-44' ); ?></label>
							<input type="email" id="b44_email" name="b44_email" dir="ltr" autocomplete="email"
								aria-describedby="b44_email_err">
							<span class="b44-field__error" id="b44_email_err" data-b44-error-for="b44_email"></span>
						</p>
					</div>

					<div class="b44-form__row">
						<p class="b44-field">
							<label for="b44_telegram"><?php esc_html_e( 'تلگرام (آی‌دی)', 'base-44' ); ?></label>
							<input type="text" id="b44_telegram" name="b44_telegram" dir="ltr" placeholder="hanapb"
								aria-describedby="b44_telegram_err">
							<span class="b44-field__error" id="b44_telegram_err" data-b44-error-for="b44_telegram"></span>
						</p>

						<p class="b44-field">
							<label for="b44_phone"><?php esc_html_e( 'تلفن (اختیاری)', 'base-44' ); ?></label>
							<input type="tel" id="b44_phone" name="b44_phone" dir="ltr" autocomplete="tel"
								aria-describedby="b44_phone_err">
							<span class="b44-field__error" id="b44_phone_err" data-b44-error-for="b44_phone"></span>
						</p>
					</div>

					<p class="b44-field">
						<label for="b44_service"><?php esc_html_e( 'نوع خدمت', 'base-44' ); ?> <span aria-hidden="true">*</span></label>
						<select id="b44_service" name="b44_service" required aria-describedby="b44_service_err">
							<option value=""><?php esc_html_e( 'یک گزینه را انتخاب کنید…', 'base-44' ); ?></option>
							<?php foreach ( $b44_services as $b44_option ) : ?>
								<option value="<?php echo esc_attr( $b44_option ); ?>"><?php echo esc_html( $b44_option ); ?></option>
							<?php endforeach; ?>
						</select>
						<span class="b44-field__error" id="b44_service_err" data-b44-error-for="b44_service"></span>
					</p>

					<div class="b44-form__row">
						<p class="b44-field">
							<label for="b44_timeline"><?php esc_html_e( 'زمان تحویل مورد نظر', 'base-44' ); ?></label>
							<select id="b44_timeline" name="b44_timeline">
								<option value=""><?php esc_html_e( 'انتخاب کنید…', 'base-44' ); ?></option>
								<?php foreach ( $b44_timelines as $b44_option ) : ?>
									<option value="<?php echo esc_attr( $b44_option ); ?>"><?php echo esc_html( $b44_option ); ?></option>
								<?php endforeach; ?>
							</select>
						</p>

						<p class="b44-field">
							<label for="b44_budget"><?php esc_html_e( 'بودجه تقریبی', 'base-44' ); ?></label>
							<select id="b44_budget" name="b44_budget">
								<option value=""><?php esc_html_e( 'انتخاب کنید…', 'base-44' ); ?></option>
								<?php foreach ( $b44_budgets as $b44_option ) : ?>
									<option value="<?php echo esc_attr( $b44_option ); ?>"><?php echo esc_html( $b44_option ); ?></option>
								<?php endforeach; ?>
							</select>
						</p>
					</div>

					<p class="b44-field">
						<label for="b44_brief"><?php esc_html_e( 'توضیح پروژه', 'base-44' ); ?> <span aria-hidden="true">*</span></label>
						<textarea id="b44_brief" name="b44_brief" rows="5" required
							placeholder="<?php esc_attr_e( 'برند چیست، مخاطب کیست و چه چیزی باید ساخته شود؟', 'base-44' ); ?>"
							aria-describedby="b44_brief_err"></textarea>
						<span class="b44-field__error" id="b44_brief_err" data-b44-error-for="b44_brief"></span>
					</p>

					<p class="b44-field">
						<label for="b44_links"><?php esc_html_e( 'لینک‌های مرجع', 'base-44' ); ?></label>
						<textarea id="b44_links" name="b44_links" rows="2" dir="ltr"
							placeholder="https://instagram.com/…"></textarea>
						<span class="b44-field__hint"><?php esc_html_e( 'هر لینک در یک خط.', 'base-44' ); ?></span>
						<span class="b44-field__error" data-b44-error-for="b44_links"></span>
					</p>

					<div class="b44-field b44-field--file">
						<label for="b44_file"><?php esc_html_e( 'فایل یا تصویر مرجع', 'base-44' ); ?></label>
						<input type="file" id="b44_file" name="b44_file"
							accept=".jpg,.jpeg,.png,.webp,.pdf,.zip,.mp4,.mov" data-b44-file>
						<span class="b44-field__hint"><?php echo esc_html( $b44_file_hint ); ?></span>
						<span class="b44-field__error" data-b44-error-for="b44_file"></span>
					</div>

					<div class="b44-form__foot">
						<button class="btn-bronze" type="submit" data-b44-submit>
							<span data-b44-submit-label><?php esc_html_e( 'ارسال درخواست', 'base-44' ); ?></span>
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

			<aside class="b44-pulse" data-b44-reveal aria-labelledby="pulse-title">
				<h3 id="pulse-title" class="b44-pulse__title"><?php esc_html_e( 'راه سریع‌تر؟', 'base-44' ); ?></h3>
				<p class="b44-pulse__text"><?php esc_html_e( 'بیشتر کارفرماها ترجیح می‌دهند مستقیم پیام بدهند. هر دو مسیر باز است.', 'base-44' ); ?></p>

				<div class="b44-pulse__actions">
					<?php if ( $b44_telegram ) : ?>
						<a class="b44-pulse__btn b44-pulse__btn--tg" href="<?php echo esc_url( $b44_telegram ); ?>" target="_blank" rel="noopener noreferrer">
							<?php echo b44_icon( 'telegram' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span class="b44-pulse__btn-label"><?php esc_html_e( 'گفتگوی سریع در تلگرام', 'base-44' ); ?></span>
							<span class="b44-pulse__btn-value" dir="ltr">@<?php echo esc_html( b44_telegram_handle() ); ?></span>
						</a>
					<?php endif; ?>

					<?php if ( $b44_email ) : ?>
						<a class="b44-pulse__btn b44-pulse__btn--mail" href="mailto:<?php echo esc_attr( $b44_email ); ?>">
							<?php echo b44_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span class="b44-pulse__btn-label"><?php esc_html_e( 'ایمیل مستقیم', 'base-44' ); ?></span>
							<span class="b44-pulse__btn-value" dir="ltr"><?php echo esc_html( $b44_email ); ?></span>
						</a>
					<?php endif; ?>
				</div>

				<?php if ( $b44_channels ) : ?>
					<ul class="b44-pulse__list" role="list">
						<?php foreach ( $b44_channels as $b44_channel ) : ?>
							<li>
								<a href="<?php echo esc_url( $b44_channel['url'] ); ?>"<?php echo ! empty( $b44_channel['external'] ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
									<?php echo b44_icon( $b44_channel['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php echo esc_html( $b44_channel['label'] ); ?></span>
									<span class="b44-pulse__value" dir="ltr"><?php echo esc_html( $b44_channel['value'] ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<p class="b44-pulse__note">
					<?php esc_html_e( 'پاسخ‌گویی: شنبه تا پنجشنبه، ۱۰ تا ۱۹ — معمولاً کمتر از ۲۴ ساعت.', 'base-44' ); ?>
				</p>
			</aside>
		</div>
	</div>
</section>
