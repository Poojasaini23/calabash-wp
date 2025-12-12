<!-- footer -->
<?php wp_footer(); ?>




<div class=" white-footer black-footer">
    <div class="bg-color">
        <div class="container-fluid custom-cf ">
            <div class="row footer-sections">
                <div class="col-md-5 footer-menu">
                    <div class="footer-menu-1">
                        <a target="_blank" href="<?php the_field("black_footer_menu_1_link","options");?>">
                            <?php the_field("black_footer_menu_1","options");?>
                        </a>
                    </div>



                    <a class="footer-menu-image"
                        style="background-image:url('<?php the_field("white_footer_menu_image", "options"); ?>')">
                        <img src="<?php the_field("white_footer_menu_image", "options"); ?>" alt=""
                            style="visibility:hidden;">
                    </a>


                </div>

                <div class="col footer-menu">
                    <div class="footer-menu-2">
                        <a href="<?php the_field("black_footer_menu_2_link","options");?>">
                            <?php the_field("black_footer_menu_2","options");?>
                        </a>
                    </div>
                </div>
                <div class="col footer-menu">
                    <div class="footer-menu-3">
                        <a href="<?php the_field("black_footer_menu_3_link","options");?>">
                            <?php the_field("black_footer_menu_3","options");?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>