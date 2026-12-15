<?php
/**
 * Pasos.
 *
 * @var string $content
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;
?>
<ol <?php echo pa_wrapper( array( 'class' => 'steps' ) ); // phpcs:ignore ?> data-reveal-group><?php echo $content; // phpcs:ignore ?></ol>
