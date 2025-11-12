<?php get_header(); ?>

<!-- Hero Section -->
<section class="hero" style="
    background: url('<?php echo get_template_directory_uri(); ?>/assets/images/interor-desgin.jpg') no-repeat center center/cover;
    padding:100px 20px;
    text-align:center;
    color:#fff;
">
    <h1 style="font-size:48px; margin-bottom:20px;">Veltrionix Interiors</h1>
    <p style="font-size:20px; margin-bottom:30px;">Elegant Interior Design Studio</p>
    <a href="<?php echo get_post_type_archive_link('project'); ?>"
        style="display:inline-block; padding:15px 30px; background:#2A394F; color:#fff; text-decoration:none; font-weight:bold; border-radius:5px;">
        Explore Projects
    </a>
</section>

<!-- About Section -->
<section class="about" style="padding:50px 20px; background:#f5f5f5; text-align:center;">
    <h2 style="margin-bottom:20px;">About Veltrionix</h2>
    <p style="max-width:700px; margin:0 auto; line-height:1.6;">
        We are a boutique interior design studio creating elegant and timeless spaces for our clients. Our team blends creativity and functionality to design spaces that inspire and delight.
    </p>
</section>
<!--Our services-->
<div class="services-wrapper">
    <div class="service-item">
        <div class="service-icon">🛠️</div>
        <h3>Space Planning and Layout Design</h3>
        <p>This involves analyzing the available space and creating a functional and aesthetically pleasing layout for the room.</p>
    </div>
    <div class="service-item">
        <div class="service-icon">🌐</div>
        <h3>Color and Material Selection</h3>
        <p>Designers help select appropriate colors, finishes, and materials for walls, floors, cabinetry, and other surfaces.</p>
    </div>
    <div class="service-item">
        <div class="service-icon">💡</div>
        <h3>Furniture and Decor Selection</h3>
        <p>This includes selecting and sourcing furniture, fixtures, lighting, art, and accessories that fit the project's style and budget.</p>
    </div>
    <div class="service-item">
        <div class="service-icon">📈</div>
        <h3>Project Management</h3>
        <p>This is a comprehensive service that involves overseeing the entire project, from the initial concept and budgeting to the final installation.</p>
    </div>
</div>





<!--Why Choose US-->
<section class="services-section container">
    <h2>Why Choose Us</h2>
    <div class="services-grid">
        <div class="service-card">
            <h3>Innovation</h3>
            <p>We apply cutting-edge solutions to ensure your project stands out.</p>
        </div>
        <div class="service-card">
            <h3>Expert Team</h3>
            <p>Our team has years of experience delivering successful projects.</p>
        </div>
        <div class="service-card">
            <h3>Client Satisfaction</h3>
            <p>We put our clients first and ensure their vision is realized perfectly.</p>
        </div>
        <div class="service-card">
            <h3>Reliable Support</h3>
            <p>Ongoing support to maintain and enhance your projects after launch.</p>
        </div>
    </div>
</section>
<!--Our Team-->
<section class="our-team">
    <div class="container">
        <h2>Our Team</h2>

        <div class="team-grid">
            <!-- Row 1 -->
            <div class="team-member">
                <h3>John Doe</h3>
                <p>CEO & Founder</p>
            </div>
            <div class="team-member">
                <h3>Jane Smith</h3>
                <p>Lead Designer</p>
            </div>
            <div class="team-member">
                <h3>Mark Johnson</h3>
                <p>Project Manager</p>
            </div>

            <!-- Row 2 -->
            <div class="team-member">
                <h3>Emily Davis</h3>
                <p>Developer</p>
            </div>
            <div class="team-member">
                <h3>Alex Brown</h3>
                <p>Designer</p>
            </div>
            <div class="team-member">
                <h3>Sophie Lee</h3>
                <p>Marketing</p>
            </div>
            <div class="team-member">
                <h3>Michael White</h3>
                <p>Support</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to action (CTA)-->
<section class="contact" id="contact">
    <h2>Contact Us</h2>
    <div class="contact-cards">

        <!-- Card 1: Location -->
        <div class="contact-card">
            <div class="icon">📍</div>
            <h3>Our Location</h3>
            <p>Amman, Jordan</p>
        </div>

        <!-- Card 2: Phone -->
        <div class="contact-card">
            <div class="icon">📞</div>
            <h3>Call Us</h3>
            <p>00962789578399</p>
        </div>

        <!-- Card 3: Follow Us -->
        <div class="contact-card">
            <h3>Follow Us</h3>
            <div class="social-icons">
    <a href="#"><i class="fab fa-facebook-f"></i></a>
    <a href="#"><i class="fab fa-twitter"></i></a>
    <a href="#"><i class="fab fa-linkedin-in"></i></a>
    <a href="#"><i class="fab fa-instagram"></i></a>
</div>

        </div>

    </div>
</section>





<!-- Latest Projects -->
<section class="latest-projects" style="padding:50px 20px;">
    <h2 style="text-align:center; margin-bottom:40px;">Latest Projects</h2>
    <div class="project-grid" style="display:flex; gap:20px; flex-wrap:wrap; justify-content:center;">
        <?php
        $latest = new WP_Query([
            'post_type' => 'project',
            'posts_per_page' => 3
        ]);

        if ($latest->have_posts()):
            while ($latest->have_posts()): $latest->the_post(); ?>
                <div class="project-card" style="border:1px solid #ddd; padding:15px; width:300px; text-align:center; border-radius:5px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
                    <!-- Featured Image -->
                    <?php if (has_post_thumbnail()) {
                        the_post_thumbnail('medium', ['style' => 'width:100%; height:auto; border-radius:5px;']);
                    } ?>

                    <!-- Project Title -->
                    <h3 style="margin:15px 0 10px;"><?php the_title(); ?></h3>

                    <!-- Category Badge -->
                    <?php
                    $categories = get_the_terms(get_the_ID(), 'project_category');
                    if ($categories && !is_wp_error($categories)) {
                        foreach ($categories as $category) {
                            echo '<span class="category-badge" style="display:inline-block; background:#eee; padding:3px 8px; margin:2px; border-radius:3px; font-size:12px;">'
                                . esc_html($category->name) .
                                '</span>';
                        }
                    }
                    ?>

                    <!-- Client Name -->
                    <?php
                    if (function_exists('get_field')) {
                        $client = get_field('client_name');
                        if ($client) echo '<p style="margin-top:10px;"><strong>Client:</strong> ' . esc_html($client) . '</p>';
                    } else {
                        $client = get_post_meta(get_the_ID(), 'client_name', true);
                        if ($client) echo '<p style="margin-top:10px;"><strong>Client:</strong> ' . esc_html($client) . '</p>';
                    }
                    ?>

                    <!-- View Details Button -->
                    <a href="<?php the_permalink(); ?>" style="display:inline-block; margin-top:10px; padding:10px 20px; background:#333; color:#fff; text-decoration:none; border-radius:3px;">View Details</a>
                </div>
        <?php endwhile;
            wp_reset_postdata();
        else:
            echo '<p style="text-align:center;">No projects found.</p>';
        endif;
        ?>
    </div>
</section>
<script>


<?php get_footer(); ?>