<?php
/**
*
* @package acp
* @copyright (c) 2013 github.com/eMosbat
* @license http://opensource.org/licenses/gpl-license.php GNU Public License
*
*/

if (!defined('IN_PHPBB'))
{
	exit;
}

/**
* DO NOT CHANGE
*/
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
	'ACP_AJAXLIKE_MOD_TITLE'						=> 'Beitragsreaktionen',
	'ACP_AJAXLIKE_CONFIG_TITLE'						=> 'Ajax-Reaktionseinstellungen',
	'ACP_AJAXLIKE_TITLE'							=> 'Ajax-Beitragsreaktionen-Einstellungen',
	'ACP_AJAXLIKE_LEGEND1'							=> 'General',
	'ACP_AJAXLIKE_CONFIG_ENABLE'					=> 'Status',
	'ACP_AJAXLIKE_CONFIG_GUEST'						=> 'Guest View',
	'ACP_AJAXLIKE_CONFIG_GUEST_EXPLAIN'				=> 'Dürfen Gäste Reaktionen sehen?',
	'ACP_AJAXLIKE_CONFIG_LIST_PROFILE'				=> 'Show in Profiles',
	'ACP_AJAXLIKE_CONFIG_LIST_PROFILE_EXPLAIN'		=> 'Show liked post in user profile?',
	'ACP_AJAXLIKE_CONFIG_LIST_MAX'					=> 'Anzahl der Reaktionen in Profilen',
	'ACP_AJAXLIKE_CONFIG_LIST_MAX_EXPLAIN'			=> '0 = default',
	'ACP_AJAXLIKE_CONFIG_ALLOW_UNLIKE'				=> 'Allow Unlike',
	'ACP_AJAXLIKE_CONFIG_ALLOW_UNLIKE_EXPLAIN'		=> 'allow users to unlike liked posts?',
	'ACP_AJAXLIKE_CONFIG_NOTIFY'					=> 'Reaktions-Benachrichtigung',
	'ACP_AJAXLIKE_CONFIG_NOTIFY_EXPLAIN'			=> 'Reaktions-Benachrichtigung aktivieren?',
	'ACP_AJAXLIKE_CONFIG_INTERVAL'					=> 'Notify interval',
	'ACP_AJAXLIKE_CONFIG_INTERVAL_EXPLAIN'			=> 'Alle n Sekunden nach neuen Reaktionen suchen.',
		'ACP_AJAXLIKE_CONFIG_REACTIONS'					=> 'Aktivierte Reaktionen',
		'ACP_AJAXLIKE_CONFIG_REACTIONS_EXPLAIN'			=> 'Wähle aus, welche Reaktionen Mitglieder nutzen können. „Gefällt mir“ ist immer aktiv.',
	'ACP_AJAXLIKE_CONFIG_ALTER_MODE'				=> 'Alternative Mode',
	'ACP_AJAXLIKE_CONFIG_ALTER_MODE_EXPLAIN'		=> 'If enabled, only display number of people who liked below posts (useful for some languages)',
));
?>