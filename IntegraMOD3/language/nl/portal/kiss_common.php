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

	'ACP_FILE_BACKUP'		=> 'Bestanden back-uppen',
	'ACP_MINI'				=> 'Beheer',
	'ACP_SMALL'				=> 'ACP',
	'ACRO_1'				=> 'Stargate Portal (ook bekend als Kiss Portal), het oorspronkelijke phpBB3-portaal &copy; Michael O’Toole 2005-2011',
	'ACRO_2'				=> 'Kiss Portal Engine (Stargate Portal zonder franje)... &copy; Michael O’Toole 2011',
	'ACRO_3'				=> 'Waarschijnlijk de beste forumsoftware ooit...',
	'ADD_SMILIES'			=> 'Smilies toevoegen',

	'ALL_COMMON'			=> 'Alle algemene variabelen zijn nu beschikbaar voor alle blokcode',
	'ARRANGE_ON'			=> 'Blokken rangschikken',
	'ARRANGE_OFF'			=> 'Blokindeling opslaan',
	'ATTACH_SIG'			=> 'Je onderschrift toevoegen',

	'AUTO_LOGIN'			=> 'Automatisch aanmelden',
	'AUTOPLAY_OFF'			=> 'Automatisch afspelen staat uit...',
	'AUTOPLAY_ON'			=> 'Automatisch afspelen staat aan...',

	'BASIC_RULES' 			=> "<h2>Onze community wordt gemodereerd, maar moderators kunnen niet elke bijdrage onmiddellijk bekijken.<br>
                                Alle inhoud weerspiegelt de mening van de individuele auteurs, niet die van het forumteam of de eigenaars.<br>

                                Door deel te nemen ga je ermee akkoord geen beledigende, obscene, vulgaire, lasterlijke, hatelijke,
                                bedreigende, intimiderende of seksueel expliciete inhoud te plaatsen, evenals geen materiaal dat in strijd is
                                met toepasselijke wetgeving. Overtredingen kunnen leiden tot waarschuwingen, tijdelijke schorsing of permanente
                                verwijdering uit de community. IP‑adressen van berichten worden geregistreerd om deze regels te helpen handhaven.<br><br>

                                Je erkent dat het forumteam inhoud kan bewerken, verplaatsen of verwijderen, of discussies kan sluiten wanneer
                                dat nodig is om een veilige en constructieve omgeving te behouden. Informatie die je verstrekt tijdens de
                                registratie of het bijwerken van je profiel kan in onze database worden opgeslagen. Hoewel we je persoonlijke
                                gegevens niet zonder jouw toestemming delen, is geen enkel online systeem volledig beschermd tegen
                                beveiligingsinbreuken.<br><br>

                                Dit forum gebruikt cookies om je browse‑ervaring te verbeteren. Cookies bevatten geen persoonlijke informatie
                                die je hebt verstrekt; ze helpen alleen bij het bewaren van sessiegegevens en voorkeuren. Je e‑mailadres wordt
                                gebruikt voor accountverificatie, wachtwoordherstel en optionele meldingen over activiteit in onderwerpen die
                                je volgt.<br><br>

                                De communityrichtlijnen kunnen periodiek worden bijgewerkt. Controleer ze regelmatig om op de hoogte te blijven.</h2>",


	'BASIC_RULES_HEADER'	=> 'Regels van de site.',
	'BBCODE_ST_HELP'		=> 'Doorhalen: [strike]tekst[/strike]', // More BBCodes
	'BB_CODE_LINK'					=> '<img scr="./images/bbcode/link.png" />',

	'BLOCK_BOT_TRACKER'			=> 'Kiss Portal Bottracker',
	'BLOCK_CALENDAR'			=> 'Kiss Portal Kalender',
	'BLOCK_CATEGORIES'			=> 'Kiss Portal Categorieën',
	'BLOCK_CACHE_TIME_HEAD'		=> 'Cachetijd van blokken',
	'BLOCK_CACHE_TIME'			=> 'Standaard cachetijd van blokken.',
	'BLOCK_CACHE_TIME_EXPLAIN'	=> 'Wordt gebruikt als er geen cachetijd is ingesteld (normaal 600).',
	'BLOCK_CLOCK'				=> 'Kiss Portal Klok',
	'BLOCK_CLOUD'				=> 'Kiss Portal Cloud 9',
	'BLOCK_CURRENTLY_DISABLED'	=> 'Blok uitgeschakeld!',
	'BLOCK_DEV_STATUS'			=> 'Kiss Portal Ontwikkelingsstatus',
	'BLOCK_IRC'					=> 'Kiss Portal IRC',
	'BLOCK_LAYOUT_RESET'		=> 'Alle blokindelingen van gebruikers zijn gewist...',
	'BLOCK_MP3'					=> 'Kiss Portal MP3',
	'BLOCK_PORTAL_STATUS'		=> 'Kiss Portal Status',
	'BLOCK_RECENT_TOPICS'		=> 'Kiss Portal Recente onderwerpen',
	'BLOCK_RSS_FEED'			=> 'Kiss Portal RSS-feeds',
	'BLOCK_STATS'				=> 'Kiss Portal Statistieken',
	'BLOCK_TOP_POSTERS'			=> 'Kiss Portal Actiefste schrijvers',
	'BLOCK_TOP_TOPICS'			=> 'Kiss Portal Toponderwerpen',
	'BLOCK_WEB_PAGES'			=> 'Kiss Portal Webpagina’s',
	'BLOCK_WEB_TEAM'			=> 'Kiss Portal Webteam',

	'BOARD_DEFAULT_STYLE'   => 'Standaardstijl',
	'CHAT_LINK'				=> 'Online chat',
	'CLICK_TO_ENLARGE'		=> 'Klik om te vergroten',
	'CLICK_TO_EXPAND'		=> 'Klik om uit/in te klappen',
	'CLOSE_VIDEO'			=> 'Video sluiten',

	'COLOR_DARK_RED' 		=> 'Donkerrood',
	'COLOR_RED' 			=> 'Rood',
	'COLOR_ORANGE' 			=> 'Oranje',
	'COLOR_BROWN' 			=> 'Bruin',
	'COLOR_YELLOW' 			=> 'Geel',
	'COLOR_GREEN' 			=> 'Groen',
	'COLOR_OLIVE' 			=> 'Olijfgroen',
	'COLOR_CYAN' 			=> 'Cyaan',
	'COLOR_BLUE' 			=> 'Blauw',
	'COLOR_DARK_BLUE' 		=> 'Donkerblauw',
	'COLOR_INDIGO' 			=> 'Indigo',
	'COLOR_VIOLET' 			=> 'Violet',
	'COLOR_WHITE' 			=> 'Wit',
	'COLOR_BLACK' 			=> 'Zwart',

	'COPY_RIGHT_BOTTOM'				=> 'Ondersteuningssite & partners',
	'COULD_NOT_ADD_BLOCK'			=> 'Fout! Het blok kon niet worden toegevoegd!',
	'COULD_NOT_EDIT_BLOCK'			=> 'Fout! Het blok kon niet worden bewerkt',
	'COULD_NOT_RETRIEVE_BLOCK'		=> 'Fout! De blokgegevens konden niet worden opgehaald',
	'COULD_NOT_REINDEX_BLOCKS'		=> 'Fout! De blokken konden niet opnieuw worden geïndexeerd',
	'COULD_NOT_REINDEX_MENUS'		=> 'Fout! De menu’s konden niet opnieuw worden geïndexeerd',
	'COULD_NOT_QUERY_K_MODULES'		=> 'Fout! De portaaltabel k_modules kon niet worden opgevraagd',
	'COULD_NOT_UPDATE_K_MODULES'	=> 'Fout! De tabel k_modules kon niet worden bijgewerkt',
	'COULD_NOT_RESET_BLOCKS'        => 'Fout! De blokposities konden niet worden hersteld',
	'CURRENT_STYLE'			=> 'Informatie over de huidige stijl',
	'CURRENTLY_DISABLED'	=> 'De code is uitgeschakeld in afwachting van updates',

	'DISABLE_BBCODE'		=> 'BBCode uitschakelen',
	'DISABLE_MAGIC_URL'		=> 'URL’s niet automatisch omzetten',
	'DISABLE_SMILIES'		=> 'Smilies uitschakelen',
	'DONT_HAVE_ACCOUNT' 	=> 'We zijn een vrije en open<br />community, iedereen is welkom.<br />',

	'ERROR_PORTAL_MODULE'			=> 'Fout! De informatie over de portaalmodules kon niet worden opgevraagd: ',
	'ERROR_PORTAL_ANNOUNCE'			=> 'Fout! De mededelingen konden niet worden opgevraagd',
	'ERROR_PORTAL_BLOCKS'			=> 'Fout! De blokgegevens konden niet worden opgehaald',
	'ERROR_PORTAL_CLOUD'			=> 'Fout! De cloudgegevens konden niet worden opgehaald',
	'ERROR_PORTAL_CONFIG'			=> 'Fout! De configuratiegegevens van het portaal konden niet worden opgehaald',
	'ERROR_PORTAL_FORUMS'			=> 'Fout! De foruminformatie kon niet worden opgevraagd',
	'ERROR_PORTAL_HTTP'				=> 'Fout! De HTTP-verwijzingsgegevens konden niet worden opgehaald',
	'ERROR_PORTAL_HTTP_DELETE'		=> 'Fout! De HTTP-verwijzingen konden niet worden verwijderd',
	'ERROR_PORTAL_HTTP_QUERY'		=> 'Fout! De HTTP-verwijzingen konden niet worden opgevraagd',
	'ERROR_FORUM_INFO'				=> 'Fout! De foruminformatie kon niet worden opgevraagd',
	'ERROR_PORTAL_MENUS'			=> 'Fout! De informatie over de portaalmenu’s kon niet worden opgevraagd ',
	'ERROR_PORTAL_MODULE'			=> 'Fout! De informatie over de portaalmodules kon niet worden opgevraagd: ',
	'ERROR_PORTAL_NEWS'				=> 'Fout! De nieuwsgegevens konden niet worden opgevraagd',
	'ERROR_PORTAL_QUOTES'			=> 'Fout! De portaalcitaten konden niet worden opgevraagd',
	'ERROR_PORTAL_RECENT_TOPICS'	=> 'Fout! De recente onderwerpen konden niet worden opgevraagd',
	'ERROR_PORTAL_STATUS'			=> 'Fout! Fout in de statustabel van het portaal.',
	'ERROR_PORTAL_STYLE_SELECT'		=> 'Fout! Stijlkeuze',
	'ERROR_PORTAL_STYLE_STATUS'		=> 'Fout! De statusinformatie van de stijlen kon niet worden opgevraagd',
	'ERROR_PORTAL_VIDEO'			=> 'Fout! Portaaltabel met YouTube-video’s',
	'ERROR_PORTAL_SUB_MENU'			=> 'Fout! De informatie over de portaalsubmenu’s kon niet worden opgevraagd',
	'ERROR_PORTAL_LINKS_MENU'		=> 'Fout! De informatie over de linkmenu’s van het portaal kon niet worden opgevraagd',
	'ERROR_PORTAL_WEB_TABLE'		=> 'Fout! Webtabel van het portaal',
	'ERROR_PORTAL_WELCOME'			=> 'Fout! De berichten (welkom enz.) konden niet worden opgevraagd',
	'ERROR_PORTAL_WORDS'			=> 'Fout! Woordentabel...',
	'ERROR_SMILIES_DATA'			=> 'Fout! De smiliegegevens konden niet worden opgehaald',
	'ERROR_USER_TABLE'				=> 'Fout! De gegevens van de gebruikerstabel konden niet worden opgehaald',
	'EXAMPLE_CODE'					=> 'Voorbeeldcode hier',


	'FLASH_IS_OFF'			=> '[flash] staat <em>UIT</em>',
	'FLASH_IS_ON'			=> '[flash] staat <em>AAN</em>',
	'FLOOD_ERROR'			=> 'Je kunt niet zo snel na je vorige bericht opnieuw een bericht plaatsen.',
	'FORUM_INDEX'			=> 'Forum',
	'FORUM_IMAGES_EXPLAIN'	=> 'Forumpictogrammen',
	'FM_RADIO'				=> 'FM-radio in pop-up',
	'FONT_COLOR'			=> 'Letterkleur',
	'FONT_HUGE'				=> 'Enorm',
	'FONT_LARGE'			=> 'Groot',
	'FONT_NORMAL'			=> 'Normaal',
	'FONT_SIZE'				=> 'Lettergrootte',
	'FONT_SMALL'			=> 'Klein',
	'FONT_TINY'				=> 'Heel klein',

	'FORUM_PORTAL'			=> 'Portaal',
	'FORUM_RULES'			=> 'Forumregels',
	'FULL_SEARCH'			=> 'Volledig zoeken: ',

	'GOTO_BOTTOM_IMG' 	=> 'Naar beneden',
	'GOTO_DEV_SITE'		=> 'Naar de ontwikkelsite',
	'GOTO_TOP_IMG' 		=> 'Naar boven',


	'HIDE_BLOCKS'	=> 'Blokken verbergen*',
	'HTTP_HOST'		=> 'Host',

	'ICON_ANNOUNCEMENT'			=> 'Mededeling',
	'ICONS_EXPLAIN'         	=> 'Uitleg van pictogrammen',
	'ICON_ANNOUNCEMENT_UNREAD'	=> 'Ongelezen mededeling',
	'IN_HOUSE_DESIGNS'			=> 'Eigen ontwerpen',

	'INDEX_OF_FORUMS'		=> 'Overzicht van forums',


	'IRC_TITLE'				=> 'Stargate Portal IRC-pop-up',

	'K_QUICK_REPLY'			=> 'Eenvoudig Kiss-snelantwoord',
	'K_RECENT_SEARCH_DAYS'	=> 'Aantal dagen doorzoeken: ',
	'LOCAL_TIME'			=> 'Lokale tijd',


	'LINKS_FORUM'			=> 'Een link insturen',
	'LINKS_FORUM_REQU'		=> 'Plaats je verzoek hier... goedkeuring vereist... je moet een forum aanmaken voor ingestuurde links!',
	'LOG_ME_IN_SHORT'   	=> 'Aangemeld blijven',
	'LOGOUT_REDIRECT_P'		=> 'Je bent afgemeld... terug naar het portaal',

	'MAKE_PERMANENT'			=> 'Als dit is aangevinkt, wordt de gekozen stijl je standaardstijl!',

	'MEMBER_INFO'				=> 'Ledeninformatie',
	'MERITS'					=> 'Verdiensten',
	'MESSAGE_BODY_EXPLAIN'		=> 'Typ hier je bericht...',
	'MINI_SAMPLE_1'				=> 'Dit blok is geschreven met de MiniMod-module... Er waren geen database-items of SQL-query’s nodig. Alleen geïnstalleerde stijlen worden hier weergegeven... Het blok is alleen bedoeld voor stargatestyles... Wie deze code wil gebruiken, moet het aan Mitch vragen.',
	'MISSING_BLOCK_DATA'		=> 'Je hebt niet alle vereiste gegevens ingevuld!',
	'MISSING_FILES'				=> ' fout:<br /><br />Bestand %1$s of <br />bestand %2$s bestaat niet of is leeg.',
	'MISSING_FILE_OR_FOLDER'	=> 'Ontbrekend bestand/ontbrekende map: %s',
	'MORE_SMILIES'				=> 'Meer smilies bekijken',

	'MP3_POPUP'			=> 'Pop-upspeler',
	'MP3_PLAYER'		=> 'SGP MP3-speler',


	'NEWS_BREAKING'		=> 'Laatste nieuws... ',
	'NEWS_FLASH_GLOBAL'	=> 'Algemene nieuwsflits... ',
	'NEWS_FLASH_LOCAL'	=> 'Lokale nieuwsflits... ',
	'NO_ADMINS'			=> 'Geen beheerders toegewezen.',
	'NO_ANNOUNCEMENTS'	=> 'Geen actuele mededelingen',
	'NO_BLOCK_ID'		=> 'Ontbrekende ID?',
	'NO_BOT_DATA'		=> 'Geen botgegevens om weer te geven',
	'NO_COMMENTS'		=> 'Geen reacties om weer te geven.',
	'NO_ID_GIVEN'		=> 'Geen ID opgegeven<br />',
	'NO_LANG_VALUE'		=> 'Ontbrekende taalwaarde',
	'NO_MODS'			=> 'Geen moderators toegewezen.',
	'NO_MENU'			=> 'Geen menu-item ingesteld',
	'NO_NEWS'           => 'Geen nieuws vandaag',
	'NO_TEAMS'			=> 'Geen teams geselecteerd!<br />Toe te voegen via<br /> ACP > PORTAAL > BLOKKEN (variabelen van het teamblok)',
	'NO_TOP_TOPICS'		=> 'Geen actieve onderwerpen',
	'NO_POLL'			=> 'Geen peiling geselecteerd',
	'NO_RECENT_TOPICS'	=> ' Geen recente onderwerpen om weer te geven',
	'NO_SEARCH'			=> 'Je mag de zoekfunctie helaas niet gebruiken.',
	'NO_SEARCHS'		=> 'Geen woorden gevonden.',
	'NO_UNRESOLVED'		=> 'Geen fouten te melden...',
	'NO_VIEW_USERS_R'	=> 'Je bent niet gemachtigd om de lijst met online gebruikers te bekijken.',
	'NO_VIEW_USERS_A'	=> 'Om de onlinelijst te bekijken moet je geregistreerd en aangemeld zijn.',

	'NOT_PROCESSED_FOR_PAGE'	=> 'Niet verwerkt voor deze pagina',
	'NUMBER_OF_FORUMS'			=> 'Aantal forums',

	'OF_TYPE'				=> ' van type: ',

	'ONLINE_USERS'			=> 'Gebruikers online',
	'ONLINE_USERS_SHOW'		=> '[ Onlinelijst bekijken ]',


	'PERFORMED_BY'			=> 'Uitgevoerd door',
	'PLURAL'				=> 'S',
	'POSTED_BY'				=> 'Geplaatst door',
	'POST_COMMENTS'			=> 'Reacties plaatsen',
	'POSTERS_COMMENT'		=> 'Reacties van %1$s: %2$s.',
	'PORTAL_DEVELOPMENT'	=> 'Portaalontwikkeling',
	'PHP_SUPPORT_SITES' 	=> 'Ondersteuningssites voor PHP',

	'POST_BY_AUTHOR'		=> 'Auteur:',
	'POST_NEWS_UNREAD'		=> 'Ongelezen nieuws',
	'POSTED_MINE'			=> 'Mijn berichten',
	'POST_BY_POSTER'		=> 'door',
	'PORTED_BY'				=> 'Overgezet door',
	'PORTAL_DEBUG_QUERIES'	=> 'Q = %d, C = %d, T = %d',
	'PORTAL_DEBUG_RUNTOT'	=> 'Lopend: %d',

	'POST_IMG'				=> 'Bericht',
	'POST_NEWS'				=> 'Nieuws',
	'POST_NEWS_GLOBAL'		=> 'Algemeen nieuws',
	'POST_NEW_IMG'			=> 'Nieuw bericht',
	'POST_NEW_HOT_IMG'		=> 'Nieuw populair bericht',
	'POST_LOCKED_IMG'		=> 'Gesloten bericht',
	'PRINT_IT'				=> 'Afdrukken',
	'PROFILE_SMALL'			=> 'UCP',
	'POST_ANNOUNCEMENT_NEW'	=> 'Nieuwe mededeling',
	'POST_ANNOUNCEMENT'		=> 'Mededeling',
	'POSTED_BY'				=> 'Geplaatst door',
	'PORTED_STYLES'			=> 'Overgezette stijlen',
	'POST_IMAGES_EXPLAIN'	=> 'Berichtpictogrammen',
	'POLL_BLOCK'			=> 'Peilingblok',
	'PROFILE_SMALL'			=> 'UCP',

	'QUICK_STATISTICS'		=> 'Sitestatistieken',
	'QUICK_REPLY'			=> 'Snel antwoorden',
	'QUICK_REPLY_NO'		=> 'Snel antwoorden verbergen',

	'UCF_MOD'					=> 'Voor deze mod is een geldige locatie vereist',
	'UCP_SMALL'					=> 'UCP',

	'UPDATING'					=> 'Bezig met verwerken...',
	'UNDER_CONSTRUCTION'		=> 'In aanbouw...',

	'UPLOAD_LINK'				=> 'Link plaatsen',

	'USED_BY'					=> '%d gebruiker%s, gebruik%s deze stijl',
	'USERS_CURRENT_STYLE'		=> 'Je huidige stijl is',
	'USER_COUNTRY_FLAG'			=> 'Landvlag',
	'USER_COUNTRY_FLAG_EXPLAIN'	=> 'Voor de volledige mod zijn de <strong>locatie</strong>gegevens hierboven nodig (Google Map).',
	'USER_REAL_NAME'			=> 'Echte naam',
	'USER_REAL_NAME_EXPLAIN'	=> 'Voornaam van de gebruiker',
	'USERS_STYLE'				=> 'Huidige stijl',
	'RAND_BANNER'			=> 'Willekeurige banner van het portaal',

	'READ_ARTICLE'			=> 'Volledig artikel lezen',
	'READ_FULL'				=> 'Volledig bericht lezen',
	'RECENT_TOPICS'			=> 'Recente onderwerpen',
	'RECENT_REPLY'			=> 'Laatste reactie bekijken...',
	'REGISTRATION'       	=> '<b>Klik hier om je te registreren</b>',
	'RE-INDEXING BLOCKS'	=> 'Let op! Indexeer de blokken opnieuw (dit is normaal onderhoud wanneer de blokken niet meer op volgorde staan)',
	'RETURN_INDEX'			=> '%s Terug naar de portaalpagina%s',
	'RETURN_PORTAL'			=> '%s Terug naar de portaalpagina%s',
	'SEARCH_OPTION'					=> 'Zoekoptie',
	'SEARCH_ACTIVE_TOPICS_SMALL'	=> 'Actieve onderwerpen!',
	'SEARCH_DAYS'					=> 'Aantal dagen doorzoeken: ',
	'SEARCH_NEW_SMALL'				=> 'Nieuwe berichten!',
	'SEARCH_SELF_SMALL'				=> 'Jouw berichten!',
	'SEARCH_UNANSWERED_SMALL'		=> 'Onbeantwoorde berichten!',
	'SCROLLING_BLOCKS_DISABLED'	=> 'Scrollende blokken zijn uitgeschakeld tijdens het rangschikken van blokken',
	'SELECT_STYLE_EXPLAINED'	=> '<br /><strong>Legenda van de keuzelijst</strong><br /><span class="green"><strong>Uitgebracht</strong></span><br /><span class="orange"><strong>RC-stijl</strong></span><br /><span class="gray"><strong>Bètastijl</strong></span><br /><span class="red"><strong>Alfastijl</strong></span><hr />',
	'SGP_IN_DEVELOPMENT'		=> 'YouTube-webpagina’s van Stargate-Portal (in ontwikkeling)',
	'SGP_IRC_POPUP'				=> 'Stargate Portal IRC-pop-up',
	'SGP_REFRESH_ALL'			=> 'SGP Refresh All - versie',
	'SGP_TOOLS'					=> 'Stargate-hulpmiddelen',
	'SGP_STYLE_ERROR_10'		=> 'De stijloptie wordt momenteel niet gebruikt op webpagina’s... Verwijder deze uit de adresbalk en druk op Enter om door te gaan...',
	'SGP_SUPPORTING'			=> 'Stargate Portal &bull; Ondersteunt community’s wereldwijd',
	'SHOW_BLOCKS'				=> 'Blokken tonen*',
	'SHOWHIDE'					=> 'Tonen / Verbergen',
	'SHOW_ALL'					=> 'Alle mededelingen tonen',
	'SHOWHIDE_BABEL'			=> 'Babel Fish-vertalingen tonen/verbergen',
	'SHOWHIDE_GOOGLE'			=> 'Google-vertalingen tonen/verbergen',
	'SHOWHIDE_LIVE'				=> 'Windows Live-vertalingen tonen/verbergen',
	'SITE_LINK_TXT_EXPLAIN'		=> 'De onderstaande HTML-code bevat alles wat nodig is om naar <strong>%s</strong> te linken. Voeg deze gerust toe aan je site.<br /><br />',
	'SITE_LINK_TXT_EXPLAIN2' 	=> 'Deze code geeft:',
	'SITE_NAME'					=> 'phpbbireland',
	'SITE_SURVEY'				=> 'Site-enquête',
	'SOMETHING_WENT_WRONG'		=> 'Er is een fout opgetreden, dit zou niet mogen gebeuren... Controleer de code op de aangegeven regel: ',
	'STYLE_USERS'				=> 'Stijl gebruikt door %d gebruiker%s',
	'STYLE_SELECT_ALLOW'		=> 'Wijzigen van stijl toestaan',
	'STYLE_SELECT_DISABLED'		=> 'Wisselen van stijl is uitgeschakeld',
	'STYLEREG'					=> 'Je moet aangemeld zijn om van stijl te wisselen',
	'SUBMITTED_BY'				=> 'Ingestuurd door',
	'SUBMIT_LINK'				=> 'Link insturen',
	'SUBMITTED_BY'				=> 'Ingestuurd door',
	'SWPYVL'					=> 'Stargate-webpagina’s: links naar YouTube-video’s',

	'TEAM_MAX_COUNT'			=> '(beperkt tot: %s per team)',
	'TEMPORARILY_HIDE_BLOCKS'	=> 'Blokken tijdelijk verbergen',
	'THEME_INFO'				=> 'Thema-informatie',
	'THEME_NEWS_UPDATES'		=> 'Themanieuws & updates',
	'THE_COLLECTIVE'			=> 'Het collectief',
	'THIS_MEANS_YOU'			=> 'jij ;-)',
	'TIME_BEING'				=> 'Gebruik voorlopig de vernieuwing in het ACP...',
	'TIMEX'						=> 'Tijd %s',

	'TITLE_LEGEND'				=> 'Titellegenda',
	'T_LIMITS'					=> 'Limiet: ',
	'TO_DAY'					=> 'Datum: %s',
	'TOOLS_ON'					=> 'Portaalhulpmiddelen',
	'TOOLS_OFF'					=> 'Wijzigingen opslaan',
	'TOPICS_PER_FORUM_DISPLAY'	=> ' onderwerpen per forum &bull; Weergave: ',
	'TOTAL_LANGUAGES'			=> 'Totaal aantal beschikbare talen',
	'TOTAL_STYLES'				=> 'Totaal aantal beschikbare stijlen',

	'UNDER_CONSTRUCTION'	=> "<strong>De opgevraagde pagina is momenteel in aanbouw...</strong><br /><br />Gebruik de knop ‘Terug’ om naar de vorige pagina terug te keren.",

	'VIDEO_COMMENTS'		=> 'Reacties',
	'VIDEO_POSTER'			=> 'Geplaatst door',
	'VIDEO_WHO'				=> 'Artiest',
	'VIEW_COMMENTS'			=> 'Reacties bekijken',
	'VIEW_FULL_ARTICLE'		=> 'Volledig artikel lezen',
	'VIEW_NEXT_MONTH'		=> 'Volgende maand bekijken',
	'VIEW_PREVIOUS_MONTH'	=> 'Vorige maand bekijken',
	'VIEW_POSTS'			=> 'Berichten bekijken',
	'VIEW_TOPIC_NEWS'		=> 'Nieuws: ',

	'WARNINGIMG_COPYRIGHT'			=> 'Geen copyrightinformatie',
	'WARNING_LOGIN_STYLE_SELECT'	=> 'Meld je aan om het blok voor stijlkeuze te gebruiken',
	'WARNINGIMG_DIR'				=> 'Controleer of je de afbeeldingenmap hebt toegevoegd!',
	'WEB_PAGE'						=> 'Webpagina',
	'WEB_PAGE_EXAMPLES_1'			=> 'Voorbeelden van webpagina’s:',
	'WEB_PAGE_EXAMPLES_2'			=> 'Deze pagina’s dienen alleen als voorbeeld, niet alle links werken...<br />',

	'WIDE2'					=> 'Stijlbreedte (100%)',
	'WIDE_VERSION'			=> 'Brede versie',

	// Use this version to display debug info //
	//'WELCOME_MESSAGE'	=> "Welcome back [you]...<br /><br /><strong>{SITENAME} </strong> is powered by <strong>IntegraMOD</strong> {IMOD_VERSION} and <strong> the Kiss Portal Engine </strong>{PORTAL_VERSION}."

	// Translators don’t edit "[you]" in next line, it's code... //
	'WELCOME_MESSAGE'	=> "Welkom terug [you]...<br /><br /><strong>{SITENAME} </strong> wordt mogelijk gemaakt door <strong>IntegraMOD</strong> en <strong> de Kiss Portal Engine </strong>.",
	'WELCOME_TO_MOD'	=> 'Welkom bij',

	'YOUTUBE'				=> 'YouTube',
	'YOUTUBE_PAGE'			=> 'YouTube-pagina',
	'YOUTUBE_LINK_LIMIT'	=> 'Aantal weer te geven video’s (0 = geen limiet)',
	'YOUTUBE_LIMIT'			=> 'beperkt tot %d video’s',
));
//- stargate aka Kiss portal engine lang definitions -//

