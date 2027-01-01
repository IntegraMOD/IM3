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
	'AVAILABLE_FEEDS'				=> 'Доступні канали',

	'BLOG'							=> 'Блог',
	'BLOGS'							=> 'Блоги',
	'BLOG_CONTROL_PANEL'			=> 'Панель керування блогом',
	'BLOG_CREDITS'					=> 'Blogs powered by <a href="#">User Blog Mod</a> &copy; EXreaction',
	'BLOG_DELETED_BY_MSG'			=> 'Цей запис блогу видалено користувачем %1$s %2$s. Натисніть <b>%3$sтут%4$s</b>, щоб відновити його.',
	'BLOG_DESCRIPTION'				=> 'Опис блогу',
	'BLOG_LINKS'					=> 'Посилання блогу',
	'BLOG_MCP'						=> 'Модерування блогів',
	'BLOG_NOT_EXIST'				=> 'Запитаний запис блогу не існує.',
	'BLOG_SEARCH_BACKEND_NOT_EXIST'	=> 'Пошуковий механізм не знайдено. Зверніться до адміністратора або модератора.',
	'BLOG_STATS'					=> 'Статистика блогу',
	'BLOG_SUBJECT'					=> 'Тема запису',
	'BLOG_TITLE'					=> 'Назва блогу',

	'CATEGORIES'					=> 'Категорії',
	'CATEGORY'						=> 'Категорія',
	'CATEGORY_DESCRIPTION'			=> 'Опис категорії',
	'CATEGORY_NAME'					=> 'Назва категорії',
	'CATEGORY_RULES'				=> 'Правила категорії',
	'CLICK_INSTALL_BLOG'			=> 'Натисніть %sтут%s, щоб встановити User Blog Mod',
	'CNT_BLOGS'						=> 'Записів блогу: %s',
	'CNT_REPLIES'					=> 'Відповідей: %s',
	'CNT_VIEWS'						=> 'Переглядів: %s',
	'CONTINUE'						=> 'Продовжити',
	'CONTINUED'						=> 'Продовження',

	'DELETE_BLOG'					=> 'Видалити запис блогу',
	'DELETE_REPLY'					=> 'Видалити коментар',

	'EDIT_BLOG'						=> 'Редагувати запис блогу',
	'EDIT_REPLY'					=> 'Редагувати відповідь',

	'FEED'							=> 'Канал',
	'FOE_PERMISSIONS'				=> 'Права доступу для недругів',
	'FRIEND_PERMISSIONS'			=> 'Права доступу для друзів',

	'GUEST_PERMISSIONS'				=> 'Права доступу для гостей',

	'LIMIT'							=> 'Ліміт',

	'MUST_BE_FOUNDER'				=> 'Щоб відкрити цю сторінку, ви повинні бути засновником форуму.',
	'MY_BLOG'						=> 'Мій блог',

	'NEW_BLOG'						=> 'Новий запис блогу',
	'NO_BLOGS'						=> 'Немає записів блогу.',
	'NO_BLOGS_USER'					=> 'Цей користувач не опублікував жодного запису блогу.',
	'NO_BLOGS_USER_SORT_DAYS'		=> 'Цей користувач не опублікував жодного запису блогу за останній період: %s',
	'NO_CATEGORIES'					=> 'Немає категорій',
	'NO_CATEGORY'					=> 'Вибрана категорія не існує.',
	'NO_PERMISSIONS_READ'			=> 'На жаль, вам не дозволено читати цей блог.',
	'NO_REPLIES'					=> 'Немає коментарів.',

	'ONE_BLOG'						=> '1 запис блогу',
	'ONE_REPLY'						=> '1 коментар',
	'ONE_VIEW'						=> '1 перегляд',

	'PERMANENT_LINK'				=> 'Постійне посилання',
	'PLUGIN_TEMPLATE_MISSING'		=> 'Відсутній файл шаблону плагіна.',
	'POPULAR_BLOGS'					=> 'Популярні записи блогів',
	'POST_A_NEW_BLOG'				=> 'Додати запис блогу',
	'POST_A_NEW_REPLY'				=> 'Додати коментар',

	'RANDOM_BLOGS'					=> 'Випадкові записи блогів',
	'RECENT_BLOGS'					=> 'Останні записи блогів',
	'REGISTERED_PERMISSIONS'		=> 'Права доступу для учасників',
	'BLOG_REPLIES'					=> 'Коментарі',
	'REPLY'							=> 'Коментар',
	'REPLY_COUNT'					=> 'Кількість коментарів',
	'REPLY_DELETED_BY_MSG'			=> 'Цей коментар видалено користувачем %1$s %2$s. Натисніть <b>%3$sтут%4$s</b>, щоб відновити його.',
	'REPLY_NOT_EXIST'				=> 'Запитана відповідь не існує.',
	'REPORT_BLOG'					=> 'Поскаржитись на запис блогу',
	'REPORT_REPLY'					=> 'Поскаржитись на коментар',
	'RETURN_BLOG_MAIN'				=> '%1$sПовернутися до блогу користувача %2$s%3$s',
	'RETURN_BLOG_OWN'				=> '%sПовернутися до свого блогу%s',
	'RETURN_MAIN'					=> 'Натисніть %sтут%s, щоб повернутися на головну сторінку блогів',

	'SEARCH_BLOGS'					=> 'Пошук у блогах',
	'SUBSCRIBE'						=> 'Підписатися',
	'SUBSCRIBE_BLOG'				=> 'Підписатися на цей блог',
	'SUBSCRIBE_USER'				=> 'Підписатися на блог цього користувача',
	'SUBSCRIPTION'					=> 'Підписка',
	'SUBSCRIPTION_EXPLAIN'			=> 'Виберіть, як ви хочете отримувати сповіщення про нові відповіді в цьому блозі.',
	'SUBSCRIPTION_EXPLAIN_REPLY'	=> 'Якщо ви вже підписані на цей блог, тут показано поточні параметри підписки (ваш новий вибір замінить їх).',

	'TOTAL_BLOG_ENTRIES'			=> 'Всього записів блогу <strong>%s</strong>',

	'UNSUBSCRIBE'					=> 'Відписатися',
	'UNSUBSCRIBE_BLOG'				=> 'Відписатися від цього блогу',
	'UNSUBSCRIBE_USER'				=> 'Відписатися від цього користувача',
	'USERNAMES_BLOGS'				=> 'Блог користувача %s',
	'USERNAMES_DELETED_BLOGS'		=> 'Видалені записи користувача %s',
	'USER_BLOGS'					=> 'Блоги користувачів',
	'USER_BLOG_MOD_DISABLED'		=> 'User Blog Mod вимкнено.',
	'USER_BLOG_RATINGS_DISABLED'	=> 'Систему оцінювання вимкнено.',

	'VIEW_BLOG'						=> 'Переглянути блог',
	'VIEW_REPLY'					=> 'Переглянути відповідь',

	'WARNING'						=> 'Попередження',
));