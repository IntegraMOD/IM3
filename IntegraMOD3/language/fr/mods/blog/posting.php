<?php
/**
*
* @package phpBB3 User Blog
* @version $Id: posting.php 485 2008-08-15 23:33:57Z exreaction@gmail.com $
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
	'ADD_BLOG'					=> 'Ajouter une nouvelle entrée de blog',
	'APPROVE_BLOG'				=> 'Approuver l’entrée de blog',
	'APPROVE_BLOG_CONFIRM'		=> 'Êtes-vous sûr(e) de vouloir approuver cette entrée de blog ?',
	'APPROVE_BLOG_SUCCESS'		=> 'Vous avez approuvé cette entrée de blog, qui est désormais visible publiquement.',
	'APPROVE_REPLY'				=> 'Approuver le commentaire',
	'APPROVE_REPLY_CONFIRM'		=> 'Êtes-vous sûr(e) de vouloir approuver ce commentaire ?',
	'APPROVE_REPLY_SUCCESS'		=> 'Vous avez approuvé ce commentaire, qui est désormais visible publiquement.',

	'BLOG_ALREADY_APPROVED'		=> 'Cette entrée de blog est déjà approuvée.',
	'BLOG_ALREADY_DELETED'		=> 'Cette entrée de blog a déjà été supprimée.',
	'BLOG_APPROVE_PM'			=> 'Ceci est un message envoyé automatiquement par User Blog Mod.<br /><br />%1$s vient de publier <a href="%2$s">cette entrée de blog</a>, qui doit être approuvée avant d’être visible publiquement.<br />Veuillez prendre le temps de lire l’entrée et de décider de la suite à donner.',
	'BLOG_APPROVE_PM_SUBJECT'	=> 'Une entrée de blog doit être approuvée !',
	'BLOG_DELETED'				=> 'L’entrée de blog a été supprimée.',
	'BLOG_EDIT_LOCKED'			=> 'La modification de cette entrée de blog est verrouillée.',
	'BLOG_EDIT_SUCCESS'			=> 'L’entrée de blog a été modifiée !',
	'BLOG_NEED_APPROVE'			=> 'Un modérateur ou un administrateur doit approuver vos entrées de blog avant qu’elles ne soient publiques.',
	'BLOG_NOT_DELETED'			=> 'Cette entrée de blog n’est pas supprimée. Pourquoi essayez-vous de la restaurer ?',
	'BLOG_REPORT_CONFIRM'		=> 'Êtes-vous sûr(e) de vouloir signaler cette entrée de blog ?',
	'BLOG_REPORT_PM'			=> 'Ceci est un message envoyé automatiquement par User Blog Mod.<br /><br />%1$s vient de signaler <a href="%2$s">cette entrée de blog</a>.<br />Veuillez prendre le temps de lire l’entrée et de décider de la suite à donner.',
	'BLOG_REPORT_PM_SUBJECT'	=> 'Entrée de blog signalée !',
	'BLOG_SUBMIT_SUCCESS'		=> 'L’entrée de blog a été publiée !',
	'BLOG_SUBSCRIPTION_NOTICE'	=> 'Ceci est un message envoyé automatiquement par User Blog Mod pour vous avertir qu’un commentaire a été ajouté à [url=%1$s]cette[/url] entrée de blog par %2$s.<br /><br />Si vous ne souhaitez plus recevoir ces avis, cliquez [url=%3$s]ici[/url] pour vous désabonner.',
	'BLOG_UNDELETED'			=> 'L’entrée de blog a été restaurée.',

	'CATEGORY_EXPLAIN'			=> 'Vous pouvez sélectionner plusieurs catégories en maintenant la touche CTRL enfoncée et en cliquant sur les catégories souhaitées.<br /><br />Les entrées sont <strong>toujours</strong> affichées dans votre blog personnel.',

	'DELETE_BLOG_CONFIRM'		=> 'Êtes-vous sûr(e) de vouloir supprimer cette entrée de blog ?',
	'DELETE_REPLY_CONFIRM'		=> 'Êtes-vous sûr(e) de vouloir supprimer ce commentaire ?',

	'EDIT_A_BLOG'				=> 'Modifier une entrée de blog',
	'EDIT_A_REPLY'				=> 'Modifier un commentaire',

	'HARD_DELETE'				=> 'Supprimer définitivement',
	'HARD_DELETE_EXPLAIN'		=> 'Si vous sélectionnez cette option, vous ne pourrez jamais récupérer le message !',

	'NO_PERMISSIONS_SINGLE'		=> 'Ne peut ni lire cette entrée de blog ni y répondre.',

	'PERMISSIONS'				=> 'Permissions',

	'REPLY_ALREADY_APPROVED'	=> 'Ce commentaire est déjà approuvé.',
	'REPLY_APPROVE_PM'			=> 'Ceci est un message envoyé automatiquement par User Blog Mod.<br /><br />%1$s vient de publier <a href="%2$s">ce commentaire</a>, qui doit être approuvé avant d’être visible publiquement.<br />Veuillez prendre le temps de lire le commentaire et de décider de la suite à donner.',
	'REPLY_APPROVE_PM_SUBJECT'	=> 'Un commentaire de blog doit être approuvé !',
	'REPLY_DELETED'				=> 'Le commentaire a été supprimé.',
	'REPLY_EDIT_LOCKED'			=> 'La modification de ce commentaire est verrouillée.',
	'REPLY_EDIT_SUCCESS'		=> 'Le commentaire a été modifié !',
	'REPLY_NEED_APPROVE'		=> 'Un modérateur ou un administrateur doit approuver vos commentaires avant qu’ils ne soient publics.',
	'REPLY_NOT_DELETED'			=> 'Ce commentaire n’est pas supprimé. Pourquoi essayez-vous de le restaurer ?',
	'REPLY_PERMISSIONS_SINGLE'	=> 'Peut lire cette entrée de blog et y répondre.',
	'REPLY_REPORT_CONFIRM'		=> 'Êtes-vous sûr(e) de vouloir signaler ce commentaire ?',
	'REPLY_REPORT_PM'			=> 'Ceci est un message envoyé automatiquement par User Blog Mod.<br /><br />%1$s vient de signaler <a href="%2$s">ce commentaire</a>.<br />Veuillez prendre le temps de lire le commentaire et de décider de la suite à donner.',
	'REPLY_REPORT_PM_SUBJECT'	=> 'Commentaire de blog signalé !',
	'REPLY_SUBMIT_SUCCESS'		=> 'Le commentaire a été publié !',
	'REPLY_UNDELETED'			=> 'Le commentaire a été restauré.',

	'SUBSCRIPTION_NOTICE'		=> 'Avis d’abonnement de User Blog Mod',

	'UNDELETE_BLOG'				=> 'Restaurer l’entrée de blog',
	'UNDELETE_BLOG_CONFIRM'		=> 'Êtes-vous sûr(e) de vouloir restaurer cette entrée de blog ?',
	'UNDELETE_REPLY'			=> 'Restaurer le commentaire',
	'UNDELETE_REPLY_CONFIRM'	=> 'Êtes-vous sûr(e) de vouloir restaurer ce commentaire ?',
	'USER_SUBSCRIPTION_NOTICE'	=> 'Ceci est un message envoyé automatiquement par User Blog Mod pour vous avertir que %1$s a publié une nouvelle entrée de blog. Vous pouvez la consulter [url=%2$s]ici[/url].<br /><br />Si vous ne souhaitez plus recevoir ces avis, cliquez [url=%3$s]ici[/url] pour vous désabonner.',

	'VIEW_PERMISSIONS_SINGLE'	=> 'Peut lire cette entrée de blog.',
));

