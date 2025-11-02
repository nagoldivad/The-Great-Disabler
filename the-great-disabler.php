<?php
/**
 * The Great Disabler
 *
 * @package           PluginPackage
 * @author            David Logan
 * @copyright         None
 * @license           Unlicense
 *
 * @wordpress-plugin
 * Plugin Name:       The Great Disabler
 * Description:       Disable all the things.
 * Version:           0.9.2
 * Requires at least: 5.2
 * Requires PHP:      7.2
 * Author:            David Logan
 * Author URI:        https://nagoldivad.com/
 * License:           Unlicense
 * License URI:       https://unlicense.org/
 * Update URI:        
 * Text Domain:       the-great-disabler
 * Domain Path:       /languages
 * Requires Plugins:  
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}


/* ---- ---- ---- ---- ---- ---- ---- ---- 
 * plugin styles
 */

// Hook to enqueue styles
add_action('admin_enqueue_scripts', 'tgd_plugin_enqueue_styles');
function tgd_plugin_enqueue_styles($hook_suffix) {
    // Only load the stylesheet on this plugin's settings page
    if ($hook_suffix !== 'settings_page_tgd') {
        return;
    }
    // Get the plugin directory URL
    $plugin_url = plugin_dir_url(__FILE__);
    // Enqueue the stylesheet
    wp_enqueue_style('tgd-plugin-style', $plugin_url . 'tgd-styles.css', array(), '1.0', 'all');
}


/* ---- ---- ---- ---- ---- ---- ---- ---- 
 * Add "Settings" link to plugins page
 */

add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'tgd_add_settings_link');

function tgd_add_settings_link($links) {
    // build the link using admin_url()
    $settings_link = '<a href="' . admin_url('options-general.php?page=tgd') . '">' . __('Settings', 'the-great-disabler') . '</a>';
    // add the link to the beginning of the array
    array_unshift($links, $settings_link);
    return $links;
}


/* ---- ---- ---- ---- ---- ---- ---- ---- 
 * Array of all options (for convenience)
 */

 function tgd_all_options() {
    return array(
        'disable_comments_new',
        'disable_comments_hide_existing',
        'disable_comments_hide_backend',
        'disable_xmlrpc',
        'disable_rest',
        'disable_user_enum_rest',
        'disable_user_enum_author',
        'remove_wp_version_meta',
        'generic_login_errors',
        'disable_admin_bar',
        'disable_howdy',
        'disable_file_editing',
        'disable_post_revisions',
        'disable_emoji',
        'disable_media_attachments',
        'disable_admin_footer_text',
        'disable_admin_footer_version'
    );
 }


/* ---- ---- ---- ---- ---- ---- ---- ---- 
 * Activation
 */

function tgd_activate() {
    $tgd_options = tgd_all_options();
    // Creates an array with keys from $tgd_options and sets all values to false
    $defaults = array_fill_keys($tgd_options, false);
    add_option('tgd_options', $defaults);
}
register_activation_hook(__FILE__, 'tgd_activate');


/* ---- ---- ---- ---- ---- ---- ---- ---- 
 * Deactivation
 */

function tgd_deactivate() {
    // remove the option
    delete_option('tgd_options');
}
register_deactivation_hook(__FILE__,'tgd_deactivate');


/* ---- ---- ---- ---- ---- ---- ---- ---- 
 * Add Options page to Tools submenu
 */

function tgd_options_page() {
    add_submenu_page(
        'options-general.php',    // parent slug
        'The Great Disabler',     // page title
        'The Great Disabler',     // menu title
        'manage_options',         // capability
        'tgd',                    // menu slug?
        'tgd_options_page_html'   // callback
    );
}
add_action('admin_menu', 'tgd_options_page');


/* ---- ---- ---- ---- ---- ---- ---- ---- 
 * Register settings
 */

function tgd_register_settings() {
    register_setting(
        'tgd_options_group',   // Option group
        'tgd_options',         // Option name
        'tgd_sanitize_options'  // Sanitize callback
    );
}
add_action('admin_init', 'tgd_register_settings');

// Sanitize callback function
function tgd_sanitize_options($input) {
    $sanitized_input = array();
    $checkboxes = tgd_all_options();
    foreach ($checkboxes as $checkbox) {
        $sanitized_input[$checkbox] = isset($input[$checkbox]) ? true : false;
    }
    return $sanitized_input;
}


/* ---- ---- ---- ---- ---- ---- ---- ---- 
 * Create the form
 */

