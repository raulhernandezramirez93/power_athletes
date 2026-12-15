<?php
/**
 * Sección.
 *
 * @var array  $attributes
 * @var string $content
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

$tone = in_array( $attributes['tone'] ?? '', array( 'dark', 'graphite', 'light', 'white' ), true ) ? $attributes['tone'] : 'dark';
?>
<section <?php echo pa_wrapper( array( 'class' => 'section section--' . $tone ) ); // phpcs:ignore ?>>
	<div class="container"><?php echo $content; // phpcs:ignore ?></div>
</section>
