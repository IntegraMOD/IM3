<?php
/**
*
* @package phpBB3 User Blog
* @version $Id: common.php 485 2008-08-15 23:33:57Z exreaction@gmail.com $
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
	'AVAILABLE_FEEDS'				=> 'Verfügbare Feeds',

	'BLOG'							=> 'Blog',
	'BLOGS'							=> 'Blogs',
	'BLOG_CONTROL_PANEL'			=> 'Blog-Verwaltung',
	'BLOG_CREDITS'					=> 'Blogs powered by <a href="#">User Blog Mod</a> &copy; EXreaction',
	'BLOG_DELETED_BY_MSG'			=> 'Dieser Blogeintrag wurde von %1$s am %2$s gelöscht. Klicken Sie <b>%3$shier%4$s</b>, um ihn wiederherzustellen.',
	'BLOG_DESCRIPTION'				=> 'Blog-Beschreibung',
	'BLOG_LINKS'					=> 'Blog-Links',
	'BLOG_MCP'						=> 'Blog-Moderation',
	'BLOG_NOT_EXIST'				=> 'Der angeforderte Blogeintrag existiert nicht.',
	'BLOG_SEARCH_BACKEND_NOT_EXIST'	=> 'Das Such-Backend wurde nicht gefunden. Bitte wenden Sie sich an einen Administrator oder Moderator.',
	'BLOG_STATS'					=> 'Blog-Statistik',
	'BLOG_SUBJECT'					=> 'Blog-Betreff',
	'BLOG_TITLE'					=> 'Blog-Titel',

	'CATEGORIES'					=> 'Kategorien',
	'CATEGORY'						=> 'Kategorie',
	'CATEGORY_DESCRIPTION'			=> 'Kategoriebeschreibung',
	'CATEGORY_NAME'					=> 'Kategoriename',
	'CATEGORY_RULES'				=> 'Kategorieregeln',
	'CLICK_INSTALL_BLOG'			=> 'Klicken Sie %shier%s, um den User Blog Mod zu installieren',
	'CNT_BLOGS'						=> '%s Blogeinträge',
	'CNT_REPLIES'					=> '%s Antworten',
	'CNT_VIEWS'						=> '%s Mal angesehen',
	'CONTINUE'						=> 'Fortfahren',
	'CONTINUED'						=> 'Fortsetzung',

	'DELETE_BLOG'					=> 'Blogeintrag löschen',
	'DELETE_REPLY'					=> 'Kommentar löschen',

	'EDIT_BLOG'						=> 'Blogeintrag bearbeiten',
	'EDIT_REPLY'					=> 'Antwort bearbeiten',

	'FEED'							=> 'Feed',
	'FOE_PERMISSIONS'				=> 'Berechtigungen für ignorierte Mitglieder',
	'FRIEND_PERMISSIONS'			=> 'Berechtigungen für Freunde',

	'GUEST_PERMISSIONS'				=> 'Berechtigungen für Gäste',

	'LIMIT'							=> 'Limit',

	'MUST_BE_FOUNDER'				=> 'Sie müssen Gründer des Boards sein, um auf diese Seite zugreifen zu können.',
	'MY_BLOG'						=> 'Mein Blog',

	'NEW_BLOG'						=> 'Neuer Blogeintrag',
	'NO_BLOGS'						=> 'Es sind keine Blogeinträge vorhanden.',
	'NO_BLOGS_USER'					=> 'Dieser Benutzer hat keine Blogeinträge verfasst.',
	'NO_BLOGS_USER_SORT_DAYS'		=> 'Dieser Benutzer hat im folgenden Zeitraum keine Blogeinträge verfasst: %s',
	'NO_CATEGORIES'					=> 'Es sind keine Kategorien vorhanden',
	'NO_CATEGORY'					=> 'Die ausgewählte Kategorie existiert nicht.',
	'NO_PERMISSIONS_READ'			=> 'Sie sind leider nicht berechtigt, diesen Blog zu lesen.',
	'NO_REPLIES'					=> 'Es sind keine Kommentare vorhanden.',

	'ONE_BLOG'						=> '1 Blogeintrag',
	'ONE_REPLY'						=> '1 Kommentar',
	'ONE_VIEW'						=> '1 Mal angesehen',

	'PERMANENT_LINK'				=> 'Permanenter Link',
	'PLUGIN_TEMPLATE_MISSING'		=> 'Die Template-Datei des Plugins fehlt.',
	'POPULAR_BLOGS'					=> 'Beliebte Blogeinträge',
	'POST_A_NEW_BLOG'				=> 'Blogeintrag verfassen',
	'POST_A_NEW_REPLY'				=> 'Kommentar verfassen',

	'RANDOM_BLOGS'					=> 'Zufällige Blogeinträge',
	'RECENT_BLOGS'					=> 'Neueste Blogeinträge',
	'REGISTERED_PERMISSIONS'		=> 'Berechtigungen für Mitglieder',
	'BLOG_REPLIES'					=> 'Kommentare',
	'REPLY'							=> 'Kommentar',
	'REPLY_COUNT'					=> 'Anzahl der Kommentare',
	'REPLY_DELETED_BY_MSG'			=> 'Dieser Kommentar wurde von %1$s am %2$s gelöscht. Klicken Sie <b>%3$shier%4$s</b>, um ihn wiederherzustellen.',
	'REPLY_NOT_EXIST'				=> 'Die angeforderte Antwort existiert nicht.',
	'REPORT_BLOG'					=> 'Blogeintrag melden',
	'REPORT_REPLY'					=> 'Kommentar melden',
	'RETURN_BLOG_MAIN'				=> '%1$sZurück zum Blog von %2$s%3$s',
	'RETURN_BLOG_OWN'				=> '%sZurück zu Ihrem Blog%s',
	'RETURN_MAIN'					=> 'Klicken Sie %shier%s, um zur Hauptseite der Benutzer-Blogs zurückzukehren',

	'SEARCH_BLOGS'					=> 'Blogs durchsuchen',
	'SUBSCRIBE'						=> 'Abonnieren',
	'SUBSCRIBE_BLOG'				=> 'Diesen Blog abonnieren',
	'SUBSCRIBE_USER'				=> 'Blog dieses Benutzers abonnieren',
	'SUBSCRIPTION'					=> 'Abonnement',
	'SUBSCRIPTION_EXPLAIN'			=> 'Wählen Sie aus, wie Sie über künftige Antworten in diesem Blog benachrichtigt werden möchten.',
	'SUBSCRIPTION_EXPLAIN_REPLY'	=> 'Wenn Sie diesen Blog bereits abonniert haben, werden Ihre aktuellen Abonnement-Optionen angezeigt (Ihre Auswahl hier ersetzt die bisherigen Einstellungen).',

	'TOTAL_BLOG_ENTRIES'			=> 'Blogeinträge insgesamt <strong>%s</strong>',

	'UNSUBSCRIBE'					=> 'Abonnement beenden',
	'UNSUBSCRIBE_BLOG'				=> 'Abonnement dieses Blogs beenden',
	'UNSUBSCRIBE_USER'				=> 'Abonnement dieses Benutzers beenden',
	'USERNAMES_BLOGS'				=> 'Blog von %s',
	'USERNAMES_DELETED_BLOGS'		=> 'Gelöschte Einträge von %s',
	'USER_BLOGS'					=> 'Benutzer-Blogs',
	'USER_BLOG_MOD_DISABLED'		=> 'Der User Blog Mod wurde deaktiviert.',
	'USER_BLOG_RATINGS_DISABLED'	=> 'Das Bewertungssystem wurde deaktiviert.',

	'VIEW_BLOG'						=> 'Blog ansehen',
	'VIEW_REPLY'					=> 'Antwort ansehen',

	'WARNING'						=> 'Warnung',
));