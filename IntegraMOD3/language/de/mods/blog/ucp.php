<?php
/**
*
* @package phpBB3 User Blog
* @version $Id: ucp.php 485 2008-08-15 23:33:57Z exreaction@gmail.com $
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
	'BLOG_CSS'								=> 'Blog-CSS',
	'BLOG_CSS_EXPLAIN'						=> 'Hier können Sie CSS-Code eingeben, um das Aussehen Ihres eigenen Blogs nach Ihren Wünschen zu gestalten.',
	'BLOG_INSTANT_REDIRECT'					=> 'Sofortige Weiterleitung',
	'BLOG_INSTANT_REDIRECT_EXPLAIN'			=> 'Der User Blog Mod leitet Sie dann sofort zur nächsten Seite weiter, statt die Informationsseite anzuzeigen.',
	'BLOG_STYLE'							=> 'Blog-Style',
	'BLOG_STYLE_EXPLAIN'					=> 'Wählen Sie den Style aus, in dem Ihr Blog angezeigt werden soll.<br />Steht hinter dem Namen ein *, können Sie den Style mit eigenem CSS weiter anpassen (sofern Sie dazu berechtigt sind).',

	'NONE'									=> 'Keine',
	'NO_PERMISSIONS'						=> 'Kann Ihre Blogeinträge weder lesen noch beantworten.',

	'REPLY_PERMISSIONS'						=> 'Kann Ihre Blogeinträge lesen und beantworten.',
	'RESYNC_PERMISSIONS'					=> 'Berechtigungen synchronisieren',
	'RESYNC_PERMISSIONS_EXPLAIN'			=> 'Aktivieren Sie dies, um die oben festgelegten Berechtigungen für alle Blogeinträge zu übernehmen.',

	'SUBSCRIPTION_DEFAULT'					=> 'Standard-Abonnement:',
	'SUBSCRIPTION_DEFAULT_EXPLAIN'			=> 'Wählen Sie aus, welche Abonnement-Arten standardmäßig gelten sollen, wenn jemand einen Blogeintrag kommentiert, den Sie verfasst oder kommentiert haben. Sie können dies auch bei jedem Beitrag einzeln festlegen.',

	'UCP_BLOG_PERMISSIONS_EXPLAIN'			=> 'Hier können Sie die Berechtigungen für Ihren Blog ändern.<br />Beachten Sie, dass die globalen Berechtigungen des Boards Vorrang vor allen hier festgelegten Berechtigungen haben.',
	'UCP_BLOG_SETTINGS_EXPLAIN'				=> '',
	'UCP_BLOG_TITLE_DESCRIPTION_EXPLAIN'	=> 'Hier können Sie Titel und Beschreibung Ihres Blogs festlegen.',
	'USER_PERMISSIONS_DISABLED'				=> 'Das System der Benutzer-Berechtigungen wurde von den Administratoren deaktiviert.',

	'VIEW_PERMISSIONS'						=> 'Kann Ihre Blogeinträge lesen.',
));

