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
	'ACP_AJAXLIKE_MOD_TITLE'						=> 'Reacciones a mensajes',
	'ACP_AJAXLIKE_CONFIG_TITLE'						=> 'Configuración de reacciones Ajax',
	'ACP_AJAXLIKE_TITLE'							=> 'Configuración de reacciones Ajax a mensajes',
	'ACP_AJAXLIKE_LEGEND1'							=> 'General',
	'ACP_AJAXLIKE_CONFIG_ENABLE'					=> 'Status',
	'ACP_AJAXLIKE_CONFIG_GUEST'						=> 'Guest View',
	'ACP_AJAXLIKE_CONFIG_GUEST_EXPLAIN'				=> '¿Los invitados pueden ver las reacciones?',
	'ACP_AJAXLIKE_CONFIG_LIST_PROFILE'				=> 'Show in Profiles',
	'ACP_AJAXLIKE_CONFIG_LIST_PROFILE_EXPLAIN'		=> 'Show liked post in user profile?',
	'ACP_AJAXLIKE_CONFIG_LIST_MAX'					=> 'Número de reacciones en perfiles',
	'ACP_AJAXLIKE_CONFIG_LIST_MAX_EXPLAIN'			=> '0 = default',
	'ACP_AJAXLIKE_CONFIG_ALLOW_UNLIKE'				=> 'Allow Unlike',
	'ACP_AJAXLIKE_CONFIG_ALLOW_UNLIKE_EXPLAIN'		=> 'allow users to unlike liked posts?',
	'ACP_AJAXLIKE_CONFIG_NOTIFY'					=> 'Notificación de reacciones',
	'ACP_AJAXLIKE_CONFIG_NOTIFY_EXPLAIN'			=> '¿Activar notificación de reacciones?',
	'ACP_AJAXLIKE_CONFIG_INTERVAL'					=> 'Notify interval',
	'ACP_AJAXLIKE_CONFIG_INTERVAL_EXPLAIN'			=> 'Buscar nuevas reacciones cada n segundos.',
		'ACP_AJAXLIKE_CONFIG_REACTIONS'					=> 'Reacciones habilitadas',
		'ACP_AJAXLIKE_CONFIG_REACTIONS_EXPLAIN'			=> 'Selecciona qué reacciones pueden usar los miembros. «Me gusta» siempre está habilitado.',
	'ACP_AJAXLIKE_CONFIG_ALTER_MODE'				=> 'Alternative Mode',
	'ACP_AJAXLIKE_CONFIG_ALTER_MODE_EXPLAIN'		=> 'If enabled, only display number of people who liked below posts (useful for some languages)',
));
?>