<?php
/**
*
* @package phpBB3 User Blog Anti-Spam
* @version $Id: antispam.php 603 2010-05-21 18:08:30Z exreaction@gmail.com $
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
	'BLOG_ANTISPAM'				=> 'Плагін Anti-Spam ACP',
	'BLOG_ANTISPAM_EXPLAIN'		=> 'Плагін Anti-Spam ACP для User Blog Mod.<br /><br /><strong>Для цього плагіна потрібна встановлена модифікація <a href="http://www.lithiumstudios.org/forum/viewtopic.php?f=31&t=941">Anti-Spam ACP</a>.</strong>',

));

