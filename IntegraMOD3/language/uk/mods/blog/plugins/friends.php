<?php
/**
*
* @package phpBB3 User Blog Friends
* @version $Id: friends.php 485 2008-08-15 23:33:57Z exreaction@gmail.com $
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
	'BLOG_FRIENDS_DESCRIPTION'	=> 'Додає список друзів до блогів користувачів',
	'BLOG_FRIENDS_TITLE'		=> 'Друзі',

	'FRIENDS'					=> 'Друзі',
	'FRIENDS_OFFLINE'			=> 'Друзі офлайн',
	'FRIENDS_ONLINE'			=> 'Друзі онлайн',

	'NO_FRIENDS_OFFLINE'		=> 'Немає друзів офлайн',
	'NO_FRIENDS_ONLINE'			=> 'Немає друзів онлайн',
));

