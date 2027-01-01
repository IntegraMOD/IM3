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
	'ADDING_FIRST_BLOG'					=> 'Erster Blogeintrag wird hinzugefügt',

	'FIXING_MAX_POLL_OPTIONS'			=> 'Maximale Anzahl der Umfrageoptionen wird korrigiert',
	'FIXING_MISSING_STYLES'				=> 'Nicht mehr vorhandene Styles werden zurückgesetzt.',

	'INSTALLING_ARCHIVE_PLUGIN'			=> 'Archiv-Plugin wird installiert',

	'SETTING_DEFAULT_PERMISSIONS'		=> 'Standard-Berechtigungen werden gesetzt',
	'SUCCESSFULLY_UPDATED_UMIL_RETURN'	=> 'Sie haben erfolgreich auf 1.0.7 aktualisiert. Wegen des neuen Installationssystems ab Version 1.0.8 müssen Sie die Aktualisierung <a href="%s">hier</a> abschließen.',

	'USER_BLOG_MOD'						=> 'User Blog Mod',
	'USE_OLD_UPDATE_SCRIPT'				=> 'Versionen vor 0.9.0 können mit dieser Methode nicht aktualisiert werden. Verwenden Sie zuerst das alte Update-Skript und kehren Sie dann für weitere Aktualisierungen hierher zurück.<br />Das alte Update-Skript finden Sie <a href="%s">hier</a>.',
));

