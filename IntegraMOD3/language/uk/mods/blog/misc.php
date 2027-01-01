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
	'ALREADY_SUBSCRIBED'		=> 'Ви вже підписані.',

	'BLOG_USER_NOT_PROVIDED'	=> 'Потрібно вказати user_id або blog_id елемента, на який ви хочете підписатися.',

	'NOT_ALLOWED_CHANGE_VOTE'	=> 'Вам не дозволено змінювати свою оцінку.',
	'NOT_SUBSCRIBED'			=> 'Ви не підписані.',

	'RESYNC_BLOG'				=> 'Синхронізувати блог',
	'RESYNC_BLOG_CONFIRM'		=> 'Ви впевнені, що хочете повторно синхронізувати всі дані блогів? Це може зайняти деякий час.',
	'RESYNC_BLOG_SUCCESS'		=> 'User Blog Mod успішно синхронізовано.',

	'SEARCH_BLOG_ONLY'			=> 'Шукати лише в блогах',
	'SEARCH_BLOG_TITLE_ONLY'	=> 'Шукати лише в заголовках',
	'SEARCH_TITLE_MSG'			=> 'Шукати в заголовках і тексті',
	'SUBSCRIBE_BLOG_CONFIRM'	=> 'Як ви хочете отримувати сповіщення про нові відповіді в цьому блозі?',
	'SUBSCRIBE_BLOG_TITLE'		=> 'Підписка на блог',
	'SUBSCRIPTION_ADDED'		=> 'Підписку успішно додано.',
	'SUBSCRIPTION_REMOVED'		=> 'Вашу підписку успішно скасовано',

	'UNSUBSCRIBE_BLOG_CONFIRM'	=> 'Ви впевнені, що хочете скасувати підписку на цей блог?',
	'UNSUBSCRIBE_USER_CONFIRM'	=> 'Ви впевнені, що хочете скасувати підписку на цього користувача?',
));

