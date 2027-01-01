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
	'AVERAGE_OF_RATING'				=> 'Gemiddelde van %s beoordeling',
	'AVERAGE_OF_RATINGS'			=> 'Gemiddelde van %s beoordelingen',

	'CLICK_HERE_SHOW_POST'			=> 'Klik hier om het bericht te tonen.',
	'CNT_COMMENTS'					=> '%s reacties',
	'COMMENTS'						=> 'Reacties',

	'DELETED_REPLY_SHOW'			=> 'Deze reactie is voorlopig verwijderd. Klik hier om de reactie te tonen.',

	'LAST_VISIT_BLOGS'				=> 'Blogberichten sinds je laatste bezoek',

	'MY_RATING'						=> 'Mijn beoordeling',

	'NO_DELETED_BLOGS'				=> 'Er zijn geen verwijderde blogberichten van deze gebruiker.',
	'NO_DELETED_BLOGS_SORT_DAYS'	=> 'Er zijn geen verwijderde blogberichten van deze gebruiker in de afgelopen periode: %s.',

	'ONE_COMMENT'					=> '1 reactie',

	'POSTED_BY_FOE'					=> 'Dit bericht is geplaatst door %s, die op je negeerlijst staat.',

	'RANDOM_BLOG'					=> 'Willekeurig blogbericht',
	'RATE_ME'						=> '%1$s van %2$s',
	'RECENT_COMMENTS'				=> 'Recente reacties',
	'REMOVE_RATING'					=> 'Beoordeling wissen',
	'REPLY_SHOW_NO_JS'				=> 'Je moet Javascript inschakelen om dit bericht te bekijken.',
	'REPORTED'						=> 'Dit bericht is gemeld. Klik hier om de melding te sluiten.',
	'REPORTED_SHORT'				=> 'Gemeld',

	'SUBCATEGORIES'					=> 'Subcategorieën',
	'SUBCATEGORY'					=> 'Subcategorie',

	'TOTAL_NUMBER_OF_BLOGS'			=> 'Totaal aantal berichten',
	'TOTAL_NUMBER_OF_REPLIES'		=> 'Totaal aantal reacties',

	'UNAPPROVED'					=> 'Dit bericht moet worden goedgekeurd. Klik hier om het goed te keuren.',
));

