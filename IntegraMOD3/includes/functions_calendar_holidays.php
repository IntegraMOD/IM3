<?php
/**
*
* @package calendar
* @copyright (c) 2026 IntegraMOD
* @license http://opensource.org/licenses/gpl-license.php GNU Public License
*
* Public holidays are calculated from date rules, not a stored list of dates.
* Fixed days, nth-weekday rules, the Gregorian and Julian Easter computus, and
* the civil Hebrew calendar stay correct every year without a download or an
* external service.
*/

/**
* @ignore
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

/**
* Ensure holiday config keys exist so the calendar can show holidays before ACP is saved.
*
* The cached config can omit a row that is already in the database. set_config()
* then sees no in-memory key and zero updated rows, and its INSERT hits the
* primary key. Load an existing row instead of inserting it again.
*/
function calendar_ensure_holiday_config()
{
	global $cache, $config, $db;

	$defaults = array(
		'calendar_show_holidays'	=> '1',
		'calendar_holiday_region'	=> 'us',
	);

	$missing = array();
	foreach ($defaults as $name => $value)
	{
		if (!isset($config[$name]))
		{
			$missing[$name] = $value;
		}
	}

	if ($missing)
	{
		$sql = 'SELECT config_name, config_value
			FROM ' . CONFIG_TABLE . '
			WHERE ' . $db->sql_in_set('config_name', array_keys($missing));
		$result = $db->sql_query($sql);
		while ($row = $db->sql_fetchrow($result))
		{
			$config[$row['config_name']] = $row['config_value'];
			unset($missing[$row['config_name']]);
		}
		$db->sql_freeresult($result);

		// Present in the table but absent from the cached config. Rebuild it.
		if (count($missing) < count($defaults))
		{
			$cache->destroy('config');
		}

		foreach ($missing as $name => $value)
		{
			set_config($name, $value);
			$config[$name] = $value;
		}
	}

	if (empty($config['calendar_holiday_region']) || !isset(calendar_holiday_regions()[$config['calendar_holiday_region']]))
	{
		set_config('calendar_holiday_region', 'us');
		$config['calendar_holiday_region'] = 'us';
	}
}

/**
* Board-wide holiday calendars. Keys are stored in config; labels are language keys.
*/
function calendar_holiday_regions()
{
	return array(
		'us' => 'HOLIDAY_REGION_US',
		'uk' => 'HOLIDAY_REGION_UK',
		'ca' => 'HOLIDAY_REGION_CA',
		'au' => 'HOLIDAY_REGION_AU',
		'de' => 'HOLIDAY_REGION_DE',
		'fr' => 'HOLIDAY_REGION_FR',
		'nl' => 'HOLIDAY_REGION_NL',
		'es' => 'HOLIDAY_REGION_ES',
		'pl' => 'HOLIDAY_REGION_PL',
		'ie' => 'HOLIDAY_REGION_IE',
		'ua' => 'HOLIDAY_REGION_UA',
		'md' => 'HOLIDAY_REGION_MD',
		'mx' => 'HOLIDAY_REGION_MX',
		'il' => 'HOLIDAY_REGION_IL',
	);
}

/**
* Whether the current viewer should see holidays.
* ACP override wins; otherwise the calendar-settings cookie, then the board default.
*/
function calendar_show_holidays()
{
	global $config;

	calendar_ensure_holiday_config();

	if (!empty($config['calendar_override_user']))
	{
		return !empty($config['calendar_show_holidays']);
	}

	$cookie = $config['cookie_name'] . '_cal_holidays';
	if (isset($_COOKIE[$cookie]))
	{
		return request_var($cookie, 0, false, true) ? true : false;
	}

	return !empty($config['calendar_show_holidays']);
}

function calendar_holiday_region()
{
	global $config;

	calendar_ensure_holiday_config();
	$region = $config['calendar_holiday_region'];

	return isset(calendar_holiday_regions()[$region]) ? $region : 'us';
}

/**
* Anonymous Gregorian computus. Returns month and day of Easter Sunday.
*/
function calendar_easter($year)
{
	$year = (int) $year;
	$a = $year % 19;
	$b = (int) ($year / 100);
	$c = $year % 100;
	$d = (int) ($b / 4);
	$e = $b % 4;
	$f = (int) (($b + 8) / 25);
	$g = (int) (($b - $f + 1) / 3);
	$h = (19 * $a + $b - $d - $g + 15) % 30;
	$i = (int) ($c / 4);
	$k = $c % 4;
	$l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
	$m = (int) (($a + 11 * $h + 22 * $l) / 451);
	$month = (int) (($h + $l - 7 * $m + 114) / 31);
	$day = (($h + $l - 7 * $m + 114) % 31) + 1;

	return array($month, $day);
}

