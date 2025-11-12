<script>
document.addEventListener('DOMContentLoaded', function() {
    const filter = document.getElementById('project-category-filter');
    const grid = document.querySelector('.projects-grid');

    filter.addEventListener('change', function() {
        const category = this.value;

        fetch("<?php echo admin_url('admin-ajax.php'); ?>?action=filter_projects&category=" + category)
        .then(response => response.text())
        .then(data => {
            grid.innerHTML = data;
        });
    });
});

</script>
<footer class="footer">
  <div class="footer-container">
    <div class="footer-brand">
      <h2>MyWebsite</h2>
      <p>Modern & elegant solutions for your needs.</p>
    </div>

    <div class="footer-links">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">About Us</a></li>
        <li><a href="#">Services</a></li>
        <li><a href="#">Contact</a></li>
      </ul>
    </div>

    <div class="footer-social">
      <h3>Follow Us</h3>
      <p>Facebook | Twitter | Instagram</p>
    </div>
  </div>

  <div class="footer-bottom">
    <p>&copy; 2025 MyWebsite. All rights reserved.</p>
  </div>
</footer>

