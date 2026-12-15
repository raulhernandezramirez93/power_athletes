<?php
/**
 * Característica.
 *
 * @var array    $attributes
 * @var WP_Block $block
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

$a      = $attributes;
$layout = $block->context['power-athletes/featuresLayout'] ?? 'grid';
$icon   = $a['icon'] ?? '';
$title  = pa_text( $a['title'] ?? '' );
$text   = pa_text( $a['text'] ?? '' );

switch ( $layout ) {
	case 'list':
		printf(
			'<li %s><span class="point__icon">%s</span><div><h3 class="point__title">%s</h3>%s</div></li>',
			pa_wrapper( array( 'class' => 'point' ) ), // phpcs:ignore
			$icon ? pa_icon( $icon ) : '', // phpcs:ignore
			$title, // phpcs:ignore
			$text ? '<p class="point__text">' . $text . '</p>' : '' // phpcs:ignore
		);
		break;
	case 'inline':
		printf( '<li %s>%s%s</li>', pa_wrapper(), $icon ? pa_icon( $icon ) : '', $title ); // phpcs:ignore
		break;
	case 'check':
		printf( '<li %s>%s<span><strong>%s.</strong> %s</span></li>', pa_wrapper(), pa_icon( 'check' ), rtrim( $title, '.' ), $text ); // phpcs:ignore
		break;
	default:
		printf(
			'<li %s data-reveal>%s<h3 class="feature__title">%s</h3>%s</li>',
			pa_wrapper( array( 'class' => 'feature' ) ), // phpcs:ignore
			$icon ? pa_icon( $icon, 'feature__icon' ) : '', // phpcs:ignore
			$title, // phpcs:ignore
			$text ? '<p class="feature__text">' . $text . '</p>' : '' // phpcs:ignore
		);
}
