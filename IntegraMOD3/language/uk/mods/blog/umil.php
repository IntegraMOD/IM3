<?php
/**
*
* @package phpBB3 User Blog
* @version $Id$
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
	'ADDING_FIRST_BLOG'					=> 'Додавання першого запису блогу',

	'FIXING_MAX_POLL_OPTIONS'			=> 'Виправлення максимальної кількості варіантів опитування',
	'FIXING_MISSING_STYLES'				=> 'Скидання стилів, яких більше не існує.',

	'INSTALLING_ARCHIVE_PLUGIN'			=> 'Встановлення плагіна архіву',

	'SETTING_DEFAULT_PERMISSIONS'		=> 'Встановлення прав доступу за замовчуванням',
	'SUCCESSFULLY_UPDATED_UMIL_RETURN'	=> 'Ви успішно оновилися до версії 1.0.7. Оскільки у версії 1.0.8 і новіших використовується нова система встановлення, завершіть оновлення, перейшовши <a href="%s">сюди</a>.',

	'USER_BLOG_MOD'						=> 'User Blog Mod',
	'USE_OLD_UPDATE_SCRIPT'				=> 'Версії до 0.9.0 не можна оновити цим способом. Спочатку скористайтеся старим скриптом оновлення, а потім поверніться сюди для подальших оновлень.<br />Старий скрипт оновлення розташовано <a href="%s">тут</a>.',
));

