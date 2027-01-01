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
	'ADD_BLOG'					=> 'Neuen Blogeintrag hinzufügen',
	'APPROVE_BLOG'				=> 'Blogeintrag freigeben',
	'APPROVE_BLOG_CONFIRM'		=> 'Sind Sie sicher, dass Sie diesen Blogeintrag freigeben möchten?',
	'APPROVE_BLOG_SUCCESS'		=> 'Sie haben diesen Blogeintrag erfolgreich für die Öffentlichkeit freigegeben.',
	'APPROVE_REPLY'				=> 'Kommentar freigeben',
	'APPROVE_REPLY_CONFIRM'		=> 'Sind Sie sicher, dass Sie diesen Kommentar freigeben möchten?',
	'APPROVE_REPLY_SUCCESS'		=> 'Sie haben diesen Kommentar erfolgreich für die Öffentlichkeit freigegeben.',

	'BLOG_ALREADY_APPROVED'		=> 'Dieser Blogeintrag ist bereits freigegeben.',
	'BLOG_ALREADY_DELETED'		=> 'Dieser Blogeintrag wurde bereits gelöscht.',
	'BLOG_APPROVE_PM'			=> 'Dies ist eine automatisch versandte Nachricht des User Blog Mod.<br /><br />%1$s hat soeben <a href="%2$s">diesen Blogeintrag</a> verfasst. Er muss freigegeben werden, bevor er öffentlich sichtbar ist.<br />Bitte nehmen Sie sich die Zeit, den Blogeintrag durchzulesen, und entscheiden Sie, was zu tun ist.',
	'BLOG_APPROVE_PM_SUBJECT'	=> 'Blogeintrag muss freigegeben werden!',
	'BLOG_DELETED'				=> 'Der Blogeintrag wurde gelöscht.',
	'BLOG_EDIT_LOCKED'			=> 'Dieser Blogeintrag ist für die Bearbeitung gesperrt.',
	'BLOG_EDIT_SUCCESS'			=> 'Der Blogeintrag wurde erfolgreich bearbeitet!',
	'BLOG_NEED_APPROVE'			=> 'Ein Moderator oder Administrator muss Ihre Blogeinträge freigeben, bevor sie öffentlich sichtbar sind.',
	'BLOG_NOT_DELETED'			=> 'Dieser Blogeintrag ist nicht gelöscht. Warum versuchen Sie, ihn wiederherzustellen?',
	'BLOG_REPORT_CONFIRM'		=> 'Sind Sie sicher, dass Sie diesen Blogeintrag melden möchten?',
	'BLOG_REPORT_PM'			=> 'Dies ist eine automatisch versandte Nachricht des User Blog Mod.<br /><br />%1$s hat soeben <a href="%2$s">diesen Blogeintrag</a> gemeldet.<br />Bitte nehmen Sie sich die Zeit, den Blogeintrag durchzulesen, und entscheiden Sie, was zu tun ist.',
	'BLOG_REPORT_PM_SUBJECT'	=> 'Blogeintrag gemeldet!',
	'BLOG_SUBMIT_SUCCESS'		=> 'Der Blogeintrag wurde erfolgreich abgesendet!',
	'BLOG_SUBSCRIPTION_NOTICE'	=> 'Dies ist eine automatisch versandte Nachricht des User Blog Mod. Zu [url=%1$s]diesem[/url] Blogeintrag wurde ein Kommentar von %2$s verfasst.<br /><br />Wenn Sie diese Benachrichtigungen nicht mehr erhalten möchten, klicken Sie [url=%3$s]hier[/url], um das Abonnement zu beenden.',
	'BLOG_UNDELETED'			=> 'Der Blogeintrag wurde wiederhergestellt.',

	'CATEGORY_EXPLAIN'			=> 'Sie können mehrere Kategorien auswählen, indem Sie die STRG-Taste gedrückt halten und weitere Kategorien anklicken, in die der Eintrag aufgenommen werden soll.<br /><br />Blogeinträge werden <strong>immer</strong> in Ihrem persönlichen Blog angezeigt.',

	'DELETE_BLOG_CONFIRM'		=> 'Sind Sie sicher, dass Sie diesen Blogeintrag löschen möchten?',
	'DELETE_REPLY_CONFIRM'		=> 'Sind Sie sicher, dass Sie diesen Kommentar löschen möchten?',

	'EDIT_A_BLOG'				=> 'Blogeintrag bearbeiten',
	'EDIT_A_REPLY'				=> 'Kommentar bearbeiten',

	'HARD_DELETE'				=> 'Endgültig löschen',
	'HARD_DELETE_EXPLAIN'		=> 'Wenn Sie dies auswählen, kann der Beitrag nie wiederhergestellt werden!',

	'NO_PERMISSIONS_SINGLE'		=> 'Kann diesen Blogeintrag weder lesen noch beantworten.',

	'PERMISSIONS'				=> 'Berechtigungen',

	'REPLY_ALREADY_APPROVED'	=> 'Dieser Kommentar ist bereits freigegeben.',
	'REPLY_APPROVE_PM'			=> 'Dies ist eine automatisch versandte Nachricht des User Blog Mod.<br /><br />%1$s hat soeben <a href="%2$s">diesen Kommentar</a> verfasst. Er muss freigegeben werden, bevor er öffentlich sichtbar ist.<br />Bitte nehmen Sie sich die Zeit, den Kommentar durchzulesen, und entscheiden Sie, was zu tun ist.',
	'REPLY_APPROVE_PM_SUBJECT'	=> 'Blog-Kommentar muss freigegeben werden!',
	'REPLY_DELETED'				=> 'Der Kommentar wurde gelöscht.',
	'REPLY_EDIT_LOCKED'			=> 'Dieser Kommentar ist für die Bearbeitung gesperrt.',
	'REPLY_EDIT_SUCCESS'		=> 'Der Kommentar wurde erfolgreich bearbeitet!',
	'REPLY_NEED_APPROVE'		=> 'Ein Moderator oder Administrator muss Ihre Kommentare freigeben, bevor sie öffentlich sichtbar sind.',
	'REPLY_NOT_DELETED'			=> 'Dieser Kommentar ist nicht gelöscht. Warum versuchen Sie, ihn wiederherzustellen?',
	'REPLY_PERMISSIONS_SINGLE'	=> 'Kann diesen Blogeintrag lesen und beantworten.',
	'REPLY_REPORT_CONFIRM'		=> 'Sind Sie sicher, dass Sie diesen Kommentar melden möchten?',
	'REPLY_REPORT_PM'			=> 'Dies ist eine automatisch versandte Nachricht des User Blog Mod.<br /><br />%1$s hat soeben <a href="%2$s">diesen Kommentar</a> gemeldet.<br />Bitte nehmen Sie sich die Zeit, den Kommentar durchzulesen, und entscheiden Sie, was zu tun ist.',
	'REPLY_REPORT_PM_SUBJECT'	=> 'Blog-Kommentar gemeldet!',
	'REPLY_SUBMIT_SUCCESS'		=> 'Der Kommentar wurde erfolgreich abgesendet!',
	'REPLY_UNDELETED'			=> 'Der Kommentar wurde wiederhergestellt.',

	'SUBSCRIPTION_NOTICE'		=> 'Abonnement-Benachrichtigung des User Blog Mod',

	'UNDELETE_BLOG'				=> 'Blogeintrag wiederherstellen',
	'UNDELETE_BLOG_CONFIRM'		=> 'Sind Sie sicher, dass Sie diesen Blogeintrag wiederherstellen möchten?',
	'UNDELETE_REPLY'			=> 'Kommentar wiederherstellen',
	'UNDELETE_REPLY_CONFIRM'	=> 'Sind Sie sicher, dass Sie diesen Kommentar wiederherstellen möchten?',
	'USER_SUBSCRIPTION_NOTICE'	=> 'Dies ist eine automatisch versandte Nachricht des User Blog Mod. %1$s hat einen neuen Blogeintrag verfasst. Sie können den Blog [url=%2$s]hier[/url] ansehen.<br /><br />Wenn Sie diese Benachrichtigungen nicht mehr erhalten möchten, klicken Sie [url=%3$s]hier[/url], um das Abonnement zu beenden.',

	'VIEW_PERMISSIONS_SINGLE'	=> 'Kann diesen Blogeintrag lesen.',
));