/**
* Nth weekday of a month. $weekday is 0 (Sunday) through 6 (Saturday). $nth is 1-5, or -1 for the last.
*/
function calendar_nth_weekday($year, $month, $weekday, $nth)
{
	$year = (int) $year;
	$month = (int) $month;
	$weekday = (int) $weekday;
	$nth = (int) $nth;

	if ($nth > 0)
	{
		$first = gmmktime(0, 0, 0, $month, 1, $year);
		$delta = ($weekday - (int) gmdate('w', $first) + 7) % 7;
		$day = 1 + $delta + (7 * ($nth - 1));
	}
	else
	{
		$last_day = (int) gmdate('t', gmmktime(0, 0, 0, $month, 1, $year));
		$last = gmmktime(0, 0, 0, $month, $last_day, $year);
		$delta = ((int) gmdate('w', $last) - $weekday + 7) % 7;
		$day = $last_day - $delta;
	}

	return gmmktime(0, 0, 0, $month, $day, $year);
}

function calendar_holiday_label($key, $flag = '')
{
	global $user;

	$name = (isset($user->lang[$key]) && $user->lang[$key] !== '') ? $user->lang[$key] : $key;
	if ($flag === 'observed' && !empty($user->lang['HOLIDAY_OBSERVED']))
	{
		$name = sprintf($user->lang['HOLIDAY_OBSERVED'], $name);
	}
	else if ($flag === 'substitute' && !empty($user->lang['HOLIDAY_SUBSTITUTE']))
	{
		$name = sprintf($user->lang['HOLIDAY_SUBSTITUTE'], $name);
	}

	return $name;
}

function calendar_holiday_push(&$items, $timestamp, $key, $flag = '')
{
	$items[] = array(
		'ts'	=> (int) $timestamp,
		'key'	=> $key,
		'flag'	=> $flag,
	);
}

function calendar_add_fixed(&$items, $year, $month, $day, $key, $observe = '')
{
	$year = (int) $year;
	$month = (int) $month;
	$day = (int) $day;
	if (!checkdate($month, $day, $year))
	{
		return;
	}

	$ts = gmmktime(0, 0, 0, $month, $day, $year);
	calendar_holiday_push($items, $ts, $key);

	if ($observe === '')
	{
		return;
	}

	$weekday = (int) gmdate('w', $ts);
	if ($observe === 'nearest')
	{
		if ($weekday === 6 && (int) gmdate('Y', $ts - 86400) === $year)
		{
			calendar_holiday_push($items, $ts - 86400, $key, 'observed');
		}
		else if ($weekday === 0)
		{
			calendar_holiday_push($items, $ts + 86400, $key, 'observed');
		}
	}
	else if ($observe === 'monday')
	{
		if ($weekday === 6)
		{
			calendar_holiday_push($items, $ts + (2 * 86400), $key, 'substitute');
		}
		else if ($weekday === 0)
		{
			calendar_holiday_push($items, $ts + 86400, $key, 'substitute');
		}
	}
}

function calendar_add_nth(&$items, $year, $month, $weekday, $nth, $key)
{
	calendar_holiday_push($items, calendar_nth_weekday($year, $month, $weekday, $nth), $key);
}

function calendar_add_easter(&$items, $year, $offset, $key)
{
	list($month, $day) = calendar_easter($year);
	calendar_holiday_push($items, gmmktime(0, 0, 0, $month, $day + (int) $offset, (int) $year), $key);
}

/**
* Julian computus, then the Gregorian-Julian day difference for that year.
* Returns the Gregorian month and day of Orthodox Easter Sunday.
*/
function calendar_orthodox_easter($year)
{
	$year = (int) $year;
	$a = $year % 19;
	$b = $year % 4;
	$c = $year % 7;
	$d = (19 * $a + 15) % 30;
	$e = (2 * $b + 4 * $c + 6 * $d + 6) % 7;
	$f = $d + $e;

	if ($f <= 9)
	{
		$day = 22 + $f;
		$month = 3;
	}
	else
	{
		$day = $f - 9;
		$month = 4;
	}

	$day += (int) ($year / 100) - (int) ($year / 400) - 2;
	$lengths = array(1 => 31, 2 => 28, 3 => 31, 4 => 30, 5 => 31, 6 => 30, 7 => 31, 8 => 31, 9 => 30, 10 => 31, 11 => 30, 12 => 31);
	while ($day > $lengths[$month])
	{
		$day -= $lengths[$month];
		$month++;
	}

	return array($month, $day);
}

function calendar_add_orthodox_easter(&$items, $year, $offset, $key)
{
	list($month, $day) = calendar_orthodox_easter($year);
	calendar_holiday_push($items, gmmktime(0, 0, 0, $month, $day + (int) $offset, (int) $year), $key);
}

/**
* Weekday of a Gregorian date, 0 (Sunday) through 6 (Saturday), without using the server timezone.
*/
function calendar_weekday($year, $month, $day)
{
	return calendar_gregorian_rd((int) $year, (int) $month, (int) $day) % 7;
}

function calendar_gregorian_rd($year, $month, $day)
{
	$y = (int) $year - 1;
	$leap = (((int) $year % 4) === 0 && (((int) $year % 100) !== 0 || ((int) $year % 400) === 0));
	$adjust = ((int) $month <= 2) ? 0 : ($leap ? -1 : -2);

	return 365 * $y + (int) ($y / 4) - (int) ($y / 100) + (int) ($y / 400) + (int) ((367 * (int) $month - 362) / 12) + $adjust + (int) $day;
}

