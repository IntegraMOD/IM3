<?php
/**
*
* @package phpBB3 User Blog
* @version $Id: ucp.php 485 2008-08-15 23:33:57Z exreaction@gmail.com $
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
	'BLOG_CSS'								=> 'Blog-CSS',
	'BLOG_CSS_EXPLAIN'						=> 'Hier kun je CSS-code invullen om de stijl van je eigen blog naar wens aan te passen.',
	'BLOG_INSTANT_REDIRECT'					=> 'Direct doorsturen',
	'BLOG_INSTANT_REDIRECT_EXPLAIN'			=> 'Hiermee stuurt de User Blog Mod je direct door naar de volgende pagina in plaats van de informatiepagina te tonen.',
	'BLOG_STYLE'							=> 'Blogstijl',
	'BLOG_STYLE_EXPLAIN'					=> 'Selecteer de stijl waarin je blog getoond moet worden.<br />Als er een * achter de naam staat, kun je de stijl verder aanpassen met je eigen CSS (als je daarvoor de permissie hebt).',

	'NONE'									=> 'Geen',
	'NO_PERMISSIONS'						=> 'Kan je blogberichten niet lezen en er niet op reageren.',

	'REPLY_PERMISSIONS'						=> 'Kan je blogberichten lezen en erop reageren.',
	'RESYNC_PERMISSIONS'					=> 'Permissies synchroniseren',
	'RESYNC_PERMISSIONS_EXPLAIN'			=> 'Vink dit aan om de bovenstaande permissies op al je blogberichten toe te passen.',

	'SUBSCRIPTION_DEFAULT'					=> 'Standaardabonnement:',
	'SUBSCRIPTION_DEFAULT_EXPLAIN'			=> 'Selecteer welke soorten meldingen je standaard wilt ontvangen wanneer iemand reageert op een blogbericht dat je hebt geplaatst of waarop je hebt gereageerd. Je kunt dit ook per bericht instellen.',

	'UCP_BLOG_PERMISSIONS_EXPLAIN'			=> 'Hier kun je de permissies voor je blog wijzigen.<br />Let op: de algemene forumpermissies gaan vóór alle permissies die je hier instelt.',
	'UCP_BLOG_SETTINGS_EXPLAIN'				=> '',
	'UCP_BLOG_TITLE_DESCRIPTION_EXPLAIN'	=> 'Hier kun je de titel en beschrijving van je blog instellen.',
	'USER_PERMISSIONS_DISABLED'				=> 'Het systeem voor gebruikerspermissies is uitgeschakeld door de beheerders.',

	'VIEW_PERMISSIONS'						=> 'Kan je blogberichten lezen.',
));

