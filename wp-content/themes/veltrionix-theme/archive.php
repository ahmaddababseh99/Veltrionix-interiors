<?php get_header(); ?>

<main class="projects-archive container">

    <h1 class="archive-title">All Projects</h1>

    <?php if (have_posts()) : ?>
        <div class="projects-grid">
            <?php while (have_posts()) : the_post(); ?>
                <div class="project-card">
                    <div class="project-image">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium'); ?>
                            </a>
                        <?php else: ?>
                            <div class="placeholder-image">No Image</div>
                        <?php endif; ?>
                    </div>
                    <div class="project-info">
                        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <p><strong>Client:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'client_name', true)); ?></p>
                        <p><strong>Date:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'project_date', true)); ?></p>
                        <div class="project-categories">
                            <?php the_terms(get_the_ID(), 'project_category', '', ', '); ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <?php
        the_posts_pagination([
            'mid_size' => 2,
            'prev_text' => __('« Prev'),
            'next_text' => __('Next »'),
            'screen_reader_text' => ' ',
        ]);
        ?>

    <?php else : ?>
        <p class="no-projects">No projects found.</p>
    <?php endif; ?>

</main>

<?php get_footer(); ?>
