<!doctype html>
<html <?php language_attributes(); ?> class="no-js">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <title><?php wp_title(''); ?><?php if (wp_title('', false)) {
                                        echo ' :';
                                    } ?> <?php bloginfo('name'); ?></title>

    <link href="//www.google-analytics.com" rel="dns-prefetch">
    <link rel="shortcut icon" href="<?php echo $logo_image = get_field('favicon_ico', 'option'); ?>">
    <link rel="shortcut icon" href="<?php echo $logo_image = get_field('favicon_png', 'option'); ?>">

    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <meta name="theme-color" content="#db6237">
    <meta name="format-detection" content="telephone=no">

    <script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/wow.min.js"></script>
    <script>
        new WOW().init({
            mobile: false
        });
    </script>
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/animate.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/slick.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/slick-theme.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/style.css?v=1.4.1" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/jquery.fancybox.css" />

    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">

    <link href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i&display=swap" rel="stylesheet">


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant:wght@400;500;600;700&display=swap" rel="stylesheet">







    <!-- <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" /> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.2.0/aos.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.2.0/aos.js"></script>

    <script type='text/javascript' src='//www.opentable.com/widget/reservation/loader?rid=1066249&type=standard&theme=standard&color=1&iframe=true&domain=com&lang=en-US&newtab=false&ot_source=Restaurant%20website'>
    </script>

    <script type='text/javascript' src='https://www.opentable.com/r/calabash-reservations-oakland?restref=1066249&lang=en-US&ot_source=Restaurant%20website'>
    </script>




    <?php wp_head(); ?>

    <style>
        <?php echo get_field('css_text_area', 'option');
        ?>
    </style>
</head>

<body <?php body_class(); ?> style="background-image:url('<?php the_field("header_background_image"); ?>')" class="fea-body">

    <div class="site-loader">


        <div class="loader">
            <div class="loader__bar"></div>
            <div class="loader__bar"></div>
            <div class="loader__bar"></div>
            <div class="loader__bar"></div>
            <div class="loader__bar"></div>
            <div class="loader__ball"></div>
        </div>

    </div>




    <div class="overlay">

        <a id="back-to-top" class="" href="#"><i class="fa fa-angle-up"></i></a>
        <header class="white-header">
            <div class="header-top-section container-fluid">
                <div class="row">
                    <div class="col-sm-6 header-top-left">
                        <div class="header-top-left-title">
                            <?php the_field("header_top_left_title", "option"); ?>
                        </div>
                        <div class="header-top-left-button">
                            <a target="_blank" href="<?php the_field("header_top_left_button_url", "option"); ?>">
                                <?php the_field("header_top_left_button", "option"); ?>
                            </a>
                        </div>
                    </div>
                    <div class="col-sm-6 header-top-right">
                        <a target="_blank" href="<?php the_field("header_top_right_title_url", "option"); ?>">
                            <div class="header-top-left-title">
                                <?php the_field("header_top_right_title", "option"); ?>
                                <img src="<?php the_field("header_top_right_icon", "option"); ?>" alt="">
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 feature-header">
                        <div class="header-left-sec">
                            <!-- <a class="left-content" href="<?php echo get_home_url(); ?>">
                                <?php the_field("header_left_content", "options") ?>
                            </a> -->

                            <a class="left-content" data-fancybox-type="iframe" data-fancybox="" target="_blank" href="<?php the_field("reservation_link", "option"); ?>"><?php the_field("header_left_content", "options") ?></a>

                        </div>
                        <div class="header-center-sec">
                            <a class="navbar-brand mr-auto rotate desktop-menu" href="<?php echo get_home_url(); ?>">
                                <img src="<?php the_field("white_header_logo", "options"); ?>" alt="" />
                            </a>
                            <a class="navbar-brand mr-auto rotate mobile-menu" href="<?php echo get_home_url(); ?>">
                                <img src="<?php the_field("header_image_logo", "options"); ?>" alt="" />
                            </a>
                        </div>



                        <!-- <div class="header-right">menu</div> -->

                        <input type="checkbox" id="toggle" style="display:none;">
                        <label class="toggle-btn toggle-btn__cross" for="toggle">

                            <div class="head-menu" style="color:#fff;">
                                menu
                            </div>
                            <div class="cross-btn-image">
                                <div class="bar"></div>
                                <div class="bar"></div>
                                <div class="bar"></div>
                            </div>
                        </label>
                        <nav>


                            <!-- collapse  -->
                            <div class="navbar-collapse " id="navbarMobile">
                                <div class="navbar_content">




                                    <div class="container-fluid ">
                                        <div class="row menu-section">


                                            <div class="col-12 website-menu-heading">
                                                <?php the_field("website_menu_title", "options"); ?>
                                            </div>
                                            <div class="col">
                                                <?php if (have_rows('first_column_menu', "options")) : ?>
                                                    <?php while (have_rows('first_column_menu', "options")) : the_row(); ?>

                                                        <div class="first-menu-section">

                                                            <a href="<?php the_sub_field('link'); ?>">
                                                                <div class="first-menu-title">
                                                                    <?php the_sub_field('title'); ?>
                                                                </div>
                                                            </a>
                                                            <div class="first-menu-description">
                                                                <?php the_sub_field('description'); ?>
                                                            </div>


                                                        </div>
                                                    <?php endwhile; ?>
                                                <?php endif; ?>
                                            </div>
                                            <div class="col">

                                                <?php if (have_rows('second_column_menu', "options")) : ?>
                                                    <?php while (have_rows('second_column_menu', "options")) : the_row(); ?>

                                                        <div class="second-menu-section">
                                                            <?php $fea = get_sub_field("new_tab");

                                                            if ($fea == "same tab") { ?>
                                                                <a href="<?php the_sub_field('link'); ?>">
                                                                    <div class="second-menu-title">
                                                                        <?php the_sub_field('title'); ?>
                                                                    </div>
                                                                </a>
                                                            <?php }

                                                            if ($fea == "new tab") { ?>
                                                                <a target="_blank" href="<?php the_sub_field('link'); ?>">
                                                                    <div class="second-menu-title">
                                                                        <?php the_sub_field('title'); ?>
                                                                    </div>
                                                                </a>
                                                            <?php } ?>
                                                            <div class="second-menu-description">
                                                                <?php the_sub_field('description'); ?>
                                                            </div>



                                                        </div>
                                                    <?php endwhile; ?>
                                                <?php endif; ?>


                                            </div>

                                            <div class="col menu-third-col">

                                                <?php if (have_rows('third_column_menu', "options")) : ?>
                                                    <?php while (have_rows('third_column_menu', "options")) : the_row(); ?>
                                                        <div class="third-menu-section">
                                                            <div class="third-menu-title">
                                                                <?php the_sub_field('title'); ?>
                                                            </div>
                                                            <div class="third-menu-description">
                                                                <?php the_sub_field('description'); ?>
                                                            </div>
                                                        </div>
                                                    <?php endwhile; ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>













                                </div>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>








        </header>