<?php get_header("white"); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="container-fluid">
    <div class="row about-banner">
        <div class="col-md-12 px-0 ">
            <img src="<?php the_field("press_header_banner");?>" />
        </div>
    </div>
</div>

<div class="container">
    <div class="press-section-repeater row">
        <div class="col-md-12 press-section-left">
            <?php the_post_thumbnail();?>
        </div>
        <div class="col-md-12 press-section-right single-post-section">
            <h3><?php the_title();?></h3>
            <p><?php the_content();?></p>
        </div>
    </div>
</div>


<?php endwhile;
endif; ?>
<?php get_footer("black") ?>