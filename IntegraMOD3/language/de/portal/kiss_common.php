<?php
/**
*
* kiss_common [Deutsch]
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

	'ACP_FILE_BACKUP'		=> 'Dateien sichern',
	'ACP_MINI'				=> 'Admin',
	'ACP_SMALL'				=> 'ACP',
	'ACRO_1'				=> 'Stargate Portal (auch Kiss Portal), das ursprüngliche phpBB3-Portal &copy; Michael O’Toole 2005-2011',
	'ACRO_2'				=> 'Kiss Portal Engine (Stargate Portal ohne Schnickschnack)... &copy; Michael O’Toole 2011',
	'ACRO_3'				=> 'Wahrscheinlich die beste Forensoftware aller Zeiten...',
	'ADD_SMILIES'			=> 'Smilies hinzufügen',

	'ALL_COMMON'			=> 'Alle gemeinsamen Variablen stehen jetzt dem gesamten Blockcode zur Verfügung',
	'ARRANGE_ON'			=> 'Blöcke anordnen',
	'ARRANGE_OFF'			=> 'Blockanordnung speichern',
	'ATTACH_SIG'			=> 'Signatur anhängen',

	'AUTO_LOGIN'			=> 'Automatische Anmeldung',
	'AUTOPLAY_OFF'			=> 'Automatische Wiedergabe ist aus...',
	'AUTOPLAY_ON'			=> 'Automatische Wiedergabe ist an...',

	'BASIC_RULES' 			=> "<h2>Unsere Community wird moderiert, jedoch können Moderatoren nicht jeden Beitrag sofort prüfen.<br>
                                Alle Inhalte spiegeln die Ansichten der jeweiligen Autoren wider, nicht die des Forum-Teams oder der Betreiber.<br>

                                Mit Ihrer Teilnahme erklären Sie sich damit einverstanden, keine beleidigenden, obszönen, vulgären, verleumderischen, hasserfüllten, 
                                bedrohlichen, belästigenden oder sexuell expliziten Inhalte zu veröffentlichen sowie keine Inhalte, die gegen geltendes Recht verstoßen. 
                                Verstöße können zu Verwarnungen, vorübergehenden Sperren oder einem dauerhaften Ausschluss aus der Community führen. 
                                IP-Adressen von Beiträgen werden zur Durchsetzung dieser Regeln protokolliert.<br><br>

                                Sie erkennen an, dass das Forum-Team Inhalte bearbeiten, verschieben oder entfernen oder Diskussionen schließen kann, 
                                wenn dies notwendig ist, um eine sichere und konstruktive Umgebung zu gewährleisten. 
                                Informationen, die Sie während der Registrierung oder bei Profilaktualisierungen angeben, können in unserer Datenbank gespeichert werden. 
                                Obwohl wir Ihre persönlichen Daten ohne Ihre Zustimmung nicht weitergeben, ist kein Online-System vollständig vor Sicherheitsverletzungen geschützt.<br><br>

                                Dieses Forum verwendet Cookies, um Ihr Nutzungserlebnis zu verbessern. Cookies enthalten keine persönlichen Daten, 
                                die Sie angegeben haben; sie dienen lediglich dazu, Sitzungsdaten und Einstellungen zu speichern. 
                                Ihre E-Mail-Adresse wird für die Konto­bestätigung, die Passwort­wiederherstellung und optionale Benachrichtigungen über Aktivitäten 
                                in von Ihnen verfolgten Themen verwendet.<br><br>

                                Die Community-Richtlinien können gelegentlich aktualisiert werden. Bitte prüfen Sie sie regelmäßig, um auf dem neuesten Stand zu bleiben.</h2>",

	'BASIC_RULES_HEADER'	=> 'Regeln der Website.',
	'BBCODE_ST_HELP'		=> 'Durchgestrichen: [strike]Text[/strike]', // More BBCodes
	'BB_CODE_LINK'					=> '<img scr="./images/bbcode/link.png" />',

	'BLOCK_BOT_TRACKER'			=> 'Kiss Portal Bot-Tracker',
	'BLOCK_CALENDAR'			=> 'Kiss Portal Kalender',
	'BLOCK_CATEGORIES'			=> 'Kiss Portal Kategorien',
	'BLOCK_CACHE_TIME_HEAD'		=> 'Block-Cache-Zeit',
	'BLOCK_CACHE_TIME'			=> 'Standard-Cache-Zeit für Blöcke.',
	'BLOCK_CACHE_TIME_EXPLAIN'	=> 'Wird verwendet, wenn keine Cache-Zeit festgelegt ist (normalerweise 600).',
	'BLOCK_CLOCK'				=> 'Kiss Portal Uhr',
	'BLOCK_CLOUD'				=> 'Kiss Portal Cloud 9',
	'BLOCK_CURRENTLY_DISABLED'	=> 'Block deaktiviert!',
	'BLOCK_DEV_STATUS'			=> 'Kiss Portal Entwicklungsstatus',
	'BLOCK_IRC'					=> 'Kiss Portal IRC',
	'BLOCK_LAYOUT_RESET'		=> 'Alle Blockanordnungen der Benutzer wurden gelöscht...',
	'BLOCK_MP3'					=> 'Kiss Portal MP3',
	'BLOCK_PORTAL_STATUS'		=> 'Kiss Portal Status',
	'BLOCK_RECENT_TOPICS'		=> 'Kiss Portal Neueste Themen',
	'BLOCK_RSS_FEED'			=> 'Kiss Portal RSS-Feeds',
	'BLOCK_STATS'				=> 'Kiss Portal Statistik',
	'BLOCK_TOP_POSTERS'			=> 'Kiss Portal Aktivste Autoren',
	'BLOCK_TOP_TOPICS'			=> 'Kiss Portal Top-Themen',
	'BLOCK_WEB_PAGES'			=> 'Kiss Portal Webseiten',
	'BLOCK_WEB_TEAM'			=> 'Kiss Portal Web-Team',

	'BOARD_DEFAULT_STYLE'   => 'Standard-Style',
	'CHAT_LINK'				=> 'Online-Chat',
	'CLICK_TO_ENLARGE'		=> 'Zum Vergrößern klicken',
	'CLICK_TO_EXPAND'		=> 'Zum Auf-/Zuklappen klicken',
	'CLOSE_VIDEO'			=> 'Video schließen',

	'COLOR_DARK_RED' 		=> 'Dunkelrot',
	'COLOR_RED' 			=> 'Rot',
	'COLOR_ORANGE' 			=> 'Orange',
	'COLOR_BROWN' 			=> 'Braun',
	'COLOR_YELLOW' 			=> 'Gelb',
	'COLOR_GREEN' 			=> 'Grün',
	'COLOR_OLIVE' 			=> 'Oliv',
	'COLOR_CYAN' 			=> 'Cyan',
	'COLOR_BLUE' 			=> 'Blau',
	'COLOR_DARK_BLUE' 		=> 'Dunkelblau',
	'COLOR_INDIGO' 			=> 'Indigo',
	'COLOR_VIOLET' 			=> 'Violett',
	'COLOR_WHITE' 			=> 'Weiß',
	'COLOR_BLACK' 			=> 'Schwarz',

	'COPY_RIGHT_BOTTOM'				=> 'Support-Website & Partner',
	'COULD_NOT_ADD_BLOCK'			=> 'Fehler! Der Block konnte nicht hinzugefügt werden!',
	'COULD_NOT_EDIT_BLOCK'			=> 'Fehler! Der Block konnte nicht bearbeitet werden',
	'COULD_NOT_RETRIEVE_BLOCK'		=> 'Fehler! Die Blockdaten konnten nicht abgerufen werden',
	'COULD_NOT_REINDEX_BLOCKS'		=> 'Fehler! Die Blöcke konnten nicht neu indiziert werden',
	'COULD_NOT_REINDEX_MENUS'		=> 'Fehler! Die Menüs konnten nicht neu indiziert werden',
	'COULD_NOT_QUERY_K_MODULES'		=> 'Fehler! Die Portal-Tabelle k_modules konnte nicht abgefragt werden',
	'COULD_NOT_UPDATE_K_MODULES'	=> 'Fehler! Die Tabelle k_modules konnte nicht aktualisiert werden',
	'COULD_NOT_RESET_BLOCKS'        => 'Fehler! Die Blockpositionen konnten nicht zurückgesetzt werden',
	'CURRENT_STYLE'			=> 'Informationen zum aktuellen Style',
	'CURRENTLY_DISABLED'	=> 'Der Code ist bis zu einer Aktualisierung deaktiviert',

	'DISABLE_BBCODE'		=> 'BBCode ausschalten',
	'DISABLE_MAGIC_URL'		=> 'URLs nicht automatisch verlinken',
	'DISABLE_SMILIES'		=> 'Smilies ausschalten',
	'DONT_HAVE_ACCOUNT' 	=> 'Wir sind eine freie und offene<br />Community, alle sind willkommen.<br />',

	'ERROR_PORTAL_MODULE'			=> 'Fehler! Die Informationen zu den Portal-Modulen konnten nicht abgefragt werden: ',
	'ERROR_PORTAL_ANNOUNCE'			=> 'Fehler! Die Bekanntmachungen konnten nicht abgefragt werden',
	'ERROR_PORTAL_BLOCKS'			=> 'Fehler! Die Blockdaten konnten nicht abgerufen werden',
	'ERROR_PORTAL_CLOUD'			=> 'Fehler! Die Cloud-Daten konnten nicht abgerufen werden',
	'ERROR_PORTAL_CONFIG'			=> 'Fehler! Die Konfigurationsdaten des Portals konnten nicht abgerufen werden',
	'ERROR_PORTAL_FORUMS'			=> 'Fehler! Die Foreninformationen konnten nicht abgefragt werden',
	'ERROR_PORTAL_HTTP'				=> 'Fehler! Die HTTP-Verweisdaten konnten nicht abgerufen werden',
	'ERROR_PORTAL_HTTP_DELETE'		=> 'Fehler! Die HTTP-Verweise konnten nicht gelöscht werden',
	'ERROR_PORTAL_HTTP_QUERY'		=> 'Fehler! Die HTTP-Verweise konnten nicht abgefragt werden',
	'ERROR_FORUM_INFO'				=> 'Fehler! Die Foreninformationen konnten nicht abgefragt werden',
	'ERROR_PORTAL_MENUS'			=> 'Fehler! Die Informationen zu den Portal-Menüs konnten nicht abgefragt werden ',
	'ERROR_PORTAL_MODULE'			=> 'Fehler! Die Informationen zu den Portal-Modulen konnten nicht abgefragt werden: ',
	'ERROR_PORTAL_NEWS'				=> 'Fehler! Die Nachrichtendaten konnten nicht abgefragt werden',
	'ERROR_PORTAL_QUOTES'			=> 'Fehler! Die Portal-Zitate konnten nicht abgefragt werden',
	'ERROR_PORTAL_RECENT_TOPICS'	=> 'Fehler! Die neuesten Themen konnten nicht abgefragt werden',
	'ERROR_PORTAL_STATUS'			=> 'Fehler! Fehler in der Portal-Statustabelle.',
	'ERROR_PORTAL_STYLE_SELECT'		=> 'Fehler! Style-Auswahl',
	'ERROR_PORTAL_STYLE_STATUS'		=> 'Fehler! Die Statusinformationen der Styles konnten nicht abgefragt werden',
	'ERROR_PORTAL_VIDEO'			=> 'Fehler! Portal-Tabelle für YouTube-Videos',
	'ERROR_PORTAL_SUB_MENU'			=> 'Fehler! Die Informationen zu den Portal-Untermenüs konnten nicht abgefragt werden',
	'ERROR_PORTAL_LINKS_MENU'		=> 'Fehler! Die Informationen zu den Portal-Linkmenüs konnten nicht abgefragt werden',
	'ERROR_PORTAL_WEB_TABLE'		=> 'Fehler! Web-Tabelle des Portals',
	'ERROR_PORTAL_WELCOME'			=> 'Fehler! Die Nachrichten (Begrüßung usw.) konnten nicht abgefragt werden',
	'ERROR_PORTAL_WORDS'			=> 'Fehler! Wörtertabelle...',
	'ERROR_SMILIES_DATA'			=> 'Fehler! Die Smilie-Daten konnten nicht abgerufen werden',
	'ERROR_USER_TABLE'				=> 'Fehler! Die Daten der Benutzertabelle konnten nicht abgerufen werden',
	'EXAMPLE_CODE'					=> 'Beispielcode hier',


	'FLASH_IS_OFF'			=> '[flash] ist <em>AUS</em>',
	'FLASH_IS_ON'			=> '[flash] ist <em>AN</em>',
	'FLOOD_ERROR'			=> 'Sie können so kurz nach Ihrem letzten Beitrag keinen weiteren Beitrag schreiben.',
	'FORUM_INDEX'			=> 'Forum',
	'FORUM_IMAGES_EXPLAIN'	=> 'Forensymbole',
	'FM_RADIO'				=> 'UKW-Radio im Popup',
	'FONT_COLOR'			=> 'Schriftfarbe',
	'FONT_HUGE'				=> 'Riesig',
	'FONT_LARGE'			=> 'Groß',
	'FONT_NORMAL'			=> 'Normal',
	'FONT_SIZE'				=> 'Schriftgröße',
	'FONT_SMALL'			=> 'Klein',
	'FONT_TINY'				=> 'Winzig',

	'FORUM_PORTAL'			=> 'Portal',
	'FORUM_RULES'			=> 'Forenregeln',
	'FULL_SEARCH'			=> 'Vollständige Suche: ',

	'GOTO_BOTTOM_IMG' 	=> 'Nach unten',
	'GOTO_DEV_SITE'		=> 'Zur Entwicklerseite',
	'GOTO_TOP_IMG' 		=> 'Nach oben',


	'HIDE_BLOCKS'	=> 'Blöcke ausblenden*',
	'HTTP_HOST'		=> 'Host',

	'ICON_ANNOUNCEMENT'			=> 'Bekanntmachung',
	'ICONS_EXPLAIN'         	=> 'Erklärung der Symbole',
	'ICON_ANNOUNCEMENT_UNREAD'	=> 'Ungelesene Bekanntmachung',
	'IN_HOUSE_DESIGNS'			=> 'Eigene Designs',

	'INDEX_OF_FORUMS'		=> 'Forenübersicht',


	'IRC_TITLE'				=> 'Stargate Portal IRC-Popup',

	'K_QUICK_REPLY'			=> 'Einfache Kiss-Schnellantwort',
	'K_RECENT_SEARCH_DAYS'	=> 'Suchzeitraum in Tagen: ',
	'LOCAL_TIME'			=> 'Ortszeit',


	'LINKS_FORUM'			=> 'Link einreichen',
	'LINKS_FORUM_REQU'		=> 'Stellen Sie Ihre Anfrage hier ein... Freigabe erforderlich... Sie müssen ein Forum für eingereichte Links anlegen!',
	'LOG_ME_IN_SHORT'   	=> 'Angemeldet bleiben',
	'LOGOUT_REDIRECT_P'		=> 'Sie haben sich abgemeldet... Rückkehr zum Portal',

	'MAKE_PERMANENT'			=> 'Wenn aktiviert, wird der gewählte Style als Ihr Standard-Style gespeichert!',

	'MEMBER_INFO'				=> 'Mitgliederinformationen',
	'MERITS'					=> 'Verdienste',
	'MESSAGE_BODY_EXPLAIN'		=> 'Geben Sie hier Ihre Nachricht ein...',
	'MINI_SAMPLE_1'				=> 'Dieser Block wurde mit dem MiniMod-Modul geschrieben... Es waren keine Datenbankeinträge oder SQL-Abfragen erforderlich. Hier werden nur installierte Styles angezeigt... Der Block ist ausschließlich für stargatestyles bestimmt... Wer diesen Code verwenden möchte, muss Mitch fragen.',
	'MISSING_BLOCK_DATA'		=> 'Sie haben nicht alle erforderlichen Daten eingegeben!',
	'MISSING_FILES'				=> ' Fehler:<br /><br />Die Datei %1$s oder <br />die Datei %2$s existiert nicht oder ist leer.',
	'MISSING_FILE_OR_FOLDER'	=> 'Fehlende Datei/fehlender Ordner: %s',
	'MORE_SMILIES'				=> 'Weitere Smilies anzeigen',

	'MP3_POPUP'			=> 'Popup-Player',
	'MP3_PLAYER'		=> 'SGP MP3-Player',


	'NEWS_BREAKING'		=> 'Eilmeldung... ',
	'NEWS_FLASH_GLOBAL'	=> 'Globale Kurzmeldung... ',
	'NEWS_FLASH_LOCAL'	=> 'Lokale Kurzmeldung... ',
	'NO_ADMINS'			=> 'Keine Administratoren zugewiesen.',
	'NO_ANNOUNCEMENTS'	=> 'Keine aktuellen Bekanntmachungen',
	'NO_BLOCK_ID'		=> 'Fehlende ID?',
	'NO_BOT_DATA'		=> 'Keine Bot-Daten vorhanden',
	'NO_COMMENTS'		=> 'Keine Kommentare vorhanden.',
	'NO_ID_GIVEN'		=> 'Keine ID angegeben<br />',
	'NO_LANG_VALUE'		=> 'Fehlender Sprachwert',
	'NO_MODS'			=> 'Keine Moderatoren zugewiesen.',
	'NO_MENU'			=> 'Kein Menüpunkt festgelegt',
	'NO_NEWS'           => 'Heute keine Nachrichten',
	'NO_TEAMS'			=> 'Keine Teams ausgewählt!<br />Hinzufügen unter<br /> ACP > PORTAL > BLÖCKE (Variablen des Team-Blocks)',
	'NO_TOP_TOPICS'		=> 'Keine aktiven Themen',
	'NO_POLL'			=> 'Keine Umfrage ausgewählt',
	'NO_RECENT_TOPICS'	=> ' Keine neuen Themen vorhanden',
	'NO_SEARCH'			=> 'Sie sind leider nicht berechtigt, die Suchfunktion zu verwenden.',
	'NO_SEARCHS'		=> 'Keine Wörter gefunden.',
	'NO_UNRESOLVED'		=> 'Keine Fehler zu melden...',
	'NO_VIEW_USERS_R'	=> 'Sie sind nicht berechtigt, die Liste der Online-Benutzer anzusehen.',
	'NO_VIEW_USERS_A'	=> 'Um die Online-Liste anzusehen, müssen Sie registriert und angemeldet sein.',

	'NOT_PROCESSED_FOR_PAGE'	=> 'Für diese Seite nicht verarbeitet',
	'NUMBER_OF_FORUMS'			=> 'Anzahl der Foren',

	'OF_TYPE'				=> ' vom Typ: ',

	'ONLINE_USERS'			=> 'Benutzer online',
	'ONLINE_USERS_SHOW'		=> '[ Online-Liste anzeigen ]',


	'PERFORMED_BY'			=> 'Ausgeführt von',
	'PLURAL'				=> 'S',
	'POSTED_BY'				=> 'Geschrieben von',
	'POST_COMMENTS'			=> 'Kommentare schreiben',
	'POSTERS_COMMENT'		=> 'Kommentare von %1$s: %2$s.',
	'PORTAL_DEVELOPMENT'	=> 'Portal-Entwicklung',
	'PHP_SUPPORT_SITES' 	=> 'PHP-Support-Websites',

	'POST_BY_AUTHOR'		=> 'Autor:',
	'POST_NEWS_UNREAD'		=> 'Ungelesene Nachricht',
	'POSTED_MINE'			=> 'Eigene Beiträge',
	'POST_BY_POSTER'		=> 'von',
	'PORTED_BY'				=> 'Portiert von',
	'PORTAL_DEBUG_QUERIES'	=> 'Q = %d, C = %d, T = %d',
	'PORTAL_DEBUG_RUNTOT'	=> 'Laufend: %d',

	'POST_IMG'				=> 'Beitrag',
	'POST_NEWS'				=> 'Nachrichten',
	'POST_NEWS_GLOBAL'		=> 'Globale Nachrichten',
	'POST_NEW_IMG'			=> 'Neuer Beitrag',
	'POST_NEW_HOT_IMG'		=> 'Neuer beliebter Beitrag',
	'POST_LOCKED_IMG'		=> 'Gesperrter Beitrag',
	'PRINT_IT'				=> 'Drucken',
	'PROFILE_SMALL'			=> 'UCP',
	'POST_ANNOUNCEMENT_NEW'	=> 'Neue Bekanntmachung',
	'POST_ANNOUNCEMENT'		=> 'Bekanntmachung',
	'POSTED_BY'				=> 'Geschrieben von',
	'PORTED_STYLES'			=> 'Portierte Styles',
	'POST_IMAGES_EXPLAIN'	=> 'Beitragssymbole',
	'POLL_BLOCK'			=> 'Umfrageblock',
	'PROFILE_SMALL'			=> 'UCP',

	'QUICK_STATISTICS'		=> 'Website-Statistik',
	'QUICK_REPLY'			=> 'Schnellantwort',
	'QUICK_REPLY_NO'		=> 'Schnellantwort ausblenden',

	'UCF_MOD'					=> 'Für diese Mod ist ein gültiger Wohnort erforderlich',
	'UCP_SMALL'					=> 'UCP',

	'UPDATING'					=> 'Wird verarbeitet...',
	'UNDER_CONSTRUCTION'		=> 'Im Aufbau...',

	'UPLOAD_LINK'				=> 'Link eintragen',

	'USED_BY'					=> '%d Benutzer%s, verwendet%s diesen Style',
	'USERS_CURRENT_STYLE'		=> 'Ihr aktueller Style ist',
	'USER_COUNTRY_FLAG'			=> 'Landesflagge',
	'USER_COUNTRY_FLAG_EXPLAIN'	=> 'Die vollständige Mod benötigt die oben angegebenen <strong>Wohnort</strong>-Daten (Google Map).',
	'USER_REAL_NAME'			=> 'Echter Name',
	'USER_REAL_NAME_EXPLAIN'	=> 'Vorname des Benutzers',
	'USERS_STYLE'				=> 'Aktueller Style',
	'RAND_BANNER'			=> 'Zufallsbanner des Portals',

	'READ_ARTICLE'			=> 'Ganzen Artikel lesen',
	'READ_FULL'				=> 'Ganze Nachricht lesen',
	'RECENT_TOPICS'			=> 'Neueste Themen',
	'RECENT_REPLY'			=> 'Letzte Antwort anzeigen...',
	'REGISTRATION'       	=> '<b>Hier klicken, um sich zu registrieren</b>',
	'RE-INDEXING BLOCKS'	=> 'Hinweis! Bitte indizieren Sie die Blöcke neu (dies ist ein normaler Wartungsvorgang, wenn die Reihenfolge der Blöcke nicht mehr stimmt)',
	'RETURN_INDEX'			=> '%s Zurück zur Portalseite%s',
	'RETURN_PORTAL'			=> '%s Zurück zur Portalseite%s',
	'SEARCH_OPTION'					=> 'Suchoption',
	'SEARCH_ACTIVE_TOPICS_SMALL'	=> 'Aktive Themen!',
	'SEARCH_DAYS'					=> 'Suchzeitraum in Tagen: ',
	'SEARCH_NEW_SMALL'				=> 'Neue Beiträge!',
	'SEARCH_SELF_SMALL'				=> 'Ihre Beiträge!',
	'SEARCH_UNANSWERED_SMALL'		=> 'Unbeantwortete Beiträge!',
	'SCROLLING_BLOCKS_DISABLED'	=> 'Scrollende Blöcke sind während des Anordnens der Blöcke deaktiviert',
	'SELECT_STYLE_EXPLAINED'	=> '<br /><strong>Legende der Auswahlliste</strong><br /><span class="green"><strong>Veröffentlicht</strong></span><br /><span class="orange"><strong>RC-Style</strong></span><br /><span class="gray"><strong>Beta-Style</strong></span><br /><span class="red"><strong>Alpha-Style</strong></span><hr />',
	'SGP_IN_DEVELOPMENT'		=> 'YouTube-Webseiten von Stargate-Portal (in Entwicklung)',
	'SGP_IRC_POPUP'				=> 'Stargate Portal IRC-Popup',
	'SGP_REFRESH_ALL'			=> 'SGP Refresh All - Version',
	'SGP_TOOLS'					=> 'Stargate-Werkzeuge',
	'SGP_STYLE_ERROR_10'		=> 'Die Style-Option wird auf Webseiten derzeit nicht verwendet... Bitte entfernen Sie sie aus der Adressleiste und drücken Sie die Eingabetaste, um fortzufahren...',
	'SGP_SUPPORTING'			=> 'Stargate Portal &bull; Unterstützung für Communitys weltweit',
	'SHOW_BLOCKS'				=> 'Blöcke anzeigen*',
	'SHOWHIDE'					=> 'Anzeigen / Ausblenden',
	'SHOW_ALL'					=> 'Alle Bekanntmachungen anzeigen',
	'SHOWHIDE_BABEL'			=> 'Babel-Fish-Übersetzungen anzeigen/ausblenden',
	'SHOWHIDE_GOOGLE'			=> 'Google-Übersetzungen anzeigen/ausblenden',
	'SHOWHIDE_LIVE'				=> 'Windows-Live-Übersetzungen anzeigen/ausblenden',
	'SITE_LINK_TXT_EXPLAIN'		=> 'Der folgende HTML-Code enthält alles, was für einen Link zu <strong>%s</strong> nötig ist. Sie können ihn gerne in Ihre Website einfügen.<br /><br />',
	'SITE_LINK_TXT_EXPLAIN2' 	=> 'Dieser Code erzeugt:',
	'SITE_NAME'					=> 'phpbbireland',
	'SITE_SURVEY'				=> 'Website-Umfrage',
	'SOMETHING_WENT_WRONG'		=> 'Es ist ein Fehler aufgetreten, das sollte nicht passieren... Bitte prüfen Sie den Code in der angegebenen Zeile: ',
	'STYLE_USERS'				=> 'Style wird von %d Benutzer%s verwendet',
	'STYLE_SELECT_ALLOW'		=> 'Style-Wechsel erlauben',
	'STYLE_SELECT_DISABLED'		=> 'Der Style-Wechsel ist deaktiviert',
	'STYLEREG'					=> 'Sie müssen angemeldet sein, um den Style zu wechseln',
	'SUBMITTED_BY'				=> 'Eingereicht von',
	'SUBMIT_LINK'				=> 'Link einreichen',
	'SUBMITTED_BY'				=> 'Eingereicht von',
	'SWPYVL'					=> 'Stargate-Webseiten: Links zu YouTube-Videos',

	'TEAM_MAX_COUNT'			=> '(Begrenzung: %s pro Team)',
	'TEMPORARILY_HIDE_BLOCKS'	=> 'Blöcke vorübergehend ausblenden',
	'THEME_INFO'				=> 'Theme-Informationen',
	'THEME_NEWS_UPDATES'		=> 'Theme-Neuigkeiten & Aktualisierungen',
	'THE_COLLECTIVE'			=> 'Das Kollektiv',
	'THIS_MEANS_YOU'			=> 'Sie ;-)',
	'TIME_BEING'				=> 'Verwenden Sie vorerst die Aktualisierung im ACP...',
	'TIMEX'						=> 'Zeit %s',

	'TITLE_LEGEND'				=> 'Titellegende',
	'T_LIMITS'					=> 'Begrenzung: ',
	'TO_DAY'					=> 'Datum: %s',
	'TOOLS_ON'					=> 'Portal-Werkzeuge',
	'TOOLS_OFF'					=> 'Änderungen speichern',
	'TOPICS_PER_FORUM_DISPLAY'	=> ' Themen pro Forum &bull; Anzeige: ',
	'TOTAL_LANGUAGES'			=> 'Verfügbare Sprachen insgesamt',
	'TOTAL_STYLES'				=> 'Verfügbare Styles insgesamt',
	
	'UNDER_CONSTRUCTION'	=> "<strong>Die angeforderte Seite befindet sich derzeit im Aufbau...</strong><br /><br />Bitte kehren Sie mit der Schaltfläche „Zurück“ zur vorherigen Seite zurück.",

	'VIDEO_COMMENTS'		=> 'Kommentare',
	'VIDEO_POSTER'			=> 'Eingestellt von',
	'VIDEO_WHO'				=> 'Interpret',
	'VIEW_COMMENTS'			=> 'Kommentare anzeigen',
	'VIEW_FULL_ARTICLE'		=> 'Ganzen Artikel lesen',
	'VIEW_NEXT_MONTH'		=> 'Nächsten Monat anzeigen',
	'VIEW_PREVIOUS_MONTH'	=> 'Vorherigen Monat anzeigen',
	'VIEW_POSTS'			=> 'Beiträge anzeigen',
	'VIEW_TOPIC_NEWS'		=> 'Nachrichten: ',

	'WARNINGIMG_COPYRIGHT'			=> 'Keine Copyright-Angaben',
	'WARNING_LOGIN_STYLE_SELECT'	=> 'Bitte melden Sie sich an, um den Block zur Style-Auswahl zu verwenden',
	'WARNINGIMG_DIR'				=> 'Prüfen Sie, ob Sie das Bilderverzeichnis hinzugefügt haben!',
	'WEB_PAGE'						=> 'Webseite',
	'WEB_PAGE_EXAMPLES_1'			=> 'Beispiele für Webseiten:',
	'WEB_PAGE_EXAMPLES_2'			=> 'Diese Seiten dienen nur als Beispiel, nicht alle Links sind gültig...<br />',

	'WIDE2'					=> 'Style-Breite (100%)',
	'WIDE_VERSION'			=> 'Breite Version',

	// Use this version to display debug info //
	//'WELCOME_MESSAGE'	=> "Welcome back [you]...<br /><br /><strong>{SITENAME} </strong> is powered by <strong>IntegraMOD</strong> {IMOD_VERSION} and <strong> the Kiss Portal Engine </strong>{PORTAL_VERSION}."

	// Translators don’t edit "[you]" in next line, it's code... //
	'WELCOME_MESSAGE'	=> "Willkommen zurück, [you]...<br /><br /><strong>{SITENAME} </strong> läuft mit <strong>IntegraMOD</strong> und <strong> der Kiss Portal Engine </strong>.",
	'WELCOME_TO_MOD'	=> 'Willkommen bei',

	'YOUTUBE'				=> 'YouTube',
	'YOUTUBE_PAGE'			=> 'YouTube-Seite',
	'YOUTUBE_LINK_LIMIT'	=> 'Anzahl der angezeigten Videos (0 = unbegrenzt)',
	'YOUTUBE_LIMIT'			=> 'auf %d Videos begrenzt',
));
//- stargate aka Kiss portal engine lang definitions -//

// optional style width
$lang = array_merge($lang, array(
	'ALT_WIDTH'				=> 'Alternative Breite',
	'DEFAULT_WIDTH'			=> 'Standardbreite',
	'UCP_K_INFO_WIDTH_NO'	=> 'Bitte beachten Sie, dass diese Option nicht in allen Styles verfügbar ist...',
));

// one word and common short terms //
$lang = array_merge($lang, array(
	'ACP'              => 'Admin-Bereich',
	'ACRONYMS'         => 'Abkürzungen',
	'ADVANCED_SEARCH'  => 'Erweiterte Suche',
	'ALBUM'            => 'Album',
	'ANNOUNCEMENTS'    => 'Bekanntmachungen',
	'AUTHOR'           => 'Autor',
	'BEGIN'            => 'ANFANG',
	'BIRTHDAY'         => 'Geburtstag',
	'BOOKS'            => 'Bücher',
	'BOOKMARKS'        => 'Lesezeichen',
	'BLOCK'            => 'Block',
	'BLOCK_DISABLE'    => '<b>Block aktiviert</b>',
	'BLOCK_ENABLE'     => '<b>Block deaktiviert</b>',
	'BLOG'             => 'Blog',
	'BOOKMARK_OFF'     => 'Lesezeichen entfernen',
	'BOOKMARK_ON'      => 'Lesezeichen setzen',
	'BOOKMARKS'        => 'Lesezeichen',
	'BOTTOM'           => 'Unten',
	'BY'               => 'Von',
	'CALENDAR'         => 'Kalender',
	'CATEGORIES'       => 'Kategorien',
	'CATEGORY'         => 'Kategorie',
	'CHAT'             => 'Chat',
	'CLOCK'            => 'Uhr',
	'COMMENT'          => 'Kommentar',
	'COMMENTS'         => 'Kommentare',
	'COUNT'            => 'Anzahl',
	'CURRENT_VERSION'  => 'Aktuelle Version',
	'DESIGNED_BY'      => 'Gestaltet von',
	'DEV_VERSION'      => 'Version (RC)',
	'DISABLE'          => 'Deaktivieren',
	'DISABLED'         => 'Deaktiviert',
	'DOWNLOADS'        => 'Downloads',
	'EDITED'           => 'Bearbeitet*',
	'END'              => 'ENDE',
	'ENABLE'           => 'Aktivieren',
	'FEED'             => 'Feed',
	'FIRST_VISIT'      => 'Erster Besuch',
	'FLAG'             => 'Flagge',
	'FORUM'            => 'Forum',
	'FOUND'            => 'Gefunden: ',
	'GALLERY'          => 'Galerie',
	'HIDE'             => 'Ausblenden',
	'HITS'             => 'Zugriffe',
	'HOME'             => 'Startseite',
	'HOST'             => 'Host',
	'INFO'             => 'Info',
	'IN_PROGRESS'      => 'In Bearbeitung',
	'INTRODUCTION'     => 'Einführung',
	'IRC'              => 'IRC',
	'LATEST_VERSION'   => 'Neueste Version',
	'LEFT'             => 'Links',
	'LIMITS'           => 'Begrenzungen',
	'LINE'             => 'Zeile ',
	'LINKS'            => 'Links',
	'MEMBERS'          => 'Mitglieder',
	'MOVE'             => 'Verschieben',
	'NAME'             => 'Name',
	'NARROW'           => 'Schmal',
	'NEWS'             => 'Nachrichten',
	'NONE_FOUND'       => 'Nichts gefunden.',
	'NORMAL'           => 'Normal',
	'NOT_INSTALLED'    => 'Nicht installiert',
	'NOT_SET'          => 'Nicht festgelegt',
	'ON'               => 'am',
	'OPTION'           => 'Option',
	'ORDER'            => 'Reihenfolge',
	'PLEASE_CONFIRM'   => 'Bitte bestätigen.',
	'PERMANENT'        => 'Meine Auswahl speichern:',
	'PICTURES'         => 'Bilder',
	'PORTAL'           => 'Portal',
	'PERCENT'          => 'Prozent',
	'POSTER'           => 'Verfasser',
	'PROGRESS'         => 'Fortschritt',
	'PROGRESS_BAR'     => 'Fortschrittsbalken',
	'RATING'           => 'Bewertung',
	'REPORT_INSTALLED' => 'Die Mod ist bereits installiert',
	'RESET_FEED'       => 'Zurücksetzen',
	'REVERT'           => 'Auf Standard zurücksetzen',
	'RIGHT'            => 'Rechts',
	'ROWS'             => 'Zeilen',
	'RSS'              => 'RSS',
	'SECONDS'          => 'Sekunden',
	'SELECT_MOD'       => 'Ausgewählte Mod',
	'SELECT_LANG'      => 'Sprache auswählen',
	'SHOW'             => 'Anzeigen',
	'SHOWN'            => 'angezeigt.',
	'SMILIES'          => 'Smilies',
	'SORT'             => 'Sortieren',
	'SORT_ASCENDING'   => 'Aufsteigend',
	'SORT_DESCENDING'  => 'Absteigend',
	'STAFF'            => 'Mitarbeiter',
	'STATISTICS'       => 'Statistik',
	'STATUS'           => 'Status',
	'STICKY'           => 'Wichtig',
	'STYLE'            => 'Style',
	'SUPPORT'          => 'Support',
	'TEAM'             => 'Team',
	'THE_TEAM'         => 'Das Team',
	'TITLE'            => 'Titel',
	'TRANSLATE'        => 'Übersetzen',
	'UCP'              => 'Persönlicher Bereich',
	'UNRESOLVED'       => 'Ungelöst',
	'URL'              => 'URL',
	'UPLOAD'           => 'Hochladen',
	'UPDATED'          => 'Aktualisiert ',
	'USER_INFO'        => 'Benutzerinformationen',
	'VERSION'          => 'Version',
	'VIEW'             => 'Ansehen',
	'WELCOME'          => 'Willkommen',
	'WELCOME_SITE'     => 'Willkommen auf %s',
	'WIDE'             => 'Breit',
	'WIDTH'            => 'Breite',
	'YEARS'            => 'Jahre.',

	// for version checking //
	'VERSION_CHECK'          => 'Versionsprüfung',
	'VERSION_CHECK_EXPLAIN'  => 'Prüft, ob die derzeit verwendete Version der Mod aktuell ist.',
	'VERSION_OUT_OF_DATE'    => 'Ihre Version der Mod ist nicht aktuell. Bitte setzen Sie den Aktualisierungsvorgang fort.',
	'VERSION_CANT_RETRIEVE'  => 'Die Versionsinformationen können nicht abgerufen werden...',

));

