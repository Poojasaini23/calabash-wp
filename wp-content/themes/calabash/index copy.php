<?php /* Template Name: index  */ 
get_header("white");  ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-12 homepage-slider px-0">




            <?php if ( have_rows('homepage_slider') ) : ?>

            <?php while( have_rows('homepage_slider') ) : the_row(); ?>
            <div class="slider-content">

                <div class="slider-image-content"
                    style="background-image:url('<?php the_sub_field("background_image");?>')">
                    <!-- <img src="<?php the_sub_field('background_image');?>" /> -->




                    <div class="home-cont-section">
                        <div class="slider-home-title">
                            <?php the_sub_field('title');?>
                        </div>



                        <div class="row">

                            <div class="col-lg-5">
                                <div class="slider-home-content">
                                    <?php the_sub_field('descriptions');?>
                                </div>

                            </div>
                            <div class="col-lg-7">
                                <div class="homepage-footer">



                                    <?php if ( have_rows('homepage_footer_repeater') ) : ?>

                                    <?php while( have_rows('homepage_footer_repeater') ) : the_row(); ?>
                                    <div class="hm-1">


                                        <?php the_sub_field('title'); ?>
                                    </div>
                                    <?php endwhile; ?>

                                    <?php endif; ?>


                                </div>

                            </div>
                        </div>


                        <div class="right-fly-image" style="background-image:url('<?php the_sub_field("image");?>')">
                            <img src="<?php the_sub_field('image');?>" style="visibility:hidden;" />
                        </div>

                    </div>



                </div>


            </div>
            <?php endwhile; ?>

            <?php endif; ?>

        </div>
    </div>
</div>







<div class="main-container">
  <div class="img img-1"></div>
  <div class="img img-2"></div>
  <div class="img img-3"></div>
  <div class="img img-4"></div>
  <div class="img img-5"></div>
  <div class="title title-1">San Francisco</div>
  <div class="title title-2">Hong Kong</div>
  <div class="title title-3">London</div>
  <div class="title title-4">New York</div>
  <div class="title title-5">Tokyo</div>
  <div class="info-container">
    <h3>CSS gallery powered by <a href="http://animista.net" target="_blank">Animista.net</a></h3>
    <h4>Appearing animations</h4>
    <p><a href="http://animista.net/play/background/ken-burns/kenburns-top" target="_blank">kenburns-top</a>, <a href="http://animista.net/play/background/ken-burns/kenburns-bottom" target="_blank">kenburns-bottom</a>, <a href="http://animista.net/play/background/ken-burns/kenburns-left" target="_blank">kenburns-left</a>, <a href="http://animista.net/play/background/ken-burns/kenburns-right" target="_blank">kenburns-right</a></p>
    <p><a href="http://animista.net/play/text/focus-in/focus-in-contract" target="_blank">focus-in-contract</a></p>
    <p><a href="http://animista.net/play/entrances/slide-in/slide-in-bottom" target="_blank">slide-in-bottom</a></p>
    <h4>Disappearing animations</h4>
    <p><a href="http://animista.net/play/exits/fade-out/fade-out" target="_blank">fade-out</a></p>
    <p><a href="http://animista.net/play/text/blur-out/text-blur-out" target="_blank">text-blur-out</a></p>
  </div>
  <div class="loader-container">
    <div class="loader"> </div>
    <p>Loading images...</p>
  </div>
</div>
<div class="preloaded"></div>



















<?php endwhile;
endif; ?>