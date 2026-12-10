<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://www.joeszalai.org
 * @since             1.0.0
 * @package           Exopite_Frontend_Notifications
 *
 * @wordpress-plugin
 * Plugin Name:       Exopite Frontend Notifications
 * Plugin URI:        https://www.joeszalai.org/exopite/frontend-notifications
 * Description:       Display frontend notifications thru hooks with lobibox (PHP & AJAX).
 * Version:           20261210
 * Author:            Joe Szalai
 * Author URI:        https://www.joeszalai.org
 * License:           GPL-3.0+
 * License URI:       http://www.gnu.org/licenses/gpl-3.0.txt
 * Text Domain:       exopite-frontend-notifications
 * Domain Path:       /languages
 * Update URI:        https://github.com/JoeSz/Exopite-Frontend-Notifications
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * ToDos:
 * - AJAX to check notifications
 *   - check je 1 - 5 min?
 * - Filter to add nofitications (2 filter)
 *   - first is for "standard" notificaitons, from other plugins or the themes
 *   - second for AJAX
 * - DB? CPT?
 * - Notification to "dismiss", dismiss is by user
 * - Notifications for roles and users
 */

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'EXOPITE_FRONTEND_NOTIFICATIONS_VERSION', '20261210' );
define( 'EXOPITE_FRONTEND_NOTIFICATIONS_PLUGIN_NAME', 'exopite-frontend-notifications' );
define( 'EXOPITE_FRONTEND_NOTIFICATIONS_PATH', plugin_dir_path( __FILE__ ) );
define( 'EXOPITE_FRONTEND_NOTIFICATIONS_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Updates from the GitHub releases (admin screens and the background auto-update).
 *
 * On by default. Switch it off in wp-config.php with
 * define( 'EXOPITE_FRONTEND_NOTIFICATIONS_UPDATE_CHECKER', false );
 */
if ( ( is_admin() || ( defined( 'DOING_CRON' ) && DOING_CRON ) ) && ( ! defined( 'EXOPITE_FRONTEND_NOTIFICATIONS_UPDATE_CHECKER' ) || EXOPITE_FRONTEND_NOTIFICATIONS_UPDATE_CHECKER ) ) {
    require_once EXOPITE_FRONTEND_NOTIFICATIONS_PATH . 'includes/class-exopite-frontend-notifications-github-updater.php';
    $exopite_frontend_notifications_updater = new Exopite_Frontend_Notifications_GitHub_Updater(
        __FILE__,
        EXOPITE_FRONTEND_NOTIFICATIONS_VERSION,
        'JoeSz/Exopite-Frontend-Notifications',
        'exopite-frontend-notifications.zip'
    );
    $exopite_frontend_notifications_updater->register();
}

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-exopite-frontend-notifications.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_exopite_frontend_notifications() {

	$plugin = new Exopite_Frontend_Notifications();
	$plugin->run();

}
run_exopite_frontend_notifications();
