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
	'ALREADY_SUBSCRIBED'		=> 'Vous êtes déjà abonné(e).',

	'BLOG_USER_NOT_PROVIDED'	=> 'Vous devez indiquer le user_id ou le blog_id de l’élément auquel vous souhaitez vous abonner.',

	'NOT_ALLOWED_CHANGE_VOTE'	=> 'Vous n’êtes pas autorisé(e) à modifier votre vote.',
	'NOT_SUBSCRIBED'			=> 'Vous n’êtes pas abonné(e).',

	'RESYNC_BLOG'				=> 'Synchroniser le blog',
	'RESYNC_BLOG_CONFIRM'		=> 'Êtes-vous sûr(e) de vouloir resynchroniser toutes les données des blogs ? Cela peut prendre un certain temps.',
	'RESYNC_BLOG_SUCCESS'		=> 'User Blog Mod a été resynchronisé.',

	'SEARCH_BLOG_ONLY'			=> 'Rechercher uniquement dans les blogs',
	'SEARCH_BLOG_TITLE_ONLY'	=> 'Rechercher uniquement dans les titres',
	'SEARCH_TITLE_MSG'			=> 'Rechercher dans les titres et le message',
	'SUBSCRIBE_BLOG_CONFIRM'	=> 'Comment souhaitez-vous être averti(e) lorsqu’une nouvelle réponse est ajoutée à ce blog ?',
	'SUBSCRIBE_BLOG_TITLE'		=> 'Abonnement au blog',
	'SUBSCRIPTION_ADDED'		=> 'L’abonnement a été ajouté.',
	'SUBSCRIPTION_REMOVED'		=> 'Votre abonnement a été supprimé',

	'UNSUBSCRIBE_BLOG_CONFIRM'	=> 'Êtes-vous sûr(e) de vouloir vous désabonner de ce blog ?',
	'UNSUBSCRIBE_USER_CONFIRM'	=> 'Êtes-vous sûr(e) de vouloir vous désabonner de cet utilisateur ?',
));

