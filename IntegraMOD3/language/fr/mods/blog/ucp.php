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
	'BLOG_CSS'								=> 'CSS du blog',
	'BLOG_CSS_EXPLAIN'						=> 'Vous pouvez saisir ici le code CSS de votre choix afin de mettre en forme votre blog et de modifier son style à votre goût.',
	'BLOG_INSTANT_REDIRECT'					=> 'Redirection immédiate',
	'BLOG_INSTANT_REDIRECT_EXPLAIN'			=> 'User Blog Mod vous redirigera immédiatement vers la page suivante au lieu d’afficher la page d’information.',
	'BLOG_STYLE'							=> 'Style du blog',
	'BLOG_STYLE_EXPLAIN'					=> 'Sélectionnez le style à utiliser pour afficher votre blog.<br />Si le nom du style est suivi d’un *, vous pouvez saisir votre propre CSS pour le personnaliser davantage (si vous en avez la permission).',

	'NONE'									=> 'Aucun',
	'NO_PERMISSIONS'						=> 'Ne peut ni lire vos entrées de blog ni y répondre.',

	'REPLY_PERMISSIONS'						=> 'Peut lire vos entrées de blog et y répondre.',
	'RESYNC_PERMISSIONS'					=> 'Resynchroniser les permissions',
	'RESYNC_PERMISSIONS_EXPLAIN'			=> 'Cochez cette case pour appliquer les permissions ci-dessus à toutes les entrées de blog.',

	'SUBSCRIPTION_DEFAULT'					=> 'Abonnement par défaut :',
	'SUBSCRIPTION_DEFAULT_EXPLAIN'			=> 'Sélectionnez les types d’abonnement à utiliser par défaut lorsqu’une personne commente une entrée de blog que vous avez publiée ou commentée. Vous pouvez également régler cela pour chacun de vos messages.',

	'UCP_BLOG_PERMISSIONS_EXPLAIN'			=> 'Vous pouvez modifier ici les permissions de votre blog.<br />Veuillez noter que les permissions globales du forum prévalent sur toutes les permissions définies ici.',
	'UCP_BLOG_SETTINGS_EXPLAIN'				=> '',
	'UCP_BLOG_TITLE_DESCRIPTION_EXPLAIN'	=> 'Vous pouvez définir ici le titre et la description de votre blog.',
	'USER_PERMISSIONS_DISABLED'				=> 'Le système de permissions des utilisateurs a été désactivé par les administrateurs.',

	'VIEW_PERMISSIONS'						=> 'Peut lire vos entrées de blog.',
));