// optional style width
$lang = array_merge($lang, array(
	'ALT_WIDTH'				=> 'Alternatieve breedte',
	'DEFAULT_WIDTH'			=> 'Standaardbreedte',
	'UCP_K_INFO_WIDTH_NO'	=> 'Let op: deze optie is niet in alle stijlen beschikbaar...',
));

// one word and common short terms //
$lang = array_merge($lang, array(
	'ACP'              => 'Beheerderspaneel',
	'ACRONYMS'         => 'Afkortingen',
	'ADVANCED_SEARCH'  => 'Uitgebreid zoeken',
	'ALBUM'            => 'Album',
	'ANNOUNCEMENTS'    => 'Mededelingen',
	'AUTHOR'           => 'Auteur',
	'BEGIN'            => 'BEGIN',
	'BIRTHDAY'         => 'Verjaardag',
	'BOOKS'            => 'Boeken',
	'BOOKMARKS'        => 'Bladwijzers',
	'BLOCK'            => 'Blok',
	'BLOCK_DISABLE'    => '<b>Blok ingeschakeld</b>',
	'BLOCK_ENABLE'     => '<b>Blok uitgeschakeld</b>',
	'BLOG'             => 'Blog',
	'BOOKMARK_OFF'     => 'Bladwijzer verwijderen',
	'BOOKMARK_ON'      => 'Bladwijzer toevoegen',
	'BOOKMARKS'        => 'Bladwijzers',
	'BOTTOM'           => 'Onderaan',
	'BY'               => 'Door',
	'CALENDAR'         => 'Kalender',
	'CATEGORIES'       => 'Categorieën',
	'CATEGORY'         => 'Categorie',
	'CHAT'             => 'Chat',
	'CLOCK'            => 'Klok',
	'COMMENT'          => 'Reactie',
	'COMMENTS'         => 'Reacties',
	'COUNT'            => 'Aantal',
	'CURRENT_VERSION'  => 'Huidige versie',
	'DESIGNED_BY'      => 'Ontworpen door',
	'DEV_VERSION'      => 'Versie (RC)',
	'DISABLE'          => 'Uitschakelen',
	'DISABLED'         => 'Uitgeschakeld',
	'DOWNLOADS'        => 'Downloads',
	'EDITED'           => 'Bewerkt*',
	'END'              => 'EINDE',
	'ENABLE'           => 'Inschakelen',
	'FEED'             => 'Feed',
	'FIRST_VISIT'      => 'Eerste bezoek',
	'FLAG'             => 'Vlag',
	'FORUM'            => 'Forum',
	'FOUND'            => 'Gevonden: ',
	'GALLERY'          => 'Galerij',
	'HIDE'             => 'Verbergen',
	'HITS'             => 'Hits',
	'HOME'             => 'Home',
	'HOST'             => 'Host',
	'INFO'             => 'Info',
	'IN_PROGRESS'      => 'Bezig',
	'INTRODUCTION'     => 'Inleiding',
	'IRC'              => 'IRC',
	'LATEST_VERSION'   => 'Nieuwste versie',
	'LEFT'             => 'Links',
	'LIMITS'           => 'Limieten',
	'LINE'             => 'regel ',
	'LINKS'            => 'Links',
	'MEMBERS'          => 'Leden',
	'MOVE'             => 'Verplaatsen',
	'NAME'             => 'Naam',
	'NARROW'           => 'Smal',
	'NEWS'             => 'Nieuws',
	'NONE_FOUND'       => 'Niets gevonden.',
	'NORMAL'           => 'Normaal',
	'NOT_INSTALLED'    => 'Niet geïnstalleerd',
	'NOT_SET'          => 'Niet ingesteld',
	'ON'               => 'op',
	'OPTION'           => 'Optie',
	'ORDER'            => 'Volgorde',
	'PLEASE_CONFIRM'   => 'Graag bevestigen.',
	'PERMANENT'        => 'Mijn keuze opslaan:',
	'PICTURES'         => 'Afbeeldingen',
	'PORTAL'           => 'Portaal',
	'PERCENT'          => 'Procent',
	'POSTER'           => 'Schrijver',
	'PROGRESS'         => 'Voortgang',
	'PROGRESS_BAR'     => 'voortgangsbalk',
	'RATING'           => 'Waardering',
	'REPORT_INSTALLED' => 'De mod is al geïnstalleerd',
	'RESET_FEED'       => 'Herstellen',
	'REVERT'           => 'Standaard herstellen',
	'RIGHT'            => 'Rechts',
	'ROWS'             => 'rijen',
	'RSS'              => 'RSS',
	'SECONDS'          => 'seconden',
	'SELECT_MOD'       => 'Geselecteerde mod',
	'SELECT_LANG'      => 'Taal kiezen',
	'SHOW'             => 'Tonen',
	'SHOWN'            => 'weergegeven.',
	'SMILIES'          => 'Smilies',
	'SORT'             => 'Sorteren',
	'SORT_ASCENDING'   => 'Oplopend',
	'SORT_DESCENDING'  => 'Aflopend',
	'STAFF'            => 'Medewerkers',
	'STATISTICS'       => 'Statistieken',
	'STATUS'           => 'Status',
	'STICKY'           => 'Sticky',
	'STYLE'            => 'Stijl',
	'SUPPORT'          => 'Ondersteuning',
	'TEAM'             => 'Team',
	'THE_TEAM'         => 'Het team',
	'TITLE'            => 'Titel',
	'TRANSLATE'        => 'Vertalen',
	'UCP'              => 'Gebruikerspaneel',
	'UNRESOLVED'       => 'Onopgelost',
	'URL'              => 'URL',
	'UPLOAD'           => 'Uploaden',
	'UPDATED'          => 'Bijgewerkt ',
	'USER_INFO'        => 'Gebruikersinformatie',
	'VERSION'          => 'Versie',
	'VIEW'             => 'Bekijken',
	'WELCOME'          => 'Welkom',
	'WELCOME_SITE'     => 'Welkom op %s',
	'WIDE'             => 'Breed',
	'WIDTH'            => 'Breedte',
	'YEARS'            => 'jaar.',

	// for version checking //
	'VERSION_CHECK'          => 'Versiecontrole',
	'VERSION_CHECK_EXPLAIN'  => 'Controleert of de versie van de mod die je gebruikt actueel is.',
	'VERSION_OUT_OF_DATE'    => 'Je versie van de mod is niet actueel. Ga verder met het updateproces.',
	'VERSION_CANT_RETRIEVE'  => 'De versie-informatie kan niet worden opgehaald...',

));

?>