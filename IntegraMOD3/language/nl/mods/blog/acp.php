<?php
/**
*
* @package phpBB3 User Blog
* @version $Id: acp.php 485 2008-08-15 23:33:57Z exreaction@gmail.com $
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
	'ACP_BLOG_CATEGORIES_EXPLAIN'			=> 'Hier kun je blogcategorieën toevoegen, bewerken en beheren.',
	'ACP_BLOG_PLUGINS_EXPLAIN'				=> 'Hier kun je plugins voor de User Blog Mod inschakelen, uitschakelen, installeren en verwijderen.<br /><br />Je kunt plugins ook omhoog of omlaag verplaatsen in de lijst om hun prioriteit te wijzigen (welke het eerst getoond worden).',
	'ALLOWED_IN_BLOG'						=> 'Toegestaan in gebruikersblogs',
	'ALLOW_IN_BLOG'							=> 'Toestaan in gebruikersblogs',

	'BLOG_ALWAYS_SHOW_URL'					=> 'Bloglink altijd in profiel tonen',
	'BLOG_ALWAYS_SHOW_URL_EXPLAIN'			=> 'Bij ‘Nee’ wordt de bloglink alleen in het profiel van een gebruiker getoond als deze een blogbericht heeft geplaatst.',
	'BLOG_ATTACHMENT_SETTINGS'				=> 'Bijlage-instellingen',
	'BLOG_ENABLE_ATTACHMENTS'				=> 'Bijlagen',
	'BLOG_ENABLE_ATTACHMENTS_EXPLAIN'		=> 'Schakel het volledige bijlagesysteem voor blogs en blogreacties in of uit',
	'BLOG_ENABLE_FEEDS'						=> 'RSS/ATOM/Javascript-feeds',
	'BLOG_ENABLE_RATINGS'					=> 'Blogbeoordelingen',
	'BLOG_ENABLE_RATINGS_EXPLAIN'			=> 'Schakel dit uit om geen beoordelingen voor blogs toe te staan.',
	'BLOG_ENABLE_SEARCH'					=> 'Zoeken',
	'BLOG_ENABLE_SEARCH_EXPLAIN'			=> 'Schakel het zoeksysteem voor de User Blog Mod in (dit staat los van het zoeksysteem van het forum).',
	'BLOG_ENABLE_SEO'						=> 'SEO-URL’s',
	'BLOG_ENABLE_SEO_EXPLAIN'				=> 'Hiervoor MOET mod_rewrite ingeschakeld zijn. Schakel dit uit als de blog-URL’s niet werken.',
	'BLOG_ENABLE_USER_PERMISSIONS'			=> 'Gebruikerspermissies',
	'BLOG_ENABLE_USER_PERMISSIONS_EXPLAIN'	=> 'Schakel het systeem voor gebruikerspermissies in, zodat gebruikers per blogbericht permissies kunnen instellen (voor gasten, geregistreerde gebruikers, vijanden en vrienden). Beheerders en moderators mogen blogs altijd bekijken en erop reageren.',
	'BLOG_ENABLE_ZEBRA'						=> 'Vrienden/vijanden-secties',
	'BLOG_ENABLE_ZEBRA_EXPLAIN'				=> 'Als je dit uitschakelt, kunnen gebruikers geen permissies instellen voor vrienden en vijanden die hun blog bekijken. Mogelijk worden ook enkele andere functies uitgeschakeld.',
	'BLOG_GUEST_CAPTCHA'					=> 'Gasten moeten een captcha invullen voordat ze iets plaatsen',
	'BLOG_INFORM'							=> 'Gebruikers die per privébericht op de hoogte worden gebracht van meldingen of goed te keuren berichten',
	'BLOG_INFORM_EXPLAIN'					=> 'Vul de user_id in van de gebruikers die een privébericht moeten ontvangen wanneer een blogbericht of reactie wordt gemeld, of nieuw is geplaatst en goedgekeurd moet worden. Scheid meerdere gebruikers met een komma, zonder spaties.',
	'BLOG_MAX_ATTACHMENTS'					=> 'Maximum aantal bijlagen per bericht',
	'BLOG_MAX_ATTACHMENTS_EXPLAIN'			=> 'Dit kan per gebruiker worden aangepast in de gebruikerspermissies.',
	'BLOG_MAX_RATING'						=> 'Hoogste blogbeoordeling',
	'BLOG_MAX_RATING_EXPLAIN'				=> 'De hoogste beoordeling die gegeven mag worden.',
	'BLOG_MESSAGE_FROM'						=> 'Afzender van berichten',
	'BLOG_MESSAGE_FROM_EXPLAIN'				=> 'De user_id van de gebruiker die als afzender van abonnements- en notificatieberichten wordt gebruikt. Als deze gebruiker niet bestaat, treden er fouten op.',
	'BLOG_MIN_RATING'						=> 'Laagste blogbeoordeling',
	'BLOG_MIN_RATING_EXPLAIN'				=> 'De laagste beoordeling die gegeven mag worden.',
	'BLOG_POST_VIEW_SETTINGS'				=> 'Instellingen voor het bekijken en plaatsen van blogs',
	'BLOG_QUICK_REPLY'						=> 'Snel reageren',
	'BLOG_QUICK_REPLY_EXPLAIN'				=> 'Toon het snelreactieveld bij het bekijken van een blog.',
	'BLOG_SETTINGS'							=> 'Instellingen gebruikersblogs',
	'BLOG_SETTINGS_EXPLAIN'					=> 'Hier kun je de instellingen voor de User Blog Mod aanpassen.',

	'CATEGORY_CREATED'						=> 'De categorie is aangemaakt!',
	'CATEGORY_DELETE'						=> 'Categorie verwijderen',
	'CATEGORY_DELETED'						=> 'De categorie is verwijderd!',
	'CATEGORY_DELETE_EXPLAIN'				=> 'Weet je zeker dat je deze categorie wilt verwijderen?',
	'CATEGORY_DESCRIPTION_EXPLAIN'			=> 'Beschrijving van waar de categorie voor bedoeld is.',
	'CATEGORY_EDIT_EXPLAIN'					=> 'Hier kun je de instellingen van de categorie wijzigen.',
	'CATEGORY_INDEX'						=> 'Categorieoverzicht',
	'CATEGORY_NAME_EMPTY'					=> 'Je moet een naam voor de categorie opgeven',
	'CATEGORY_PARENT'						=> 'Bovenliggende categorie',
	'CATEGORY_RULES_EXPLAIN'				=> 'Hier kun je regels invullen die boven de categorie worden getoond.',
	'CATEGORY_SETTINGS'						=> 'Categorie-instellingen',
	'CATEGORY_UPDATED'						=> 'De categorie is bijgewerkt!',
	'CLICK_CHECK_NEW_VERSION'				=> 'Klik %shier%s om te controleren of er een nieuwe versie van de User Blog Mod is',
	'CLICK_GET_NEW_VERSION'					=> 'Klik %shier%s om de nieuwste versie van de User Blog Mod te downloaden',
	'CLICK_UPDATE'							=> 'Klik %shier%s om de database voor de User Blog Mod bij te werken',
	'CONTINUE'								=> 'Doorgaan',
	'COPYRIGHT'								=> 'Copyright',
	'CREATE_CATEGORY'						=> 'Categorie aanmaken',

	'DATABASE_VERSION'						=> 'Databaseversie',
	'DEFAULT_TEXT_LIMIT'					=> 'Standaard tekstlimiet voor de hoofdpagina’s van de blogs',
	'DEFAULT_TEXT_LIMIT_EXPLAIN'			=> 'Tekst die langer is dan deze limiet wordt afgekapt (om het bericht in te korten)',
	'DELETE_SUBCATEGORIES'					=> 'Subcategorieën verwijderen',

	'EDIT_CATEGORY'							=> 'Categorie bewerken',
	'ENABLE_BLOG_CUSTOM_PROFILES'			=> 'Aangepaste profielvelden tonen op de pagina’s van de gebruikersblogs',
	'ENABLE_SUBSCRIPTIONS'					=> 'Gebruikers-/blogabonnementen',
	'ENABLE_SUBSCRIPTIONS_EXPLAIN'			=> 'Geregistreerde gebruikers kunnen zich abonneren op blogs of gebruikers en krijgen een melding wanneer daar een nieuw blogbericht of een nieuwe reactie wordt toegevoegd.',
	'ENABLE_USER_BLOG'						=> 'User Blog Mod',
	'ENABLE_USER_BLOG_EXPLAIN'				=> 'De onderdelen van de User Blog Mod in het beheerderspaneel en gebruikerspaneel blijven ingeschakeld zolang de mod geïnstalleerd is (tenzij je deze modules uitschakelt of verwijdert).',
	'ENABLE_USER_BLOG_PLUGINS'				=> 'Pluginsysteem',
	'ENABLE_USER_BLOG_PLUGINS_EXPLAIN'		=> 'Als je dit uitschakelt, worden alle geïnstalleerde plugins uitgeschakeld. Het onderdeel Plugins in het beheerderspaneel blijft wel zichtbaar.',

	'FILE_VERSION'							=> 'Bestandsversie',

	'INSTALLED_PLUGINS'						=> 'Geïnstalleerde plugins',

	'LATEST_VERSION'						=> 'Nieuwste versie',

	'MOVE_BLOGS_TO'							=> 'Blogs verplaatsen naar',
	'MOVE_SUBCATEGORIES_TO'					=> 'Subcategorieën verplaatsen naar',

	'NOT_ALLOWED_IN_BLOG'					=> 'Niet toegestaan in gebruikersblogs',
	'NO_DESTINATION_CATEGORY'				=> 'Geen doelcategorie',
	'NO_INSTALLED_PLUGINS'					=> 'Geen geïnstalleerde plugins',
	'NO_PARENT'								=> 'Geen bovenliggende categorie',
	'NO_UNINSTALLED_PLUGINS'				=> 'Geen niet-geïnstalleerde plugins',

	'OUTPUT_CPLINKS_BLOCK'					=> 'Bloglinks in het profiel tonen via aangepaste profielvelden',
	'OUTPUT_CPLINKS_BLOCK_EXPLAIN'			=> 'Bij ‘Nee’ wordt de link naar de blog in profielen niet via de aangepaste profielvelden getoond. Wil je de links dan toch tonen, dan moet je ze handmatig aan het template toevoegen.',

	'PARENT_NOT_EXIST'						=> 'De geselecteerde bovenliggende categorie bestaat niet.',
	'PLUGINS_DISABLED'						=> 'Plugins zijn uitgeschakeld.',
	'PLUGINS_NAME'							=> 'Pluginnaam',
	'PLUGIN_ACTIVATE'						=> 'Activeren',
	'PLUGIN_ALREADY_INSTALLED'				=> 'De geselecteerde plugin is al geïnstalleerd.',
	'PLUGIN_DEACTIVATE'						=> 'Deactiveren',
	'PLUGIN_INSTALL'						=> 'Installeren',
	'PLUGIN_NOT_EXIST'						=> 'De geselecteerde plugin bestaat niet.',
	'PLUGIN_NOT_INSTALLED'					=> 'De geselecteerde plugin is niet geïnstalleerd.',
	'PLUGIN_UNINSTALL'						=> 'Verwijderen',
	'PLUGIN_UNINSTALL_CONFIRM'				=> 'Weet je zeker dat je deze plugin wilt verwijderen?<br /><strong>Hiermee worden alle door deze mod toegevoegde gegevens uit de database verwijderd (alle opgeslagen gegevens gaan dus verloren)!</strong><br /><br />Om de plugin volledig te verwijderen, moet je de bijbehorende bestandswijzigingen handmatig ongedaan maken en de pluginbestanden verwijderen.',
	'PLUGIN_UPDATE'							=> 'Database bijwerken',

	'REMOVE_ALL_BLOGS'						=> 'Alleen de categorie verwijderen.',

	'SELECT_CATEGORY'						=> 'Categorie selecteren',

	'UNINSTALLED_PLUGINS'					=> 'Niet-geïnstalleerde plugins',
	'USER_TEXT_LIMIT'						=> 'Standaard tekstlimiet voor de blogpagina van een gebruiker',
	'USER_TEXT_LIMIT_EXPLAIN'				=> 'Zelfde als de standaard tekstlimiet, maar dan voor de blogpagina van één gebruiker',

	'VERSION'								=> 'Versie',
));
