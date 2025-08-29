<?php

/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after
 */

if (! defined('ABSPATH')) exit; // Exit if accessed directly
?>
</div> <!-- .site-container -->
<?php do_action('landingpress_page_after'); ?>
</div> <!-- .site-canvas -->
<?php wp_footer(); ?>
</body>

</html>