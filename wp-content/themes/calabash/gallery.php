<?php /* Template Name: gallery  */ 
get_header("white-gallery");  ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>



<div class="container-fluid">
    <div class="row">
        <div class="col-md-12 px-0 fea-slider-section">
            <div class="slider-for">

                <?php if ( have_rows('gallery_section') ) : ?>

                <?php while( have_rows('gallery_section') ) : the_row(); ?>

                <div class="gallery-banner" style="background-image:url('<?php the_sub_field("gallery_image");?>')">
                <img src="<?php the_sub_field("gallery_image"); ?>" /> 



                </div>

                <?php endwhile; ?>

                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<div class="fea-div">

    <div class="container-fluid">

        <div class="row">
            <div class="col-md-12 px-0">

                <div class="slider-nav">
                    <?php if ( have_rows('gallery_section') ) : ?>

                    <?php while( have_rows('gallery_section') ) : the_row(); ?>


                    <img src="<?php the_sub_field("gallery_image"); ?>" alt="" />


                    <?php endwhile; ?>

                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>





    <?php endwhile;
endif; ?>
    <?php get_footer(); ?>

</div>