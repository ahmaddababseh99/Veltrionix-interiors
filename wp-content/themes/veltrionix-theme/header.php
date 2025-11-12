<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<nav class="main-navigation">
    <div class="nav-container">
        <a href="<?php echo home_url(); ?>" class="logo">MySite</a>

        <ul class="nav-menu">
            <li><a href="<?php echo home_url(); ?>">Home</a></li>
            <li><a href="<?php echo get_post_type_archive_link('project'); ?>">Projects</a></li>
            <li><a href="<?php echo home_url('/contact'); ?>">Contact</a></li>
            <li>
                <?php 
                $single_project = get_posts([
                    'post_type' => 'projects',
                    'posts_per_page' => 1,
                ]);
                if (!empty($single_project)) : ?>
                    <a href="<?php echo get_permalink($single_project[0]->ID); ?>">Single Project</a>
                <?php endif; ?>
            </li>
        </ul>

        <button id="mobile-menu" class="mobile-menu-toggle">☰</button>
    </div>
</nav>

<style>

</style>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const menuToggle = document.getElementById('mobile-menu');
    const menu = document.querySelector('.nav-menu');

    menuToggle.addEventListener('click', function(){
        menu.classList.toggle('active');
    });
});
</script>