function calendar_rd_to_gregorian($rd)
{
	$rd = (int) $rd;
	$guess = (int) (($rd * 400) / 146097);
	$year = $guess;
	for ($y = $guess - 2; $y <= $guess + 2; $y++)
	{
		if (calendar_gregorian_rd($y, 1, 1) <= $rd && calendar_gregorian_rd($y + 1, 1, 1) > $rd)
		{
			$year = $y;
			break;
		}
	}

	$doy = $rd - calendar_gregorian_rd($year, 1, 1);
	$leap = (($year % 4) === 0 && (($year % 100) !== 0 || ($year % 400) === 0));
	$lengths = array(31, $leap ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31);
	$month = 1;
	foreach ($lengths as $length)
	{
		if ($doy < $length)
		{
			break;
		}
		$doy -= $length;
		$month++;
	}

	return array($year, $month, $doy + 1);
}

/**
* Civil Hebrew calendar. Month 1 is Nisan and month 7 is Tishrei.
* The day index is counted from the BeHaRaD molad epoch; -1373428 is its Rata Die offset.
*/
function calendar_hebrew_leap($year)
{
	return ((7 * (int) $year + 1) % 19) < 7;
}

function calendar_hebrew_rosh_index($year)
{
	$year = (int) $year;
	$months = (int) ((235 * $year - 234) / 19);
	$parts = 31524 + $months * (29 * 25920 + 13753);
	$day = (int) ($parts / 25920);
	$remainder = $parts % 25920;
	$hours = (int) ($remainder / 1080);
	$chalakim = $remainder % 1080;
	$weekday = $day % 7;
	$postpone = 0;

	if ($weekday === 2 && !calendar_hebrew_leap($year) && ($hours > 9 || ($hours === 9 && $chalakim >= 204)))
	{
		$postpone = 2;
	}
	else if ($weekday === 1 && calendar_hebrew_leap($year - 1) && ($hours > 15 || ($hours === 15 && $chalakim >= 589)))
	{
		$postpone = 1;
	}
	else
	{
		if ($hours >= 18)
		{
			$day++;
			$weekday = $day % 7;
		}
		if ($weekday === 0 || $weekday === 3 || $weekday === 5)
		{
			$postpone = 1;
		}
	}

	return $day + $postpone;
}

function calendar_hebrew_year_days($year)
{
	return calendar_hebrew_rosh_index((int) $year + 1) - calendar_hebrew_rosh_index($year);
}

function calendar_hebrew_month_days($year, $month)
{
	$year = (int) $year;
	$month = (int) $month;
	$length = calendar_hebrew_year_days($year);
	$long_heshvan = ($length === 355 || $length === 385);
	$short_kislev = ($length === 353 || $length === 383);

	if (in_array($month, array(2, 4, 6, 10, 13), true))
	{
		return 29;
	}
	if ($month === 12)
	{
		return calendar_hebrew_leap($year) ? 30 : 29;
	}
	if ($month === 8 && !$long_heshvan)
	{
		return 29;
	}
	if ($month === 9 && $short_kislev)
	{
		return 29;
	}

	return 30;
}

function calendar_hebrew_days_from_rosh($year, $month, $day)
{
	$year = (int) $year;
	$month = (int) $month;
	$sum = 0;

	if ($month >= 7)
	{
		for ($cursor = 7; $cursor < $month; $cursor++)
		{
			$sum += calendar_hebrew_month_days($year, $cursor);
		}
	}
	else
	{
		$last = calendar_hebrew_leap($year) ? 13 : 12;
		for ($cursor = 7; $cursor <= $last; $cursor++)
		{
			$sum += calendar_hebrew_month_days($year, $cursor);
		}
		for ($cursor = 1; $cursor < $month; $cursor++)
		{
			$sum += calendar_hebrew_month_days($year, $cursor);
		}
	}

	return $sum + (int) $day - 1;
}

function calendar_hebrew_gregorian($year, $month, $day)
{
	$rd = calendar_hebrew_rosh_index($year) - 1373428 + calendar_hebrew_days_from_rosh($year, $month, $day);
	return calendar_rd_to_gregorian($rd);
}

function calendar_add_hebrew(&$items, $hyear, $hmonth, $hday, $key, $gregorian_year)
{
	list($year, $month, $day) = calendar_hebrew_gregorian($hyear, $hmonth, $hday);
	if ($year !== (int) $gregorian_year)
	{
		return;
	}

	calendar_holiday_push($items, gmmktime(0, 0, 0, $month, $day, $year), $key);
}

