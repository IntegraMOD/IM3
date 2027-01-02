<?php
/**
*
* @package phpBB Social Network - Follow
* @copyright (c) 2025 IntegraMOD
* @license http://opensource.org/licenses/gpl-license.php GNU Public License
*
* Non-reciprocal "Follow" relation. Friends always take precedence: a friend
* can never be a follower, the option is hidden between friends and an
* existing follow row is removed once the users become friends.
*/

if (!defined('IN_PHPBB'))
{
	exit;
}

// This file is also included from inside functions, where $table_prefix is not in scope
global $table_prefix;

if (!defined('SN_FOLLOWERS_TABLE'))
{
	define('SN_FOLLOWERS_TABLE', $table_prefix . 'sn_followers');
}

if (!defined('SN_NTF_FOLLOW'))
{
	define('SN_NTF_FOLLOW', 0xd0);
}

/**
* Social Network enabled and the follow storage present (installs it on first use)
*/
function sn_follow_available()
{
	global $config;
	static $available = null;

	if ($available !== null)
	{
		return $available;
	}

	$available = false;

	if (!defined('SOCIALNET_INSTALLED') || !defined('SN_USERS_TABLE') || empty($config['sn_global_enable']))
	{
		return $available;
	}

	// Version 1 could be recorded after creating the table without its prefix, so re-check those boards once
	if (empty($config['sn_follow_installed']) || (int) $config['sn_follow_installed'] < 2)
	{
		sn_follow_install();
	}

	$available = !empty($config['sn_follow_installed']);

	return $available;
}

/**
* Create the followers table and the UCP opt-in column
*/
function sn_follow_install()
{
	global $db, $phpbb_root_path, $phpEx;

	if (!class_exists('phpbb_db_tools'))
	{
		include($phpbb_root_path . 'includes/db/db_tools.' . $phpEx);
	}

	$db_tools = new phpbb_db_tools($db);

	if (!$db_tools->sql_table_exists(SN_FOLLOWERS_TABLE))
	{
		$db_tools->sql_create_table(SN_FOLLOWERS_TABLE, array(
			'COLUMNS'		=> array(
				'user_id'		=> array('UINT', 0),
				'follower_id'	=> array('UINT', 0),
				'follow_time'	=> array('TIMESTAMP', 0),
			),
			'PRIMARY_KEY'	=> array('user_id', 'follower_id'),
			'KEYS'			=> array(
				'follower_id'	=> array('INDEX', 'follower_id'),
			),
		));
	}

	if (!$db_tools->sql_column_exists(SN_USERS_TABLE, 'sn_allow_followers'))
	{
		$db_tools->sql_column_add(SN_USERS_TABLE, 'sn_allow_followers', array('BOOL', 1));
	}

	set_config('sn_follow_installed', 2);
}

/**
* Viewer may manage / see the follower list of $user_id
*/
function sn_follow_can_view_list($user_id)
{
	global $user, $auth;

	if (!$user->data['is_registered'])
	{
		return false;
	}

	return ((int) $user_id === (int) $user->data['user_id']) || $auth->acl_get('a_user');
}

/**
* Friend (either direction) or foe (either direction) state between two users
*/
function sn_follow_relation($user_a, $user_b)
{
	global $db;

	$state = array('friend' => false, 'foe' => false);

	$sql = 'SELECT friend, foe
		FROM ' . ZEBRA_TABLE . '
		WHERE (user_id = ' . (int) $user_a . ' AND zebra_id = ' . (int) $user_b . ')
			OR (user_id = ' . (int) $user_b . ' AND zebra_id = ' . (int) $user_a . ')';
	$result = $db->sql_query($sql);
	while ($row = $db->sql_fetchrow($result))
	{
		$state['friend'] = $state['friend'] || !empty($row['friend']);
		$state['foe'] = $state['foe'] || !empty($row['foe']);
	}
	$db->sql_freeresult($result);

	return $state;
}

