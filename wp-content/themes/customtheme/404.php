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
                        <h2>Error</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<div class="error-box py-5">     
    <div class="container">
        <div class="row d-flex align-items-center justify-content-center">
            <!-- <div class="col-lg-6">
                <div class="error-img">
                    <img src="<?php echo $theme_url?>/img/404.jpg" alt="">
                </div>
            </div> -->
            <div class="col-lg-6">
                <div style="error-container">
                    <div class="explore-world">
                        <h2 style="font-size: 100px;">404</h2>
                    </div>
                    <div class="world-blue">
                        <h3 style="font-size: 60px; font-weight: 700;">Not Found</h3>
                    </div>
                    <p class="text-center" style="font-size: 25px;">The resource requested could not be found on this server!</p>
                    <div class="btnflex d-flex align-items-center justify-content-center mt-4">
                        <a class="themebtn1"
                            href="<?php echo site_url(); ?>"
                            target="_blank">Back to Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php get_footer(); ?>