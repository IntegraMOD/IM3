<?php
/**
*
*  [Spanish]
*
* @package phpBB3 User Blog
* @version $Id: ucp.php 485 2008-08-15 23:33:57Z exreaction@gmail.com $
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
	'BLOG_CSS'								=> 'CSS del blog',
	'BLOG_CSS_EXPLAIN'						=> 'Aquí puede introducir el código CSS que desee para dar formato a su blog y cambiar su estilo a su gusto.',
	'BLOG_INSTANT_REDIRECT'					=> 'Redirección inmediata',
	'BLOG_INSTANT_REDIRECT_EXPLAIN'			=> 'User Blog Mod le redirigirá inmediatamente a la página siguiente en lugar de mostrar la página de información.',
	'BLOG_STYLE'							=> 'Estilo del blog',
	'BLOG_STYLE_EXPLAIN'					=> 'Seleccione el estilo con el que desea mostrar su blog.<br />Si el estilo tiene un * después del nombre, puede introducir su propio CSS para personalizarlo aún más (si tiene permiso).',

	'NONE'									=> 'Ninguno',
	'NO_PERMISSIONS'						=> 'No puede leer ni responder a las entradas de su blog.',

	'REPLY_PERMISSIONS'						=> 'Puede leer y responder a las entradas de su blog.',
	'RESYNC_PERMISSIONS'					=> 'Resincronizar permisos',
	'RESYNC_PERMISSIONS_EXPLAIN'			=> 'Marque esta opción si desea aplicar los permisos indicados arriba a todas las entradas del blog.',

	'SUBSCRIPTION_DEFAULT'					=> 'Suscripción por defecto:',
	'SUBSCRIPTION_DEFAULT_EXPLAIN'			=> 'Seleccione los tipos de suscripción que desea usar por defecto cuando alguien comente una entrada de blog que usted haya publicado o comentado. También puede indicarlo en cada mensaje que publique.',

	'UCP_BLOG_PERMISSIONS_EXPLAIN'			=> 'Aquí puede cambiar los permisos de su blog.<br />Tenga en cuenta que los permisos globales del Sitio prevalecen sobre todos los permisos indicados aquí.',
	'UCP_BLOG_SETTINGS_EXPLAIN'				=> '',
	'UCP_BLOG_TITLE_DESCRIPTION_EXPLAIN'	=> 'Aquí puede indicar el título y la descripción de su blog.',
	'USER_PERMISSIONS_DISABLED'				=> 'Los administradores han desactivado el sistema de permisos de usuario.',

	'VIEW_PERMISSIONS'						=> 'Puede leer las entradas de su blog.',
));

