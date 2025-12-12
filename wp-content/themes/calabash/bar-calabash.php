<?php /* Template Name: marketplace  */ 
get_header("white");  ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>



<div class="container-fluid">
    <div class="row marketplace-section">


        <?php $fea=get_field("display_side_options");?>


        <?php if($fea=="left") {?>

        <div class="col-md-6 pd">
            <div class="marketplace-content">
                <div class="left-section-title ">
                    <?php the_field("bar_calabash_title");?>
                </div>
                <div class="left-section-content">
                    <?php the_field("bar_calabash_content");?>
                </div>
            </div>
        </div>

        <?php }?>

        <?php if($fea=="right") {?>


        <div class="col-md-6 pd ml-auto">
            <div class="marketplace-content-right">
                <div class="left-section-title ">
                    <?php the_field("bar_calabash_title");?>
                </div>
                <div class="left-section-content">
                    <?php the_field("bar_calabash_content");?>
                </div>
                <div class="for-bar-button">


                    <a href="<?php the_field("bar_calabash_button_link");?>" class="base-button"><?php the_field("bar_calabash_button");?></a>

                </div>
            </div>
        </div>


        <?php }?>

    </div>
</div>




<?php endwhile;
endif; ?>
<?php get_footer(); ?>


</div>
</div>