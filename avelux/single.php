<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * The Template for displaying all single blog posts
 */

$avelux_sidebar_hidden = false;
$avelux_sidebar = 'right';
$blog_wrap_class = 'col-xl-8 col-lg-8 col-md-12 col-xs-12';

if ( function_exists( 'LTE' ) ) {

	$avelux_sidebar = lte_get_option( 'blog_post_sidebar' );

	if ( $avelux_sidebar == 'left' ) {

		$blog_wrap_class = 'col-xl-7 col-xl-push-4 col-lg-8 col-lg-push-4 col-lg-offset-0 col-md-12 col-xs-12';	
	}
		else
	if ( $avelux_sidebar == 'hidden' ) {

		$blog_wrap_class = 'col-xl-9 col-lg-10 col-md-12 col-xs-12';	
		$avelux_sidebar_hidden = true;
	}
}

if ( !avelux_check_active_sidebar() ) {

	$blog_wrap_class = 'col-xl-8 col-lg-10 col-md-12 col-xs-12';	
	$avelux_sidebar_hidden = true;	
}

get_header();

while ( have_posts() ) : 

	the_post();
?>
<div class="inner-page margin-post">
    <div class="row <?php if ( $avelux_sidebar_hidden ) echo 'row-center'; ?>">  
        <div class="<?php echo esc_attr( $blog_wrap_class ); ?>">
            <section class="blog-post">
				<?php
					get_template_part( 'tmpl/content-post-full', get_post_format() );

					if ( comments_open() || get_comments_number() ) {

						comments_template();
					}
				?>                    
            </section>
        </div>
	    <?php
	    if ( !$avelux_sidebar_hidden ) {

            if ( $avelux_sidebar == 'left' ) {

            	get_sidebar( 'left' );
            }
            	else  {

            	get_sidebar();
            }
	    }
	    ?>
    </div>
</div>
<?php

endwhile;

get_footer();
