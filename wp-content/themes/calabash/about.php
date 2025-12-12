<?php /* Template Name: About */
get_header("white"); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="container-fluid">
    <div class="row about-banner">
        <div class="col-md-12 px-0 ">
            <img src="<?php the_field("about_banner");?>" />
        </div>
    </div>
</div>


<div class="about-section-1">
    <div class="container">
        <div class="row about-first-seciton">
            <div class="thumb-image-first">
                <a class="about-section-2-thumb">
                    <img src="<?php the_field("about_thumb_image"); ?>" alt="" />
                </a>
            </div>
            <div class="col-lg-4">
                <div class="about-center">
                    <div class="about-center-title">
                        <?php the_field("about_center_title"); ?>
                    </div>
                    <div class="about-center-content">
                        <?php the_field("about_center_content"); ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="about-right-image zoom-in">
                    <img src="<?php the_field("about_right_image"); ?>" alt="" />
                </div>
            </div>
        </div>
    </div>
</div>



<div class="about-section-2">
    <div class="container">
        <div class="row pd-top">
            <div class="col-md-4">
                <a class="about-section-image">
                    <img src="<?php the_field("about_section_2_image"); ?>" alt="" />
                </a>
            </div>
            <div class="col-md-8">
                <div class="about-section-2">
                    <div class="about-section-2-title">
                        <?php the_field("about_section_2_title"); ?>
                    </div>
                    <div class="about-section-2-content">
                        <?php the_field("about_section_2_content"); ?>
                    </div>
                </div>
            </div>
            <div class="thumb-image-1">
                <a class="about-section-2-thumb">
                    <img src="<?php the_field("about_section_2_thumb"); ?>" alt="" />
                </a>
            </div>
        </div>
    </div>
</div>

<div class="about-section-3">
    <div class="container">
        <div class="row pd-top">
            <div class="thumb-image">
                <a class="about-section-3-thumbe">
                    <img src="<?php the_field("about_section_3_thumb"); ?>" alt="" />
                </a>
            </div>
            <div class="col-md-8 ab-sec-3 order-md-1 order-2">
                <div class="about-section-3">
                    <div class="about-section-3-title">
                        <?php the_field("about_section_3_title"); ?>
                    </div>
                    <div class="about-section-3-content">
                        <?php the_field("about_section_3_content"); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-4 ab-sec3-img order-md-2 order-1">
                <a class="about-section-3-image">
                    <img src="<?php the_field("about_section_3_image"); ?>" alt="" />
                </a>
            </div>
        </div>

    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-12 about-bottom-section">
            <a class="about-bottom-image">
                <img src="<?php the_field("about_bottom_image"); ?>" alt="" />
            </a>
            <div class="about-bottom-content">
                <?php the_field("about_bottom_content"); ?>
            </div>
        </div>
    </div>
</div>


<?php endwhile;
endif; ?>
<?php get_footer("black"); ?>

</div>