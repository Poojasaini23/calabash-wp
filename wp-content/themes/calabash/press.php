<?php /* Template Name: press */
get_header("white"); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="container-fluid">
    <div class="row about-banner">
        <div class="col-md-12 px-0 ">
            <img src="<?php the_field("press_header_banner");?>" />
        </div>
    </div>
</div>

<div class="press-section">
    <div class="thumb-image-1">
        <a class="press-section-1-thumb">
            <img src="<?php the_field("left_thumbnail_image"); ?>" alt="" />
        </a>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto press-section-1">
                <h2 class="press-section-1-title">
                    <?php the_field("press_section_1_title");?>
                </h2>
                <?php if ( have_rows('press_section_1_repeater') ) : ?>
                <?php while( have_rows('press_section_1_repeater') ) : the_row(); ?>
                <div class="press-section-repeater row">
                    <div class="col-md-4 press-section-left">
                        <img src="<?php the_sub_field("image");?>" alt="">
                    </div>
                    <div class="col-md-8 press-section-right">
                        <h3><?php the_sub_field("title");?></h3>
                        <?php the_sub_field("content");?>
                        <div class="press-section-button">
                            <a target="_blank" href="<?php the_sub_field("text_url");?>">
                                <?php the_sub_field("text");?>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="thumb-image-first">
        <a class="press-section-1-thumb-right">
            <img src="<?php the_field("right_thumbnail_image"); ?>" alt="" />
        </a>
    </div>
</div>


<?php endwhile;
endif; ?>
<?php get_footer("black"); ?>

</div>