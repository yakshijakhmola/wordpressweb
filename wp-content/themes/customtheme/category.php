<?php
    wp_head();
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
<div class="blog relative pt pb">
    <div class="container">
        <div class="row mt-20">
            <?php 
                while(have_posts()) :
                the_post();
                $blogimg = wp_get_attachment_image_src(get_post_thumbnail_id(),'full');
            ?>
            <div class="col-lg-4 col-md-4 mt-3">
                <a href="<?php the_permalink();?>" class="blog-card">
                    <div class="blog-image">
                        <img src="<?php echo esc_url($blogimg[0]); ?>" alt="history-currency">
                    </div>
                    <div class="blog-content">
                        <div class="blog-head"><h5><?php the_title(); ?></h5></div>
                        <div class="blog-para"><p><?php the_excerpt();?></p></div>
                        <div class="blog-btn"><a href="<?php the_permalink();?>" class="blogreadbtn">Learn More <i class="fa-solid fa-chevron-right"></i></a></div>
                    </div>
                </a>
            </div>
            <?php endwhile; ?>
            <?php wp_pagenavi();?>
        </div>
    </div>
    <div class="right-bg-border2 animate-left-right-2">
        <img src="<?php echo $theme_url; ?> /img/left-border-circle.png" alt="right-border-circle">
    </div>
</div>
<?php get_footer(); ?>
<?php Wp_footer(); ?>