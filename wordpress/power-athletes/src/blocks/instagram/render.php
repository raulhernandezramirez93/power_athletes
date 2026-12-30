<?php
/**
 * Últimas publicaciones de Instagram.
 *
 * @var array $attributes
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

$a     = $attributes;
$ready = '' !== pa_instagram_username() || '' !== pa_instagram_token();
$posts = pa_instagram_posts();
$body  = pa_instagram_render( $posts );
if ( ! $body ) {
	$body = pa_editor_note(
		$ready ? __( 'Instagram está conectado, pero no hay publicaciones que mostrar.', 'power-athletes' ) : __( 'Falta conectar Instagram: los visitantes no ven este bloque.', 'power-athletes' ),
		admin_url( 'options-general.php?page=power-athletes#integraciones' )
	);
}

if ( ! empty( $a['onlyBody'] ) ) {
	echo $body; // phpcs:ignore
	return;
}
if ( ! $body ) {
	return;
}
$url      = pa_instagram_url();
$account  = pa_instagram_account();
$title_id = wp_unique_id( 'instagram-' );
?>
<section <?php echo pa_wrapper( array( 'class' => 'section section--dark ig' ) ); // phpcs:ignore ?> aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
	<div class="container">
		<div class="ig-head">
			<?php echo pa_feed_head( $a, $title_id ); // phpcs:ignore ?>
			<?php if ( $url && $account ) : ?>
				<a class="ig-account" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo pa_icon( 'instagram' ); // phpcs:ignore ?><span><?php echo esc_html( $account ); ?></span></a>
			<?php endif; ?>
		</div>
		<?php echo $body; // phpcs:ignore ?>
		<?php if ( $url && ! empty( $a['buttonLabel'] ) ) : ?>
			<div class="section-actions section-actions--center"><a class="btn btn--primary btn--ig" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo pa_icon( 'instagram' ) . pa_text( $a['buttonLabel'] ); // phpcs:ignore ?></a></div>
		<?php endif; ?>
	</div>
</section>
