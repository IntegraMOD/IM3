<?php
/**
*
* @package phpBB3 User Blog
* @version $Id: view.php 485 2008-08-15 23:33:57Z exreaction@gmail.com $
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
	'AVERAGE_OF_RATING'				=> 'Середнє за %s оцінкою',
	'AVERAGE_OF_RATINGS'			=> 'Середнє (оцінок: %s)',

	'CLICK_HERE_SHOW_POST'			=> 'Натисніть тут, щоб показати повідомлення.',
	'CNT_COMMENTS'					=> 'Коментарів: %s',
	'COMMENTS'						=> 'Коментарі',

	'DELETED_REPLY_SHOW'			=> 'Цей коментар тимчасово видалено. Натисніть тут, щоб показати його.',

	'LAST_VISIT_BLOGS'				=> 'Записи блогів з часу останнього відвідування',

	'MY_RATING'						=> 'Моя оцінка',

	'NO_DELETED_BLOGS'				=> 'Немає видалених записів блогу цього користувача.',
	'NO_DELETED_BLOGS_SORT_DAYS'	=> 'Немає видалених записів блогу цього користувача за останній період: %s.',

	'ONE_COMMENT'					=> '1 коментар',

	'POSTED_BY_FOE'					=> 'Це повідомлення написав користувач %s, який зараз у вашому списку недругів.',

	'RANDOM_BLOG'					=> 'Випадковий запис блогу',
	'RATE_ME'						=> '%1$s з %2$s',
	'RECENT_COMMENTS'				=> 'Останні коментарі',
	'REMOVE_RATING'					=> 'Скинути оцінку',
	'REPLY_SHOW_NO_JS'				=> 'Щоб переглянути це повідомлення, увімкніть Javascript.',
	'REPORTED'						=> 'На це повідомлення надійшла скарга. Натисніть тут, щоб закрити скаргу.',
	'REPORTED_SHORT'				=> 'Є скарга',

	'SUBCATEGORIES'					=> 'Підкатегорії',
	'SUBCATEGORY'					=> 'Підкатегорія',

	'TOTAL_NUMBER_OF_BLOGS'			=> 'Всього записів',
	'TOTAL_NUMBER_OF_REPLIES'		=> 'Всього коментарів',

	'UNAPPROVED'					=> 'Це повідомлення потребує схвалення. Натисніть тут, щоб схвалити його.',
));

