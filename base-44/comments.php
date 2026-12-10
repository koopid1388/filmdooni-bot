<?php
/**
 * Comments.
 *
 * @package Base44
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="b44-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="b44-comments__title">
			<?php
			printf(
				/* translators: %s: comment count */
				esc_html( _n( '%s دیدگاه', '%s دیدگاه', get_comments_number(), 'base-44' ) ),
				esc_html( b44_fa_digits( (string) get_comments_number() ) )
			);
			?>
		</h2>

		<ol class="b44-comments__list">
			<?php
			wp_list_comments( array(
				'style'      => 'ol',
				'short_ping' => true,
				'avatar_size'=> 56,
			) );
			?>
		</ol>

		<?php
		the_comments_navigation( array(
			'prev_text' => esc_html__( 'دیدگاه‌های قبلی', 'base-44' ),
			'next_text' => esc_html__( 'دیدگاه‌های بعدی', 'base-44' ),
		) );
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="b44-comments__closed"><?php esc_html_e( 'دیدگاه‌ها بسته شده‌اند.', 'base-44' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form( array(
		'class_form'         => 'b44-comment-form',
		'title_reply_before' => '<h2 id="reply-title" class="b44-comments__title">',
		'title_reply_after'  => '</h2>',
		'class_submit'       => 'btn-bronze',
	) );
	?>
</section>
