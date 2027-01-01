<?php
/**
*
* @package phpBB3 User Blog
* @version $Id: setup.php 485 2008-08-15 23:33:57Z exreaction@gmail.com $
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
	'ALREADY_INSTALLED'				=> 'Je hebt de User Blog Mod al geïnstalleerd.<br /><br />Klik %shier%s om terug te keren naar de hoofdpagina van de blogs.',
	'ALREADY_UPDATED'				=> 'Je gebruikt de nieuwste versie van de User Blog Mod.<br /><br />Klik %shier%s om terug te keren naar de hoofdpagina van de blogs.',

	'BACKUP_NOTICE'					=> 'Maak een back-up van ALLE gegevens van BEIDE forums VOORDAT je met de upgrade begint. Als er tijdens de upgrade iets misgaat en je geen back-up hebt, kun je alles kwijtraken.',

	'CLEANUP'						=> 'Opschonen',
	'CLEANUP_COMPLETE'				=> 'De tabellen zijn opgeschoond.',
	'CONVERTED_BLOG_IDS_MISSING'	=> 'De geconverteerde blog-ID’s ontbreken in de cache. Zet je back-up terug in de database en probeer de upgrade opnieuw.',
	'CONVERT_COMPLETE'				=> 'De conversie is voltooid.',
	'CONVERT_FOES'					=> 'Vijanden converteren',
	'CONVERT_FOES_EXPLAIN'			=> 'Converteert de gebruikers in weblog_blocked naar vijanden.',
	'CONVERT_FRIENDS'				=> 'Vrienden converteren',
	'CONVERT_FRIENDS_EXPLAIN'		=> 'Converteert de gebruikers in weblog_friends naar vrienden.',

	'DB_TABLE_NOT_EXIST'			=> 'De tabel %s ontbreekt in de geselecteerde database.',

	'FINAL'							=> 'Afronden',

	'INDEX_COMPLETE'				=> 'De blogs en reacties zijn geïndexeerd voor het zoeksysteem.',
	'INSTALL_BLOG_DB'				=> 'User Blog Mod installeren',
	'INSTALL_BLOG_DB_CONFIRM'		=> 'Ben je klaar om het databasegedeelte van deze mod te installeren?',
	'INSTALL_BLOG_DB_FAIL'			=> 'De installatie van de User Blog Mod is mislukt.<br />Meld de volgende fouten aan EXreaction:<br />',
	'INSTALL_BLOG_DB_SUCCESS'		=> 'Je hebt het databasegedeelte van de User Blog Mod geïnstalleerd.<br /><br />Klik %shier%s om terug te keren naar de hoofdpagina van de gebruikersblogs.',

	'LIMIT_EXPLAIN'					=> 'Aantal items dat per keer wordt verwerkt. Als je dit te hoog instelt, moet je de upgrade misschien helemaal opnieuw doen. Hoe lager de waarde, hoe langer de upgrade duurt.',
	'LIMIT_INCORRECT'				=> 'Je moet een limiet van minstens 1 opgeven. We raden minstens 100 aan, maar waarschijnlijk niet meer dan 1000, afhankelijk van je PHP-instellingen.',

	'NEXT_PART'						=> 'Ga verder naar het volgende deel',
	'NOT_INSTALLED'					=> 'Je moet de User Blog Mod installeren voordat je het upgradescript uitvoert.',
	'NO_STAGE'						=> 'Je hebt geen fase opgegeven om uit te voeren.',

	'PRE_UPGRADE_COMPLETE'			=> 'Alle voorbereidende stappen zijn voltooid. Je kunt nu met de eigenlijke conversie beginnen. Houd er rekening mee dat je na de automatische conversie mogelijk nog een aantal zaken handmatig moet aanpassen. Controleer vooral de toegewezen permissies.',

	'REINDEX'						=> 'Opnieuw indexeren',
	'RESYNC'						=> 'Synchroniseer',
	'RESYNC_COMPLETE'				=> 'De User Blog Mod is opnieuw gesynchroniseerd.',
	'RETURN_LAST_STEP'				=> 'Klik hier om terug te keren naar de laatste stap.',

	'SCHEMA_NOT_EXIST'				=> 'Het schemabestand voor de database-installatie ontbreekt. Download deze mod opnieuw en upload alle benodigde bestanden nogmaals. Neem contact op met EXreaction als dat het probleem niet oplost.',
	'SEARCH_BREAK_CONTINUE_NOTICE'	=> 'Sectie %1$s van %2$s, deel %3$s van %4$s is voltooid, maar er zijn nog meer secties en/of delen die moeten worden afgerond.<br />Klik hieronder op ‘Doorgaan’ als je niet automatisch wordt doorgestuurd naar de volgende pagina.',
	'SUCCESS'						=> 'Gelukt',
	'SUCCESSFULLY_UPDATED'			=> 'De User Blog Mod is bijgewerkt naar %1$s.<br /><br />Klik %2$shier%3$s om terug te keren naar de hoofdpagina van de blogs.',

	'TRUNCATE_TABLES'				=> 'Bestaande tabellen leegmaken',
	'TRUNCATE_TABLES_EXPLAIN'		=> 'Hiermee worden alle gegevens in de bestaande tabellen van de User Blog Mod verwijderd. Kies je ‘Nee’, dan worden de nieuwe gegevens toegevoegd aan je bestaande blogs en reacties.',

	'UNINSTALL_BLOG_DB'				=> 'User Blog Mod verwijderen',
	'UNINSTALL_BLOG_DB_CONFIRM'		=> 'Weet je zeker dat je de gegevens van de User Blog Mod wilt verwijderen?<br /><br /><strong>Als je dit doet, gaan ALLE gegevens van de User Blog Mod verloren.</strong>',
	'UNINSTALL_BLOG_DB_SUCCESS'		=> 'De gegevens van de User Blog Mod zijn uit de database verwijderd. Om de User Blog Mod volledig te verwijderen, moet je alle wijzigingen ongedaan maken en alle bestanden verwijderen die je tijdens de installatie hebt toegevoegd.',
	'UPDATE_INSTRUCTIONS'			=> 'Bijwerken',
	'UPDATE_INSTRUCTIONS_CONFIRM'	=> 'Lees eerst de upgrade-instructies in het onderdeel ‘MOD History’ van het installatiedocument <b>voordat</b> je dit doet.<br /><br />Ben je klaar om de database voor de User Blog Mod bij te werken?',
	'UPGRADE_BLOGS'					=> 'Blogs upgraden',
	'UPGRADE_BREAK_CONTINUE_NOTICE'	=> 'Fase %1$s, sectie %2$s van %3$s, deel %4$s van %5$s is voltooid, maar er zijn nog meer secties en/of delen die moeten worden afgerond voordat deze fase van de conversie klaar is.<br />Klik hieronder op ‘Doorgaan’ als je niet automatisch wordt doorgestuurd naar de volgende pagina.',
	'UPGRADE_COMPLETE'				=> 'De upgrade is voltooid!<br />Maak een back-up van de voltooide conversie en controleer of de geconverteerde instellingen en gegevens kloppen.',
	'UPGRADE_LIST'					=> 'Upgradelijst',
	'UPGRADE_PHP'					=> 'Je gebruikt een PHP-versie die niet wordt ondersteund. Voor deze modificatie is PHP 7.4.0 of hoger vereist.',
	'UPGRADE_REPLIES'				=> 'Reacties upgraden',

	'WELCOME_MESSAGE'				=> 'Welkom bij de User Blog Mod!',
	'WELCOME_SUBJECT'				=> 'Welkom bij de User Blog Mod!',
));