/**
* First Monday in February, or 1 February when that date is a Friday. Introduced in 2023.
*/
function calendar_add_st_brigid(&$items, $year)
{
	$year = (int) $year;
	if ($year < 2023)
	{
		return;
	}

	if (calendar_weekday($year, 2, 1) === 5)
	{
		calendar_add_fixed($items, $year, 2, 1, 'HOLIDAY_ST_BRIGID');
	}
	else
	{
		calendar_add_nth($items, $year, 2, 1, 1, 'HOLIDAY_ST_BRIGID');
	}
}

/**
* 5 Iyar, moved so it does not fall on Friday, Saturday, or the day after Saturday.
*/
function calendar_add_israel_independence(&$items, $year)
{
	$year = (int) $year;
	$hyear = $year + 3760;
	list($gy, $gm, $gd) = calendar_hebrew_gregorian($hyear, 2, 5);
	$weekday = calendar_weekday($gy, $gm, $gd);
	$hday = 5;

	if ($weekday === 5)
	{
		$hday = 4;
	}
	else if ($weekday === 6)
	{
		$hday = 3;
	}
	else if ($weekday === 1)
	{
		$hday = 6;
	}

	calendar_add_hebrew($items, $hyear, 2, $hday, 'HOLIDAY_INDEPENDENCE', $year);
}

/**
* Statutory Israeli rest days. Hanukkah, Purim and memorial days are not rest days.
*/
function calendar_add_israel(&$items, $year)
{
	$year = (int) $year;
	$spring = $year + 3760;
	$autumn = $year + 3761;

	calendar_add_hebrew($items, $autumn, 7, 1, 'HOLIDAY_ROSH_HASHANAH', $year);
	calendar_add_hebrew($items, $autumn, 7, 2, 'HOLIDAY_ROSH_HASHANAH', $year);
	calendar_add_hebrew($items, $autumn, 7, 10, 'HOLIDAY_YOM_KIPPUR', $year);
	calendar_add_hebrew($items, $autumn, 7, 15, 'HOLIDAY_SUKKOT', $year);
	calendar_add_hebrew($items, $autumn, 7, 22, 'HOLIDAY_SIMCHAT_TORAH', $year);
	calendar_add_hebrew($items, $spring, 1, 15, 'HOLIDAY_PASSOVER', $year);
	calendar_add_hebrew($items, $spring, 1, 21, 'HOLIDAY_PASSOVER_VII', $year);
	calendar_add_israel_independence($items, $year);
	calendar_add_hebrew($items, $spring, 3, 6, 'HOLIDAY_SHAVUOT', $year);
}

/**
* England and Wales Christmas/Boxing substitute days.
* The named days stay on 25 and 26 December; substitute bank holidays are added when those fall on a weekend.
*/
function calendar_add_uk_christmas(&$items, $year)
{
	$year = (int) $year;
	calendar_add_fixed($items, $year, 12, 25, 'HOLIDAY_CHRISTMAS');
	calendar_add_fixed($items, $year, 12, 26, 'HOLIDAY_BOXING');

	$weekday = (int) gmdate('w', gmmktime(0, 0, 0, 12, 25, $year));
	if ($weekday === 6)
	{
		calendar_holiday_push($items, gmmktime(0, 0, 0, 12, 27, $year), 'HOLIDAY_CHRISTMAS', 'substitute');
		calendar_holiday_push($items, gmmktime(0, 0, 0, 12, 28, $year), 'HOLIDAY_BOXING', 'substitute');
	}
	else if ($weekday === 0)
	{
		calendar_holiday_push($items, gmmktime(0, 0, 0, 12, 27, $year), 'HOLIDAY_CHRISTMAS', 'substitute');
	}
	else if ($weekday === 5)
	{
		calendar_holiday_push($items, gmmktime(0, 0, 0, 12, 28, $year), 'HOLIDAY_BOXING', 'substitute');
	}
}

