<?php
/**
* Template Name: Maintainance Page
*/
?>

<?php get_header(); ?>




    <?php if( have_rows('sections') ): ?>
        <?php  while ( have_rows('sections') ) : the_row(); ?>

            <?php if( get_row_layout() == 'maintainance' ): ?>
                <?php if( have_rows('maintainance') ): ?>
                    <?php while( have_rows('maintainance') ): the_row(); ?>
                        <header id="fix-header" class="header-maintainance">

                            <div class="container">
                                <div class="main-header">
                                    <div class="logo mx-auto">
                                        <img src="<?php echo get_sub_field("maintainance_header_logo"); ?>" />
                                    </div>
                                
                                    
                                </div>
                            </div>    

                        </header>

    
                        <div class="main">

                            <section class="section text-center">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-lg-6 mx-auto page-not">
                                            
                                            <h3><?php echo get_sub_field("title"); ?></h3>
                                            <p class="text-gray-dark">
                                                <?php echo get_sub_field("content"); ?>
                                            </p>

                                            <h4 class="thankyou-h4">
                                                <a href="tel:987 654 3210"><i class="fa fa-phone me-2"></i><?php echo get_sub_field("number"); ?></a>
                                            </h4>
                                            <h4 class="thankyou-h4">
                                                <a href="mailto:info@changeaware.com"><i class="fa fa-envelope me-2"></i><?php echo get_sub_field("email"); ?></a>
                                            </h4>
                                            
                                        </div>
                                    </div>
                                </div>
                            </section>

                        </div>

                    <?php endwhile; ?>
                <?php endif; ?>
            <?php endif; ?>
        <?php endwhile; ?>
    <?php endif; ?>



<?php get_footer(); ?>