function tgd_options_page_html() {
    ?>
    <div class="wrap">
      <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
      <div style="margin-bottom: 2rem;"></div>

      <?php
          // Make sure the option exists and is an array
          $options_r = get_option('tgd_options', array());
      ?>
        
      <form action="options.php" method="post">
          <?php settings_fields('tgd_options_group'); ?>
          
              <p class="checkboxes__comments-title">Comments:</p>
      
              <div class="checkbox__wrapper">
                <label>
                  <input type="checkbox" name="tgd_options[disable_comments_new]" value="1" <?php checked(isset($options_r['disable_comments_new']) && $options_r['disable_comments_new'], 1); ?> /><span class="checkbox__label-bold">Disable new comments</span> &nbsp; Disallows new comments on all post types, removes the comment metabox from the front-end, but still shows existing comments. Also prevents comments and pingbacks remotely via REST or XML-RPC
                </label>
              </div>
      
              <div class="checkbox__wrapper">
                <label> 
                  <input type="checkbox" name="tgd_options[disable_comments_hide_existing]" value="1" <?php checked(isset($options_r['disable_comments_hide_existing']) && $options_r['disable_comments_hide_existing'], 1); ?> /><span class="checkbox__label-bold">Disable all comments</span> &nbsp; Removes the existing comments from the front-end.
                </label>
              </div>
          
              <div class="checkbox__wrapper">
                <label>
                  <input type="checkbox" name="tgd_options[disable_comments_hide_backend]" value="1" <?php checked(isset($options_r['disable_comments_hide_backend']) && $options_r['disable_comments_hide_backend'], 1); ?> /><span class="checkbox__label-bold">Disable access to comments in the Admin backend</span> &nbsp; Removes the comments from the admin menu and admin bar, prevents access to comments editing pages.
                </label>
              </div>

              <p class="checkboxes__comments-title">Security:</p>

              <div class="checkbox__wrapper">
                <label>
                  <input type="checkbox" name="tgd_options[remove_wp_version_meta]" value="1" <?php checked(isset($options_r['remove_wp_version_meta']) && $options_r['remove_wp_version_meta'], 1); ?> /><span class="checkbox__label-bold">Remove WP version number</span> &nbsp; Removes the generator meta tag from the site's front-end and from RSS feeds for security.
                </label>
            </div>

              <div class="checkbox__wrapper">
                  <label>
                    <input type="checkbox" name="tgd_options[disable_xmlrpc]" value="1" <?php checked(isset($options_r['disable_xmlrpc']) && $options_r['disable_xmlrpc'], 1); ?> /><span class="checkbox__label-bold">Disable XML-RPC</span> &nbsp; Prevents remote access to your WordPress.
                  </label>
              </div>

              <div class="checkbox__wrapper">
                  <label>
                    <input type="checkbox" name="tgd_options[disable_rest]" value="1" <?php checked(isset($options_r['disable_rest']) && $options_r['disable_rest'], 1); ?> /><span class="checkbox__label-bold">Disable REST API</span> &nbsp; Prevents external applications from interacting with your WordPress site. Warning:This can break certain plugins and other functionality.
                  </label>
              </div>

              <div class="checkbox__wrapper">
                  <label>
                    <input type="checkbox" name="tgd_options[disable_user_enum_rest]" value="1" <?php checked(isset($options_r['disable_user_enum_rest']) && $options_r['disable_user_enum_rest'], 1); ?> /><span class="checkbox__label-bold">Disable user enumeration via REST API</span> &nbsp; Prevents attackers from discovering usernames by accessing `/wp-json/wp/v2/users`.
                  </label>
              </div>

              <div class="checkbox__wrapper">
                  <label>
                    <input type="checkbox" name="tgd_options[disable_user_enum_author]" value="1" <?php checked(isset($options_r['disable_user_enum_author']) && $options_r['disable_user_enum_author'], 1); ?> /><span class="checkbox__label-bold">Disable user enumeration via author archives</span> &nbsp; Prevents attackers from discovering usernames by scanning `/?author=N` URLs.
                  </label>
              </div>

              <div class="checkbox__wrapper">
                <label>
                  <input type="checkbox" name="tgd_options[generic_login_errors]" value="1" <?php checked(isset($options_r['generic_login_errors']) && $options_r['generic_login_errors'], 1); ?> /><span class="checkbox__label-bold">Disable helpful login errors</span> &nbsp; Replaces specific login errors (like "invalid username") with a generic message to enhance security.
                </label>
            </div>

              <p class="checkboxes__comments-title">Appearance:</p>

              <div class="checkbox__wrapper">
                  <label>
                    <input type="checkbox" name="tgd_options[disable_admin_bar]" value="1" <?php checked(isset($options_r['disable_admin_bar']) && $options_r['disable_admin_bar'], 1); ?> /><span class="checkbox__label-bold">Disable admin bar</span> &nbsp; Prevents the admin bar from appearing for all users on the front-end of your site.
                  </label>
              </div>

              <div class="checkbox__wrapper">
                  <label>
                    <input type="checkbox" name="tgd_options[disable_howdy]" value="1" <?php checked(isset($options_r['disable_howdy']) && $options_r['disable_howdy'], 1); ?> /><span class="checkbox__label-bold">Disable "Howdy"</span> &nbsp; Removes the "Howdy," text from the admin bar greeting.
                  </label>
              </div>

              <div class="checkbox__wrapper">
                  <label>
                    <input type="checkbox" name="tgd_options[disable_emoji]" value="1" <?php checked(isset($options_r['disable_emoji']) && $options_r['disable_emoji'], 1); ?> /><span class="checkbox__label-bold">Disable emoji</span> &nbsp; Prevents the loading of WordPress emoji support.
                  </label>
              </div>

              <div class="checkbox__wrapper">
                  <label>
                    <input type="checkbox" name="tgd_options[disable_admin_footer_text]" value="1" <?php checked(isset($options_r['disable_admin_footer_text']) && $options_r['disable_admin_footer_text'], 1); ?> /><span class="checkbox__label-bold">Disable admin footer text</span> &nbsp; Removes the footer text "<em>Thank you for creating with WordPress</em>".
                  </label>
              </div>

              <div class="checkbox__wrapper">
                  <label>
                    <input type="checkbox" name="tgd_options[disable_admin_footer_version]" value="1" <?php checked(isset($options_r['disable_admin_footer_version']) && $options_r['disable_admin_footer_version'], 1); ?> /><span class="checkbox__label-bold">Disable admin WordPress version</span> &nbsp; Removes the footer text in the admin back-end that gives the WordPress version.
                  </label>
              </div>

              <p class="checkboxes__comments-title">Miscellany:</p>
              
              <div class="checkbox__wrapper">
                  <label>
                    <input type="checkbox" name="tgd_options[disable_file_editing]" value="1" <?php checked(isset($options_r['disable_file_editing']) && $options_r['disable_file_editing'], 1); ?> /><span class="checkbox__label-bold">Disable file editing</span> &nbsp; Removes the ability to edit theme and plugin files directly from the WordPress dashboard. The file editors are accessed from the Tools menu.
                  </label>
              </div>
                  
              <div class="checkbox__wrapper">
                  <label>
                    <input type="checkbox" name="tgd_options[disable_post_revisions]" value="1" <?php checked(isset($options_r['disable_post_revisions']) && $options_r['disable_post_revisions'], 1); ?> /><span class="checkbox__label-bold">Disable post revisions</span> &nbsp; Turns off post revisions for all post types.
                  </label>
              </div>

              <div class="checkbox__wrapper">
                  <label>
                    <input type="checkbox" name="tgd_options[disable_media_attachments]" value="1" <?php checked(isset($options_r['disable_media_attachments']) && $options_r['disable_media_attachments'], 1); ?> /><span class="checkbox__label-bold">Disable media attachments</span> &nbsp; Prevents attachment pages (single media item pages) from being accessible.
                  </label>
              </div>

          <?php submit_button(); ?>
      </form>
    </div>
    <?php
}


