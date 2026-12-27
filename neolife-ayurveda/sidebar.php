<?php
/**
 * Sidebar Template (sidebar.php)
 *
 * @package NeoLife_Ayurveda
 * @version 1.0.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>

<aside id="secondary" class="widget-area nl-sidebar" aria-label="<?php esc_attr_e( 'Primary Sidebar', 'neolife-ayurveda' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