/**
* Follow state of the current user towards $target_id.
* Returns array(can_follow, is_following)
*/
function sn_follow_state($target_id)
{
	global $db, $user;

	$state = array('can_follow' => false, 'is_following' => false);
	$target_id = (int) $target_id;

	if (!sn_follow_available() || !$user->data['is_registered'] || $target_id == ANONYMOUS || $target_id === (int) $user->data['user_id'])
	{
		return $state;
	}

	$relation = sn_follow_relation($target_id, $user->data['user_id']);
	if ($relation['friend'] || $relation['foe'])
	{
		return $state;
	}

	$sql = 'SELECT follower_id
		FROM ' . SN_FOLLOWERS_TABLE . '
		WHERE user_id = ' . $target_id . '
			AND follower_id = ' . (int) $user->data['user_id'];
	$result = $db->sql_query_limit($sql, 1);
	$state['is_following'] = (bool) $db->sql_fetchfield('follower_id');
	$db->sql_freeresult($result);

	if (!$state['is_following'])
	{
		$sql = 'SELECT sn_allow_followers
			FROM ' . SN_USERS_TABLE . '
			WHERE user_id = ' . $target_id;
		$result = $db->sql_query_limit($sql, 1);
		$allow = $db->sql_fetchfield('sn_allow_followers');
		$db->sql_freeresult($result);

		$state['can_follow'] = ($allow === false || (int) $allow === 1);
	}

	return $state;
}

/**
* Friend and follower counts for a list of users
*/
function sn_follow_counts($user_ids)
{
	global $db;

	$user_ids = array_unique(array_map('intval', $user_ids));
	$counts = array();

	foreach ($user_ids as $id)
	{
		$counts[$id] = array('friends' => 0, 'followers' => 0, 'allow' => true);
	}

	if (!sizeof($user_ids))
	{
		return $counts;
	}

	$sql = 'SELECT z.user_id, COUNT(z.zebra_id) AS total
		FROM ' . ZEBRA_TABLE . ' z, ' . USERS_TABLE . ' u
		WHERE ' . $db->sql_in_set('z.user_id', $user_ids) . '
			AND z.friend = 1
			AND u.user_id = z.zebra_id
			AND u.user_type NOT IN (' . USER_INACTIVE . ', ' . USER_IGNORE . ')
		GROUP BY z.user_id';
	$result = $db->sql_query($sql);
	while ($row = $db->sql_fetchrow($result))
	{
		$counts[(int) $row['user_id']]['friends'] = (int) $row['total'];
	}
	$db->sql_freeresult($result);

	if (sn_follow_available())
	{
		$sql = 'SELECT f.user_id, COUNT(f.follower_id) AS total
			FROM ' . SN_FOLLOWERS_TABLE . ' f, ' . USERS_TABLE . ' u
			WHERE ' . $db->sql_in_set('f.user_id', $user_ids) . '
				AND u.user_id = f.follower_id
				AND u.user_type NOT IN (' . USER_INACTIVE . ', ' . USER_IGNORE . ')
			GROUP BY f.user_id';
		$result = $db->sql_query($sql);
		while ($row = $db->sql_fetchrow($result))
		{
			$counts[(int) $row['user_id']]['followers'] = (int) $row['total'];
		}
		$db->sql_freeresult($result);

		$sql = 'SELECT user_id, sn_allow_followers
			FROM ' . SN_USERS_TABLE . '
			WHERE ' . $db->sql_in_set('user_id', $user_ids);
		$result = $db->sql_query($sql);
		while ($row = $db->sql_fetchrow($result))
		{
			$counts[(int) $row['user_id']]['allow'] = ((int) $row['sn_allow_followers'] === 1);
		}
		$db->sql_freeresult($result);
	}

	return $counts;
}

/**
* Users the current viewer follows, restricted to $user_ids
*/
function sn_follow_viewer_following($user_ids)
{
	global $db, $user;

	$following = array();
	$user_ids = array_unique(array_map('intval', $user_ids));

	if (!sn_follow_available() || !$user->data['is_registered'] || !sizeof($user_ids))
	{
		return $following;
	}

	$sql = 'SELECT user_id
		FROM ' . SN_FOLLOWERS_TABLE . '
		WHERE follower_id = ' . (int) $user->data['user_id'] . '
			AND ' . $db->sql_in_set('user_id', $user_ids);
	$result = $db->sql_query($sql);
	while ($row = $db->sql_fetchrow($result))
	{
		$following[(int) $row['user_id']] = true;
	}
	$db->sql_freeresult($result);

	return $following;
}