function calendar_holiday_items($year, $region)
{
	$items = array();
	$year = (int) $year;

	switch ($region)
	{
		case 'uk':
			calendar_add_fixed($items, $year, 1, 1, 'HOLIDAY_NEW_YEAR', 'monday');
			calendar_add_easter($items, $year, -2, 'HOLIDAY_GOOD_FRIDAY');
			calendar_add_easter($items, $year, 1, 'HOLIDAY_EASTER_MONDAY');
			calendar_add_nth($items, $year, 5, 1, 1, 'HOLIDAY_EARLY_MAY');
			calendar_add_nth($items, $year, 5, 1, -1, 'HOLIDAY_SPRING_BANK');
			calendar_add_nth($items, $year, 8, 1, -1, 'HOLIDAY_SUMMER_BANK');
			calendar_add_uk_christmas($items, $year);
		break;

		case 'ca':
			calendar_add_fixed($items, $year, 1, 1, 'HOLIDAY_NEW_YEAR', 'nearest');
			calendar_add_easter($items, $year, -2, 'HOLIDAY_GOOD_FRIDAY');
			calendar_add_easter($items, $year, 1, 'HOLIDAY_EASTER_MONDAY');
			calendar_holiday_push($items, calendar_monday_on_or_before($year, 5, 24), 'HOLIDAY_VICTORIA');
			calendar_add_fixed($items, $year, 7, 1, 'HOLIDAY_CANADA', 'nearest');
			calendar_add_nth($items, $year, 9, 1, 1, 'HOLIDAY_LABOR');
			if ($year >= 2021)
			{
				calendar_add_fixed($items, $year, 9, 30, 'HOLIDAY_TRUTH_RECONCILIATION', 'nearest');
			}
			calendar_add_nth($items, $year, 10, 1, 2, 'HOLIDAY_CA_THANKSGIVING');
			calendar_add_fixed($items, $year, 11, 11, 'HOLIDAY_REMEMBRANCE');
			calendar_add_fixed($items, $year, 12, 25, 'HOLIDAY_CHRISTMAS', 'nearest');
			calendar_add_fixed($items, $year, 12, 26, 'HOLIDAY_BOXING', 'nearest');
		break;

		case 'au':
			calendar_add_fixed($items, $year, 1, 1, 'HOLIDAY_NEW_YEAR', 'monday');
			calendar_add_fixed($items, $year, 1, 26, 'HOLIDAY_AUSTRALIA', 'monday');
			calendar_add_easter($items, $year, -2, 'HOLIDAY_GOOD_FRIDAY');
			calendar_add_easter($items, $year, 0, 'HOLIDAY_EASTER');
			calendar_add_easter($items, $year, 1, 'HOLIDAY_EASTER_MONDAY');
			calendar_add_fixed($items, $year, 4, 25, 'HOLIDAY_ANZAC');
			calendar_add_uk_christmas($items, $year);
		break;

		case 'de':
			calendar_add_fixed($items, $year, 1, 1, 'HOLIDAY_NEW_YEAR');
			calendar_add_easter($items, $year, -2, 'HOLIDAY_GOOD_FRIDAY');
			calendar_add_easter($items, $year, 0, 'HOLIDAY_EASTER');
			calendar_add_easter($items, $year, 1, 'HOLIDAY_EASTER_MONDAY');
			calendar_add_fixed($items, $year, 5, 1, 'HOLIDAY_LABOUR');
			calendar_add_easter($items, $year, 39, 'HOLIDAY_ASCENSION');
			calendar_add_easter($items, $year, 49, 'HOLIDAY_WHIT_SUNDAY');
			calendar_add_easter($items, $year, 50, 'HOLIDAY_WHIT_MONDAY');
			calendar_add_fixed($items, $year, 10, 3, 'HOLIDAY_GERMAN_UNITY');
			calendar_add_fixed($items, $year, 12, 25, 'HOLIDAY_CHRISTMAS');
			calendar_add_fixed($items, $year, 12, 26, 'HOLIDAY_BOXING');
		break;

		case 'fr':
			calendar_add_fixed($items, $year, 1, 1, 'HOLIDAY_NEW_YEAR');
			calendar_add_easter($items, $year, 1, 'HOLIDAY_EASTER_MONDAY');
			calendar_add_fixed($items, $year, 5, 1, 'HOLIDAY_LABOUR');
			calendar_add_fixed($items, $year, 5, 8, 'HOLIDAY_VE_DAY');
			calendar_add_easter($items, $year, 39, 'HOLIDAY_ASCENSION');
			calendar_add_easter($items, $year, 50, 'HOLIDAY_WHIT_MONDAY');
			calendar_add_fixed($items, $year, 7, 14, 'HOLIDAY_BASTILLE');
			calendar_add_fixed($items, $year, 8, 15, 'HOLIDAY_ASSUMPTION');
			calendar_add_fixed($items, $year, 11, 1, 'HOLIDAY_ALL_SAINTS');
			calendar_add_fixed($items, $year, 11, 11, 'HOLIDAY_ARMISTICE');
			calendar_add_fixed($items, $year, 12, 25, 'HOLIDAY_CHRISTMAS');
		break;

		case 'nl':
			calendar_add_fixed($items, $year, 1, 1, 'HOLIDAY_NEW_YEAR');
			calendar_add_easter($items, $year, -2, 'HOLIDAY_GOOD_FRIDAY');
			calendar_add_easter($items, $year, 0, 'HOLIDAY_EASTER');
			calendar_add_easter($items, $year, 1, 'HOLIDAY_EASTER_MONDAY');
			if ($year >= 2014)
			{
				$kings = gmmktime(0, 0, 0, 4, 27, $year);
				if ((int) gmdate('w', $kings) === 0)
				{
					$kings -= 86400;
				}
				calendar_holiday_push($items, $kings, 'HOLIDAY_KINGS_DAY');
			}
			else
			{
				calendar_add_fixed($items, $year, 4, 30, 'HOLIDAY_QUEENS_DAY');
			}
			calendar_add_fixed($items, $year, 5, 5, 'HOLIDAY_LIBERATION');
			calendar_add_easter($items, $year, 39, 'HOLIDAY_ASCENSION');
			calendar_add_easter($items, $year, 49, 'HOLIDAY_WHIT_SUNDAY');
			calendar_add_easter($items, $year, 50, 'HOLIDAY_WHIT_MONDAY');
			calendar_add_fixed($items, $year, 12, 25, 'HOLIDAY_CHRISTMAS');
			calendar_add_fixed($items, $year, 12, 26, 'HOLIDAY_BOXING');
		break;

		case 'es':
			calendar_add_fixed($items, $year, 1, 1, 'HOLIDAY_NEW_YEAR');
			calendar_add_fixed($items, $year, 1, 6, 'HOLIDAY_EPIPHANY');
			calendar_add_easter($items, $year, -2, 'HOLIDAY_GOOD_FRIDAY');
			calendar_add_fixed($items, $year, 5, 1, 'HOLIDAY_LABOUR');
			calendar_add_fixed($items, $year, 8, 15, 'HOLIDAY_ASSUMPTION');
			calendar_add_fixed($items, $year, 10, 12, 'HOLIDAY_HISPANIC');
			calendar_add_fixed($items, $year, 11, 1, 'HOLIDAY_ALL_SAINTS');
			calendar_add_fixed($items, $year, 12, 6, 'HOLIDAY_CONSTITUTION');
			calendar_add_fixed($items, $year, 12, 8, 'HOLIDAY_IMMACULATE');
			calendar_add_fixed($items, $year, 12, 25, 'HOLIDAY_CHRISTMAS');
		break;

		case 'pl':
			calendar_add_fixed($items, $year, 1, 1, 'HOLIDAY_NEW_YEAR');
			if ($year >= 2011)
			{
				calendar_add_fixed($items, $year, 1, 6, 'HOLIDAY_EPIPHANY');
			}
			calendar_add_easter($items, $year, 0, 'HOLIDAY_EASTER');
			calendar_add_easter($items, $year, 1, 'HOLIDAY_EASTER_MONDAY');
			calendar_add_fixed($items, $year, 5, 1, 'HOLIDAY_LABOUR');
			calendar_add_fixed($items, $year, 5, 3, 'HOLIDAY_CONSTITUTION');
			calendar_add_easter($items, $year, 49, 'HOLIDAY_WHIT_SUNDAY');
			calendar_add_easter($items, $year, 60, 'HOLIDAY_CORPUS_CHRISTI');
			calendar_add_fixed($items, $year, 8, 15, 'HOLIDAY_ASSUMPTION');
			calendar_add_fixed($items, $year, 11, 1, 'HOLIDAY_ALL_SAINTS');
			calendar_add_fixed($items, $year, 11, 11, 'HOLIDAY_INDEPENDENCE');
			if ($year >= 2025)
			{
				calendar_add_fixed($items, $year, 12, 24, 'HOLIDAY_CHRISTMAS_EVE');
			}
			calendar_add_fixed($items, $year, 12, 25, 'HOLIDAY_CHRISTMAS');
			calendar_add_fixed($items, $year, 12, 26, 'HOLIDAY_SECOND_CHRISTMAS');
		break;

		case 'ie':
			calendar_add_fixed($items, $year, 1, 1, 'HOLIDAY_NEW_YEAR');
			calendar_add_st_brigid($items, $year);
			calendar_add_fixed($items, $year, 3, 17, 'HOLIDAY_ST_PATRICK');
			calendar_add_easter($items, $year, 1, 'HOLIDAY_EASTER_MONDAY');
			calendar_add_nth($items, $year, 5, 1, 1, 'HOLIDAY_MAY_DAY');
			calendar_add_nth($items, $year, 6, 1, 1, 'HOLIDAY_JUNE_BANK');
			calendar_add_nth($items, $year, 8, 1, 1, 'HOLIDAY_AUGUST_BANK');
			calendar_add_nth($items, $year, 10, 1, -1, 'HOLIDAY_OCTOBER_BANK');
			calendar_add_fixed($items, $year, 12, 25, 'HOLIDAY_CHRISTMAS');
			calendar_add_fixed($items, $year, 12, 26, 'HOLIDAY_ST_STEPHEN');
		break;

		case 'ua':
			calendar_add_fixed($items, $year, 1, 1, 'HOLIDAY_NEW_YEAR');
			if ($year <= 2023)
			{
				calendar_add_fixed($items, $year, 1, 7, 'HOLIDAY_ORTHODOX_CHRISTMAS');
			}
			calendar_add_fixed($items, $year, 3, 8, 'HOLIDAY_WOMENS_DAY');
			calendar_add_orthodox_easter($items, $year, 0, 'HOLIDAY_EASTER');
			calendar_add_fixed($items, $year, 5, 1, 'HOLIDAY_LABOUR');
			if ($year >= 2024)
			{
				calendar_add_fixed($items, $year, 5, 8, 'HOLIDAY_UA_VICTORY');
			}
			else
			{
				calendar_add_fixed($items, $year, 5, 9, 'HOLIDAY_VICTORY_DAY');
			}
			calendar_add_orthodox_easter($items, $year, 49, 'HOLIDAY_TRINITY');
			calendar_add_fixed($items, $year, 6, 28, 'HOLIDAY_CONSTITUTION');
			if ($year === 2022 || $year === 2023)
			{
				calendar_add_fixed($items, $year, 7, 28, 'HOLIDAY_STATEHOOD');
			}
			else if ($year >= 2024)
			{
				calendar_add_fixed($items, $year, 7, 15, 'HOLIDAY_STATEHOOD');
			}
			calendar_add_fixed($items, $year, 8, 24, 'HOLIDAY_INDEPENDENCE');
			if ($year >= 2015 && $year <= 2022)
			{
				calendar_add_fixed($items, $year, 10, 14, 'HOLIDAY_DEFENDERS');
			}
			else if ($year >= 2023)
			{
				calendar_add_fixed($items, $year, 10, 1, 'HOLIDAY_DEFENDERS');
			}
			if ($year >= 2023)
			{
				calendar_add_fixed($items, $year, 12, 25, 'HOLIDAY_CHRISTMAS');
			}
		break;

		case 'md':
			calendar_add_fixed($items, $year, 1, 1, 'HOLIDAY_NEW_YEAR');
			calendar_add_fixed($items, $year, 1, 7, 'HOLIDAY_ORTHODOX_CHRISTMAS');
			calendar_add_fixed($items, $year, 1, 8, 'HOLIDAY_ORTHODOX_CHRISTMAS_2');
			calendar_add_fixed($items, $year, 3, 8, 'HOLIDAY_WOMENS_DAY');
			calendar_add_orthodox_easter($items, $year, 0, 'HOLIDAY_EASTER');
			calendar_add_orthodox_easter($items, $year, 1, 'HOLIDAY_EASTER_MONDAY');
			calendar_add_orthodox_easter($items, $year, 8, 'HOLIDAY_MEMORIAL_EASTER');
			calendar_add_fixed($items, $year, 5, 1, 'HOLIDAY_LABOUR');
			calendar_add_fixed($items, $year, 5, 9, 'HOLIDAY_VICTORY_DAY');
			calendar_add_fixed($items, $year, 5, 9, 'HOLIDAY_EUROPE_DAY');
			calendar_add_fixed($items, $year, 6, 1, 'HOLIDAY_CHILDRENS_DAY');
			calendar_add_fixed($items, $year, 8, 27, 'HOLIDAY_INDEPENDENCE');
			calendar_add_fixed($items, $year, 8, 31, 'HOLIDAY_LANGUAGE_DAY');
			calendar_add_fixed($items, $year, 12, 25, 'HOLIDAY_CHRISTMAS');
		break;

		case 'mx':
			calendar_add_fixed($items, $year, 1, 1, 'HOLIDAY_NEW_YEAR');
			if ($year >= 2006)
			{
				calendar_add_nth($items, $year, 2, 1, 1, 'HOLIDAY_CONSTITUTION');
				calendar_add_nth($items, $year, 3, 1, 3, 'HOLIDAY_JUAREZ');
				calendar_add_nth($items, $year, 11, 1, 3, 'HOLIDAY_REVOLUTION');
			}
			else
			{
				calendar_add_fixed($items, $year, 2, 5, 'HOLIDAY_CONSTITUTION');
				calendar_add_fixed($items, $year, 3, 21, 'HOLIDAY_JUAREZ');
				calendar_add_fixed($items, $year, 11, 20, 'HOLIDAY_REVOLUTION');
			}
			calendar_add_fixed($items, $year, 5, 1, 'HOLIDAY_LABOUR');
			calendar_add_fixed($items, $year, 9, 16, 'HOLIDAY_INDEPENDENCE');
			if ($year >= 1934 && ($year % 6) === 2)
			{
				calendar_add_fixed($items, $year, ($year >= 2024) ? 10 : 12, 1, 'HOLIDAY_INAUGURATION');
			}
			calendar_add_fixed($items, $year, 12, 25, 'HOLIDAY_CHRISTMAS');
		break;

		case 'il':
			calendar_add_israel($items, $year);
		break;

		case 'us':
		default:
			calendar_add_fixed($items, $year, 1, 1, 'HOLIDAY_NEW_YEAR', 'nearest');
			calendar_add_incoming_new_year($items, $year);
			calendar_add_nth($items, $year, 1, 1, 3, 'HOLIDAY_MLK');
			calendar_add_nth($items, $year, 2, 1, 3, 'HOLIDAY_PRESIDENTS');
			calendar_add_easter($items, $year, 0, 'HOLIDAY_EASTER');
			calendar_add_nth($items, $year, 5, 1, -1, 'HOLIDAY_MEMORIAL');
			if ($year >= 2021)
			{
				calendar_add_fixed($items, $year, 6, 19, 'HOLIDAY_JUNETEENTH', 'nearest');
			}
			calendar_add_fixed($items, $year, 7, 4, 'HOLIDAY_INDEPENDENCE', 'nearest');
			calendar_add_nth($items, $year, 9, 1, 1, 'HOLIDAY_LABOR');
			calendar_add_nth($items, $year, 10, 1, 2, 'HOLIDAY_COLUMBUS');
			calendar_add_fixed($items, $year, 11, 11, 'HOLIDAY_VETERANS', 'nearest');
			calendar_add_nth($items, $year, 11, 4, 4, 'HOLIDAY_THANKSGIVING');
			calendar_add_fixed($items, $year, 12, 25, 'HOLIDAY_CHRISTMAS', 'nearest');
		break;
	}

	return $items;
}

