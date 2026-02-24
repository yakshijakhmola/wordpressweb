<?php
    $theme_url = get_template_directory_uri();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="canonical" href="https://numismaticsacademy.com/" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="shorcut / icon" type="image/x-icon" href="<?php echo $theme_url ?>/img/favicon.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="<?php echo $theme_url ?>/css/style.css">
    <link rel="stylesheet" href="<?php echo $theme_url ?>/css/responsive.css">
    <title <?php bloginfo('name')?> <?php bloginfo('description')?>></title>
</head>

<body <?php body_class(); ?>>
    <div class="navbar-design">
        <div class="container-fluid">
            <div class="nac-design">
                <div class="nac-logo">
                    <a href="https://numismaticsacademy.com/"><img src="<?php echo get_header_image(); ?>" alt="nac-logo"></a>
                </div>
                <div class="nac-menu">
                    <?php
                        wp_nav_menu(array(
                            'theme_location' => 'primary-menu',
                            'menu_class' => 'menu-ul'
                        ))
                    ?>
                    <!-- <ul class="menu-ul">
                        <li><a href="https://numismaticsacademy.com/">Home</a>
                            <div class="list-item">
                                <ul>
                                    <li><a href="about.html" class="">ABOUT NAC</a></li>
                                </ul>
                            </div>
                        </li>
                        <li><a href="nac-offerings.html">NAC OFFERINGS</a></li>
                        <li><a href="nac-learning-kit.html">NAC LEARNING KIT</a></li>
                        <li><a href="gallery.html">GALLERY</a></li>
                        <li><a href="career.html">CAREER Franchise</a></li>
                        <li><a href="blogs.html">Blogs</a></li>
                        <li><a href="contact.html">CONTACT NAC</a></li>
                    </ul> -->
                </div>
                <a id="openform" class="themebtn1 navbar-explorebtn">Ask Here</a>
                <i class="fa-solid fa-bars" id="openmenu"></i>
            </div>
        </div>
    </div>  
<div class="exploredesign" id="formdesignclose">
    <div class="explore-head">
        <h5>Numismatics Academy (NAC)
            Edutainment Powerhouse and Lifelong Learning Platform for Kids</h5>
        <p>Sign-up now and give your child the gift of knowledge and adventure!</p>
    </div>
    <i class="fa-solid fa-xmark" id="closeform"></i>
    <form action="contact-form-details.php" method="post">
        <div class="mb-20">
            <input type="text" class="form-control" placeholder="Name*" required name="name">
        </div>
        <div class="mb-20">
            <div class="mb-20">
                <input type="number" class="form-control" placeholder="Phone number*" required name="phone"
                    id="usernumber" oninput="validateInput()">
            </div>
        </div>
        <div class="mb-20">
            <input type="email" class="form-control" placeholder="Email" required name="email">
        </div>
        <div class="mb-20">
            <select class="form-control" name="service">
                <option value="Your Interest" selected>Your Interest</option>
                <option value="Experiential Learning Centre">Experiential Learning Centre</option>
                <option value="Discovery Lab">Discovery Lab</option>
                <option value="Edutainment Trip">Edutainment Trip</option>
            </select>
        </div>
        <div class="mb-20">
            <textarea class="form-control" placeholder="Remarks" name="msg"></textarea>
        </div>
        <button class="banner" type="submit" name="submit"><span
                class="butn butn__new"><span>SEND</span></span></button>
    </form>
</div>
<div class="mobile-menu" id="mobilemenu">
    <div class="mobile-logo">
        <a href="https://numismaticsacademy.com/"><img src="<?php echo get_header_image(); ?>" alt="nac-logo"></a>
    </div>
    <i class="fa-solid fa-xmark" id="closebtn"></i>
    <?php
      wp_nav_menu(array(
        'theme_location' => 'primary-menu',
        'menu_class' => 'mobile-menuul'
      ))
    ?>
    <!-- <ul class="mobile-menuul">
        <li><a href="https://numismaticsacademy.com/">Home</a></li>
        <li><a href="about.html">About Nac</a></li>
        <li><a href="nac-offerings.html">Nac Offerings</a></li>
        <li><a href="nac-learning-kit.html">NAC Learning Kit</a></li>
        <li><a href="gallery.html">GALLERY</a></li>
        <li><a href="career.html">Career Franchise</a></li>
        <li><a href="blogs.html">Blogs</a></li>
        <li><a href="contact.html">Contact NAC</a></li>
    </ul> -->
</div>