<?php
/**
*
* @package phpBB Social Network - Follow
* @copyright (c) 2025 IntegraMOD
* @license http://opensource.org/licenses/gpl-license.php GNU Public License
*
*/

define('IN_PHPBB', true);
$phpbb_root_path = (defined('PHPBB_ROOT_PATH')) ? PHPBB_ROOT_PATH : './';
$phpEx = substr(strrchr(__FILE__, '.'), 1);
include($phpbb_root_path . 'common.' . $phpEx);
include_once($phpbb_root_path . 'includes/functions_sn_follow.' . $phpEx);

$user->session_begin();
$auth->acl($user->data);
$user->setup('memberlist');
$user->add_lang('mods/socialnet');

$action = request_var('action', '');
$target_id = request_var('u', 0);
$is_ajax = (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest');

if (!sn_follow_available() || !$user->data['is_registered'] || !$target_id || $target_id == ANONYMOUS)
{
	if ($is_ajax)
	{
		header('Content-type: application/json');
		exit_handler_json(array());
	}

	if (!$user->data['is_registered'])
	{
		login_box('', $user->lang['LOGIN_EXPLAIN_MEMBERLIST']);
	}
	trigger_error('NOT_AUTHORISED');
}

/**
* Output JSON and stop
*/
function exit_handler_json($data)
{
	garbage_collection();
	echo json_encode($data);
	exit_handler();
}

$sql = 'SELECT user_id, username, user_type
	FROM ' . USERS_TABLE . '
	WHERE user_id = ' . (int) $target_id;
$result = $db->sql_query($sql);
$member = $db->sql_fetchrow($result);
$db->sql_freeresult($result);

if (!$member || $member['user_type'] == USER_IGNORE)
{
	trigger_error('NO_USER');
}

switch ($action)
{
	case 'follow':
	case 'unfollow':
		if (!check_link_hash(request_var('hash', ''), 'sn_follow_' . $target_id))
		{
			trigger_error('FORM_INVALID');
		}

		$state = sn_follow_state($target_id);

		if ($action == 'follow' && $state['can_follow'])
		{
			$db->sql_query('INSERT INTO ' . SN_FOLLOWERS_TABLE . ' ' . $db->sql_build_array('INSERT', array(
				'user_id'		=> (int) $target_id,
				'follower_id'	=> (int) $user->data['user_id'],
				'follow_time'	=> time(),
			)));
			$message = 'SN_FOLLOW_ADDED';
		}
		else if ($action == 'unfollow')
		{
			$db->sql_query('DELETE FROM ' . SN_FOLLOWERS_TABLE . '
				WHERE user_id = ' . (int) $target_id . '
					AND follower_id = ' . (int) $user->data['user_id']);
			$message = 'SN_FOLLOW_REMOVED';
		}
		else
		{
			trigger_error('NOT_AUTHORISED');
		}

		$redirect = request_var('redirect', '');
		$redirect = ($redirect) ? reapply_sid($phpbb_root_path . preg_replace('#^(\./|/)+#', '', $redirect)) : append_sid("{$phpbb_root_path}memberlist.$phpEx", 'mode=viewprofile&amp;u=' . (int) $target_id);
		meta_refresh(2, $redirect);
		trigger_error(sprintf($user->lang[$message], $member['username']) . '<br /><br />' . sprintf($user->lang['RETURN_PAGE'], '<a href="' . $redirect . '">', '</a>'));
	break;

	case 'list':
		if (!sn_follow_can_view_list($target_id))
		{
			if ($is_ajax)
			{
				header('Content-type: application/json');
				exit_handler_json(array());
			}
			trigger_error('NOT_AUTHORISED');
		}

		$type = request_var('type', 'followers');

		if ($type == 'friends')
		{
			$sql = 'SELECT u.user_id, u.username, u.user_colour, u.user_avatar, u.user_avatar_type, u.user_avatar_width, u.user_avatar_height
				FROM ' . ZEBRA_TABLE . ' z, ' . USERS_TABLE . ' u
				WHERE z.user_id = ' . (int) $target_id . '
					AND z.friend = 1
					AND u.user_id = z.zebra_id
					AND u.user_type NOT IN (' . USER_INACTIVE . ', ' . USER_IGNORE . ')
				ORDER BY u.username_clean ASC';
		}
		else
		{
			$sql = 'SELECT u.user_id, u.username, u.user_colour, u.user_avatar, u.user_avatar_type, u.user_avatar_width, u.user_avatar_height, f.follow_time
				FROM ' . SN_FOLLOWERS_TABLE . ' f, ' . USERS_TABLE . ' u
				WHERE f.user_id = ' . (int) $target_id . '
					AND u.user_id = f.follower_id
					AND u.user_type NOT IN (' . USER_INACTIVE . ', ' . USER_IGNORE . ')
				ORDER BY f.follow_time DESC';
		}

		$list = array();
		$result = $db->sql_query($sql);
		while ($row = $db->sql_fetchrow($result))
		{
			$list[] = array(
				'avatar'		=> get_user_avatar($row['user_avatar'], $row['user_avatar_type'], ($row['user_avatar_width'] > 32) ? 32 : $row['user_avatar_width'], ($row['user_avatar_height'] > 32) ? 32 : $row['user_avatar_height']),
				'username_full'	=> get_username_string('full', $row['user_id'], $row['username'], $row['user_colour']),
				'date'			=> (!empty($row['follow_time'])) ? $user->format_date($row['follow_time']) : '',
			);
		}
		$db->sql_freeresult($result);

		if ($is_ajax)
		{
			header('Content-type: application/json');
			exit_handler_json($list);
		}

		$html = '';
		foreach ($list as $entry)
		{
			$html .= '<li>' . $entry['username_full'] . (($entry['date']) ? ' &ndash; ' . $entry['date'] : '') . '</li>';
		}
		trigger_error((($html) ? '<ul>' . $html . '</ul>' : $user->lang['SN_FOLLOW_LIST_EMPTY']));
	break;

	default:
		trigger_error('NO_MODE');
}