/**
* Template URLs for a member
*/
function sn_follow_urls($target_id, $state, $redirect = '')
{
	global $phpbb_root_path, $phpEx;

	$target_id = (int) $target_id;
	$hash = generate_link_hash('sn_follow_' . $target_id);
	$redirect = ($redirect) ? '&amp;redirect=' . urlencode(str_replace('&amp;', '&', $redirect)) : '';

	return array(
		'U_SN_FOLLOW'			=> ($state['can_follow'] && !$state['is_following']) ? append_sid("{$phpbb_root_path}follow.$phpEx", "action=follow&amp;u=$target_id&amp;hash=$hash" . $redirect) : '',
		'U_SN_UNFOLLOW'			=> ($state['is_following']) ? append_sid("{$phpbb_root_path}follow.$phpEx", "action=unfollow&amp;u=$target_id&amp;hash=$hash" . $redirect) : '',
		'U_SN_FOLLOWERS_LIST'	=> (sn_follow_can_view_list($target_id)) ? append_sid("{$phpbb_root_path}follow.$phpEx", "action=list&amp;type=followers&amp;u=$target_id") : '',
		'U_SN_FRIENDS_LIST'		=> (sn_follow_can_view_list($target_id)) ? append_sid("{$phpbb_root_path}follow.$phpEx", "action=list&amp;type=friends&amp;u=$target_id") : '',
	);
}

/**
* Remove follow rows between two users (called when they become friends)
*/
function sn_follow_remove_pair($user_a, $user_b)
{
	global $db;

	if (!defined('SOCIALNET_INSTALLED') || !sn_follow_available())
	{
		return;
	}

	$sql = 'DELETE FROM ' . SN_FOLLOWERS_TABLE . '
		WHERE (user_id = ' . (int) $user_a . ' AND follower_id = ' . (int) $user_b . ')
			OR (user_id = ' . (int) $user_b . ' AND follower_id = ' . (int) $user_a . ')';
	$db->sql_query($sql);
}

/**
* Friends and followers of $author_id who can read $forum_id
*/
function sn_follow_audience($author_id, $forum_id)
{
	global $db, $auth;

	$author_id = (int) $author_id;
	$recipients = array();

	$sql = 'SELECT z.zebra_id AS uid
		FROM ' . ZEBRA_TABLE . ' z, ' . USERS_TABLE . ' u
		WHERE z.user_id = ' . $author_id . '
			AND z.friend = 1
			AND u.user_id = z.zebra_id
			AND u.user_type NOT IN (' . USER_INACTIVE . ', ' . USER_IGNORE . ')';
	$result = $db->sql_query($sql);
	while ($row = $db->sql_fetchrow($result))
	{
		$recipients[(int) $row['uid']] = true;
	}
	$db->sql_freeresult($result);

	if (sn_follow_available())
	{
		$sql = 'SELECT f.follower_id AS uid
			FROM ' . SN_FOLLOWERS_TABLE . ' f, ' . USERS_TABLE . ' u
			WHERE f.user_id = ' . $author_id . '
				AND u.user_id = f.follower_id
				AND u.user_type NOT IN (' . USER_INACTIVE . ', ' . USER_IGNORE . ')';
		$result = $db->sql_query($sql);
		while ($row = $db->sql_fetchrow($result))
		{
			$recipients[(int) $row['uid']] = true;
		}
		$db->sql_freeresult($result);
	}

	unset($recipients[$author_id]);
	$recipients = array_keys($recipients);

	if (!sizeof($recipients) || !$forum_id)
	{
		return $recipients;
	}

	$allowed = array();
	$acl_list = $auth->acl_get_list($recipients, 'f_read', (int) $forum_id);
	if (!empty($acl_list[(int) $forum_id]['f_read']))
	{
		$allowed = array_map('intval', $acl_list[(int) $forum_id]['f_read']);
	}

	return array_values(array_intersect($recipients, $allowed));
}

/**
* Send an SN notification (+ push) to a list of users
*/
function sn_follow_send($recipients, $text_key, $data, $push_message)
{
	global $socialnet, $phpEx;

	if (!sizeof($recipients))
	{
		return;
	}

	if (isset($socialnet) && is_object($socialnet) && isset($socialnet->notify) && is_object($socialnet->notify) && !empty($socialnet->notify->enabled))
	{
		$socialnet->notify->add(SN_NTF_FOLLOW, $recipients, array_merge(array('text' => $text_key), $data));
	}

	if (function_exists('trigger_user_push'))
	{
		$url = (!empty($data['link'])) ? generate_board_url() . '/' . str_replace('&amp;', '&', $data['link']) : '';
		foreach ($recipients as $uid)
		{
			trigger_user_push((int) $uid, 'activity', $push_message, $push_message, $url);
		}
	}
}

