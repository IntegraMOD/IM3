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
	'AVAILABLE_FEEDS'				=> 'Beschikbare feeds',

	'BLOG'							=> 'Blog',
	'BLOGS'							=> 'Blogs',
	'BLOG_CONTROL_PANEL'			=> 'Blogbeheer',
	'BLOG_CREDITS'					=> 'Blogs powered by <a href="#">User Blog Mod</a> &copy; EXreaction',
	'BLOG_DELETED_BY_MSG'			=> 'Dit blogbericht is verwijderd door %1$s op %2$s. Klik <b>%3$shier%4$s</b> om het te herstellen.',
	'BLOG_DESCRIPTION'				=> 'Blogbeschrijving',
	'BLOG_LINKS'					=> 'Bloglinks',
	'BLOG_MCP'						=> 'Blogmoderatie',
	'BLOG_NOT_EXIST'				=> 'Het opgevraagde blogbericht bestaat niet.',
	'BLOG_SEARCH_BACKEND_NOT_EXIST'	=> 'De zoekbackend is niet gevonden. Neem contact op met een beheerder of moderator.',
	'BLOG_STATS'					=> 'Blogstatistieken',
	'BLOG_SUBJECT'					=> 'Blogonderwerp',
	'BLOG_TITLE'					=> 'Blogtitel',

	'CATEGORIES'					=> 'Categorieën',
	'CATEGORY'						=> 'Categorie',
	'CATEGORY_DESCRIPTION'			=> 'Categoriebeschrijving',
	'CATEGORY_NAME'					=> 'Categorienaam',
	'CATEGORY_RULES'				=> 'Categorieregels',
	'CLICK_INSTALL_BLOG'			=> 'Klik %shier%s om de User Blog Mod te installeren',
	'CNT_BLOGS'						=> '%s blogberichten',
	'CNT_REPLIES'					=> '%s reacties',
	'CNT_VIEWS'						=> '%s keer bekeken',
	'CONTINUE'						=> 'Doorgaan',
	'CONTINUED'						=> 'Vervolg',

	'DELETE_BLOG'					=> 'Blogbericht verwijderen',
	'DELETE_REPLY'					=> 'Reactie verwijderen',

	'EDIT_BLOG'						=> 'Blogbericht bewerken',
	'EDIT_REPLY'					=> 'Reactie bewerken',

	'FEED'							=> 'Feed',
	'FOE_PERMISSIONS'				=> 'Permissies voor vijanden',
	'FRIEND_PERMISSIONS'			=> 'Permissies voor vrienden',

	'GUEST_PERMISSIONS'				=> 'Permissies voor gasten',

	'LIMIT'							=> 'Limiet',

	'MUST_BE_FOUNDER'				=> 'Je moet oprichter van het forum zijn om deze pagina te bekijken.',
	'MY_BLOG'						=> 'Mijn blog',

	'NEW_BLOG'						=> 'Nieuw blogbericht',
	'NO_BLOGS'						=> 'Er zijn geen blogberichten.',
	'NO_BLOGS_USER'					=> 'Deze gebruiker heeft geen blogberichten geplaatst.',
	'NO_BLOGS_USER_SORT_DAYS'		=> 'Deze gebruiker heeft geen blogberichten geplaatst in de afgelopen periode: %s',
	'NO_CATEGORIES'					=> 'Er zijn geen categorieën',
	'NO_CATEGORY'					=> 'De geselecteerde categorie bestaat niet.',
	'NO_PERMISSIONS_READ'			=> 'Sorry, je mag deze blog niet lezen.',
	'NO_REPLIES'					=> 'Er zijn geen reacties.',

	'ONE_BLOG'						=> '1 blogbericht',
	'ONE_REPLY'						=> '1 reactie',
	'ONE_VIEW'						=> '1 keer bekeken',

	'PERMANENT_LINK'				=> 'Permanente link',
	'PLUGIN_TEMPLATE_MISSING'		=> 'Het templatebestand van de plugin ontbreekt.',
	'POPULAR_BLOGS'					=> 'Populaire blogberichten',
	'POST_A_NEW_BLOG'				=> 'Blogbericht plaatsen',
	'POST_A_NEW_REPLY'				=> 'Reactie plaatsen',

	'RANDOM_BLOGS'					=> 'Willekeurige blogberichten',
	'RECENT_BLOGS'					=> 'Recente blogberichten',
	'REGISTERED_PERMISSIONS'		=> 'Permissies voor leden',
	'BLOG_REPLIES'					=> 'Reacties',
	'REPLY'							=> 'Reactie',
	'REPLY_COUNT'					=> 'Aantal reacties',
	'REPLY_DELETED_BY_MSG'			=> 'Deze reactie is verwijderd door %1$s op %2$s. Klik <b>%3$shier%4$s</b> om deze te herstellen.',
	'REPLY_NOT_EXIST'				=> 'De opgevraagde reactie bestaat niet.',
	'REPORT_BLOG'					=> 'Blogbericht melden',
	'REPORT_REPLY'					=> 'Reactie melden',
	'RETURN_BLOG_MAIN'				=> '%1$sKeer terug naar de blog van %2$s%3$s',
	'RETURN_BLOG_OWN'				=> '%sKeer terug naar je blog%s',
	'RETURN_MAIN'					=> 'Klik %shier%s om terug te keren naar de hoofdpagina van de gebruikersblogs',

	'SEARCH_BLOGS'					=> 'Blogs doorzoeken',
	'SUBSCRIBE'						=> 'Abonneren',
	'SUBSCRIBE_BLOG'				=> 'Abonneren op deze blog',
	'SUBSCRIBE_USER'				=> 'Abonneren op de blog van deze gebruiker',
	'SUBSCRIPTION'					=> 'Abonnement',
	'SUBSCRIPTION_EXPLAIN'			=> 'Kies hoe je op de hoogte gebracht wilt worden van nieuwe reacties op deze blog.',
	'SUBSCRIPTION_EXPLAIN_REPLY'	=> 'Als je al op deze blog geabonneerd bent, worden je huidige abonnementsopties getoond (wat je hier kiest, vervangt je vorige keuze).',

	'TOTAL_BLOG_ENTRIES'			=> 'Totaal aantal blogberichten <strong>%s</strong>',

	'UNSUBSCRIBE'					=> 'Abonnement opzeggen',
	'UNSUBSCRIBE_BLOG'				=> 'Abonnement op deze blog opzeggen',
	'UNSUBSCRIBE_USER'				=> 'Abonnement op deze gebruiker opzeggen',
	'USERNAMES_BLOGS'				=> 'Blog van %s',
	'USERNAMES_DELETED_BLOGS'		=> 'Verwijderde berichten van %s',
	'USER_BLOGS'					=> 'Gebruikersblogs',
	'USER_BLOG_MOD_DISABLED'		=> 'De User Blog Mod is uitgeschakeld.',
	'USER_BLOG_RATINGS_DISABLED'	=> 'Het beoordelingssysteem is uitgeschakeld.',

	'VIEW_BLOG'						=> 'Blog bekijken',
	'VIEW_REPLY'					=> 'Reactie bekijken',

	'WARNING'						=> 'Waarschuwing',
));