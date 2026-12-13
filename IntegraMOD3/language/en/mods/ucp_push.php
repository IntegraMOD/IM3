<?php
/**
* ucp_push [Language File]
*/

if (!defined('IN_PHPBB'))
{
    exit;
}

if (empty($lang) || !is_array($lang))
{
    $lang = array();
}

$lang = array_merge($lang, array(
    'UCP_PUSH_NOTIFICATIONS'			=> 'Push Notifications',
    'UCP_PUSH_EXPLAIN'			=> 'Manage your push notification preferences. Only notification types enabled by administrators will appear below.',
    'USER_PUSH_BROWSER'			=> 'Desktop / browser notifications',
    'USER_PUSH_BROWSER_EXPLAIN'	=> 'This browser must be subscribed before web push can appear on your desktop. Click Enable, then Allow when the browser asks. OneSignal will show a push token after that.',
    'USER_PUSH_BROWSER_ENABLE'	=> 'Enable desktop notifications',
    'USER_PUSH_BROWSER_ON'		=> 'This browser is subscribed.',
    'USER_PUSH_BROWSER_OFF'		=> 'This browser is not subscribed.',
    'USER_PUSH_BROWSER_LOADING'	=> 'Loading desktop notifications...',
    'USER_PUSH_BROWSER_BLOCKED'	=> 'The notification service (cdn.onesignal.com) was blocked by your browser or an extension such as DuckDuckGo Privacy Essentials, uBlock Origin, AdGuard, Brave Shields or Firefox strict tracking protection. Allow it for this site, then',
    'USER_PUSH_BROWSER_RETRY'	=> 'retry',
    'USER_PUSH_BROWSER_DENIED'	=> 'Notifications are blocked for this site in your browser settings.',
    'USER_PUSH_BROWSER_UNSUPPORTED'	=> 'Desktop notifications are not supported in this browser.',
    'USER_PUSH_BROWSER_NOT_CONFIGURED'	=> 'Push notifications are not configured.',
    'USER_PUSH_BROWSER_ERROR'	=> 'Desktop notifications failed to initialize: %s',
    'UCP_PUSH_SETTINGS'			=> 'Notification Preferences',
    'UCP_PUSH_SETTINGS_SAVED'			=> 'Your push notification preferences have been saved.',
    'USER_MOBILE'			=> 'Mobile Phone Number',
    'USER_MOBILE_EXPLAIN'			=> 'Required for SMS notifications.<br> For security this phone number is encrypted and cannot be read by the administation.',
    'USER_MOBILE_CC'			=> 'Country Code',
    'USER_MOBILE_CC_EXPLAIN'			=> 'Enter your country code in the first box (e.g. 1 for USA/Canada, 44 for UK) and your phone number in the second box. The country code is required.',
    'MOBILE_CC_REQUIRED'			=> 'You must enter a country code with your phone number. SMS delivery requires the international country code (e.g. 1 for USA/Canada).',
    'EVENT'			=> 'Event Type',
    'WEB_PUSH'			=> 'Web Push',
    'SMS_PUSH'			=> 'SMS Push',
    'USER_PUSH_FRIEND_REQ'			=> 'Friend Requests',
    'USER_PUSH_FRIEND_ACC'			=> 'Friend Accepts',
    'USER_PUSH_PM'			=> 'Private Messages',
    'USER_PUSH_LIKE'			=> 'Reactions',
    'USER_PUSH_ACTIVITY'			=> 'Activity Notifications',
    'USER_PUSH_SUB_POST'			=> 'Subscribed Post Replies',
    'USER_PUSH_SUB_TOPIC'			=> 'Subscribed Topic Updates',
    'USER_PUSH_NEWS'			=> 'News Broadcasts',
    'USER_PUSH_ANNOUNCE'			=> 'Announcement Broadcasts',
    'USER_PUSH_REGISTER'			=> 'New Registrations',
    'USER_PUSH_NEW_POST'			=> 'New Posts',
    'USER_PUSH_MENTION'				=> 'Mentions',
    'USER_PUSH_PROFILE'				=> 'Profile updates',
    'PUSH_REGISTER_TITLE'			=> 'New registration',
    'PUSH_REGISTER_MESSAGE'			=> '%s registered.',
    'PUSH_NEW_POST_TITLE'			=> 'New post',
    'PUSH_NEW_POST_MESSAGE'			=> '%1$s posted: %2$s',
    'PUSH_MENTION_TITLE'			=> 'You were mentioned',
    'PUSH_MENTION_MESSAGE'			=> '%1$s mentioned you in %2$s',
    'PUSH_PROFILE_TITLE'			=> 'Profile updated',
    'PUSH_PROFILE_MESSAGE'			=> '%1$s updated their profile',
    'ACP_USER_MOBILE_STORED'		=> 'A mobile number is stored. It stays encrypted and is not shown here.',
    'ACP_USER_MOBILE_NONE'			=> 'No mobile number is stored.',
    'ACP_PUSH_CHANNEL_OFF'			=> 'Disabled board-wide',
    'ACP_PUSH_USER_INELIGIBLE'		=> 'This user cannot currently receive this alert.',
));

?>