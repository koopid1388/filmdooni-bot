<?php
/**
 * Creative process: four numbered steps.
 *
 * @package Base44
 */

$b44_steps = b44_process_steps();
?>
<section id="process" class="b44-section b44-section--sand b44-process" aria-labelledby="process-title">
	<div class="b44-shell">
		<header class="b44-section__head">
			<div>
				<p class="eyebrow"><?php echo esc_html( b44_opt( 'process_eyebrow' ) ); ?></p>
				<h2 id="process-title"><?php echo esc_html( b44_opt( 'process_title' ) ); ?></h2>
			</div>
			<p class="lead b44-section__lead"><?php echo esc_html( b44_opt( 'process_lead' ) ); ?></p>
		</header>

		<ol class="b44-process__grid b44-stagger" role="list">
			<?php foreach ( $b44_steps as $b44_index => $b44_step ) : ?>
				<li class="b44-step" data-b44-reveal style="--i:<?php echo esc_attr( (string) $b44_index ); ?>">
					<span class="b44-step__num" aria-hidden="true"><?php echo esc_html( b44_fa_digits( str_pad( (string) ( $b44_index + 1 ), 2, '0', STR_PAD_LEFT ) ) ); ?></span>
					<h3 class="b44-step__title"><?php echo esc_html( $b44_step[0] ); ?></h3>
					<p class="b44-step__text"><?php echo esc_html( $b44_step[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
