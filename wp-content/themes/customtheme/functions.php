<?php
register_nav_menus(array(
    'primary-menu' => 'Numismatics Menu'
));
add_theme_support('post-thumbnails');
add_theme_support('custom-header');
add_theme_support('custom-background');
register_sidebar(array(
    'name' => 'sidebar',
    'id' => 'sidebar'                                                                                                             
));
add_post_type_support('page', 'excerpt');
?>