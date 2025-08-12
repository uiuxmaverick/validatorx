<?php
/**
 * Template Name: Canvas (No Header/Footer)
 *
 * @package TFShop
 */

while ( have_posts() ) : the_post();
    the_content();
endwhile;