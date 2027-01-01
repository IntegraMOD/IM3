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
	'ALREADY_SUBSCRIBED'		=> 'Je bent al geabonneerd.',

	'BLOG_USER_NOT_PROVIDED'	=> 'Je moet de user_id of blog_id opgeven van het item waarop je je wilt abonneren.',

	'NOT_ALLOWED_CHANGE_VOTE'	=> 'Je mag je beoordeling niet wijzigen.',
	'NOT_SUBSCRIBED'			=> 'Je bent niet geabonneerd.',

	'RESYNC_BLOG'				=> 'Blog synchroniseren',
	'RESYNC_BLOG_CONFIRM'		=> 'Weet je zeker dat je alle bloggegevens opnieuw wilt synchroniseren? Dit kan even duren.',
	'RESYNC_BLOG_SUCCESS'		=> 'De User Blog Mod is opnieuw gesynchroniseerd.',

	'SEARCH_BLOG_ONLY'			=> 'Alleen blogs doorzoeken',
	'SEARCH_BLOG_TITLE_ONLY'	=> 'Alleen titels doorzoeken',
	'SEARCH_TITLE_MSG'			=> 'Titels en tekst doorzoeken',
	'SUBSCRIBE_BLOG_CONFIRM'	=> 'Hoe wil je op de hoogte gebracht worden wanneer er een nieuwe reactie op deze blog wordt geplaatst?',
	'SUBSCRIBE_BLOG_TITLE'		=> 'Blogabonnement',
	'SUBSCRIPTION_ADDED'		=> 'Het abonnement is toegevoegd.',
	'SUBSCRIPTION_REMOVED'		=> 'Je abonnement is opgezegd',

	'UNSUBSCRIBE_BLOG_CONFIRM'	=> 'Weet je zeker dat je je abonnement op deze blog wilt opzeggen?',
	'UNSUBSCRIBE_USER_CONFIRM'	=> 'Weet je zeker dat je je abonnement op deze gebruiker wilt opzeggen?',
));

