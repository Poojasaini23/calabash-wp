<?php /* Template Name: index  */ 
get_header("white");  ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-12 homepage-sliders px-0">




            <div class="left-overlay"></div>


            <div class="slider-content">

                <div class="slider-image-content"
                    style="background-image:url('<?php the_field("homepage_background_image");?>')">
                    <!-- <img src="<?php the_field('homepage_background_image');?>" /> -->


                </div>




                <div class="home-cont-sections">
                    <div class="slider-home-title">
                        <?php the_field("title_on_image");?>
                    </div>

                    <div class="index-bg-color"> </div>

                    <div class="row home-footer-up">

                        <div class="col-lg-5">

                            <div class="slider-home-content">
                                <?php the_field("description_on_image");?>
                            </div>
                        </div>


                        <div class="col-lg-7 home-footer-section">
                            <div class="homepage-footer">



                                <?php if ( have_rows('homepage_footer_repeater') ) : ?>

                                <?php while( have_rows('homepage_footer_repeater') ) : the_row(); ?>
                                <div class="hm-1">

                                        <?php  $fea=get_sub_field("option_button"); 

                                    if( $fea=="same tab") { ?>
                                    <a href="<?php the_sub_field('title_link'); ?>">
                                        <?php the_sub_field('title'); ?>
                                    </a>
                                    <?php }
                        
                                    if( $fea=="new tab") {?>
                                    <a target="_blank" href="<?php the_sub_field('title_link'); ?>">
                                        <?php the_sub_field('title'); ?>
                                    </a>
                                    <?php } ?>

                                </div>
                                <?php endwhile; ?>

                                <?php endif; ?>


                            </div>

                        </div>

                    </div>




                    <div class="right-fly-image" style="background-image:url('<?php the_field("leaf_image");?>')">
                        <img src="<?php the_field('leaf_image');?>" style="visibility:hidden;" />
                    </div>




                </div>













            </div>


        </div>




    </div>
</div>




<?php endwhile;
endif; ?>