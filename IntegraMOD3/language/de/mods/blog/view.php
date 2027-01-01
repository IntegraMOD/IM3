<?php
/**
*
* @package phpBB3 User Blog
* @version $Id: view.php 485 2008-08-15 23:33:57Z exreaction@gmail.com $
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
	'AVERAGE_OF_RATING'				=> 'Durchschnitt aus %s Bewertung',
	'AVERAGE_OF_RATINGS'			=> 'Durchschnitt aus %s Bewertungen',

	'CLICK_HERE_SHOW_POST'			=> 'Klicken Sie hier, um den Beitrag anzuzeigen.',
	'CNT_COMMENTS'					=> '%s Kommentare',
	'COMMENTS'						=> 'Kommentare',

	'DELETED_REPLY_SHOW'			=> 'Dieser Kommentar wurde vorläufig gelöscht. Klicken Sie hier, um ihn anzuzeigen.',

	'LAST_VISIT_BLOGS'				=> 'Blogeinträge seit dem letzten Besuch',

	'MY_RATING'						=> 'Meine Bewertung',

	'NO_DELETED_BLOGS'				=> 'Es sind keine gelöschten Blogeinträge dieses Benutzers vorhanden.',
	'NO_DELETED_BLOGS_SORT_DAYS'	=> 'Im folgenden Zeitraum gibt es keine gelöschten Blogeinträge dieses Benutzers: %s.',

	'ONE_COMMENT'					=> '1 Kommentar',

	'POSTED_BY_FOE'					=> 'Dieser Beitrag wurde von %s verfasst. Sie ignorieren dieses Mitglied derzeit.',

	'RANDOM_BLOG'					=> 'Zufälliger Blogeintrag',
	'RATE_ME'						=> '%1$s von %2$s',
	'RECENT_COMMENTS'				=> 'Neueste Kommentare',
	'REMOVE_RATING'					=> 'Bewertung zurücksetzen',
	'REPLY_SHOW_NO_JS'				=> 'Sie müssen Javascript aktivieren, um diesen Beitrag anzusehen.',
	'REPORTED'						=> 'Diese Nachricht wurde gemeldet. Klicken Sie hier, um die Meldung zu schließen.',
	'REPORTED_SHORT'				=> 'Gemeldet',

	'SUBCATEGORIES'					=> 'Unterkategorien',
	'SUBCATEGORY'					=> 'Unterkategorie',

	'TOTAL_NUMBER_OF_BLOGS'			=> 'Einträge insgesamt',
	'TOTAL_NUMBER_OF_REPLIES'		=> 'Kommentare insgesamt',

	'UNAPPROVED'					=> 'Diese Nachricht muss freigegeben werden. Klicken Sie hier, um sie freizugeben.',
));

