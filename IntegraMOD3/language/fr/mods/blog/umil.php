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
	'ADDING_FIRST_BLOG'					=> 'Ajout de la première entrée de blog',

	'FIXING_MAX_POLL_OPTIONS'			=> 'Correction du nombre maximal d’options des sondages',
	'FIXING_MISSING_STYLES'				=> 'Réinitialisation des styles qui n’existent plus.',

	'INSTALLING_ARCHIVE_PLUGIN'			=> 'Installation du plugin d’archives',

	'SETTING_DEFAULT_PERMISSIONS'		=> 'Définition des permissions par défaut',
	'SUCCESSFULLY_UPDATED_UMIL_RETURN'	=> 'Vous êtes passé(e) à la version 1.0.7. En raison du nouveau système d’installation de la version 1.0.8 et des suivantes, vous devez terminer la mise à jour en vous rendant <a href="%s">ici</a>.',

	'USER_BLOG_MOD'						=> 'User Blog Mod',
	'USE_OLD_UPDATE_SCRIPT'				=> 'Les versions antérieures à la 0.9.0 ne peuvent pas être mises à jour avec cette méthode. Vous devez d’abord utiliser l’ancien script de mise à jour, puis revenir ici pour les mises à jour suivantes.<br />L’ancien script de mise à jour se trouve <a href="%s">ici</a>.',
));

