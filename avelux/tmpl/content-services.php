    <?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * Services List
 */

$header = get_the_title();

$meta = lte_get_meta();

$item_cats = wp_get_post_terms( get_the_ID(), 'services-category' );

$layout = get_query_var( 'avelux_services_layout' );
$more_text = get_query_var( 'avelux_read_more' );

if ( empty($layout) ) {

    $layout = 'photos';
}

if ( !empty($item_cats) ) {

	$item_cat = $item_cats[0]->name;
}

if ( empty($meta['external_link']) ) {

    $meta['link'] = get_the_permalink();
}       

$background_image = '';
if ( has_post_thumbnail() AND $layout == 'photos' ) {

    $background_image = get_the_post_thumbnail_url( get_The_ID(), 'avelux-gallery' );
}


?>
<article id="post-<?php the_ID(); ?>">
    <div class="lte-description">
        <?php

            if ( $layout == 'cars' ) {

                if ( !empty($meta['header'])) {

                    $header = lte_string_parse($meta['header']);
                }


                echo '<div class="lte-info">';

                    if ( !empty($meta['services-vip']) ) {

                        echo '<div class="rate"><span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span></div>';
                    }

                    echo '<h6 class="lte-header">'.wp_kses_post($header).'</h6>';


                    if ( !empty($meta['services-cut']) ) {

                        echo '<span class="lte-cut">'.wp_kses_post($meta['services-cut']).'</span>';
                    }      
                    
                    if ( !empty($meta['services-price']) ) {

                        echo '<span class="lte-price">'.wp_kses_post(lte_string_parse($meta['services-price'])).'</span>';
                    }      

                echo '</div>';
            }


            if ( has_post_thumbnail() ) {

                echo '<a href="'.esc_url( $meta['link'] ).'" class="lte-photo-wrapper">';

                    if ( $layout == 'cars' ) {

                        the_post_thumbnail( 'avelux-rental' );
                    }
                        else
                    if ( $layout == 'photos-slider' ) {

                        the_post_thumbnail( 'avelux-services' );
                    }
                        else {

                        the_post_thumbnail( 'avelux-services' );
                    }
                    
                echo '</a>';
            }
        ?>
        <?php

        if ( $layout != 'cars' ):

        ?>

        <div class="lte-info">
            <?php
                // Subheader
                if ( !empty($meta['header']) ) {

                    echo '<span class="lte-subheader">'.esc_html($meta['header']).'</span>';
                }                  
            ?>
            <a href="<?php echo esc_url( $meta['link'] ); ?>" class="lte-link">
                <?php 

                    $x = get_query_var( 'avelux_services_x' );
                    if ( !empty($x)) {

                        echo '<span class="lte-number">'.sprintf('%02d', $x).'.</span>';
                    }

                ?>
                <h6 class="lte-header"><?php echo wp_kses_post($header); ?></h6>
            </a>
            <?php

                if ( !empty($meta['services-cut']) ) {

                    echo '<span class="lte-cut">'.wp_kses_post($meta['services-cut']).'</span>';
                }

                if ( !empty($meta['price']) ) {

                    echo '<span class="lte-price">'.wp_kses_post(lte_string_parse($meta['price'])).'</span>';
                }        

                if ( !empty($more_text) ) {

                    echo lte_button_sc([
                        'color' =>  'transparent',
                        'href'  =>  $meta['link'],
                        'header'    =>  $more_text,
                    ]);
                }    
            ?>        
        </div>
        <?php

        endif;

        ?>        
    </div>
</article>
