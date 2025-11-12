<?php
        /**
         * Template Name: Contact Page
        */
get_header();?>
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/form.css">

<div class="contact-page" style="max-width:600px; margin:50px auto;">
    <h1>Contact Us</h1>

    <?php
    // Display massages
    if (isset($_SESSION['contact_message'])) {
        echo '<p style="color:' . $_SESSION['contact_message_type'] . '">' . $_SESSION['contact_message'] . '</p>';
        unset($_SESSION['contact_message']);
        unset($_SESSION['contact_message_type']);
    }

    ?>

    <form id="contact-form" method="post">
        <label for="full_name">Full Name *</label>
        <input type="text" id="full_name" name="full_name" required style="width:100%;margin-bottom:10px;">

        <label for="email">Email Address *</label>
        <input type="email" id="email" name="email" required style="width:100%;margin-bottom:10px;">

        <label for="phone">Phone Number</label>
        <input type="text" id="phone" name="phone" style="width:100%;margin-bottom:10px;">

        <label for="message">Message *</label>
        <textarea id="message" name="message" minlength="20" required style="width:100%;margin-bottom:10px;"></textarea>

        <!-- Honeypot field -->
        <input type="text" name="website" style="display:none">

        <button type="submit" name="contact_submit" style="padding:10px 20px;">Send Message</button>
    </form>

    <div id="google-map" style="height:300px; width:100%; background:#eee; text-align:center; line-height:300px; margin-top:20px;">
        Google Map Placeholder
    </div>

    <div class="company-info" style="margin-top:20px;">
        <p>Email: Veltrionix_interiors@gmail.com</p>
        <p>Phone: +962789578399</p>
        <p>Address: Amman, Jordan</p>
    </div>
</div>

<!-- Google Maps Script -->
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY"></script>
<script>
function initMap() {
    var location = {lat: 31.9539, lng: 35.9106}; // Amman
    var map = new google.maps.Map(document.getElementById('google-map'), {
        zoom: 12,
        center: location
    });
    var marker = new google.maps.Marker({
        position: location,
        map: map,
        title: "Our Location - Amman, Jordan"
    });
}
google.maps.event.addDomListener(window, 'load', initMap);
</script>

<?php get_footer(); ?>