/**
* New topic / reply by the current user: notify friends and followers
*/
function sn_follow_notify_post($mode, $forum_id, $topic_id, $post_id, $subject)
{
	global $user, $phpEx;

	if (!defined('SOCIALNET_INSTALLED') || !$user->data['is_registered'])
	{
		return;
	}

	$recipients = sn_follow_audience($user->data['user_id'], $forum_id);
	$is_topic = ($mode == 'post');

	sn_follow_send($recipients, ($is_topic) ? 'SN_NTF_FOLLOW_NEW_TOPIC' : 'SN_NTF_FOLLOW_NEW_POST', array(
		'user'		=> $user->data['username'],
		'subject'	=> $subject,
		'link'		=> "viewtopic.$phpEx?p=" . (int) $post_id,
	), $user->data['username'] . (($is_topic) ? ' started a new topic: ' : ' replied to: ') . html_entity_decode((string) $subject, ENT_COMPAT, 'UTF-8'));
}

/**
* New post reaction by the current user: notify friends and followers
*/
function sn_follow_notify_reaction($post_id)
{
	global $db, $user, $phpEx;

	if (!defined('SOCIALNET_INSTALLED') || !$user->data['is_registered'])
	{
		return;
	}

	$sql = 'SELECT p.forum_id, p.poster_id, p.post_subject, t.topic_title
		FROM ' . POSTS_TABLE . ' p, ' . TOPICS_TABLE . ' t
		WHERE p.post_id = ' . (int) $post_id . '
			AND t.topic_id = p.topic_id';
	$result = $db->sql_query($sql);
	$row = $db->sql_fetchrow($result);
	$db->sql_freeresult($result);

	if (!$row)
	{
		return;
	}

	// The post author already receives the regular reaction notification
	$recipients = array_diff(sn_follow_audience($user->data['user_id'], (int) $row['forum_id']), array((int) $row['poster_id']));
	$subject = ($row['post_subject'] !== '') ? $row['post_subject'] : $row['topic_title'];

	sn_follow_send(array_values($recipients), 'SN_NTF_FOLLOW_REACTION', array(
		'user'		=> $user->data['username'],
		'subject'	=> $subject,
		'link'		=> "viewtopic.$phpEx?p=" . (int) $post_id,
	), $user->data['username'] . ' reacted to: ' . html_entity_decode((string) $subject, ENT_COMPAT, 'UTF-8'));
}

/**
* Profile updated by the current user: notify friends and followers (max once a day)
*/
function sn_follow_notify_profile()
{
	global $cache, $user, $phpbb_root_path, $phpEx;

	if (!defined('SOCIALNET_INSTALLED') || !$user->data['is_registered'])
	{
		return;
	}

	$user_id = (int) $user->data['user_id'];
	$cache_key = '_sn_follow_profile_' . $user_id;

	if ($cache->get($cache_key))
	{
		return;
	}

	$recipients = sn_follow_audience($user_id, 0);

	if (!sizeof($recipients))
	{
		return;
	}

	$cache->put($cache_key, time(), 86400);

	global $socialnet;
	$link = "memberlist.$phpEx?mode=viewprofile&amp;u=" . $user_id;

	if (isset($socialnet) && is_object($socialnet) && isset($socialnet->notify) && is_object($socialnet->notify) && !empty($socialnet->notify->enabled))
	{
		$socialnet->notify->add(SN_NTF_FOLLOW, $recipients, array(
			'text'		=> 'SN_NTF_FOLLOW_PROFILE',
			'user'		=> $user->data['username'],
			'subject'	=> $user->data['username'],
			'link'		=> $link,
		));
	}

	if (!function_exists('im3_push_users'))
	{
		include_once($phpbb_root_path . 'includes/functions_push.' . $phpEx);
	}

	if (function_exists('im3_push_users'))
	{
		im3_push_users($recipients, 'profile', 'PUSH_PROFILE', array($user->data['username']), generate_board_url() . '/' . str_replace('&amp;', '&', $link), array($user_id));
	}
}
