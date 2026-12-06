<?php
/**
*
* @package Kiss II Engine
* @copyright (c) 2005-2008 phpbbireland
* @license http://opensource.org/licenses/gpl-license.php GNU Public License
* @note:   Do not remove this copyright. Just append yours if you have modified it,
*          this is part of the Stargate Portal copyright agreement...
*
* filename block_mchat.php
*
* Portal mChat block. Reuses the index mChat display so the portal block looks
* and behaves exactly like the chat section on the index page.
*/

/**
* @ignore
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

global $auth, $cache, $config, $template, $user, $phpbb_root_path, $phpEx;

if (empty($config['mchat_enable']) || empty($config['mchat_version']) || !$auth->acl_get('u_mchat_view'))
{
	$template->assign_vars(array(
		'S_MCHAT_BLOCK'	=> false,
	));
	return;
}

if (!function_exists('mchat_cache'))
{
	include($phpbb_root_path . 'includes/functions_mchat.' . $phpEx);
}

$user->add_lang('mods/mchat_lang');

// mchat.php treats a defined MCHAT_INCLUDE as the index display, which is
// exactly the layout this block needs.
if (!defined('MCHAT_INCLUDE'))
{
	define('MCHAT_INCLUDE', true);
	$mchat_include_index = true;
	include($phpbb_root_path . 'mchat.' . $phpEx);
}

$template->assign_vars(array(
	'S_MCHAT_BLOCK'		=> true,
	'S_MCHAT_ENABLE'	=> true,
));
