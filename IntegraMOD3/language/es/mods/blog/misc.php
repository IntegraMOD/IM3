<?php
/**
*
*  [Spanish]
*
* @package phpBB3 User Blog
* @version $Id: misc.php 485 2008-08-15 23:33:57Z exreaction@gmail.com $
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
	'ALREADY_SUBSCRIBED'		=> 'Ya está suscrito.',

	'BLOG_USER_NOT_PROVIDED'	=> 'Debe indicar el user_id o blog_id del elemento al que desea suscribirse.',

	'NOT_ALLOWED_CHANGE_VOTE'	=> 'No tiene permiso para cambiar su voto.',
	'NOT_SUBSCRIBED'			=> 'No está suscrito.',

	'RESYNC_BLOG'				=> 'Sincronizar blog',
	'RESYNC_BLOG_CONFIRM'		=> '¿Está seguro de que quiere resincronizar todos los datos de los blogs? Esto puede tardar un rato.',
	'RESYNC_BLOG_SUCCESS'		=> 'User Blog Mod se ha resincronizado correctamente.',

	'SEARCH_BLOG_ONLY'			=> 'Buscar solo en los blogs',
	'SEARCH_BLOG_TITLE_ONLY'	=> 'Buscar solo en los títulos',
	'SEARCH_TITLE_MSG'			=> 'Buscar en los títulos y el mensaje',
	'SUBSCRIBE_BLOG_CONFIRM'	=> '¿Cómo desea recibir avisos cuando se añada una nueva respuesta a este blog?',
	'SUBSCRIBE_BLOG_TITLE'		=> 'Suscripción al blog',
	'SUBSCRIPTION_ADDED'		=> 'La suscripción se ha añadido correctamente.',
	'SUBSCRIPTION_REMOVED'		=> 'Su suscripción se ha cancelado correctamente',

	'UNSUBSCRIBE_BLOG_CONFIRM'	=> '¿Está seguro de que quiere cancelar su suscripción a este blog?',
	'UNSUBSCRIBE_USER_CONFIRM'	=> '¿Está seguro de que quiere cancelar su suscripción a este usuario?',
));

