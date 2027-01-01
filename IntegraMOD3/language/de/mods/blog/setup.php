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
	'ALREADY_INSTALLED'				=> 'Sie haben den User Blog Mod bereits installiert.<br /><br />Klicken Sie %shier%s, um zur Blog-Hauptseite zurückzukehren.',
	'ALREADY_UPDATED'				=> 'Sie verwenden die neueste Version des User Blog Mod.<br /><br />Klicken Sie %shier%s, um zur Blog-Hauptseite zurückzukehren.',

	'BACKUP_NOTICE'					=> 'Sichern Sie unbedingt ALLE Daten BEIDER Foren, BEVOR Sie das Upgrade starten. Wenn beim Upgrade etwas schiefgeht und Sie keine Sicherung haben, können Sie alles verlieren.',

	'CLEANUP'						=> 'Bereinigung',
	'CLEANUP_COMPLETE'				=> 'Die Tabellen wurden erfolgreich bereinigt.',
	'CONVERTED_BLOG_IDS_MISSING'	=> 'Die konvertierten Blog-IDs fehlen im Cache. Bitte spielen Sie Ihre Datensicherung wieder in die Datenbank ein und starten Sie das Upgrade erneut.',
	'CONVERT_COMPLETE'				=> 'Die Konvertierung wurde erfolgreich abgeschlossen.',
	'CONVERT_FOES'					=> 'Ignorierte Mitglieder konvertieren',
	'CONVERT_FOES_EXPLAIN'			=> 'Konvertiert die Benutzer aus weblog_blocked in ignorierte Mitglieder.',
	'CONVERT_FRIENDS'				=> 'Freunde konvertieren',
	'CONVERT_FRIENDS_EXPLAIN'		=> 'Konvertiert die Benutzer aus weblog_friends in Freunde.',

	'DB_TABLE_NOT_EXIST'			=> 'Die Tabelle %s fehlt in der ausgewählten Datenbank.',

	'FINAL'							=> 'Abschluss',

	'INDEX_COMPLETE'				=> 'Die Blogs und Antworten wurden für das Suchsystem indiziert.',
	'INSTALL_BLOG_DB'				=> 'User Blog Mod installieren',
	'INSTALL_BLOG_DB_CONFIRM'		=> 'Sind Sie bereit, den Datenbankteil dieses Mods zu installieren?',
	'INSTALL_BLOG_DB_FAIL'			=> 'Die Installation des User Blog Mod ist fehlgeschlagen.<br />Bitte melden Sie EXreaction die folgenden Fehler:<br />',
	'INSTALL_BLOG_DB_SUCCESS'		=> 'Sie haben den Datenbankteil des User Blog Mod erfolgreich installiert.<br /><br />Klicken Sie %shier%s, um zur Hauptseite der Benutzer-Blogs zurückzukehren.',

	'LIMIT_EXPLAIN'					=> 'Anzahl der Elemente, die auf einmal verarbeitet werden. Ist der Wert zu hoch, müssen Sie das Upgrade eventuell komplett wiederholen. Je niedriger er ist, desto länger dauert das Upgrade.',
	'LIMIT_INCORRECT'				=> 'Sie müssen ein Limit von mindestens 1 angeben. Empfohlen werden mindestens 100, aber je nach PHP-Einstellungen wohl nicht mehr als 1000.',

	'NEXT_PART'						=> 'Weiter zum nächsten Teil',
	'NOT_INSTALLED'					=> 'Sie müssen den User Blog Mod installieren, bevor Sie das Upgrade-Skript ausführen.',
	'NO_STAGE'						=> 'Sie haben keinen Abschnitt angegeben, der bearbeitet werden soll.',

	'PRE_UPGRADE_COMPLETE'			=> 'Alle vorbereitenden Schritte wurden erfolgreich abgeschlossen. Sie können jetzt mit der eigentlichen Konvertierung beginnen. Bitte beachten Sie, dass Sie nach der automatischen Konvertierung eventuell einiges manuell anpassen müssen. Überprüfen Sie insbesondere die vergebenen Berechtigungen.',

	'REINDEX'						=> 'Neu indizieren',
	'RESYNC'						=> 'Synchronisieren',
	'RESYNC_COMPLETE'				=> 'Der User Blog Mod wurde neu synchronisiert.',
	'RETURN_LAST_STEP'				=> 'Klicken Sie hier, um zum letzten Schritt zurückzukehren.',

	'SCHEMA_NOT_EXIST'				=> 'Die Schemadatei für die Datenbankinstallation fehlt. Bitte laden Sie diesen Mod neu herunter und laden Sie alle benötigten Dateien erneut hoch. Wenn das Problem dadurch nicht behoben wird, wenden Sie sich an EXreaction.',
	'SEARCH_BREAK_CONTINUE_NOTICE'	=> 'Abschnitt %1$s von %2$s, Teil %3$s von %4$s wurde abgeschlossen. Es müssen jedoch noch weitere Abschnitte und/oder Teile bearbeitet werden.<br />Klicken Sie unten auf „Fortfahren“, wenn Sie nicht automatisch zur nächsten Seite weitergeleitet werden.',
	'SUCCESS'						=> 'Erfolg',
	'SUCCESSFULLY_UPDATED'			=> 'Der User Blog Mod wurde auf %1$s aktualisiert.<br /><br />Klicken Sie %2$shier%3$s, um zur Blog-Hauptseite zurückzukehren.',

	'TRUNCATE_TABLES'				=> 'Bestehende Tabellen leeren',
	'TRUNCATE_TABLES_EXPLAIN'		=> 'Dadurch werden alle Daten in den bestehenden Tabellen des User Blog Mod gelöscht. Bei „Nein“ werden die neuen Daten zu Ihren bestehenden Blogs und Antworten hinzugefügt.',

	'UNINSTALL_BLOG_DB'				=> 'User Blog Mod deinstallieren',
	'UNINSTALL_BLOG_DB_CONFIRM'		=> 'Sind Sie sicher, dass Sie die Daten des User Blog Mod entfernen möchten?<br /><br /><strong>Dadurch gehen ALLE Daten des User Blog Mod verloren.</strong>',
	'UNINSTALL_BLOG_DB_SUCCESS'		=> 'Die Daten des User Blog Mod wurden aus der Datenbank entfernt. Um den User Blog Mod vollständig zu entfernen, müssen Sie alle Änderungen rückgängig machen und alle bei der Installation hinzugefügten Dateien löschen.',
	'UPDATE_INSTRUCTIONS'			=> 'Aktualisieren',
	'UPDATE_INSTRUCTIONS_CONFIRM'	=> 'Lesen Sie unbedingt zuerst die Upgrade-Anweisungen im Abschnitt „MOD History“ der Installationsanleitung, <b>bevor</b> Sie fortfahren.<br /><br />Sind Sie bereit, die Datenbank für den User Blog Mod zu aktualisieren?',
	'UPGRADE_BLOGS'					=> 'Blogs aktualisieren',
	'UPGRADE_BREAK_CONTINUE_NOTICE'	=> 'Phase %1$s, Abschnitt %2$s von %3$s, Teil %4$s von %5$s wurde abgeschlossen. Es müssen jedoch noch weitere Abschnitte und/oder Teile bearbeitet werden, bevor diese Phase der Konvertierung beendet ist.<br />Klicken Sie unten auf „Fortfahren“, wenn Sie nicht automatisch zur nächsten Seite weitergeleitet werden.',
	'UPGRADE_COMPLETE'				=> 'Das Upgrade wurde erfolgreich abgeschlossen!<br />Bitte sichern Sie die fertige Konvertierung und überprüfen Sie, ob die konvertierten Einstellungen und Daten korrekt sind.',
	'UPGRADE_LIST'					=> 'Upgrade-Liste',
	'UPGRADE_PHP'					=> 'Sie verwenden eine nicht unterstützte PHP-Version. Für diese Modifikation ist PHP 7.4.0 oder höher erforderlich.',
	'UPGRADE_REPLIES'				=> 'Antworten aktualisieren',

	'WELCOME_MESSAGE'				=> 'Willkommen beim User Blog Mod!',
	'WELCOME_SUBJECT'				=> 'Willkommen beim User Blog Mod!',
));