<?php
/**
*
* viewtopic [Ukrainian]
*
* @package language
* @version $Id: viewtopic.php 8775 2008-08-21 15:41:12Z Kellanved $
* @copyright (c) 2005 phpBB Group
* @license http://opensource.org/licenses/gpl-license.php GNU Public License
*
*/

/**
* DO NOT CHANGE
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

// DEVELOPERS PLEASE NOTE
//
// All language files should use UTF-8 as their encoding and the files must not contain a BOM.
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine

$lang = array_merge($lang, array(
	'ATTACHMENT'						=> 'Приєднання файлів',
	'ATTACHMENT_FUNCTIONALITY_DISABLED'	=> 'Функція приєднання файлів вимкнена.',

	'BOOKMARK_ADDED'		=> 'Тему успішно додано в закладки.',
	'BOOKMARK_ERR'         => 'Не вдалось додати в закладки тему. Повторіть вашу спробу.',
	'BOOKMARK_REMOVED'		=> 'Тему успішно видалено з закладок.',
	'BOOKMARK_TOPIC'		=> 'Додати в закладки',
	'BOOKMARK_TOPIC_REMOVE'	=> 'Видалити з закладок',
	'BUMPED_BY'				=> 'Останній раз піднімалось %1$s на %2$s.',
	'BUMP_TOPIC'			=> 'Підняти тему',

	'CODE'					=> 'Код',
 	'COLLAPSE_QR' => 'Приховати швидку відповідь',

	'DELETE_TOPIC'			=> 'Видалити тему',
	'DOWNLOAD_NOTICE'		=> 'У вас недостатньо прав для перегляду приєднаних до цього повідомлення файлів.',

	'EDITED_TIMES_TOTAL'	=> 'Востаннє редагувалось %1$s в %2$s, всього редагувалось %3$d разів.',
	'EDITED_TIME_TOTAL'		=> 'Востаннє редагувалось %1$s в %2$s, всього редагувалось %3$d раз.',
	'EMAIL_TOPIC'			=> 'Повідомити друга по e-mail',
	'ERROR_NO_ATTACHMENT'	=> 'Цей файл більше не існує',

	'FILE_NOT_FOUND_404'	=> 'Файл <strong>%s</strong> не існує.',
	'FORK_TOPIC'			=> 'Копіювати тему',
 	'FULL_EDITOR' => 'Стандартна відповідь',

	'LINKAGE_FORBIDDEN'		=> 'Ви не авторизовані для перегляду і завантаження файлів з цього сайту.',
	'LOGIN_NOTIFY_TOPIC'	=> 'Для перегляду цієї теми вам необхідно авторизуватись.',
	'LOGIN_VIEWTOPIC'		=> 'Для перегляду цієї теми вам необхідно авторизуватись.',

	'MAKE_ANNOUNCE'				=> 'Змінити на “Оголошення”',
	'MAKE_GLOBAL'				=> 'Змінити на “Важливо”',
	'MAKE_NORMAL'				=> 'Змінити на “Звичайна”',
	'MAKE_STICKY'				=> 'Змінити на “Прикріплено”',
	'MAX_OPTIONS_SELECT'		=> 'Ви можете обрати до <strong>%d</strong> варіантів відповіді',
	'MAX_OPTION_SELECT'			=> 'Ви можете обрати <strong>1</strong> варіант відповіді',
	'MISSING_INLINE_ATTACHMENT'	=> 'Приєднаний файл <strong>%s</strong> більше недоступний',
	'MOVE_TOPIC'				=> 'Перенести тему',

	'NO_ATTACHMENT_SELECTED'=> 'Ви не вибрали файл для перегляду чи завантаження з сервера.',
	'NO_NEWER_TOPICS'		=> 'У цьому форумі немає новіших повідомлень.',
	'NO_OLDER_TOPICS'		=> 'У цьому форумі немає старіших повідомлень.',
	'NO_UNREAD_POSTS'		=> 'Немає нових непрочитаних повідомлень у цій темі.',
	'NO_VOTE_OPTION'		=> 'Ви повинні обрати варіант для голосування.',
	'NO_VOTES'				=> 'Немає голосів',

	'POLL_ENDED_AT'			=> 'Опитування закінчилось %s',
	'POLL_RUN_TILL'			=> 'Опитування проводиться до %s',
	'POLL_VOTED_OPTION'		=> 'Ви голосували за цей варіант',
	'PRINT_TOPIC'			=> 'Версія для друку',

	'QUICK_MOD'				=> 'Швидкі дії',
 	'QUICKREPLY'			 => 	'Швидка відповідь',
	'QUOTE'					=> 'Цитата',

	'REPLY_TO_TOPIC'		=> 'Відповісти',
	'RETURN_POST'			=> '%sПовернутись до повідомлення%s',
	'SHOW_QR' => 'Швидка відповідь',
	'SUBMIT_VOTE'			=> 'Проголосувати',

	'TOTAL_VOTES'			=> 'Всього голосів',

	'UNLOCK_TOPIC'			=> 'Відкрити тему',

	'VIEW_INFO'				=> 'Інформація про повідомлення',
	'VIEW_NEXT_TOPIC'		=> 'Наступна тема',
	'VIEW_PREVIOUS_TOPIC'	=> 'Попередня тема',
	'VIEW_RESULTS'			=> 'Переглянути результати',
	'VIEW_TOPIC_POST'		=> '1 повідомлення',
	'VIEW_TOPIC_POSTS'		=> '%d повідомлень',
	'VIEW_UNREAD_POST'		=> 'Перейти до першого непрочитаного повідомлення',
	'VISIT_WEBSITE'			=> 'WWW',
	'VOTE_SUBMITTED'		=> 'Ваш голос враховано.',
	'VOTE_CONVERTED' => 'Зміна голосу не підтримується для конвертованих опитувань.',
));

$lang = array_merge($lang, array(
// ajaxlike
	'AL_YOU_TEXT'						=> 'You',						// `You` like this post.
	'AL_AND_TEXT'						=> 'та',						// userX `and` y like this post.
	'AL_OTHER_TEXT'						=> 'інший',						// userX and 1 `other`  like this post.
	'AL_OTHERS_TEXT'					=> 'інших',					// userX and 5 `others` like this post.
	'AL_PEOPLE_TEXT'					=> 'користувачів',					// 4 `people` like this post.
	'AL_LIKE_POST_TEXT'					=> 'відреагували на цей допис.',			// 3 people `like this post`.
	'AL_ONE_LIKE_POST_TEXT'				=> 'відреагував(ла) на цей допис.',			// userX `likes this post`.
	'AL_LIKE_POST_WITH_YOU_TEXT'		=> 'відреагували на цей допис.',			// You and 2 others `like this post`.
	'AL_YOU_LIKE_TEXT'					=> 'відреагували на цей допис.',			// You `like this post`.
	// 																		alternative mode:
	'AL_ALTER_ONE_PEOPLE_TEXT'			=> 'користувач',					// 1 `person` likes this post.
	'AL_ALTER_TWO_PEOPLE_TEXT'			=> 'користувачі',					// 2 `people` like this post.
	'AL_ALTER_THREE_PEOPLE_TEXT'		=> 'користувачі',					// 3 `people` like this post.
	'AL_ALTER_MORE_PEOPLE_TEXT'			=> 'користувачів',					// 12 `people` like this post.
	'AL_ALTER_ONE_LIKE_POST_TEXT'		=> 'відреагував(ла) на цей допис.',			// 1 person `likes this post`.
	'AL_ALTER_TWO_LIKE_POST_TEXT'		=> 'відреагували на цей допис.',			// 2 people `like this post`.
	'AL_ALTER_THREE_LIKE_POST_TEXT'		=> 'відреагували на цей допис.',			// 3 people `like this post`.
	'AL_ALTER_MORE_LIKE_POST_TEXT'		=> 'відреагували на цей допис.',			// 10 people `like this post`.
	//
	'AL_LIKE_TEXT'						=> 'Реагувати',
	'AL_UNLIKE_TEXT'					=> 'Прибрати реакцію',
	'AL_PEOPLE_LIKE_THIS_TEXT'			=> 'Користувачі, які відреагували на цей допис',		// dialog box title
	'AL_LIKE_COUNT_TEXT'				=> 'Реакції',						// number of likes
	'AL_LIKED_COUNT_TEXT'				=> 'Отримано реакцій у',					// number of received likes
	'AL_POSTS_TEXT'						=> 'дописах',
	'AL_POST_TEXT'						=> 'допис',
	'AL_LIKE_AT_TEXT'					=> 'Відреаговано',					// like date
	'AL_ERROR_INVALID_REQUEST'			=> 'Недійсний запит!',
		'AL_REACTION_LIKE'					=> 'Подобається',
		'AL_REACTION_LOVE'					=> 'Любов',
		'AL_REACTION_AGREE'					=> 'Згоден',
		'AL_REACTION_DISAGREE'				=> 'Не згоден',
		'AL_REACTION_ANGRY'					=> 'Обурення',
		'AL_REACTION_SAD'					=> 'Сумно',
		'AL_REACT_TEXT'						=> 'Реагувати',
		'AL_REACTIONS_TEXT'					=> 'Реакції',
		'AL_REACTED_PUSH'					=> '%1$s відреагував на ваше повідомлення: %2$s',
	'AL_ERROR_ACCESS_DENIED'			=> 'Доступ заборонено!',
));