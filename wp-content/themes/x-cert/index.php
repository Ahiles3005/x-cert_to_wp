<?php get_header(); ?>


<div class="container-12">
    <div class="grid-12">
        <div id="main" class="main clearfix">

            <!-- Page content -->
            <div id="content" class="content content-main ">
                <header id="content-header" class="content-header">


                    <!-- Page title -->
                    <h2 id="page-title" class="title page-title"><?=get_the_title()?></h2>


                </header>

                <!-- Page content -->
                <div class="region region-content">

                    <div id="block-system-main" class="block-system-main block block-system block-even">
                        <!-- Block title -->

                        <!-- Block content -->
                        <div class="content block-content clearfix">
                            <div class="node node-page node-odd published no-comments node-full clearfix node-147">


                                <div class="content node-content">

                                    <!-- Node content -->
                                    <div class="field field-name-body field-type-text-with-summary field-label-hidden">
                                        <div class="field-items">
                                            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

                                                <?php the_content(); ?>
                                            <?php endwhile; endif; ?>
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
</div>


<?php get_footer(); ?>
