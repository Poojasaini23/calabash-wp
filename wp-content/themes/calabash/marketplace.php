<?php /* Template Name: marketplace  */ 
get_header("white");  ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


<div class="container-fluid">
    <div class="row marketplace-section">


        <?php  $fea=get_field("right_touch_box"); 

if( $fea=="left") { ?>

        <div class="col-md-6 pd">
            <div class="marketplace-content">
                <div class="left-section-title ">
                    <?php the_field("marketplace_title");?>
                </div>
                <div class="left-section-content">
                    <?php the_field("marketplace_content");?>
                </div>
            </div>
        </div>


        <?php } ?>


        <?php  $fea=get_field("right_touch_box"); 

if( $fea=="right") { ?>



        <div class="col-md-6 pd ml-auto">
            <div class="marketplace-content-right">
                <div class="left-section-title ">
                    <?php the_field("marketplace_title");?>
                </div>
                <div class="left-section-content">
                    <?php the_field("marketplace_content");?>
                </div>
            </div>
        </div>



        <?php } ?>


    </div>
</div>


<?php endwhile;
endif; ?>
<?php get_footer(); ?>


</div>
</div>