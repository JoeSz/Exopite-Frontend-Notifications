# Exopite Frontend Notifications
## WordPress Plugin
Display WordPress frontend toast notifications thru hooks with lobibox (PHP & AJAX).

- Author: Joe Szalai
- Version: 20261210
- Plugin URL: https://github.com/JoeSz/Exopite-Frontend-Notifications
- Demo URL: https://www.joeszalai.org/exopite/frontend-notifications/
- Author URL: https://www.joeszalai.org
- License: GNU General Public License v3 or later
- License URI: http://www.gnu.org/licenses/gpl-3.0.html

DESCRIPTION
-----------

This plugin is for developers. The plugin neither has options nor display anything after activation. You have to use hooks to use this plugin.

Display WordPress frontend toast notifications via 'efn_messages' hook and/or AJAX notifications via 'efn_messages_ajax' hook.

AJAX functionality is disabled by default, you can enable with the 'efn_enable_ajax' hook.

The plugin check AJAX messages every 10 sec. You can change this with 'efn_ajax_inerval' hook. Every message will be displyed only once per page load, it will be displayed again after browser reload.
If you want to display the same message multiple times, need to add some field with a unique value per message.

Check for all options and previews: http://lobianijs.com/site/lobibox#notifications

== How to use ==

ONLY PHP
```php
function my_notifications( $messages ) {

    $my_messages = array(
        array(
            // Every options except msg is optional.

            'pauseDelayOnHover' => true,
            'continueDelayOnInactiveTab' => false,
            // 'closeOnClick' => false,
            'delay' => false,
            'closable' => false,
            'title' => 'No delay',
            'msg' => 'Test logged_in',
            'roles_users' => 'logged_in',

            // Sort messages.
            'priority' => 10,
            'date' => '2000-12-31 23:59:59',

            // Display message in a time frame.
            'start' => '2000-12-31 23:59:59',
            'end' => '2022-12-31 23:59:59',
        ),
        // ...
    );

    $messages = array_merge( $messages, $my_messages );

    return $messages;
}
add_filter( 'efn_messages', 'my_notifications' );
```

AJAX
```php
function my_ajax_notifications( $messages ) {

    $my_messages = array(
        array(
            'pauseDelayOnHover' => true,
            'continueDelayOnInactiveTab' => false,
            // 'closeOnClick' => false,
            'delay' => false,
            'closable' => false,
            'title' => 'No delay',
            'msg' => 'Test logged_in',
            'roles_users' => 'logged_in',

            // This is optional, to react on user dismiss. Only in AJAX available.
            'id' => 'some_id',
            // Callback function, eg. to remove or react on user dismiss.
            'callback' => 'my_ajax_callback_function',
        ),
        // ...
    );

    $messages = array_merge( $messages, $my_messages );

    return $messages;
}
add_filter( 'efn_messages_ajax', 'my_ajax_notifications' );
add_filter( 'efn_enable_ajax', '__return_true' ); // To activate AJAX.
add_filter( 'efn_ajax_inerval', 10000 );          // Change AJAX interval.

function my_ajax_callback_function() {

    $element = $_POST['element']; // The options array for the notification.
    $my_id = $_POST['element']['id'];

    // do something with the infos.

}

add_action('wp_ajax_my_ajax_callback_function', 'my_ajax_callback_function');
add_action('wp_ajax_nopriv_my_ajax_callback_function', 'my_ajax_callback_function');
```

SCREENSHOT
----------
![](exopite-frontend-notifications/assets/screenshot-1.jpg)

INSTALLATION
------------

1. [x] Upload `exopite-frontend-notifications` to the `/wp-content/plugins/exopite-frontend-notifications/` directory

2. [x] Activate the plugin through the 'Plugins' menu in WordPress

UPDATES
-------

