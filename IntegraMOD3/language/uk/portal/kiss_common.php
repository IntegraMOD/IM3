<?php
/**
*
* @author Original Author Michael O'Toole
* @www.stargate-portal.com
*
* @package Kiss Portal Engine
* @version $Id:$ 1.0.19
*
* @note: Do not remove this copyright. Just append yours if you have modified it,
*        this is part of the Stargate Portal copyright agreement...
* @copyright (c) 2005 phpbbireland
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
//
// Some characters you may want to copy&paste:
// ’ » “ ” …
//
//- stargate aka kiss portal engine lang definitions -//

$lang = array_merge($lang, array(

	'ACP_FILE_BACKUP'		=> 'Резервне копіювання файлів',
	'ACP_MINI'				=> 'Адмін',
	'ACP_SMALL'				=> 'ACP',
	'ACRO_1'				=> 'Stargate Portal (також відомий як Kiss Portal), оригінальний портал для phpBB3 &copy; Michael O’Toole 2005-2011',
	'ACRO_2'				=> 'Kiss Portal Engine (Stargate Portal без надмірностей)... &copy; Michael O’Toole 2011',
	'ACRO_3'				=> 'Мабуть, найкраще програмне забезпечення для форумів усіх часів...',
	'ADD_SMILIES'			=> 'Додати смайлики',

	'ALL_COMMON'			=> 'Усі спільні змінні тепер доступні для коду всіх блоків',
	'ARRANGE_ON'			=> 'Упорядкувати блоки',
	'ARRANGE_OFF'			=> 'Зберегти розташування блоків',
	'ATTACH_SIG'			=> 'Додати ваш підпис',

	'AUTO_LOGIN'			=> 'Автоматичний вхід',
	'AUTOPLAY_OFF'			=> 'Автовідтворення вимкнено...',
	'AUTOPLAY_ON'			=> 'Автовідтворення увімкнено...',

	'BASIC_RULES' 			=> "<h2>Наша спільнота модерується, але модератори не можуть переглядати кожне повідомлення негайно.<br>
                                Увесь контент відображає погляди окремих авторів, а не команди форуму чи власників.<br>

                                Беручи участь, ви погоджуєтеся не публікувати образливий, непристойний, вульгарний, наклепницький, 
                                ненависницький, загрозливий, такий, що переслідує інших, або сексуально відвертий контент, а також будь‑які матеріали, 
                                що порушують чинне законодавство. Порушення можуть призвести до попереджень, тимчасового блокування або 
                                постійного видалення з спільноти. IP‑адреси публікацій записуються для забезпечення дотримання цих правил.<br><br>

                                Ви визнаєте, що команда форуму може редагувати, переміщувати або видаляти контент, а також закривати обговорення, 
                                коли це необхідно для підтримання безпечного та конструктивного середовища. Інформація, яку ви надаєте під час 
                                реєстрації або оновлення профілю, може зберігатися в нашій базі даних. Хоча ми не передаємо ваші персональні дані 
                                без вашої згоди, жодна онлайн‑система не є повністю захищеною від порушень безпеки.<br><br>

                                Цей форум використовує cookies для покращення вашого досвіду перегляду. Cookies не містять персональної інформації, 
                                яку ви надали; вони лише допомагають зберігати дані сесії та ваші налаштування. Ваша електронна адреса використовується 
                                для підтвердження облікового запису, відновлення пароля та необов’язкових сповіщень про активність у темах, які ви відстежуєте.<br><br>

                                Правила спільноти можуть періодично оновлюватися. Будь ласка, переглядайте їх регулярно, щоб залишатися в курсі.</h2>",


	'BASIC_RULES_HEADER'	=> 'Правила сайту.',
	'BBCODE_ST_HELP'		=> 'Закреслений текст: [strike]текст[/strike]', // More BBCodes
	'BB_CODE_LINK'					=> '<img scr="./images/bbcode/link.png" />',

	'BLOCK_BOT_TRACKER'			=> 'Kiss Portal Відстеження ботів',
	'BLOCK_CALENDAR'			=> 'Kiss Portal Календар',
	'BLOCK_CATEGORIES'			=> 'Kiss Portal Категорії',
	'BLOCK_CACHE_TIME_HEAD'		=> 'Час кешування блоків',
	'BLOCK_CACHE_TIME'			=> 'Типовий час кешування блоків.',
	'BLOCK_CACHE_TIME_EXPLAIN'	=> 'Використовується, якщо час кешування не встановлено (зазвичай 600).',
	'BLOCK_CLOCK'				=> 'Kiss Portal Годинник',
	'BLOCK_CLOUD'				=> 'Kiss Portal Cloud 9',
	'BLOCK_CURRENTLY_DISABLED'	=> 'Блок вимкнено!',
	'BLOCK_DEV_STATUS'			=> 'Kiss Portal Стан розробки',
	'BLOCK_IRC'					=> 'Kiss Portal IRC',
	'BLOCK_LAYOUT_RESET'		=> 'Розташування блоків усіх користувачів скинуто...',
	'BLOCK_MP3'					=> 'Kiss Portal MP3',
	'BLOCK_PORTAL_STATUS'		=> 'Kiss Portal Стан',
	'BLOCK_RECENT_TOPICS'		=> 'Kiss Portal Останні теми',
	'BLOCK_RSS_FEED'			=> 'Kiss Portal RSS-канали',
	'BLOCK_STATS'				=> 'Kiss Portal Статистика',
	'BLOCK_TOP_POSTERS'			=> 'Kiss Portal Найактивніші автори',
	'BLOCK_TOP_TOPICS'			=> 'Kiss Portal Найпопулярніші теми',
	'BLOCK_WEB_PAGES'			=> 'Kiss Portal Вебсторінки',
	'BLOCK_WEB_TEAM'			=> 'Kiss Portal Вебкоманда',

	'BOARD_DEFAULT_STYLE'   => 'Типовий стиль',
	'CHAT_LINK'				=> 'Онлайн-чат',
	'CLICK_TO_ENLARGE'		=> 'Натисніть, щоб збільшити',
	'CLICK_TO_EXPAND'		=> 'Натисніть, щоб розгорнути/згорнути',
	'CLOSE_VIDEO'			=> 'Закрити відео',

	'COLOR_DARK_RED' 		=> 'Темно-червоний',
	'COLOR_RED' 			=> 'Червоний',
	'COLOR_ORANGE' 			=> 'Помаранчевий',
	'COLOR_BROWN' 			=> 'Коричневий',
	'COLOR_YELLOW' 			=> 'Жовтий',
	'COLOR_GREEN' 			=> 'Зелений',
	'COLOR_OLIVE' 			=> 'Оливковий',
	'COLOR_CYAN' 			=> 'Блакитний',
	'COLOR_BLUE' 			=> 'Синій',
	'COLOR_DARK_BLUE' 		=> 'Темно-синій',
	'COLOR_INDIGO' 			=> 'Індиго',
	'COLOR_VIOLET' 			=> 'Фіолетовий',
	'COLOR_WHITE' 			=> 'Білий',
	'COLOR_BLACK' 			=> 'Чорний',

	'COPY_RIGHT_BOTTOM'				=> 'Сайт підтримки та партнери',
	'COULD_NOT_ADD_BLOCK'			=> 'Помилка! Не вдалося додати блок!',
	'COULD_NOT_EDIT_BLOCK'			=> 'Помилка! Не вдалося змінити блок',
	'COULD_NOT_RETRIEVE_BLOCK'		=> 'Помилка! Не вдалося отримати дані блоку',
	'COULD_NOT_REINDEX_BLOCKS'		=> 'Помилка! Не вдалося переіндексувати блоки',
	'COULD_NOT_REINDEX_MENUS'		=> 'Помилка! Не вдалося переіндексувати меню',
	'COULD_NOT_QUERY_K_MODULES'		=> 'Помилка! Не вдалося виконати запит до таблиці порталу k_modules',
	'COULD_NOT_UPDATE_K_MODULES'	=> 'Помилка! Не вдалося оновити таблицю k_modules',
	'COULD_NOT_RESET_BLOCKS'        => 'Помилка! Не вдалося скинути розташування блоків',
	'CURRENT_STYLE'			=> 'Інформація про поточний стиль',
	'CURRENTLY_DISABLED'	=> 'Код наразі вимкнено до виходу оновлень',

	'DISABLE_BBCODE'		=> 'Вимкнути BBCode',
	'DISABLE_MAGIC_URL'		=> 'Не перетворювати URL-адреси автоматично',
	'DISABLE_SMILIES'		=> 'Вимкнути смайлики',
	'DONT_HAVE_ACCOUNT' 	=> 'Ми вільна та відкрита<br />спільнота, раді всім.<br />',

	'ERROR_PORTAL_MODULE'			=> 'Помилка! Не вдалося отримати інформацію про модулі порталу: ',
	'ERROR_PORTAL_ANNOUNCE'			=> 'Помилка! Не вдалося отримати інформацію про оголошення',
	'ERROR_PORTAL_BLOCKS'			=> 'Помилка! Не вдалося отримати дані блоку',
	'ERROR_PORTAL_CLOUD'			=> 'Помилка! Не вдалося отримати дані хмари',
	'ERROR_PORTAL_CONFIG'			=> 'Помилка! Не вдалося отримати дані конфігурації порталу',
	'ERROR_PORTAL_FORUMS'			=> 'Помилка! Не вдалося отримати інформацію про форуми',
	'ERROR_PORTAL_HTTP'				=> 'Помилка! Не вдалося отримати дані про HTTP-переходи',
	'ERROR_PORTAL_HTTP_DELETE'		=> 'Помилка! Не вдалося видалити HTTP-переходи',
	'ERROR_PORTAL_HTTP_QUERY'		=> 'Помилка! Не вдалося виконати запит HTTP-переходів',
	'ERROR_FORUM_INFO'				=> 'Помилка! Не вдалося отримати інформацію про форум',
	'ERROR_PORTAL_MENUS'			=> 'Помилка! Не вдалося отримати інформацію про меню порталу ',
	'ERROR_PORTAL_MODULE'			=> 'Помилка! Не вдалося отримати інформацію про модулі порталу: ',
	'ERROR_PORTAL_NEWS'				=> 'Помилка! Не вдалося отримати дані новин',
	'ERROR_PORTAL_QUOTES'			=> 'Помилка! Не вдалося отримати цитати порталу',
	'ERROR_PORTAL_RECENT_TOPICS'	=> 'Помилка! Не вдалося отримати дані останніх тем',
	'ERROR_PORTAL_STATUS'			=> 'Помилка! Помилка таблиці стану порталу.',
	'ERROR_PORTAL_STYLE_SELECT'		=> 'Помилка! Вибір стилю',
	'ERROR_PORTAL_STYLE_STATUS'		=> 'Помилка! Не вдалося отримати інформацію про стан стилів',
	'ERROR_PORTAL_VIDEO'			=> 'Помилка! Таблиця відео YouTube порталу',
	'ERROR_PORTAL_SUB_MENU'			=> 'Помилка! Не вдалося отримати інформацію про підменю порталу',
	'ERROR_PORTAL_LINKS_MENU'		=> 'Помилка! Не вдалося отримати інформацію про меню посилань порталу',
	'ERROR_PORTAL_WEB_TABLE'		=> 'Помилка! Вебтаблиця порталу',
	'ERROR_PORTAL_WELCOME'			=> 'Помилка! Не вдалося отримати повідомлення (привітання тощо)',
	'ERROR_PORTAL_WORDS'			=> 'Помилка! Таблиця слів...',
	'ERROR_SMILIES_DATA'			=> 'Помилка! Не вдалося отримати дані смайликів',
	'ERROR_USER_TABLE'				=> 'Помилка! Не вдалося отримати дані таблиці користувачів',
	'EXAMPLE_CODE'					=> 'Приклад коду тут',


	'FLASH_IS_OFF'			=> '[flash] <em>ВИМКНЕНО</em>',
	'FLASH_IS_ON'			=> '[flash] <em>УВІМКНЕНО</em>',
	'FLOOD_ERROR'			=> 'Ви не можете залишити нове повідомлення так швидко після попереднього.',
	'FORUM_INDEX'			=> 'Форум',
	'FORUM_IMAGES_EXPLAIN'	=> 'Значки форумів',
	'FM_RADIO'				=> 'FM-радіо в окремому вікні',
	'FONT_COLOR'			=> 'Колір шрифту',
	'FONT_HUGE'				=> 'Величезний',
	'FONT_LARGE'			=> 'Великий',
	'FONT_NORMAL'			=> 'Звичайний',
	'FONT_SIZE'				=> 'Розмір шрифту',
	'FONT_SMALL'			=> 'Малий',
	'FONT_TINY'				=> 'Дрібний',

	'FORUM_PORTAL'			=> 'Портал',
	'FORUM_RULES'			=> 'Правила форуму',
	'FULL_SEARCH'			=> 'Повний пошук: ',

	'GOTO_BOTTOM_IMG' 	=> 'Перейти вниз',
	'GOTO_DEV_SITE'		=> 'Перейти на сайт розробки',
	'GOTO_TOP_IMG' 		=> 'Перейти вгору',


	'HIDE_BLOCKS'	=> 'Приховати блоки*',
	'HTTP_HOST'		=> 'Хост',

	'ICON_ANNOUNCEMENT'			=> 'Оголошення',
	'ICONS_EXPLAIN'         	=> 'Пояснення значків',
	'ICON_ANNOUNCEMENT_UNREAD'	=> 'Непрочитане оголошення',
	'IN_HOUSE_DESIGNS'			=> 'Власні розробки',

	'INDEX_OF_FORUMS'		=> 'Список форумів',


	'IRC_TITLE'				=> 'Вікно IRC Stargate Portal',

	'K_QUICK_REPLY'			=> 'Проста швидка відповідь Kiss',
	'K_RECENT_SEARCH_DAYS'	=> 'Днів для пошуку: ',
	'LOCAL_TIME'			=> 'Місцевий час',


	'LINKS_FORUM'			=> 'Надіслати посилання',
	'LINKS_FORUM_REQU'		=> 'Опублікуйте свій запит тут... потрібне схвалення... необхідно створити форум для надсилання посилань!',
	'LOG_ME_IN_SHORT'   	=> 'Запам’ятати мене',
	'LOGOUT_REDIRECT_P'		=> 'Ви вийшли... повернення на портал',

	'MAKE_PERMANENT'			=> 'Якщо позначено, вибраний стиль буде встановлено як ваш типовий стиль!',

	'MEMBER_INFO'				=> 'Інформація про учасників',
	'MERITS'					=> 'Заслуги',
	'MESSAGE_BODY_EXPLAIN'		=> 'Введіть своє повідомлення тут...',
	'MINI_SAMPLE_1'				=> 'Цей блок написано за допомогою модуля MiniMod... Записи в базі даних чи SQL-запити не знадобилися. Тут відображаються лише встановлені стилі... Блок призначений лише для stargatestyles... Кожен, хто хоче використати цей код, має запитати дозволу в Mitch.',
	'MISSING_BLOCK_DATA'		=> 'Ви ввели не всі необхідні дані!',
	'MISSING_FILES'				=> ' помилка:<br /><br />Файл %1$s або <br />файл %2$s не існує або порожній.',
	'MISSING_FILE_OR_FOLDER'	=> 'Відсутній файл або папка: %s',
	'MORE_SMILIES'				=> 'Переглянути більше смайликів',

	'MP3_POPUP'			=> 'Програвач в окремому вікні',
	'MP3_PLAYER'		=> 'MP3-програвач SGP',


	'NEWS_BREAKING'		=> 'Термінові новини... ',
	'NEWS_FLASH_GLOBAL'	=> 'Глобальні термінові новини... ',
	'NEWS_FLASH_LOCAL'	=> 'Місцеві термінові новини... ',
	'NO_ADMINS'			=> 'Адміністраторів не призначено.',
	'NO_ANNOUNCEMENTS'	=> 'Наразі немає оголошень',
	'NO_BLOCK_ID'		=> 'Відсутній ID?',
	'NO_BOT_DATA'		=> 'Немає даних про ботів для показу',
	'NO_COMMENTS'		=> 'Немає коментарів для показу.',
	'NO_ID_GIVEN'		=> 'ID не вказано<br />',
	'NO_LANG_VALUE'		=> 'Відсутнє мовне значення',
	'NO_MODS'			=> 'Модераторів не призначено.',
	'NO_MENU'			=> 'Пункти меню не задано',
	'NO_NEWS'           => 'Сьогодні новин немає',
	'NO_TEAMS'			=> 'Не вибрано жодної команди!<br />Їх можна додати в<br /> ACP > ПОРТАЛ > БЛОКИ (змінні блоку команд)',
	'NO_TOP_TOPICS'		=> 'Немає активних тем',
	'NO_POLL'			=> 'Опитування не вибрано',
	'NO_RECENT_TOPICS'	=> ' Немає останніх тем для показу',
	'NO_SEARCH'			=> 'На жаль, вам не дозволено користуватися системою пошуку.',
	'NO_SEARCHS'		=> 'Слів не знайдено.',
	'NO_UNRESOLVED'		=> 'Немає помилок для повідомлення...',
	'NO_VIEW_USERS_R'	=> 'Ви не маєте права переглядати список користувачів онлайн.',
	'NO_VIEW_USERS_A'	=> 'Щоб переглядати список користувачів онлайн, потрібно зареєструватися та увійти.',

	'NOT_PROCESSED_FOR_PAGE'	=> 'Не обробляється для цієї сторінки',
	'NUMBER_OF_FORUMS'			=> 'Кількість форумів',

	'OF_TYPE'				=> ' типу: ',

	'ONLINE_USERS'			=> 'Користувачі онлайн',
	'ONLINE_USERS_SHOW'		=> '[ Переглянути список онлайн ]',


	'PERFORMED_BY'			=> 'Виконавець',
	'PLURAL'				=> 'S',
	'POSTED_BY'				=> 'Автор',
	'POST_COMMENTS'			=> 'Залишити коментар',
	'POSTERS_COMMENT'		=> 'Коментарі %1$s: %2$s.',
	'PORTAL_DEVELOPMENT'	=> 'Розробка порталу',
	'PHP_SUPPORT_SITES' 	=> 'Сайти підтримки PHP',

	'POST_BY_AUTHOR'		=> 'Автор:',
	'POST_NEWS_UNREAD'		=> 'Непрочитана новина',
	'POSTED_MINE'			=> 'Мої повідомлення',
	'POST_BY_POSTER'		=> 'від',
	'PORTED_BY'				=> 'Адаптація:',
	'PORTAL_DEBUG_QUERIES'	=> 'Q = %d, C = %d, T = %d',
	'PORTAL_DEBUG_RUNTOT'	=> 'Виконується: %d',

	'POST_IMG'				=> 'Повідомлення',
	'POST_NEWS'				=> 'Новини',
	'POST_NEWS_GLOBAL'		=> 'Глобальні новини',
	'POST_NEW_IMG'			=> 'Нове повідомлення',
	'POST_NEW_HOT_IMG'		=> 'Нове популярне повідомлення',
	'POST_LOCKED_IMG'		=> 'Закрите повідомлення',
	'PRINT_IT'				=> 'Роздрукувати',
	'PROFILE_SMALL'			=> 'UCP',
	'POST_ANNOUNCEMENT_NEW'	=> 'Нове оголошення',
	'POST_ANNOUNCEMENT'		=> 'Оголошення',
	'POSTED_BY'				=> 'Автор',
	'PORTED_STYLES'			=> 'Адаптовані стилі',
	'POST_IMAGES_EXPLAIN'	=> 'Значки повідомлень',
	'POLL_BLOCK'			=> 'Блок опитування',
	'PROFILE_SMALL'			=> 'UCP',

	'QUICK_STATISTICS'		=> 'Статистика сайту',
	'QUICK_REPLY'			=> 'Швидка відповідь',
	'QUICK_REPLY_NO'		=> 'Приховати швидку відповідь',

	'UCF_MOD'					=> 'Для цього моду потрібно вказати дійсне місцезнаходження',
	'UCP_SMALL'					=> 'UCP',

	'UPDATING'					=> 'Обробка...',
	'UNDER_CONSTRUCTION'		=> 'У розробці...',

	'UPLOAD_LINK'				=> 'Опублікувати посилання',

	'USED_BY'					=> '%d користувач%s, використову%s цей стиль',
	'USERS_CURRENT_STYLE'		=> 'Ваш поточний стиль',
	'USER_COUNTRY_FLAG'			=> 'Прапор країни',
	'USER_COUNTRY_FLAG_EXPLAIN'	=> 'Для повної версії моду потрібне вказане вище <strong>місцезнаходження</strong> (Google Map).',
	'USER_REAL_NAME'			=> 'Справжнє ім’я',
	'USER_REAL_NAME_EXPLAIN'	=> 'Ім’я користувача',
	'USERS_STYLE'				=> 'Поточний стиль',
	'RAND_BANNER'			=> 'Випадковий банер порталу',

	'READ_ARTICLE'			=> 'Читати статтю повністю',
	'READ_FULL'				=> 'Читати повідомлення повністю',
	'RECENT_TOPICS'			=> 'Останні теми',
	'RECENT_REPLY'			=> 'Переглянути останню відповідь...',
	'REGISTRATION'       	=> '<b>Натисніть тут, щоб зареєструватися</b>',
	'RE-INDEXING BLOCKS'	=> 'Увага! Переіндексуйте блоки (це звичайна процедура обслуговування, коли порушується порядок блоків)',
	'RETURN_INDEX'			=> '%s Повернутися на сторінку порталу%s',
	'RETURN_PORTAL'			=> '%s Повернутися на сторінку порталу%s',
	'SEARCH_OPTION'					=> 'Параметр пошуку',
	'SEARCH_ACTIVE_TOPICS_SMALL'	=> 'Активні теми!',
	'SEARCH_DAYS'					=> 'Днів для пошуку: ',
	'SEARCH_NEW_SMALL'				=> 'Нові повідомлення!',
	'SEARCH_SELF_SMALL'				=> 'Ваші повідомлення!',
	'SEARCH_UNANSWERED_SMALL'		=> 'Повідомлення без відповідей!',
	'SCROLLING_BLOCKS_DISABLED'	=> 'Прокручувані блоки вимкнено на час упорядкування блоків',
	'SELECT_STYLE_EXPLAINED'	=> '<br /><strong>Легенда списку</strong><br /><span class="green"><strong>Випущено</strong></span><br /><span class="orange"><strong>RC-стиль</strong></span><br /><span class="gray"><strong>Бета-стиль</strong></span><br /><span class="red"><strong>Альфа-стиль</strong></span><hr />',
	'SGP_IN_DEVELOPMENT'		=> 'Вебсторінки YouTube від Stargate-Portal (у розробці)',
	'SGP_IRC_POPUP'				=> 'Вікно IRC Stargate Portal',
	'SGP_REFRESH_ALL'			=> 'SGP Refresh All - версія',
	'SGP_TOOLS'					=> 'Інструменти Stargate',
	'SGP_STYLE_ERROR_10'		=> 'Параметр стилю наразі не використовується на вебсторінках... Видаліть його з адресного рядка та натисніть Enter, щоб продовжити...',
	'SGP_SUPPORTING'			=> 'Stargate Portal &bull; Підтримка спільнот у всьому світі',
	'SHOW_BLOCKS'				=> 'Показати блоки*',
	'SHOWHIDE'					=> 'Показати / Приховати',
	'SHOW_ALL'					=> 'Показати всі оголошення',
	'SHOWHIDE_BABEL'			=> 'Показати/Приховати переклади Babel Fish',
	'SHOWHIDE_GOOGLE'			=> 'Показати/Приховати переклади Google',
	'SHOWHIDE_LIVE'				=> 'Показати/Приховати переклади Windows Live',
	'SITE_LINK_TXT_EXPLAIN'		=> 'Наведений нижче HTML-код містить усе необхідне для посилання на <strong>%s</strong>. Ви можете вільно додати його на свій сайт.<br /><br />',
	'SITE_LINK_TXT_EXPLAIN2' 	=> 'Результат цього коду:',
	'SITE_NAME'					=> 'phpbbireland',
	'SITE_SURVEY'				=> 'Опитування сайту',
	'SOMETHING_WENT_WRONG'		=> 'Сталася помилка, такого не повинно бути... Перевірте код у вказаному рядку: ',
	'STYLE_USERS'				=> 'Стиль використовують: %d користувач%s',
	'STYLE_SELECT_ALLOW'		=> 'Дозволити зміну стилю',
	'STYLE_SELECT_DISABLED'		=> 'Зміну стилю вимкнено',
	'STYLEREG'					=> 'Щоб змінювати стилі, потрібно увійти',
	'SUBMITTED_BY'				=> 'Надіслав',
	'SUBMIT_LINK'				=> 'Надіслати посилання',
	'SUBMITTED_BY'				=> 'Надіслав',
	'SWPYVL'					=> 'Вебсторінки Stargate: посилання на відео YouTube',

	'TEAM_MAX_COUNT'			=> '(обмеження: %s на команду)',
	'TEMPORARILY_HIDE_BLOCKS'	=> 'Тимчасово приховати блоки',
	'THEME_INFO'				=> 'Інформація про тему оформлення',
	'THEME_NEWS_UPDATES'		=> 'Новини та оновлення теми оформлення',
	'THE_COLLECTIVE'			=> 'Колектив',
	'THIS_MEANS_YOU'			=> 'ви ;-)',
	'TIME_BEING'				=> 'Поки що скористайтеся оновленням у панелі адміністратора...',
	'TIMEX'						=> 'Час %s',

	'TITLE_LEGEND'				=> 'Легенда заголовка',
	'T_LIMITS'					=> 'Обмеження: ',
	'TO_DAY'					=> 'Дата: %s',
	'TOOLS_ON'					=> 'Інструменти порталу',
	'TOOLS_OFF'					=> 'Зберегти зміни',
	'TOPICS_PER_FORUM_DISPLAY'	=> ' тем на форум &bull; Показати: ',
	'TOTAL_LANGUAGES'			=> 'Усього доступних мов',
	'TOTAL_STYLES'				=> 'Усього доступних стилів',

	'UNDER_CONSTRUCTION'	=> "<strong>Сторінка, яку ви запитали, наразі в розробці...</strong><br /><br />Скористайтеся кнопкою «Назад», щоб повернутися на попередню сторінку.",

	'VIDEO_COMMENTS'		=> 'Коментарі',
	'VIDEO_POSTER'			=> 'Додав',
	'VIDEO_WHO'				=> 'Виконавець',
	'VIEW_COMMENTS'			=> 'Переглянути коментарі',
	'VIEW_FULL_ARTICLE'		=> 'Читати статтю повністю',
	'VIEW_NEXT_MONTH'		=> 'Переглянути наступний місяць',
	'VIEW_PREVIOUS_MONTH'	=> 'Переглянути попередній місяць',
	'VIEW_POSTS'			=> 'Переглянути повідомлення',
	'VIEW_TOPIC_NEWS'		=> 'Новини: ',

	'WARNINGIMG_COPYRIGHT'			=> 'Немає відомостей про авторські права',
	'WARNING_LOGIN_STYLE_SELECT'	=> 'Увійдіть, щоб користуватися блоком вибору стилю',
	'WARNINGIMG_DIR'				=> 'Перевірте, чи додали ви каталог зображень!',
	'WEB_PAGE'						=> 'Вебсторінка',
	'WEB_PAGE_EXAMPLES_1'			=> 'Приклади вебсторінок:',
	'WEB_PAGE_EXAMPLES_2'			=> 'Ці сторінки наведено лише як приклад, не всі посилання дійсні...<br />',

	'WIDE2'					=> 'Ширина стилю (100%)',
	'WIDE_VERSION'			=> 'Широка версія',

	// Use this version to display debug info //
	//'WELCOME_MESSAGE'	=> "Welcome back [you]...<br /><br /><strong>{SITENAME} </strong> is powered by <strong>IntegraMOD</strong> {IMOD_VERSION} and <strong> the Kiss Portal Engine </strong>{PORTAL_VERSION}."

	// Translators don’t edit "[you]" in next line, it's code... //
	'WELCOME_MESSAGE'	=> "З поверненням, [you]...<br /><br /><strong>{SITENAME} </strong> працює на <strong>IntegraMOD</strong> та <strong> Kiss Portal Engine </strong>.",
	'WELCOME_TO_MOD'	=> 'Ласкаво просимо до',

	'YOUTUBE'				=> 'YouTube',
	'YOUTUBE_PAGE'			=> 'Сторінка YouTube',
	'YOUTUBE_LINK_LIMIT'	=> 'Кількість відео для показу (0 = без обмежень)',
	'YOUTUBE_LIMIT'			=> 'обмежено до %d відео',
));
//- stargate aka Kiss portal engine lang definitions -//

// optional style width
$lang = array_merge($lang, array(
	'ALT_WIDTH'				=> 'Альтернативна ширина',
	'DEFAULT_WIDTH'			=> 'Типова ширина',
	'UCP_K_INFO_WIDTH_NO'	=> 'Зверніть увагу: цей параметр доступний не в усіх стилях...',
));

// one word and common short terms //
$lang = array_merge($lang, array(
	'ACP'              => 'Панель адміністратора',
	'ACRONYMS'         => 'Акроніми',
	'ADVANCED_SEARCH'  => 'Розширений пошук',
	'ALBUM'            => 'Альбом',
	'ANNOUNCEMENTS'    => 'Оголошення',
	'AUTHOR'           => 'Автор',
	'BEGIN'            => 'ПОЧАТОК',
	'BIRTHDAY'         => 'День народження',
	'BOOKS'            => 'Книги',
	'BOOKMARKS'        => 'Закладки',
	'BLOCK'            => 'Блок',
	'BLOCK_DISABLE'    => '<b>Блок увімкнено</b>',
	'BLOCK_ENABLE'     => '<b>Блок вимкнено</b>',
	'BLOG'             => 'Блог',
	'BOOKMARK_OFF'     => 'Видалити закладку',
	'BOOKMARK_ON'      => 'Додати в закладки',
	'BOOKMARKS'        => 'Закладки',
	'BOTTOM'           => 'Низ',
	'BY'               => 'Від',
	'CALENDAR'         => 'Календар',
	'CATEGORIES'       => 'Категорії',
	'CATEGORY'         => 'Категорія',
	'CHAT'             => 'Чат',
	'CLOCK'            => 'Годинник',
	'COMMENT'          => 'Коментар',
	'COMMENTS'         => 'Коментарі',
	'COUNT'            => 'Кількість',
	'CURRENT_VERSION'  => 'Поточна версія',
	'DESIGNED_BY'      => 'Дизайн:',
	'DEV_VERSION'      => 'Версія (RC)',
	'DISABLE'          => 'Вимкнути',
	'DISABLED'         => 'Вимкнено',
	'DOWNLOADS'        => 'Завантаження',
	'EDITED'           => 'Змінено*',
	'END'              => 'КІНЕЦЬ',
	'ENABLE'           => 'Увімкнути',
	'FEED'             => 'Канал',
	'FIRST_VISIT'      => 'Перше відвідування',
	'FLAG'             => 'Прапор',
	'FORUM'            => 'Форум',
	'FOUND'            => 'Знайдено: ',
	'GALLERY'          => 'Галерея',
	'HIDE'             => 'Приховати',
	'HITS'             => 'Перегляди',
	'HOME'             => 'Головна',
	'HOST'             => 'Хост',
	'INFO'             => 'Інформація',
	'IN_PROGRESS'      => 'Виконується',
	'INTRODUCTION'     => 'Вступ',
	'IRC'              => 'IRC',
	'LATEST_VERSION'   => 'Остання версія',
	'LEFT'             => 'Ліворуч',
	'LIMITS'           => 'Обмеження',
	'LINE'             => 'рядок ',
	'LINKS'            => 'Посилання',
	'MEMBERS'          => 'Учасники',
	'MOVE'             => 'Перемістити',
	'NAME'             => 'Назва',
	'NARROW'           => 'Вузький',
	'NEWS'             => 'Новини',
	'NONE_FOUND'       => 'Нічого не знайдено.',
	'NORMAL'           => 'Звичайний',
	'NOT_INSTALLED'    => 'Не встановлено',
	'NOT_SET'          => 'Не задано',
	'ON'               => 'на',
	'OPTION'           => 'Параметр',
	'ORDER'            => 'Порядок',
	'PLEASE_CONFIRM'   => 'Підтвердьте, будь ласка.',
	'PERMANENT'        => 'Зберегти мій вибір:',
	'PICTURES'         => 'Зображення',
	'PORTAL'           => 'Портал',
	'PERCENT'          => 'Відсоток',
	'POSTER'           => 'Автор повідомлення',
	'PROGRESS'         => 'Прогрес',
	'PROGRESS_BAR'     => 'індикатор виконання',
	'RATING'           => 'Рейтинг',
	'REPORT_INSTALLED' => 'Мод уже встановлено',
	'RESET_FEED'       => 'Скинути',
	'REVERT'           => 'Повернути типові налаштування',
	'RIGHT'            => 'Праворуч',
	'ROWS'             => 'рядків',
	'RSS'              => 'RSS',
	'SECONDS'          => 'секунд',
	'SELECT_MOD'       => 'Вибраний мод',
	'SELECT_LANG'      => 'Вибрати мову',
	'SHOW'             => 'Показати',
	'SHOWN'            => 'показано.',
	'SMILIES'          => 'Смайлики',
	'SORT'             => 'Сортувати',
	'SORT_ASCENDING'   => 'За зростанням',
	'SORT_DESCENDING'  => 'За спаданням',
	'STAFF'            => 'Персонал',
	'STATISTICS'       => 'Статистика',
	'STATUS'           => 'Стан',
	'STICKY'           => 'Прикріплена',
	'STYLE'            => 'Стиль',
	'SUPPORT'          => 'Підтримка',
	'TEAM'             => 'Команда',
	'THE_TEAM'         => 'Команда',
	'TITLE'            => 'Заголовок',
	'TRANSLATE'        => 'Перекласти',
	'UCP'              => 'Панель користувача',
	'UNRESOLVED'       => 'Невирішено',
	'URL'              => 'URL',
	'UPLOAD'           => 'Завантажити',
	'UPDATED'          => 'Оновлено ',
	'USER_INFO'        => 'Інформація про користувача',
	'VERSION'          => 'Версія',
	'VIEW'             => 'Переглянути',
	'WELCOME'          => 'Ласкаво просимо',
	'WELCOME_SITE'     => 'Ласкаво просимо до %s',
	'WIDE'             => 'Широкий',
	'WIDTH'            => 'Ширина',
	'YEARS'            => 'років.',

	// for version checking //
	'VERSION_CHECK'          => 'Перевірка версії',
	'VERSION_CHECK_EXPLAIN'  => 'Перевіряє, чи актуальна версія моду, яку ви використовуєте.',
	'VERSION_OUT_OF_DATE'    => 'Ваша версія моду застаріла. Продовжіть процес оновлення.',
	'VERSION_CANT_RETRIEVE'  => 'Не вдалося отримати інформацію про версію...',

));

?>