<?php
/**
*
* @package phpBB3 User Blog
* @version $Id: common.php 375 2008-04-22 16:43:42Z exreaction@gmail.com $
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
	'ADDING_BLOG_ENTRY'		=> 'Plaatst een nieuw blogbericht',
	'ADDING_BLOG_REPLY'		=> 'Reageert op een blogbericht',

	'VIEWING_BLOGS'			=> 'Bekijkt blogs',
	'VIEWING_BLOG_ENTRY'	=> 'Bekijkt een blogbericht',
	'VIEWING_USERS_BLOG'	=> 'Bekijkt de blog van %s',
));

