<?php /* Template Name: menu-page */ 
get_header();  ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-6 pd-left">
            <div class="left-section">
                <div class="menu-left-section">
                    <div class="left-section-title " data-wow-duration="1.6s" data-wow-delay=".3s">
                        <?php the_field("left_section_title");?>
                    </div>
                    <div class="left-section-content">
                        <?php the_field("left_section_content");?>
                    </div>
                </div>
                <div class="left-section-button " data-wow-duration="1.6s" data-wow-delay=".3s">
                    <?php  $cn = get_field("left_section_button"); if(!empty($cn)) { ?>
                    <a target="_blank" href="<?php the_field("left_section_button_link");?>" class="base-button">
                        <?php the_field("left_section_button");?>
                    </a>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="col-lg-6 pd-right menu-right-section">
            <div class="row">
                <?php if ( have_rows('right_section') ) : ?>
                <?php while( have_rows('right_section') ) : the_row(); ?>
                <div class="right-section col-sm-6">
                    <a class="right-section-image">
                        <img src="<?php the_sub_field("right_section_image"); ?>" alt="" />
                    </a>
                    <a target="_blank" href="<?php the_sub_field("pdf_link");?>">
                        <div class="right-section-title">
                            <?php the_sub_field('right_section_title'); ?>
                        </div>
                    </a>
                </div>
                <?php endwhile; ?>

                <?php endif; ?>
            </div>
        </div>
    </div>
</div>




<?php endwhile;
endif; ?>
<?php get_footer("black"); ?>


</div>