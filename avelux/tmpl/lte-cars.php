<?php
/**
 * Card markup for lte-cars
 */
$meta = lte_get_meta();
?>
<article <?php post_class( 'lte-cars-item' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="lte-cars-thumb">
			<a href="<?php the_permalink(); ?>">
				<?php the_post_thumbnail( 'large' ); ?>
			</a>
		</div>
	<?php endif; ?>

	<div class="lte-cars-body">
		<a href="<?php esc_url(get_the_permalink()); ?>">
			<h3 class="lte-header">
				<?php the_title(); ?>
			</h3>
			</a>

		<?php if ( ! empty( $meta['cars-description'] ) ) : ?>
			<div class="lte-cars-description">
				<?php echo wp_kses_post( $meta['cars-description'] ); ?>
			</div>
		<?php endif; ?>

		<div class="lte-cars-meta">
			<?php if ( ! empty( $meta['cars-price'] ) ) : ?>
				<span class="lte-price"><?php echo esc_html( $meta['cars-price'] ); ?></span>
			<?php endif; ?>
			<?php if ( ! empty( $meta['cars-mileage'] ) ) : ?>
				<span class="lte-km"><span><?php echo __('Mileage:', 'avelux'); ?></span> <?php echo esc_html( $meta['cars-mileage'] ); ?></span>
			<?php endif; ?>
		</div>
	</div>
</article>
