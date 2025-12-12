<?php /* Template Name: contact-us  */ 
get_header();  ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>







    <div class="container-fluid custom-cf ">
        <div class="row contact-section">
            <div class="col-lg-6 contact-left">
                <div class="contact-left-content">

                    <img src="<?php the_field("contact_left_image"); ?>" alt="" />

                </div>
            </div>
            <div class="col-lg-6 contact-right white-cont shadow-lg ">
                <div class="white-cont-sec">
                    <div class="contact-title">
                        <?php the_field("contact_title"); ?>
                    </div>
                    <div class="contact-content">
                        <?php the_field("contact_content"); ?>
                    </div>
                    <div class="contact-form">

                        <?php the_content();?>
                    </div>
                </div>
            </div>
        </div>

    </div>





    <?php endwhile;
        endif; ?>



    <?php get_footer("black"); ?>


