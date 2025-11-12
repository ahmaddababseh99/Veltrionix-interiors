<?php
// تسجيل دعم الصورة البارزة
add_theme_support('post-thumbnails');

// Registering lists
function veltrionix_menus()
{
    register_nav_menus([
        'main-menu' => 'Main Menu',
    ]);
}
add_action('after_setup_theme', 'veltrionix_menus');

// Creating CPT for projects
function veltrionix_register_projects()
{
    register_post_type('project', [
        'labels' => [
            'name' => 'Project',
            'singular_name' => 'Project',
            'menu_name' => 'Project',
            'taxonomies' => ['project_category'], // Important

        ],
        'public' => true,
        'has_archive' => true,
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
        'menu_icon' => 'dashicons-portfolio',
    ]);


    register_taxonomy('project_category', 'project', [
        'label' => 'Project Categories',
        'hierarchical' => true,
    ]);
}
add_action('init', 'veltrionix_register_projects');
// Register AJAX actions
add_action('wp_ajax_filter_projects', 'filter_projects_callback');
add_action('wp_ajax_nopriv_filter_projects', 'filter_projects_callback');

function filter_projects_callback()
{
    $category = isset($_GET['category']) ? sanitize_text_field($_GET['category']) : '';

    $args = array(
        'post_type' => 'projects',
        'posts_per_page' => -1,
    );

    if ($category) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'project_category',
                'field'    => 'slug',
                'terms'    => $category,
            ),
        );
    }

    $query = new WP_Query($args);

    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post(); ?>
            <div class="project-card">
                <?php if (has_post_thumbnail()) : ?>
                    <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium'); ?></a>
                <?php endif; ?>
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <p>Client: <?php echo esc_html(get_post_meta(get_the_ID(), 'client_name', true)); ?></p>
            </div>
<?php endwhile;
        wp_reset_postdata();
    else :
        echo '<p>No projects found in this category.</p>';
    endif;

    wp_die();
}

if (!session_id()) session_start();

// Create table to activate theme
function create_contact_table()
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'contact_submissions';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        full_name tinytext NOT NULL,
        email varchar(100) NOT NULL,
        phone varchar(20),
        message text NOT NULL,
        submitted_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
add_action('after_switch_theme', 'create_contact_table');
// Prosess form
add_action('init', 'handle_contact_form');
function handle_contact_form()
{
    if (isset($_POST['contact_submit'])) {

        // Honeypot spam
        if (!empty($_POST['website'])) return;

        global $wpdb;
        $table = $wpdb->prefix . 'contact_submissions';

        $full_name = sanitize_text_field($_POST['full_name']);
        $email = sanitize_email($_POST['email']);
        $phone = sanitize_text_field($_POST['phone']);
        $message = sanitize_textarea_field($_POST['message']);

        if (empty($full_name) || empty($email) || empty($message) || strlen($message) < 20) {
            $_SESSION['contact_message'] = 'Please fill all required fields correctly.';
            $_SESSION['contact_message_type'] = 'red';
            return;
        }

        $wpdb->insert(
            $table,
            [
                'full_name' => $full_name,
                'email' => $email,
                'phone' => $phone,
                'message' => $message,
                'submitted_at' => current_time('mysql')
            ]
        );

        //Send email
        wp_mail(
            get_option('admin_email'),
            'New Contact Submission',
            "Name: $full_name\nEmail: $email\nPhone: $phone\nMessage:\n$message"
        );

        //Success message
        $_SESSION['contact_message'] = 'Thank you for your message!';
        $_SESSION['contact_message_type'] = 'green';
    }
}
