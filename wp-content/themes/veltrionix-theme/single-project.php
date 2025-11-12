<?php get_header(); ?>

<main class="single-project container">

    <?php while (have_posts()) : the_post(); ?>

        <!-- Breadcrumbs -->
        <nav class="breadcrumbs">
            <a href="<?php echo home_url(); ?>">Home</a> ›
            <?php
            // Link back to the archive page according to CPT
            $projects_archive = get_post_type_archive_link('project');
            if ($projects_archive) {
                echo '<a href="' . esc_url($projects_archive) . '">All Projects</a>';
            }
            ?>

            <span><?php the_title(); ?></span>
        </nav>


        <article class="project-detail">

            <!-- Featured Image -->
            <?php if (has_post_thumbnail()) : ?>
                <div class="project-images">
                    <?php the_post_thumbnail('large'); ?>
                </div>
            <?php endif; ?>

            <!-- Title & Client Info -->
            <h1><?php the_title(); ?></h1>

            <p class="project-meta">
                <?php
                $client_name = get_post_meta(get_the_ID(), 'client_name', true);
                $project_date = get_post_meta(get_the_ID(), 'project_date', true);
                ?>
                <?php if ($client_name) : ?>
                    <strong>Client:</strong> <?php echo esc_html($client_name); ?> |
                <?php endif; ?>
                <?php if ($project_date) : ?>
                    <strong>Project Date:</strong> <?php echo date('F j, Y', strtotime($project_date)); ?> |
                <?php endif; ?>
                <strong>Published:</strong> <?php the_date(); ?>
            </p>

            <!-- Full Description -->
            <div class="project-description">
                <?php the_content(); ?>
            </div>

            <!-- Categories -->
            <div class="project-categories">
                <?php the_terms(get_the_ID(), 'project_category', '<strong>Categories:</strong> ', ', '); ?>
            </div>

        </article>

        <!-- Related Projects -->
        <section class="related-projects">
            <h3>Related Projects</h3>
            <div class="projects-grid">
                <?php
                $terms = wp_get_post_terms(get_the_ID(), 'project_category', ['fields' => 'ids']);
                if (!empty($terms)) {
                    $related = new WP_Query([
                        'post_type' => 'projects', // تأكد اسم CPT
                        'posts_per_page' => 3,
                        'post__not_in' => [get_the_ID()],
                        'tax_query' => [[
                            'taxonomy' => 'project_category',
                            'field' => 'term_id',
                            'terms' => $terms,
                        ]]
                    ]);

                    if ($related->have_posts()) :
                        while ($related->have_posts()) : $related->the_post(); ?>
                            <div class="project-card">
                                <?php if (has_post_thumbnail()) : ?>
                                    <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium'); ?></a>
                                <?php endif; ?>
                                <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                            </div>
                <?php endwhile;
                        wp_reset_postdata();
                    else :
                        echo '<p>No related projects found.</p>';
                    endif;
                } else {
                    echo '<p>No related projects found.</p>';
                }
                ?>
                <?php
                $project_date = get_field('project_date'); // ACF field
                if ($project_date) :
                    echo '<p>Project Date: ' . date('F j, Y', strtotime($project_date)) . '</p>';
                endif;
                ?>

            </div>
        </section>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>