/**
* If next New Year's Day is a Saturday, the US observed day is 31 December of this year.
*/
function calendar_add_incoming_new_year(&$items, $year)
{
	$next = gmmktime(0, 0, 0, 1, 1, (int) $year + 1);
	if ((int) gmdate('w', $next) === 6)
	{
		calendar_holiday_push($items, $next - 86400, 'HOLIDAY_NEW_YEAR', 'observed');
	}
}

function calendar_monday_on_or_before($year, $month, $day)
{
	$ts = gmmktime(0, 0, 0, (int) $month, (int) $day, (int) $year);
	$weekday = (int) gmdate('w', $ts);
	$back = ($weekday === 0) ? 6 : $weekday - 1;

	return $ts - ($back * 86400);
}

function calendar_holidays_for_year($year, $region = '')
{
	static $cache = array();

	$year = (int) $year;
	if ($region === '')
	{
		$region = calendar_holiday_region();
	}
	if (!isset(calendar_holiday_regions()[$region]))
	{
		$region = 'us';
	}

	$cache_key = $year . ':' . $region;
	if (isset($cache[$cache_key]))
	{
		return $cache[$cache_key];
	}

	$out = array();
	$seen = array();
	foreach (calendar_holiday_items($year, $region) as $item)
	{
		$id = $item['ts'] . '|' . $item['key'] . '|' . $item['flag'];
		if (isset($seen[$id]))
		{
			continue;
		}
		$seen[$id] = true;
		$out[] = array(
			'name'		=> calendar_holiday_label($item['key'], $item['flag']),
			'holiday'	=> $item['ts'],
			'key'		=> $item['key'],
		);
	}

	usort($out, function ($a, $b) {
		if ($a['holiday'] === $b['holiday'])
		{
			return strcmp($a['name'], $b['name']);
		}
		return ($a['holiday'] < $b['holiday']) ? -1 : 1;
	});

	$cache[$cache_key] = $out;
	return $out;
}

