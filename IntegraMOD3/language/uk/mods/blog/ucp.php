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
	'BLOG_CSS'								=> 'CSS блогу',
	'BLOG_CSS_EXPLAIN'						=> 'Тут можна ввести код CSS, щоб оформити власний блог так, як вам подобається.',
	'BLOG_INSTANT_REDIRECT'					=> 'Миттєве перенаправлення',
	'BLOG_INSTANT_REDIRECT_EXPLAIN'			=> 'User Blog Mod одразу перенаправлятиме вас на наступну сторінку, не показуючи інформаційну.',
	'BLOG_STYLE'							=> 'Стиль блогу',
	'BLOG_STYLE_EXPLAIN'					=> 'Виберіть стиль, у якому показуватиметься ваш блог.<br />Якщо після назви стилю стоїть *, ви можете додатково налаштувати його власним CSS (якщо маєте на це дозвіл).',

	'NONE'									=> 'Немає',
	'NO_PERMISSIONS'						=> 'Не може читати ваші записи блогу та відповідати на них.',

	'REPLY_PERMISSIONS'						=> 'Може читати ваші записи блогу та відповідати на них.',
	'RESYNC_PERMISSIONS'					=> 'Синхронізувати права доступу',
	'RESYNC_PERMISSIONS_EXPLAIN'			=> 'Позначте, щоб застосувати вказані вище права доступу до всіх записів блогу.',

	'SUBSCRIPTION_DEFAULT'					=> 'Підписка за замовчуванням:',
	'SUBSCRIPTION_DEFAULT_EXPLAIN'			=> 'Виберіть типи підписки, які діятимуть за замовчуванням, коли хтось коментує запис блогу, який ви опублікували або прокоментували. Це також можна вказати окремо для кожного повідомлення.',

	'UCP_BLOG_PERMISSIONS_EXPLAIN'			=> 'Тут можна змінити права доступу до вашого блогу.<br />Зверніть увагу, що загальні права доступу форуму мають перевагу над усіма правами, вказаними тут.',
	'UCP_BLOG_SETTINGS_EXPLAIN'				=> '',
	'UCP_BLOG_TITLE_DESCRIPTION_EXPLAIN'	=> 'Тут можна вказати назву та опис вашого блогу.',
	'USER_PERMISSIONS_DISABLED'				=> 'Систему прав доступу користувачів вимкнено адміністраторами.',

	'VIEW_PERMISSIONS'						=> 'Може читати ваші записи блогу.',
));

