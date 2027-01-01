<?php
/**
*
* @package phpBB3 User Blog
* @version $Id: misc.php 485 2008-08-15 23:33:57Z exreaction@gmail.com $
* @copyright (c) 2008 EXreaction, Lithium Studios
* @license http://opensource.org/licenses/gpl-license.php GNU Public License
*
*/

/**
* @ignore
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

// Create the lang array if it does not already exist
if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

// Merge the following language entries into the lang array
$lang = array_merge($lang, array(
	'ALREADY_SUBSCRIBED'		=> 'Sie haben dies bereits abonniert.',

	'BLOG_USER_NOT_PROVIDED'	=> 'Sie müssen die user_id oder blog_id des Elements angeben, das Sie abonnieren möchten.',

	'NOT_ALLOWED_CHANGE_VOTE'	=> 'Sie dürfen Ihre Bewertung nicht ändern.',
	'NOT_SUBSCRIBED'			=> 'Sie haben dies nicht abonniert.',

	'RESYNC_BLOG'				=> 'Blog synchronisieren',
	'RESYNC_BLOG_CONFIRM'		=> 'Sind Sie sicher, dass Sie alle Blog-Daten neu synchronisieren möchten? Dies kann eine Weile dauern.',
	'RESYNC_BLOG_SUCCESS'		=> 'Der User Blog Mod wurde erfolgreich neu synchronisiert.',

	'SEARCH_BLOG_ONLY'			=> 'Nur Blogs durchsuchen',
	'SEARCH_BLOG_TITLE_ONLY'	=> 'Nur Titel durchsuchen',
	'SEARCH_TITLE_MSG'			=> 'Titel und Text durchsuchen',
	'SUBSCRIBE_BLOG_CONFIRM'	=> 'Wie möchten Sie benachrichtigt werden, wenn diesem Blog eine neue Antwort hinzugefügt wird?',
	'SUBSCRIBE_BLOG_TITLE'		=> 'Blog-Abonnement',
	'SUBSCRIPTION_ADDED'		=> 'Das Abonnement wurde erfolgreich hinzugefügt.',
	'SUBSCRIPTION_REMOVED'		=> 'Ihr Abonnement wurde erfolgreich entfernt',

	'UNSUBSCRIBE_BLOG_CONFIRM'	=> 'Sind Sie sicher, dass Sie das Abonnement dieses Blogs beenden möchten?',
	'UNSUBSCRIBE_USER_CONFIRM'	=> 'Sind Sie sicher, dass Sie das Abonnement dieses Benutzers beenden möchten?',
));

