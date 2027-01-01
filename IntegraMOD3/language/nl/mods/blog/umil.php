<?php
/**
*
* @package phpBB3 User Blog
* @version $Id$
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
	'ADDING_FIRST_BLOG'					=> 'Eerste blogbericht toevoegen',

	'FIXING_MAX_POLL_OPTIONS'			=> 'Maximum aantal pollopties herstellen',
	'FIXING_MISSING_STYLES'				=> 'Stijlen die niet meer bestaan worden teruggezet.',

	'INSTALLING_ARCHIVE_PLUGIN'			=> 'Archiefplugin installeren',

	'SETTING_DEFAULT_PERMISSIONS'		=> 'Standaardpermissies instellen',
	'SUCCESSFULLY_UPDATED_UMIL_RETURN'	=> 'Je hebt bijgewerkt naar 1.0.7. Vanwege het nieuwe installatiesysteem vanaf versie 1.0.8 moet je het bijwerken <a href="%s">hier</a> afronden.',

	'USER_BLOG_MOD'						=> 'User Blog Mod',
	'USE_OLD_UPDATE_SCRIPT'				=> 'Versies ouder dan 0.9.0 kunnen niet met deze methode worden bijgewerkt. Gebruik eerst het oude updatescript en kom daarna hier terug voor verdere updates.<br />Het oude updatescript vind je <a href="%s">hier</a>.',
));