/**
* Same period contract as get_birthdays(): 'daily', 'monthly', or a span in seconds.
*/
function get_holidays($day, $month, $year, $period)
{
	global $user;

	if (!calendar_show_holidays())
	{
		return array();
	}

	$day = (int) $day;
	$month = (int) $month;
	$year = (int) $year;
	if ($year < 100)
	{
		$year += 2000;
	}

	if ($period === 'daily')
	{
		$from = gmmktime(0, 0, 0, $month, $day, $year);
		$until = $from + 86399;
	}
	else if ($period === 'monthly')
	{
		$from = gmmktime(0, 0, 0, $month, 1, $year);
		$until = gmmktime(0, 0, 0, $month + 1, 1, $year) - 1;
	}
	else if (is_numeric($period))
	{
		$now = time() + (isset($user->timezone) ? (int) $user->timezone : 0) + (isset($user->dst) ? (int) $user->dst : 0);
		$from = gmmktime(0, 0, 0, (int) gmdate('n', $now), (int) gmdate('j', $now), (int) gmdate('Y', $now));
		$until = $from + (int) $period + 86400;
	}
	else
	{
		return array();
	}

	$years = array((int) gmdate('Y', $from));
	$end_year = (int) gmdate('Y', $until);
	if ($end_year !== $years[0])
	{
		$years[] = $end_year;
	}

	$found = array();
	foreach ($years as $holiday_year)
	{
		foreach (calendar_holidays_for_year($holiday_year) as $holiday)
		{
			if ($holiday['holiday'] >= $from && $holiday['holiday'] <= $until)
			{
				$found[] = $holiday;
			}
		}
	}

	return $found;
}

/**
* Mark a mini-calendar day, keeping an existing event or birthday link and adding the holiday name to its title.
*/
function calendar_mark_minical_day(&$month, $key, $day_num, $url, $title)
{
	$safe_title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
	$current = isset($month[$key]) ? $month[$key] : '';

	if (strpos($current, '<a ') !== false)
	{
		if (strpos($current, 'title="') !== false)
		{
			$current = preg_replace('/title="([^"]*)"/', 'title="$1, ' . $safe_title . '"', $current, 1);
		}
		else
		{
			$current = preg_replace('/<a /', '<a title="' . $safe_title . '" ', $current, 1);
		}
		if (strpos($current, 'calendar-holiday') === false)
		{
			$current = preg_replace('/<a /', '<a class="calendar-holiday" ', $current, 1);
		}
		$month[$key] = $current;
		return;
	}

	$month[$key] = '<a class="calendar-holiday" href="' . $url . '" title="' . $safe_title . '"><b>' . $day_num . '</b></a>';
}
