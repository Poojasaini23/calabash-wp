<?php /* Template Name: lunch-menu  */ 
get_header();  ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>





<div class="container-fluid">
    <div class="row lunch-menu-section">
        <div class="col-lg-6 pd-left">
            <div class="left-section">
                <div class="menu-left-section">
                    <div class="left-section-title">
                        <?php the_field("lunch_bar_title");?>
                    </div>
                    <div class="left-section-content">
                        <?php the_field("lunch_bar_content");?>
                    </div>
                </div>
                <div class="lunch_bar_button ">

                    <a href="<?php the_field("lunch_bar_button_link");?>" class="base-button">
                        <?php the_field("lunch_bar_button");?>
                    </a>

                </div>
                <div class="lunch_bar_bottom_button ">

                    <a href="<?php the_field("lunch_bar_bottom_button_link");?>" class="base-button bottom-btn">
                        <?php the_field("lunch_bar_bottom_button");?>
                    </a>

                </div>
            </div>
        </div>
        <div class="col-lg-6 pd-lunch">
            <a class="lunch_bar_right_image">
                <img src="<?php the_field("lunch_bar_right_image"); ?>" alt="" />
            </a>
            <div class="lunch-bar-right">
                <div class="lunch-bar-right-title">
                    <?php the_field("lunch_bar_right_title"); ?>
                </div>
                <div class="lunch-bar-right-content">
                    <?php the_field("lunch_bar_right_content"); ?>
                </div>
            </div>
        </div>
    </div>

</div>







<?php endwhile;
endif; ?>



<?php get_footer("black"); ?>