<?php
/**
*
*  [Spanish]
*
* @package phpBB3 User Blog
* @version $Id: info_acp_blogs.php 493 2008-08-28 17:43:39Z exreaction@gmail.com $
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
	'ACP_BLOGS'						=> 'User Blog Mod',
	'ACP_BLOG_CATEGORIES'			=> 'Categorías de blogs',
	'ACP_BLOG_PLUGINS'				=> 'Plugins de blogs',
	'ACP_BLOG_SEARCH'				=> 'Búsqueda en blogs',
	'ACP_BLOG_SETTINGS'				=> 'Configuración de blogs',

	'IMG_BUTTON_BLOG_NEW'			=> 'Nueva entrada del blog',

	'LOG_ADDED_BLOG'				=> '<strong>Nueva entrada de blog añadida</strong><br />» %s',
	'LOG_EDITED_BLOG'				=> '<strong>Entrada de blog editada</strong><br />» %s',
	'LOG_ADDED_BLOG_REPLY'			=> '<strong>Nueva respuesta de blog añadida</strong><br />» %s',
	'LOG_EDITED_BLOG_REPLY'			=> '<strong>Respuesta de blog editada</strong><br />» %s',
	'LOG_BLOG_CATEGORY_ADD'			=> '<strong>Nueva categoría de blog añadida</strong><br />» %s',
	'LOG_BLOG_CATEGORY_DELETE'		=> '<strong>Categoría de blog borrada</strong><br />» %s',
	'LOG_BLOG_CATEGORY_EDIT'		=> '<strong>Categoría de blog editada</strong><br />» %s',
	'LOG_BLOG_CONFIG'				=> '<strong>Configuración de blogs modificada</strong>',
	'LOG_BLOG_CONFIG_SEARCH'		=> '<strong>Configuración de búsqueda en blogs modificada</strong>',
	'LOG_BLOG_PLUGIN_DISABLED'		=> '<strong>Plugin de blogs desactivado</strong><br />» %s',
	'LOG_BLOG_PLUGIN_ENABLED'		=> '<strong>Plugin de blogs activado</strong><br />» %s',
	'LOG_BLOG_PLUGIN_INSTALLED'		=> '<strong>Plugin de blogs instalado</strong><br />» %s',
	'LOG_BLOG_PLUGIN_UNINSTALLED'	=> '<strong>Plugin de blogs desinstalado</strong><br />» %s',
	'LOG_BLOG_PLUGIN_UPDATED'		=> '<strong>Plugin de blogs actualizado</strong><br />» %s',
	'LOG_BLOG_SEARCH_INDEX_CREATED'	=> '<strong>Índice de búsqueda de blogs reconstruido</strong>',
	'LOG_BLOG_SEARCH_INDEX_REMOVED'	=> '<strong>Índice de búsqueda de blogs borrado</strong>',
));

