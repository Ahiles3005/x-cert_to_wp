<?php
/*
Template Name: Страница "Для заявителя"
*/

?>
<?php get_header(); ?>


<div class="container-12">
    <div class="grid-12">
        <div id="main" class="main clearfix">

            <!-- Page content -->
            <div id="content" class="content content-main ">
                <header id="content-header" class="content-header">


                    <!-- Page title -->
                    <h2 id="page-title" class="title page-title">Для заявителя</h2>


                </header>

                <!-- Page content -->
                <div class="region region-content">

                    <div id="block-system-main" class="block-system-main block block-system block-even">
                        <!-- Block title -->

                        <!-- Block content -->
                        <div class="content block-content clearfix">
                            <div class="view view-portfolio  portfolio-grid ">


                                <div class="view-content">
                                    <div class="portfolio-grid__list">

                                        <?php
                                        $applicants_query = new WP_Query(array(
                                                'post_type' => 'post',
                                                'posts_per_page' => -1,
                                                'cat' => 5,
                                                'ignore_sticky_posts' => true,
                                        ));

                                        if ($applicants_query->have_posts()) :
                                            while ($applicants_query->have_posts()) : $applicants_query->the_post();

                                                $thumb_id = get_post_thumbnail_id();
                                                $full_src = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'full') : '';
                                                $item_title = get_the_title();
                                                ?>

                                                <div class="portfolio-grid__item">

                                                    <?php if ($thumb_id) : ?>
                                                        <div class="views-field views-field-field-portfolio-image">
                                                            <div class="field-content"><a
                                                                        href="<?php echo esc_url($full_src); ?>"
                                                                        title=""

                                                                        data-colorbox-gallery="gallery-all-applicants"
                                                                        data-cbox-img-attrs="<?php echo esc_attr(wp_json_encode(array('title' => '', 'alt' => $item_title))); ?>">
                                                                    <?php echo get_the_post_thumbnail(get_the_ID(), 'full', array('alt' => $item_title, 'title' => '')); ?></a>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    <h5 class="views-field views-field-title"><span
                                                                class="field-content"><a
                                                                    href="<?php the_permalink(); ?>"><?php the_title(); ?></a></span>
                                                    </h5>
                                                    <div></div>
                                                </div>

                                                <?php
                                            endwhile;
                                            wp_reset_postdata();
                                        endif;
                                        ?>

                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php get_footer(); ?>
