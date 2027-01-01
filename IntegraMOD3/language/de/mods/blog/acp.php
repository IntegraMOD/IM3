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
	'ACP_BLOG_CATEGORIES_EXPLAIN'			=> 'Hier können Sie Blog-Kategorien hinzufügen, bearbeiten und verwalten.',
	'ACP_BLOG_PLUGINS_EXPLAIN'				=> 'Hier können Sie Plugins für den User Blog Mod aktivieren, deaktivieren, installieren und deinstallieren.<br /><br />Sie können Plugins in der Liste auch nach oben oder unten verschieben und so ihre Priorität ändern (also welche zuerst angezeigt werden).',
	'ALLOWED_IN_BLOG'						=> 'In Benutzer-Blogs erlaubt',
	'ALLOW_IN_BLOG'							=> 'In Benutzer-Blogs erlauben',

	'BLOG_ALWAYS_SHOW_URL'					=> 'Blog-Link immer im Profil anzeigen',
	'BLOG_ALWAYS_SHOW_URL_EXPLAIN'			=> 'Bei „Nein“ wird der Blog-Link im Profil eines Benutzers nur angezeigt, wenn dieser bereits einen Blogeintrag verfasst hat.',
	'BLOG_ATTACHMENT_SETTINGS'				=> 'Einstellungen für Dateianhänge',
	'BLOG_ENABLE_ATTACHMENTS'				=> 'Dateianhänge',
	'BLOG_ENABLE_ATTACHMENTS_EXPLAIN'		=> 'Aktiviert oder deaktiviert das gesamte Anhangsystem für Blogs und Blog-Antworten',
	'BLOG_ENABLE_FEEDS'						=> 'RSS-/ATOM-/Javascript-Feeds ausgeben',
	'BLOG_ENABLE_RATINGS'					=> 'Blog-Bewertungen',
	'BLOG_ENABLE_RATINGS_EXPLAIN'			=> 'Deaktivieren Sie diese Option, um keine Bewertungen für Blogs zuzulassen.',
	'BLOG_ENABLE_SEARCH'					=> 'Suche',
	'BLOG_ENABLE_SEARCH_EXPLAIN'			=> 'Aktiviert das Suchsystem für den User Blog Mod (dieses ist unabhängig von der Forensuche).',
	'BLOG_ENABLE_SEO'						=> 'SEO-URLs',
	'BLOG_ENABLE_SEO_EXPLAIN'				=> 'Dafür MUSS mod_rewrite aktiviert sein. Wenn die Blog-URLs nicht funktionieren, deaktivieren Sie diese Option.',
	'BLOG_ENABLE_USER_PERMISSIONS'			=> 'Benutzer-Berechtigungen',
	'BLOG_ENABLE_USER_PERMISSIONS_EXPLAIN'	=> 'Aktiviert das System der Benutzer-Berechtigungen. Benutzer können damit für jeden Blogeintrag eigene Berechtigungen festlegen (für Gäste, registrierte Benutzer, ignorierte Mitglieder und Freunde). Administratoren und Moderatoren können Blogs immer ansehen und beantworten.',
	'BLOG_ENABLE_ZEBRA'						=> 'Bereiche für Freunde/ignorierte Mitglieder',
	'BLOG_ENABLE_ZEBRA_EXPLAIN'				=> 'Wenn Sie diese Option deaktivieren, können Benutzer keine Blog-Berechtigungen für Freunde und ignorierte Mitglieder festlegen. Einige weitere Funktionen sind dann möglicherweise ebenfalls deaktiviert.',
	'BLOG_GUEST_CAPTCHA'					=> 'Gäste müssen vor dem Schreiben ein Captcha ausfüllen',
	'BLOG_INFORM'							=> 'Benutzer, die per PN über Meldungen oder freizugebende Beiträge informiert werden',
	'BLOG_INFORM_EXPLAIN'					=> 'Geben Sie die user_id der Benutzer ein, die eine Private Nachricht erhalten sollen, wenn ein Blogeintrag oder eine Antwort gemeldet wird oder neu verfasst wurde und freigegeben werden muss. Trennen Sie mehrere Benutzer durch Kommas, ohne Leerzeichen.',
	'BLOG_MAX_ATTACHMENTS'					=> 'Maximale Anzahl an Dateianhängen pro Beitrag',
	'BLOG_MAX_ATTACHMENTS_EXPLAIN'			=> 'Dieser Wert kann in den Benutzer-Berechtigungen für einzelne Benutzer überschrieben werden.',
	'BLOG_MAX_RATING'						=> 'Höchste Blog-Bewertung',
	'BLOG_MAX_RATING_EXPLAIN'				=> 'Die höchste Bewertung, die vergeben werden darf.',
	'BLOG_MESSAGE_FROM'						=> 'Absender der Nachrichten',
	'BLOG_MESSAGE_FROM_EXPLAIN'				=> 'Die user_id des Benutzers, der als Absender der Abonnement- und Benachrichtigungsnachrichten verwendet wird. Wenn dieser Benutzer nicht existiert, treten Fehler auf.',
	'BLOG_MIN_RATING'						=> 'Niedrigste Blog-Bewertung',
	'BLOG_MIN_RATING_EXPLAIN'				=> 'Die niedrigste Bewertung, die vergeben werden darf.',
	'BLOG_POST_VIEW_SETTINGS'				=> 'Einstellungen zum Ansehen und Verfassen von Blogs',
	'BLOG_QUICK_REPLY'						=> 'Schnellantwort',
	'BLOG_QUICK_REPLY_EXPLAIN'				=> 'Zeigt beim Ansehen eines Blogs die Schnellantwort an.',
	'BLOG_SETTINGS'							=> 'Einstellungen für Benutzer-Blogs',
	'BLOG_SETTINGS_EXPLAIN'					=> 'Hier können Sie die Einstellungen für den User Blog Mod festlegen.',

	'CATEGORY_CREATED'						=> 'Die Kategorie wurde erfolgreich erstellt!',
	'CATEGORY_DELETE'						=> 'Kategorie löschen',
	'CATEGORY_DELETED'						=> 'Die Kategorie wurde erfolgreich gelöscht!',
	'CATEGORY_DELETE_EXPLAIN'				=> 'Sind Sie sicher, dass Sie diese Kategorie löschen möchten?',
	'CATEGORY_DESCRIPTION_EXPLAIN'			=> 'Beschreibung, wofür die Kategorie gedacht ist.',
	'CATEGORY_EDIT_EXPLAIN'					=> 'Hier können Sie die Einstellungen der Kategorie ändern.',
	'CATEGORY_INDEX'						=> 'Kategorieübersicht',
	'CATEGORY_NAME_EMPTY'					=> 'Sie müssen einen Namen für die Kategorie angeben',
	'CATEGORY_PARENT'						=> 'Übergeordnete Kategorie',
	'CATEGORY_RULES_EXPLAIN'				=> 'Hier können Sie Regeln eingeben, die oberhalb der Kategorie angezeigt werden.',
	'CATEGORY_SETTINGS'						=> 'Kategorieeinstellungen',
	'CATEGORY_UPDATED'						=> 'Die Kategorie wurde erfolgreich aktualisiert!',
	'CLICK_CHECK_NEW_VERSION'				=> 'Klicken Sie %shier%s, um nach einer neuen Version des User Blog Mod zu suchen',
	'CLICK_GET_NEW_VERSION'					=> 'Klicken Sie %shier%s, um die neueste Version des User Blog Mod herunterzuladen',
	'CLICK_UPDATE'							=> 'Klicken Sie %shier%s, um die Datenbank für den User Blog Mod zu aktualisieren',
	'CONTINUE'								=> 'Fortfahren',
	'COPYRIGHT'								=> 'Copyright',
	'CREATE_CATEGORY'						=> 'Kategorie erstellen',

	'DATABASE_VERSION'						=> 'Datenbankversion',
	'DEFAULT_TEXT_LIMIT'					=> 'Standard-Textlimit für die Blog-Hauptseiten',
	'DEFAULT_TEXT_LIMIT_EXPLAIN'			=> 'Text, der über diese Länge hinausgeht, wird abgeschnitten (um die Nachricht zu kürzen)',
	'DELETE_SUBCATEGORIES'					=> 'Unterkategorien löschen',

	'EDIT_CATEGORY'							=> 'Kategorie bearbeiten',
	'ENABLE_BLOG_CUSTOM_PROFILES'			=> 'Benutzerdefinierte Profilfelder auf den Seiten der Benutzer-Blogs anzeigen',
	'ENABLE_SUBSCRIPTIONS'					=> 'Benutzer-/Blog-Abonnements',
	'ENABLE_SUBSCRIPTIONS_EXPLAIN'			=> 'Registrierte Benutzer können Blogs oder Benutzer abonnieren und werden benachrichtigt, wenn dort ein neuer Blogeintrag oder eine neue Antwort hinzugefügt wird.',
	'ENABLE_USER_BLOG'						=> 'User Blog Mod',
	'ENABLE_USER_BLOG_EXPLAIN'				=> 'Die Bereiche des User Blog Mod im Administrations-Bereich und im Persönlichen Bereich bleiben aktiviert, solange der Mod installiert ist (es sei denn, Sie deaktivieren oder entfernen diese Module).',
	'ENABLE_USER_BLOG_PLUGINS'				=> 'Plugin-System',
	'ENABLE_USER_BLOG_PLUGINS_EXPLAIN'		=> 'Wenn Sie diese Option deaktivieren, werden alle installierten Plugins deaktiviert. Der Plugin-Bereich im Administrations-Bereich wird jedoch weiterhin angezeigt.',

	'FILE_VERSION'							=> 'Dateiversion',

	'INSTALLED_PLUGINS'						=> 'Installierte Plugins',

	'LATEST_VERSION'						=> 'Neueste Version',

	'MOVE_BLOGS_TO'							=> 'Blogs verschieben nach',
	'MOVE_SUBCATEGORIES_TO'					=> 'Unterkategorien verschieben nach',

	'NOT_ALLOWED_IN_BLOG'					=> 'In Benutzer-Blogs nicht erlaubt',
	'NO_DESTINATION_CATEGORY'				=> 'Keine Zielkategorie',
	'NO_INSTALLED_PLUGINS'					=> 'Keine installierten Plugins',
	'NO_PARENT'								=> 'Keine übergeordnete Kategorie',
	'NO_UNINSTALLED_PLUGINS'				=> 'Keine nicht installierten Plugins',

	'OUTPUT_CPLINKS_BLOCK'					=> 'Blog-Links im Profil über benutzerdefinierte Profilfelder ausgeben',
	'OUTPUT_CPLINKS_BLOCK_EXPLAIN'			=> 'Bei „Nein“ wird der Link zum Blog in den Profilen nicht über die benutzerdefinierten Profilfelder ausgegeben. Wenn Sie die Links trotzdem anzeigen möchten, müssen Sie sie dann manuell in das Template einfügen.',

	'PARENT_NOT_EXIST'						=> 'Die ausgewählte übergeordnete Kategorie existiert nicht.',
	'PLUGINS_DISABLED'						=> 'Plugins sind deaktiviert.',
	'PLUGINS_NAME'							=> 'Plugin-Name',
	'PLUGIN_ACTIVATE'						=> 'Aktivieren',
	'PLUGIN_ALREADY_INSTALLED'				=> 'Das ausgewählte Plugin ist bereits installiert.',
	'PLUGIN_DEACTIVATE'						=> 'Deaktivieren',
	'PLUGIN_INSTALL'						=> 'Installieren',
	'PLUGIN_NOT_EXIST'						=> 'Das ausgewählte Plugin existiert nicht.',
	'PLUGIN_NOT_INSTALLED'					=> 'Das ausgewählte Plugin ist nicht installiert.',
	'PLUGIN_UNINSTALL'						=> 'Deinstallieren',
	'PLUGIN_UNINSTALL_CONFIRM'				=> 'Sind Sie sicher, dass Sie dieses Plugin deinstallieren möchten?<br /><strong>Dadurch werden alle von diesem Mod hinzugefügten Daten aus der Datenbank entfernt (alle gespeicherten Daten gehen also verloren)!</strong><br /><br />Um das Plugin vollständig zu entfernen, müssen Sie alle dafür vorgenommenen Dateiänderungen manuell rückgängig machen und die Plugin-Dateien löschen.',
	'PLUGIN_UPDATE'							=> 'Datenbank aktualisieren',

	'REMOVE_ALL_BLOGS'						=> 'Nur die Kategorie löschen.',

	'SELECT_CATEGORY'						=> 'Kategorie auswählen',

	'UNINSTALLED_PLUGINS'					=> 'Nicht installierte Plugins',
	'USER_TEXT_LIMIT'						=> 'Standard-Textlimit für die Blog-Seite eines Benutzers',
	'USER_TEXT_LIMIT_EXPLAIN'				=> 'Wie das Standard-Textlimit, gilt jedoch für die Blog-Seite eines einzelnen Benutzers',

	'VERSION'								=> 'Version',
));
