<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package change-aweare
 */

get_header();
?>

	<main id="primary" class="site-main">

	<div class="main_filter" id="filter">
        <div class="overlay"></div>
        <div class="content">
            <div class="text-end">
                <button type="button" class="hide_filter"><i class="fa fa-times"></i></button>
            </div>
            <h4 class="filter_title">What are you looking for?</h4>
            <form>
                <div class="form-group row">
                    <div class="col-lg-6 my-5 mx-auto search-div">
                        <input type="text" class="form-control" id="firstName" placeholder="I'm Looking for">
                        <button class="search-btn"><i class="fa fa-search"></i></button>
                    </div>
                </div>
            </form>
            <div class="container">
                <div class="row">
                    <div class="col-lg-2">
                        <a href="#">
                            <div class="search-img-div">
                                <img src="img/product-1.png" />
                            </div>
                            <h5>
                                RPET Basic 15.6" Laptop Backpack - Grey
                            </h5>
                        </a>
                    </div>
                    <div class="col-lg-2">
                        <a href="#">
                            <div class="search-img-div">
                                <img src="img/product-2.png" />
                            </div>
                            <h5>
                                RPET Basic 15.6" Laptop Backpack - Grey
                            </h5>
                        </a>
                    </div>
                    <div class="col-lg-2">
                        <a href="#">
                            <div class="search-img-div">
                                <img src="img/product-3.png" />
                            </div>
                            <h5>
                                RPET Basic 15.6" Laptop Backpack - Grey
                            </h5>
                        </a>
                    </div>

                    <div class="col-lg-2">
                        <a href="#">
                            <div class="search-img-div">
                                <img src="img/product-4.png" />
                            </div>
                            <h5>
                                RPET Basic 15.6" Laptop Backpack - Grey
                            </h5>
                        </a>
                    </div>

                    <div class="col-lg-2">
                        <a href="#">
                            <div class="search-img-div">
                                <img src="img/product-5.png" />
                            </div>
                            <h5>
                                RPET Basic 15.6" Laptop Backpack - Grey
                            </h5>
                        </a>
                    </div>

                    <div class="col-lg-2">
                        <a href="#">
                            <div class="search-img-div">
                                <img src="img/product-1.png" />
                            </div>
                            <h5>
                                RPET Basic 15.6" Laptop Backpack - Grey
                            </h5>
                        </a>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <div class="main">
        <section class="section text-center">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto page-not">
                        <h2>
                            <?php the_field('title', 'option'); ?>
                        </h2>
                        <h3><?php the_field('sub_title', 'option'); ?></h3>
                        <p class="text-gray-dark">
                            <?php the_field('content', 'option'); ?>
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </div>

	</main><!-- #main -->

<?php
get_footer();
