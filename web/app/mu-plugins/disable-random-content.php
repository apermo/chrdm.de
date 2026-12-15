<?php
/**
 * Plugin Name: Disable Random Content Redirect
 * Description: Turns off the /random/ endpoint WordPress 7.2 adds to every site.
 */

namespace Apermo\RandomContent;

/*
 * WordPress 7.2 answers /random/ (and /random/<archive>/ or ?random on any archive) with a
 * redirect to a random post. The site never links to it, and every hit costs a database lookup
 * that the page cache cannot absorb. Core's own switch drops both the rewrite rules and the
 * redirect handling; the stored rules only lose /random/ after a rewrite flush on each site.
 */
add_filter( 'wp_enable_random_content_redirect', '__return_false' );
