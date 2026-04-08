<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * The Template for gallery inner
 */

get_header();

if ( function_exists( 'LTE' ) ):

	$avelux_list = lte_get_meta( 'images', get_the_ID() );

	if ( !empty($avelux_list) ):
?>
<div class="margin-default">
	<div class="gallery-page gallery-inner">
		<div class="container">
			<div class="row">
				<?php foreach ( $avelux_list as $id => $item ) : ?>
				<div class="col-lg-4 col-md-4 col-sm-6 col-ms-6 mdiv">
					<div class="item">
						<a href="<?php echo esc_url( $item ); ?>" class="swipebox photo">
							<?php echo wp_get_attachment_image( $id, 'avelux-gallery' ); ?><span class="fa fa-search"></span>
						</a>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>
<?php
	endif;

endif;

get_footer();

