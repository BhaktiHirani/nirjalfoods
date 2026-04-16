<?php
/**
* Template Name: List Industries Page
*/
?>

<?php get_header(); ?>

<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-lg-7 col-12">
            <?php if( have_rows('sections') ): ?>
                <?php while ( have_rows('sections') ) : the_row(); ?>
                    <?php if( get_row_layout() == 'industries' ): ?>
                        <img src="<?php echo get_sub_field('image'); ?>" alt="" class="industry-image">
                    <?php endif; ?>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
        <div class="col-lg-5 col-12">
            <ul class="industry-list">
                <?php if( have_rows('sections') ): ?>
                    <?php while ( have_rows('sections') ) : the_row(); ?>
                        <?php if( get_row_layout() == 'industries' ): 
                            $title = get_sub_field('title');
                        ?>
                            <h2 class="industry-title mb-4"><?php echo esc_html($title); ?></h2>
                            <?php if( have_rows('industries_details') ): ?>
                                <?php while( have_rows('industries_details') ): the_row(); 
                                    $title = get_sub_field('title');
                                ?>
                                    <li class="mb-2 d-flex">
                                        <i class="fa-regular fa-circle-check mr-2 industry-icon" aria-hidden="true"></i>
                                        <?php echo esc_html($title); ?>
                                    </li>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php endwhile; ?>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<?php get_footer(); ?>
