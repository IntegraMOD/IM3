<?php
/**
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
	'ACP_BLOG_CATEGORIES'			=> 'Catégories de blogs',
	'ACP_BLOG_PLUGINS'				=> 'Plugins des blogs',
	'ACP_BLOG_SEARCH'				=> 'Recherche dans les blogs',
	'ACP_BLOG_SETTINGS'				=> 'Réglages des blogs',

	'IMG_BUTTON_BLOG_NEW'			=> 'Nouvelle entrée de blog',

	'LOG_ADDED_BLOG'				=> '<strong>Ajout d’une nouvelle entrée de blog</strong><br />» %s',
	'LOG_EDITED_BLOG'				=> '<strong>Modification d’une entrée de blog</strong><br />» %s',
	'LOG_ADDED_BLOG_REPLY'			=> '<strong>Ajout d’une nouvelle réponse de blog</strong><br />» %s',
	'LOG_EDITED_BLOG_REPLY'			=> '<strong>Modification d’une réponse de blog</strong><br />» %s',
	'LOG_BLOG_CATEGORY_ADD'			=> '<strong>Ajout d’une nouvelle catégorie de blog</strong><br />» %s',
	'LOG_BLOG_CATEGORY_DELETE'		=> '<strong>Suppression d’une catégorie de blog</strong><br />» %s',
	'LOG_BLOG_CATEGORY_EDIT'		=> '<strong>Modification d’une catégorie de blog</strong><br />» %s',
	'LOG_BLOG_CONFIG'				=> '<strong>Modification des réglages des blogs</strong>',
	'LOG_BLOG_CONFIG_SEARCH'		=> '<strong>Modification des réglages de recherche des blogs</strong>',
	'LOG_BLOG_PLUGIN_DISABLED'		=> '<strong>Désactivation d’un plugin de blog</strong><br />» %s',
	'LOG_BLOG_PLUGIN_ENABLED'		=> '<strong>Activation d’un plugin de blog</strong><br />» %s',
	'LOG_BLOG_PLUGIN_INSTALLED'		=> '<strong>Installation d’un plugin de blog</strong><br />» %s',
	'LOG_BLOG_PLUGIN_UNINSTALLED'	=> '<strong>Désinstallation d’un plugin de blog</strong><br />» %s',
	'LOG_BLOG_PLUGIN_UPDATED'		=> '<strong>Mise à jour d’un plugin de blog</strong><br />» %s',
	'LOG_BLOG_SEARCH_INDEX_CREATED'	=> '<strong>Reconstruction de l’index de recherche des blogs</strong>',
	'LOG_BLOG_SEARCH_INDEX_REMOVED'	=> '<strong>Suppression de l’index de recherche des blogs</strong>',
));

?>