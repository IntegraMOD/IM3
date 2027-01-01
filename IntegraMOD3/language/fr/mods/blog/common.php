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
	'AVAILABLE_FEEDS'				=> 'Flux disponibles',

	'BLOG'							=> 'Blog',
	'BLOGS'							=> 'Blogs',
	'BLOG_CONTROL_PANEL'			=> 'Panneau de contrôle du blog',
	'BLOG_CREDITS'					=> 'Blogs powered by <a href="#">User Blog Mod</a> &copy; EXreaction',
	'BLOG_DELETED_BY_MSG'			=> 'Cette entrée de blog a été supprimée par %1$s le %2$s. Cliquez <b>%3$sici%4$s</b> pour la restaurer.',
	'BLOG_DESCRIPTION'				=> 'Description du blog',
	'BLOG_LINKS'					=> 'Liens du blog',
	'BLOG_MCP'						=> 'Modération des blogs',
	'BLOG_NOT_EXIST'				=> 'L’entrée de blog demandée n’existe pas.',
	'BLOG_SEARCH_BACKEND_NOT_EXIST'	=> 'Le moteur de recherche est introuvable. Veuillez contacter un administrateur ou un modérateur.',
	'BLOG_STATS'					=> 'Statistiques du blog',
	'BLOG_SUBJECT'					=> 'Sujet de l’entrée',
	'BLOG_TITLE'					=> 'Titre du blog',

	'CATEGORIES'					=> 'Catégories',
	'CATEGORY'						=> 'Catégorie',
	'CATEGORY_DESCRIPTION'			=> 'Description de la catégorie',
	'CATEGORY_NAME'					=> 'Nom de la catégorie',
	'CATEGORY_RULES'				=> 'Règles de la catégorie',
	'CLICK_INSTALL_BLOG'			=> 'Cliquez %sici%s pour installer User Blog Mod',
	'CNT_BLOGS'						=> '%s entrées de blog',
	'CNT_REPLIES'					=> '%s réponses',
	'CNT_VIEWS'						=> 'Vu %s fois',
	'CONTINUE'						=> 'Continuer',
	'CONTINUED'						=> 'Suite',

	'DELETE_BLOG'					=> 'Supprimer l’entrée de blog',
	'DELETE_REPLY'					=> 'Supprimer le commentaire',

	'EDIT_BLOG'						=> 'Modifier l’entrée de blog',
	'EDIT_REPLY'					=> 'Modifier la réponse',

	'FEED'							=> 'Flux',
	'FOE_PERMISSIONS'				=> 'Permissions des ignorés',
	'FRIEND_PERMISSIONS'			=> 'Permissions des amis',

	'GUEST_PERMISSIONS'				=> 'Permissions des invités',

	'LIMIT'							=> 'Limite',

	'MUST_BE_FOUNDER'				=> 'Vous devez être fondateur du forum pour accéder à cette page.',
	'MY_BLOG'						=> 'Mon blog',

	'NEW_BLOG'						=> 'Nouvelle entrée de blog',
	'NO_BLOGS'						=> 'Il n’y a aucune entrée de blog.',
	'NO_BLOGS_USER'					=> 'Cet utilisateur n’a publié aucune entrée de blog.',
	'NO_BLOGS_USER_SORT_DAYS'		=> 'Cet utilisateur n’a publié aucune entrée de blog sur la période suivante : %s',
	'NO_CATEGORIES'					=> 'Il n’y a aucune catégorie',
	'NO_CATEGORY'					=> 'La catégorie sélectionnée n’existe pas.',
	'NO_PERMISSIONS_READ'			=> 'Désolé, vous n’êtes pas autorisé(e) à lire ce blog.',
	'NO_REPLIES'					=> 'Il n’y a aucun commentaire.',

	'ONE_BLOG'						=> '1 entrée de blog',
	'ONE_REPLY'						=> '1 commentaire',
	'ONE_VIEW'						=> 'Vu 1 fois',

	'PERMANENT_LINK'				=> 'Lien permanent',
	'PLUGIN_TEMPLATE_MISSING'		=> 'Le fichier de template du plugin est manquant.',
	'POPULAR_BLOGS'					=> 'Entrées de blog populaires',
	'POST_A_NEW_BLOG'				=> 'Publier une entrée de blog',
	'POST_A_NEW_REPLY'				=> 'Publier un commentaire',

	'RANDOM_BLOGS'					=> 'Entrées de blog au hasard',
	'RECENT_BLOGS'					=> 'Entrées de blog récentes',
	'REGISTERED_PERMISSIONS'		=> 'Permissions des membres',
	'BLOG_REPLIES'					=> 'Commentaires',
	'REPLY'							=> 'Commentaire',
	'REPLY_COUNT'					=> 'Nombre de commentaires',
	'REPLY_DELETED_BY_MSG'			=> 'Ce commentaire a été supprimé par %1$s le %2$s. Cliquez <b>%3$sici%4$s</b> pour le restaurer.',
	'REPLY_NOT_EXIST'				=> 'La réponse demandée n’existe pas.',
	'REPORT_BLOG'					=> 'Signaler l’entrée de blog',
	'REPORT_REPLY'					=> 'Signaler le commentaire',
	'RETURN_BLOG_MAIN'				=> '%1$sRevenir au blog de %2$s%3$s',
	'RETURN_BLOG_OWN'				=> '%sRevenir à votre blog%s',
	'RETURN_MAIN'					=> 'Cliquez %sici%s pour revenir à la page principale des blogs',

	'SEARCH_BLOGS'					=> 'Rechercher dans les blogs',
	'SUBSCRIBE'						=> 'S’abonner',
	'SUBSCRIBE_BLOG'				=> 'S’abonner à ce blog',
	'SUBSCRIBE_USER'				=> 'S’abonner au blog de cet utilisateur',
	'SUBSCRIPTION'					=> 'Abonnement',
	'SUBSCRIPTION_EXPLAIN'			=> 'Sélectionnez la façon dont vous souhaitez être averti(e) des prochaines réponses à ce blog.',
	'SUBSCRIPTION_EXPLAIN_REPLY'	=> 'Si vous êtes déjà abonné(e) à ce blog, vos options d’abonnement actuelles sont affichées (votre nouvelle sélection les remplacera).',

	'TOTAL_BLOG_ENTRIES'			=> 'Total des entrées de blog <strong>%s</strong>',

	'UNSUBSCRIBE'					=> 'Se désabonner',
	'UNSUBSCRIBE_BLOG'				=> 'Se désabonner de ce blog',
	'UNSUBSCRIBE_USER'				=> 'Se désabonner de cet utilisateur',
	'USERNAMES_BLOGS'				=> 'Blog de %s',
	'USERNAMES_DELETED_BLOGS'		=> 'Entrées supprimées de %s',
	'USER_BLOGS'					=> 'Blogs des utilisateurs',
	'USER_BLOG_MOD_DISABLED'		=> 'User Blog Mod a été désactivé.',
	'USER_BLOG_RATINGS_DISABLED'	=> 'Le système d’évaluation a été désactivé.',

	'VIEW_BLOG'						=> 'Voir le blog',
	'VIEW_REPLY'					=> 'Voir la réponse',

	'WARNING'						=> 'Avertissement',
));