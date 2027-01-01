<?php
/**
*
*  [Spanish]
*
* @package phpBB3 User Blog
* @version $Id$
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
	'ADDING_FIRST_BLOG'					=> 'Añadiendo la primera entrada de blog',

	'FIXING_MAX_POLL_OPTIONS'			=> 'Corrigiendo el máximo de opciones de las encuestas',
	'FIXING_MISSING_STYLES'				=> 'Restableciendo los estilos que ya no existen.',

	'INSTALLING_ARCHIVE_PLUGIN'			=> 'Instalando el plugin de archivos',

	'SETTING_DEFAULT_PERMISSIONS'		=> 'Estableciendo los permisos por defecto',
	'SUCCESSFULLY_UPDATED_UMIL_RETURN'	=> 'Ha actualizado correctamente a la versión 1.0.7. Debido al nuevo sistema de instalación de la versión 1.0.8 y posteriores, debe terminar el proceso de actualización <a href="%s">aquí</a>.',

	'USER_BLOG_MOD'						=> 'User Blog Mod',
	'USE_OLD_UPDATE_SCRIPT'				=> 'Las versiones anteriores a la 0.9.0 no se pueden actualizar con este método. Primero debe usar el antiguo script de actualización y después volver aquí para realizar las siguientes actualizaciones.<br />El antiguo script de actualización se encuentra <a href="%s">aquí</a>.',
));

