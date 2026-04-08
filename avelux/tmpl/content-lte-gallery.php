<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * The template for displaying posts in the Gallery post format
 */

$avelux_params['grid'] = get_query_var( 'avelux_gallery_grid' );

?>
<?php if ( isset( $avelux_params['grid'] ) && $avelux_params['grid'] === 4 ) : ?><div class="col-lg-3 col-md-4 col-sm-6 col-ms-6 mdiv"><?php endif; ?>
<?php if ( isset( $avelux_params['grid'] ) && $avelux_params['grid'] === 3 ) : ?><div class="col-lg-4 col-md-4 col-sm-6 col-ms-6 mdiv"><?php endif; ?>
<?php if ( ! isset( $avelux_params['grid'] ) || $avelux_params['grid'] === 2 ) : ?><div class="col-lg-6 col-md-6 col-sm-6 col-ms-6 mdiv"><?php endif; ?>

	<article class="item">

		<a href="<?php echo esc_url( get_the_permalink() ); ?>" class="photo"><?php echo the_post_thumbnail( 'avelux-gallery-thumb' ); ?></a>
		<div class="descr">
			<a href="<?php echo esc_url( get_the_permalink() ); ?>"><h5 class="header"><?php the_title(); ?></h5></a>
		</div>
	</article>
</div>
