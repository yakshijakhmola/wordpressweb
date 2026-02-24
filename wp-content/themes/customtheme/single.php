<?php
    $theme_url = get_template_directory_uri();
?>
<header class="blogs-header">
    <?php get_header(); ?>
    <div class="breadcrumb-content">
        <div class="container">
            <div class="row centerdiv">
                <div class="col-lg-12">
                    <div class="centerhead">
                        <h2><?php the_title(); ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
    <div class="blog-detail pt pb">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-8">
                    <div class="blog-detail-content">
                        <div class="blog-detail-head">
                            <h2 class="mb-20"><?php the_title(); ?></h2>
                        </div>
                        <div class="blog-detail-para">
                            <p class="mb-3"><?php the_content(); ?></p>
                        </div>
                        <?php comment_form();?>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <?php get_sidebar(); ?>
                </div>
            </div>
        </div>
   </div>
<?php get_footer(); ?>