/* ---- ---- ---- ---- ---- ---- ---- ---- 
 * Initialize all disabler hooks
 */

function tgd_init_disablers() {
    $my_options = get_option('tgd_options', array());
    
    /* ---- ---- ---- ---- ----
     * Comments
     */
    if (!empty($my_options['disable_comments_new']) || !empty($my_options['disable_comments_hide_existing'])) {
        // Remove comment support from all post types
        add_action('init', function() {
            $post_types = get_post_types();
            foreach ($post_types as $post_type) {
                if(post_type_supports($post_type, 'comments')) {
                    remove_post_type_support($post_type, 'comments');
                    remove_post_type_support($post_type, 'trackbacks');
                }
            }
        });
        // Close comments on the front-end
        add_filter('comments_open', '__return_false', 20, 2);
        add_filter('pings_open', '__return_false', 20, 2);
        // Disable comments via REST API
        add_filter('rest_allow_anonymous_comments', '__return_false');
        add_filter('rest_endpoints', function ($endpoints) {
            if (isset($endpoints['/wp/v2/comments'])) unset($endpoints['/wp/v2/comments']);
            if (isset($endpoints['/wp/v2/comments/(?P<id>[\d]+)'])) unset($endpoints['/wp/v2/comments/(?P<id>[\d]+)']);
            return $endpoints;
        });
        // Disable pingbacks
        add_filter('xmlrpc_methods', function($methods) {
            unset($methods['pingback.ping']);
            return $methods;
        });
    }
    if (!empty($my_options['disable_comments_hide_existing'])) {
        // Hide existing comments
        add_filter('comments_array', '__return_empty_array', 10, 2);
        add_filter('comments_template', function() {
            return ABSPATH . 'wp-includes/theme-compat/blank.php';
        });
    }
    if (!empty($my_options['disable_comments_hide_backend'])) {
        // Remove comments page in menu
        add_action('admin_menu', function() {
            remove_menu_page('edit-comments.php');
        });
        // Redirect direct access to comments page
        add_action('admin_init', function() {
            global $pagenow;
            if ($pagenow === 'edit-comments.php') {
                wp_redirect(admin_url());
                exit;
            }
        });
        // Remove comments metabox from dashboard
        add_action('wp_dashboard_setup', function() {
            remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');
        }, 99);
        // Remove comments links from admin bar
        add_action('wp_before_admin_bar_render', function() {
            global $wp_admin_bar;
            $wp_admin_bar->remove_menu('comments');
        });
    }

    /* ---- ---- ---- ---- ----
     * Security
     */
    if (!empty($my_options['disable_xmlrpc'])) {
        add_filter('xmlrpc_enabled', '__return_false');
        remove_action('wp_head', 'rsd_link');
    }
    if (!empty($my_options['disable_rest'])) {
        add_filter('rest_enabled', '__return_false');
        add_filter('rest_jsonp_enabled', '__return_false');
        remove_action('xmlrpc_rsd_apis', 'rest_output_rsd');
        remove_action('wp_head', 'rest_output_link_wp_head');
        remove_action('template_redirect', 'rest_output_link_header', 11);
    }
    if (!empty($my_options['disable_user_enum_rest'])) {
        add_filter('rest_endpoints', function($endpoints) {
            if (!current_user_can('list_users')) {
                if (isset($endpoints['/wp/v2/users'])) {
                    unset($endpoints['/wp/v2/users']);
                }
                if (isset($endpoints['/wp/v2/users/(?P<id>[\d]+)'])) {
                    unset($endpoints['/wp/v2/users/(?P<id>[\d]+)']);
                }
            }
            return $endpoints;
        });
    }
    if (!empty($my_options['disable_user_enum_author'])) {
        add_action('template_redirect', function() {
            // Use is_author() to catch all author archive pages, regardless of permalink structure.
            if (is_author() && !is_admin()) {
                 wp_redirect(home_url(), 301);
                 exit;
            }
        });
    }
    if (!empty($my_options['remove_wp_version_meta'])) {
      // remove_action() is the most common way, but this filter is more robust.
      add_filter('the_generator', '__return_empty_string');
    }
    if (!empty($my_options['generic_login_errors'])) {
      add_filter('login_errors', function($error) {
          return '<strong>ERROR</strong>: Invalid login credentials.';
      });
    }
    
    /* ---- ---- ---- ---- ----
     * Appearance
     */
    if (!empty($my_options['disable_admin_bar'])) {
        add_filter('show_admin_bar', '__return_false');
    }
    // 3. THE LOGIC TO REMOVE "HOWDY"
    if (!empty($my_options['disable_howdy'])) {
        add_filter('gettext', function($translated_text, $text, $domain) {
            if ($text === 'Howdy, %s' && $domain === 'default') {
                $translated_text = '%s';
            }
            return $translated_text;
        }, 10, 3);
    }
    if (!empty($my_options['disable_emoji'])) {
        add_action('init', function() {
            remove_action('wp_head', 'print_emoji_detection_script', 7);
            remove_action('admin_print_scripts', 'print_emoji_detection_script');
            remove_action('wp_print_styles', 'print_emoji_styles');
            remove_action('admin_print_styles', 'print_emoji_styles'); 
            remove_filter('the_content_feed', 'wp_staticize_emoji');
            remove_filter('comment_text_rss', 'wp_staticize_emoji'); 
            remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
        });
        add_filter('tiny_mce_plugins', function($plugins) {
            return is_array($plugins) ? array_diff($plugins, array('wpemoji')) : array();
        });
        add_filter('emoji_svg_url', '__return_false');
    }
    if (!empty($my_options['disable_admin_footer_version'])) {
        add_action('admin_menu', function() {
            remove_filter('update_footer', 'core_update_footer');
        });
    }
    if (!empty($my_options['disable_admin_footer_text'])) {
        add_filter('admin_footer_text', '__return_empty_string');
    }
    
    /* ---- ---- ---- ---- ----
     * Functionality
     */
    if (!empty($my_options['disable_file_editing'])) {
        if (!defined('DISALLOW_FILE_EDIT')) {
            define('DISALLOW_FILE_EDIT', true);
        }
    }
    if (!empty($my_options['disable_post_revisions'])) {
        add_filter('wp_revisions_to_keep', '__return_zero');
        add_action('wp_print_scripts', function() {
            wp_deregister_script('autosave');
        });
    }
    if (!empty($my_options['disable_media_attachments'])) {
        add_action('template_redirect', function() {
            if (is_attachment()) {
                global $post;
                if ($post && $post->post_parent) {
                    wp_redirect(get_permalink($post->post_parent), 301);
                } else {
                    wp_redirect(home_url(), 301);
                }
                exit;
            }
        });
    }
}
tgd_init_disablers();