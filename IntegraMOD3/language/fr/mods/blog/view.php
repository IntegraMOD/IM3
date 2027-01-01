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
	'AVERAGE_OF_RATING'				=> 'Moyenne de %s évaluation',
	'AVERAGE_OF_RATINGS'			=> 'Moyenne de %s évaluations',

	'CLICK_HERE_SHOW_POST'			=> 'Cliquez ici pour afficher le message.',
	'CNT_COMMENTS'					=> '%s commentaires',
	'COMMENTS'						=> 'Commentaires',

	'DELETED_REPLY_SHOW'			=> 'Ce commentaire a été supprimé de façon réversible. Cliquez ici pour l’afficher.',

	'LAST_VISIT_BLOGS'				=> 'Entrées de blog depuis votre dernière visite',

	'MY_RATING'						=> 'Mon évaluation',

	'NO_DELETED_BLOGS'				=> 'Il n’y a aucune entrée de blog supprimée de cet utilisateur.',
	'NO_DELETED_BLOGS_SORT_DAYS'	=> 'Aucune entrée de blog supprimée de cet utilisateur sur la période suivante : %s.',

	'ONE_COMMENT'					=> '1 commentaire',

	'POSTED_BY_FOE'					=> 'Ce message a été publié par %s, qui est actuellement dans votre liste d’utilisateurs ignorés.',

	'RANDOM_BLOG'					=> 'Entrée de blog au hasard',
	'RATE_ME'						=> '%1$s sur %2$s',
	'RECENT_COMMENTS'				=> 'Commentaires récents',
	'REMOVE_RATING'					=> 'Réinitialiser l’évaluation',
	'REPLY_SHOW_NO_JS'				=> 'Vous devez activer Javascript pour voir ce message.',
	'REPORTED'						=> 'Ce message a été signalé. Cliquez ici pour fermer le signalement.',
	'REPORTED_SHORT'				=> 'Signalé',

	'SUBCATEGORIES'					=> 'Sous-catégories',
	'SUBCATEGORY'					=> 'Sous-catégorie',

	'TOTAL_NUMBER_OF_BLOGS'			=> 'Total des entrées',
	'TOTAL_NUMBER_OF_REPLIES'		=> 'Total des commentaires',

	'UNAPPROVED'					=> 'Ce message doit être approuvé. Cliquez ici pour l’approuver.',
));

