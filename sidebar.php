<?php

/**
 * The sidebar containing the main widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Furni
 */

if (! is_active_sidebar('sidebar-1')) {
	return;
}
?>

<aside id="secondary" class="widget-area">
	<div class="sidebar-wrap p-4 bg-light rounded shadow-sm"> <?php dynamic_sidebar('sidebar-1'); ?> </div>
</aside>