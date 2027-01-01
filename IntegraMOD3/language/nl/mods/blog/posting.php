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
	'ADD_BLOG'					=> 'Nieuw blogbericht toevoegen',
	'APPROVE_BLOG'				=> 'Blogbericht goedkeuren',
	'APPROVE_BLOG_CONFIRM'		=> 'Weet je zeker dat je dit blogbericht wilt goedkeuren?',
	'APPROVE_BLOG_SUCCESS'		=> 'Je hebt dit blogbericht goedgekeurd. Het is nu openbaar zichtbaar.',
	'APPROVE_REPLY'				=> 'Reactie goedkeuren',
	'APPROVE_REPLY_CONFIRM'		=> 'Weet je zeker dat je deze reactie wilt goedkeuren?',
	'APPROVE_REPLY_SUCCESS'		=> 'Je hebt deze reactie goedgekeurd. Deze is nu openbaar zichtbaar.',

	'BLOG_ALREADY_APPROVED'		=> 'Dit blogbericht is al goedgekeurd.',
	'BLOG_ALREADY_DELETED'		=> 'Dit blogbericht is al verwijderd.',
	'BLOG_APPROVE_PM'			=> 'Dit is een automatisch verzonden bericht van de User Blog Mod.<br /><br />%1$s heeft zojuist <a href="%2$s">dit blogbericht</a> geplaatst. Het moet worden goedgekeurd voordat het openbaar zichtbaar is.<br />Neem de tijd om het blogbericht door te lezen en beslis wat er moet gebeuren.',
	'BLOG_APPROVE_PM_SUBJECT'	=> 'Blogbericht moet worden goedgekeurd!',
	'BLOG_DELETED'				=> 'Het blogbericht is verwijderd.',
	'BLOG_EDIT_LOCKED'			=> 'Dit blogbericht is vergrendeld en kan niet worden bewerkt.',
	'BLOG_EDIT_SUCCESS'			=> 'Het blogbericht is bewerkt!',
	'BLOG_NEED_APPROVE'			=> 'Een moderator of beheerder moet je blogberichten goedkeuren voordat ze openbaar zijn.',
	'BLOG_NOT_DELETED'			=> 'Dit blogbericht is niet verwijderd. Waarom probeer je het te herstellen?',
	'BLOG_REPORT_CONFIRM'		=> 'Weet je zeker dat je dit blogbericht wilt melden?',
	'BLOG_REPORT_PM'			=> 'Dit is een automatisch verzonden bericht van de User Blog Mod.<br /><br />%1$s heeft zojuist <a href="%2$s">dit blogbericht</a> gemeld.<br />Neem de tijd om het blogbericht door te lezen en beslis wat er moet gebeuren.',
	'BLOG_REPORT_PM_SUBJECT'	=> 'Blogbericht gemeld!',
	'BLOG_SUBMIT_SUCCESS'		=> 'Het blogbericht is geplaatst!',
	'BLOG_SUBSCRIPTION_NOTICE'	=> 'Dit is een automatisch verzonden bericht van de User Blog Mod. Er is een reactie op [url=%1$s]dit[/url] blogbericht geplaatst door %2$s.<br /><br />Als je deze meldingen niet meer wilt ontvangen, klik dan [url=%3$s]hier[/url] om je abonnement op te zeggen.',
	'BLOG_UNDELETED'			=> 'Het blogbericht is hersteld.',

	'CATEGORY_EXPLAIN'			=> 'Je kunt meer dan één categorie selecteren door CTRL ingedrukt te houden en op de andere gewenste categorieën te klikken.<br /><br />Blogberichten worden <strong>altijd</strong> in je persoonlijke blog getoond.',

	'DELETE_BLOG_CONFIRM'		=> 'Weet je zeker dat je dit blogbericht wilt verwijderen?',
	'DELETE_REPLY_CONFIRM'		=> 'Weet je zeker dat je deze reactie wilt verwijderen?',

	'EDIT_A_BLOG'				=> 'Blogbericht bewerken',
	'EDIT_A_REPLY'				=> 'Reactie bewerken',

	'HARD_DELETE'				=> 'Definitief verwijderen',
	'HARD_DELETE_EXPLAIN'		=> 'Als je dit selecteert, krijg je het bericht nooit meer terug!',

	'NO_PERMISSIONS_SINGLE'		=> 'Kan dit blogbericht niet lezen en er niet op reageren.',

	'PERMISSIONS'				=> 'Permissies',

	'REPLY_ALREADY_APPROVED'	=> 'Deze reactie is al goedgekeurd.',
	'REPLY_APPROVE_PM'			=> 'Dit is een automatisch verzonden bericht van de User Blog Mod.<br /><br />%1$s heeft zojuist <a href="%2$s">deze reactie</a> geplaatst. Deze moet worden goedgekeurd voordat ze openbaar zichtbaar is.<br />Neem de tijd om de reactie door te lezen en beslis wat er moet gebeuren.',
	'REPLY_APPROVE_PM_SUBJECT'	=> 'Blogreactie moet worden goedgekeurd!',
	'REPLY_DELETED'				=> 'De reactie is verwijderd.',
	'REPLY_EDIT_LOCKED'			=> 'Deze reactie is vergrendeld en kan niet worden bewerkt.',
	'REPLY_EDIT_SUCCESS'		=> 'De reactie is bewerkt!',
	'REPLY_NEED_APPROVE'		=> 'Een moderator of beheerder moet je reacties goedkeuren voordat ze openbaar zijn.',
	'REPLY_NOT_DELETED'			=> 'Deze reactie is niet verwijderd. Waarom probeer je deze te herstellen?',
	'REPLY_PERMISSIONS_SINGLE'	=> 'Kan dit blogbericht lezen en erop reageren.',
	'REPLY_REPORT_CONFIRM'		=> 'Weet je zeker dat je deze reactie wilt melden?',
	'REPLY_REPORT_PM'			=> 'Dit is een automatisch verzonden bericht van de User Blog Mod.<br /><br />%1$s heeft zojuist <a href="%2$s">deze reactie</a> gemeld.<br />Neem de tijd om de reactie door te lezen en beslis wat er moet gebeuren.',
	'REPLY_REPORT_PM_SUBJECT'	=> 'Blogreactie gemeld!',
	'REPLY_SUBMIT_SUCCESS'		=> 'De reactie is geplaatst!',
	'REPLY_UNDELETED'			=> 'De reactie is hersteld.',

	'SUBSCRIPTION_NOTICE'		=> 'Abonnementsmelding van de User Blog Mod',

	'UNDELETE_BLOG'				=> 'Blogbericht herstellen',
	'UNDELETE_BLOG_CONFIRM'		=> 'Weet je zeker dat je dit blogbericht wilt herstellen?',
	'UNDELETE_REPLY'			=> 'Reactie herstellen',
	'UNDELETE_REPLY_CONFIRM'	=> 'Weet je zeker dat je deze reactie wilt herstellen?',
	'USER_SUBSCRIPTION_NOTICE'	=> 'Dit is een automatisch verzonden bericht van de User Blog Mod. Er is een nieuw blogbericht geplaatst door %1$s. Je kunt de blog [url=%2$s]hier[/url] bekijken.<br /><br />Als je deze meldingen niet meer wilt ontvangen, klik dan [url=%3$s]hier[/url] om je abonnement op te zeggen.',

	'VIEW_PERMISSIONS_SINGLE'	=> 'Kan dit blogbericht lezen.',
));

