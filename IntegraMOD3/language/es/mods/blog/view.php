<?php
/**
*
*  [Spanish]
*
* @package phpBB3 User Blog
* @version $Id: view.php 485 2008-08-15 23:33:57Z exreaction@gmail.com $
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
	'AVERAGE_OF_RATING'				=> 'Media de %s valoración',
	'AVERAGE_OF_RATINGS'			=> 'Media de %s valoraciones',

	'CLICK_HERE_SHOW_POST'			=> 'Haga clic aquí para mostrar el mensaje.',
	'CNT_COMMENTS'					=> '%s comentarios',
	'COMMENTS'						=> 'Comentarios',

	'DELETED_REPLY_SHOW'			=> 'Este comentario ha sido borrado de forma reversible. Haga clic aquí para mostrarlo.',

	'LAST_VISIT_BLOGS'				=> 'Entradas de blog desde su última visita',

	'MY_RATING'						=> 'Mi valoración',

	'NO_DELETED_BLOGS'				=> 'No hay entradas de blog borradas de este usuario.',
	'NO_DELETED_BLOGS_SORT_DAYS'	=> 'No hay entradas de blog borradas de este usuario en el último periodo de %s.',

	'ONE_COMMENT'					=> '1 comentario',

	'POSTED_BY_FOE'					=> 'Este mensaje lo ha escrito %s, que actualmente está en su lista de ignorados.',

	'RANDOM_BLOG'					=> 'Entrada de blog al azar',
	'RATE_ME'						=> '%1$s de %2$s',
	'RECENT_COMMENTS'				=> 'Comentarios recientes',
	'REMOVE_RATING'					=> 'Restablecer valoración',
	'REPLY_SHOW_NO_JS'				=> 'Debe activar Javascript para ver este mensaje.',
	'REPORTED'						=> 'Este mensaje ha sido reportado. Haga clic aquí para cerrar el informe.',
	'REPORTED_SHORT'				=> 'Reportado',

	'SUBCATEGORIES'					=> 'Subcategorías',
	'SUBCATEGORY'					=> 'Subcategoría',

	'TOTAL_NUMBER_OF_BLOGS'			=> 'Total de entradas',
	'TOTAL_NUMBER_OF_REPLIES'		=> 'Total de comentarios',

	'UNAPPROVED'					=> 'Este mensaje necesita aprobación. Haga clic aquí para aprobarlo.',
));