Since 20261210 the plugin updates from its GitHub releases (https://github.com/JoeSz/Exopite-Frontend-Notifications/releases): it asks GitHub at most every 48 hours (if GitHub does not answer or the repository is private, again after 24 hours) and WordPress shows a new version under Plugins > Updates (auto-updates work too). Version 20261210 has to be installed by hand once (replace the plugin folder). To check at once: `wp transient delete exopite_frontend_notifications_github_release --network`. Switch the update check off in wp-config.php: `define( 'EXOPITE_FRONTEND_NOTIFICATIONS_UPDATE_CHECKER', false );`

Private repository: the plugin needs a GitHub token (fine-grained, "Contents: Read-only", for its repository). Enter it with the pencil in the plugin's row on the plugin list or under Settings > Exopite Updates (one token per plugin, stored encrypted, never shown again, only sent to api.github.com), or in wp-config.php: `define( 'EXOPITE_GITHUB_TOKENS', array( 'owner/repository' => '...' ) );` (wins over a saved token; the key may also be the plugin folder name), or one token for all: `define( 'EXOPITE_GITHUB_TOKEN', '...' );`. The plugin list shows the state in the plugin's row; if a token is missing or does not work (expired, wrong, no access), a notice is shown on the dashboard, the plugin list and the update page (it can be hidden for good, the plugin list row stays). The results of the last checks are also stored in the site option `exopite_github_update_status` (no tokens) for site monitors.

Creating the token on GitHub (needed only while the repository is private):

1. Settings > Developer settings > Personal access tokens > Fine-grained tokens > Generate new token, direct link: https://github.com/settings/personal-access-tokens/new
2. Token name: e.g. `Exopite Updates`. Expiration: as you like; GitHub sends an e-mail before it expires, then use "Regenerate token" and enter the new value on the sites.
3. Resource owner: `JoeSz` (the owner of the repository).
4. Repository access: "Only select repositories" and choose `Exopite-Frontend-Notifications` (more repositories can be added later with "Edit", the token value stays the same).
5. Permissions > Repository permissions > Contents: `Read-only` ("Metadata: Read-only" is added by itself). Nothing else.
6. "Generate token" and copy it at once: GitHub shows it only once (it starts with `github_pat_`).
7. Enter it on the site (see above). Your tokens: https://github.com/settings/personal-access-tokens

Publishing a new version (for the maintainer): raise the version in `exopite-frontend-notifications.php` (header and `EXOPITE_FRONTEND_NOTIFICATIONS_VERSION`), write the changelog section of that version in `README.txt` (section "= <version> ="), commit and push. The GitHub Action `.github/workflows/release.yml` then builds `exopite-frontend-notifications.zip` (the folder `exopite-frontend-notifications/`) and creates the release with the tag = the version; the release notes come from the changelog section of that version. Nothing to upload by hand; when the version did not change, nothing happens. The Action can also be started by hand (Actions > Release > Run workflow).

REQUIREMENTS
------------

Server

* WordPress 4.7+ (May work with earlier versions too)
* PHP 7.0+ (Required)

Browsers

* Modern Browsers
* Firefox, Chrome, Safari, Opera, IE 10+
* Tested on Firefox, Chrome, Edge, IE 11

CHANGELOG
---------

= 20261210 =
* NEW: updates from the GitHub releases (Plugins > Updates, checked at most every 48 hours), on by default; EXOPITE_FRONTEND_NOTIFICATIONS_UPDATE_CHECKER false switches it off. Install this version by hand once
* NEW: GitHub token for private repositories (Settings > Exopite Updates, the pencil on the plugin list or wp-config.php), one token per plugin, stored encrypted; notice if a token is missing or does not work
* REMOVED: Plugin Update Checker (vendor) and update.joeszalai.org, the upgrade notice from readme.txt

= 20191123 =
* Display messages only once per session. To disply it again, reload browser.

= 20191122 =
* Add priority for messages (for sort)
* Add date for messages (for sort)
* Add start (as ISO date y-m-d H:i:s) for messages
* Add end (as ISO date y-m-d H:i:s) for messages
* Fix some AJAX issues

= 20191111 =
* Update Plugin Update Checker to 4.8

= 20191020 =
* Add readme
* Add screenshot

= 20191017 =
* Initial release

LICENSE DETAILS
---------------
The GPL license of Exopite Frontend Notifications grants you the right to use, study, share (copy), modify and (re)distribute the software, as long as these license terms are retained.

SUPPORT/UPDATES/CONTRIBUTIONS
-----------------------------

If you use my program(s), I would **greatly appreciate it if you kindly give me some suggestions/feedback**. If you solve some issue or fix some bugs or add a new feature, please share with me or mke a pull request. (But I don't have to agree with you or necessarily follow your advice.)

**Before open an issue** please read the readme (if any :) ), use google and your brain to try to solve the issue by yourself. After all, Github is for developers.

My **updates will be irregular**, because if the current stage of the program fulfills all of my needs or I do not encounter any bugs, then I have nothing to do.

**I provide no support.** I wrote these programs for myself. For fun. For free. In my free time. It does not have to work for everyone. However, that does not mean that I do not want to help.

I've always tested my codes very hard, but it's impossible to test all possible scenarios. Most of the problem could be solved by a simple google search in a matter of minutes. I do the same thing if I download and use a plugin and I run into some errors/bugs.

DISCLAMER
---------

NO WARRANTY OF ANY KIND! USE THIS SOFTWARES AND INFORMATIONS AT YOUR OWN RISK!
[READ DISCLAMER!](https://joe.szalai.org/disclaimer/)
License: GNU General Public License v3

[![forthebadge](http://forthebadge.com/images/badges/built-by-developers.svg)](http://forthebadge.com) [![forthebadge](http://forthebadge.com/images/badges/for-you.svg)](http://forthebadge.com)
