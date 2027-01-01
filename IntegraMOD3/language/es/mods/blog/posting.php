<?php
/**
*
*  [Spanish]
*
* @package phpBB3 User Blog
* @version $Id: posting.php 485 2008-08-15 23:33:57Z exreaction@gmail.com $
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
	'ADD_BLOG'					=> 'Añadir una nueva entrada de blog',
	'APPROVE_BLOG'				=> 'Aprobar entrada del blog',
	'APPROVE_BLOG_CONFIRM'		=> '¿Está seguro de que quiere aprobar esta entrada del blog?',
	'APPROVE_BLOG_SUCCESS'		=> 'Ha aprobado correctamente esta entrada del blog para que se muestre públicamente.',
	'APPROVE_REPLY'				=> 'Aprobar comentario',
	'APPROVE_REPLY_CONFIRM'		=> '¿Está seguro de que quiere aprobar este comentario?',
	'APPROVE_REPLY_SUCCESS'		=> 'Ha aprobado correctamente este comentario para que se muestre públicamente.',

	'BLOG_ALREADY_APPROVED'		=> 'Esta entrada del blog ya está aprobada.',
	'BLOG_ALREADY_DELETED'		=> 'Esta entrada del blog ya ha sido borrada.',
	'BLOG_APPROVE_PM'			=> 'Este es un mensaje enviado automáticamente por User Blog Mod.<br /><br />%1$s acaba de publicar <a href="%2$s">esta entrada de blog</a> y necesita aprobación antes de mostrarse públicamente.<br />Por favor, lea la entrada y decida qué se debe hacer.',
	'BLOG_APPROVE_PM_SUBJECT'	=> '¡Una entrada de blog necesita aprobación!',
	'BLOG_DELETED'				=> 'La entrada del blog ha sido borrada.',
	'BLOG_EDIT_LOCKED'			=> 'La edición de esta entrada del blog está bloqueada.',
	'BLOG_EDIT_SUCCESS'			=> '¡La entrada del blog se ha editado correctamente!',
	'BLOG_NEED_APPROVE'			=> 'Un moderador o administrador debe aprobar sus entradas de blog antes de que sean públicas.',
	'BLOG_NOT_DELETED'			=> 'Esta entrada del blog no está borrada. ¿Por qué intenta restaurarla?',
	'BLOG_REPORT_CONFIRM'		=> '¿Está seguro de que quiere reportar esta entrada del blog?',
	'BLOG_REPORT_PM'			=> 'Este es un mensaje enviado automáticamente por User Blog Mod.<br /><br />%1$s acaba de reportar <a href="%2$s">esta entrada de blog</a>.<br />Por favor, lea la entrada y decida qué se debe hacer.',
	'BLOG_REPORT_PM_SUBJECT'	=> '¡Entrada de blog reportada!',
	'BLOG_SUBMIT_SUCCESS'		=> '¡La entrada del blog se ha publicado correctamente!',
	'BLOG_SUBSCRIPTION_NOTICE'	=> 'Este es un mensaje enviado automáticamente por User Blog Mod para avisarle de que se ha añadido un comentario a [url=%1$s]esta[/url] entrada de blog por parte de %2$s.<br /><br />Si no desea recibir más estos avisos, haga clic [url=%3$s]aquí[/url] para cancelar la suscripción.',
	'BLOG_UNDELETED'			=> 'La entrada del blog ha sido restaurada.',

	'CATEGORY_EXPLAIN'			=> 'Puede seleccionar más de una categoría manteniendo pulsada la tecla CTRL y haciendo clic en las categorías que desee.<br /><br />Las entradas <strong>siempre</strong> se muestran en su blog personal.',

	'DELETE_BLOG_CONFIRM'		=> '¿Está seguro de que quiere borrar esta entrada del blog?',
	'DELETE_REPLY_CONFIRM'		=> '¿Está seguro de que quiere borrar este comentario?',

	'EDIT_A_BLOG'				=> 'Editar una entrada de blog',
	'EDIT_A_REPLY'				=> 'Editar un comentario',

	'HARD_DELETE'				=> 'Borrar definitivamente',
	'HARD_DELETE_EXPLAIN'		=> '¡Si selecciona esta opción, nunca podrá recuperar el mensaje!',

	'NO_PERMISSIONS_SINGLE'		=> 'No puede leer ni responder a esta entrada del blog.',

	'PERMISSIONS'				=> 'Permisos',

	'REPLY_ALREADY_APPROVED'	=> 'Este comentario ya está aprobado.',
	'REPLY_APPROVE_PM'			=> 'Este es un mensaje enviado automáticamente por User Blog Mod.<br /><br />%1$s acaba de publicar <a href="%2$s">este comentario</a> y necesita aprobación antes de mostrarse públicamente.<br />Por favor, lea el comentario y decida qué se debe hacer.',
	'REPLY_APPROVE_PM_SUBJECT'	=> '¡Un comentario de blog necesita aprobación!',
	'REPLY_DELETED'				=> 'El comentario ha sido borrado.',
	'REPLY_EDIT_LOCKED'			=> 'La edición de este comentario está bloqueada.',
	'REPLY_EDIT_SUCCESS'		=> '¡El comentario se ha editado correctamente!',
	'REPLY_NEED_APPROVE'		=> 'Un moderador o administrador debe aprobar sus comentarios antes de que sean públicos.',
	'REPLY_NOT_DELETED'			=> 'Este comentario no está borrado. ¿Por qué intenta restaurarlo?',
	'REPLY_PERMISSIONS_SINGLE'	=> 'Puede leer y responder a esta entrada del blog.',
	'REPLY_REPORT_CONFIRM'		=> '¿Está seguro de que quiere reportar este comentario?',
	'REPLY_REPORT_PM'			=> 'Este es un mensaje enviado automáticamente por User Blog Mod.<br /><br />%1$s acaba de reportar <a href="%2$s">este comentario</a>.<br />Por favor, lea el comentario y decida qué se debe hacer.',
	'REPLY_REPORT_PM_SUBJECT'	=> '¡Comentario de blog reportado!',
	'REPLY_SUBMIT_SUCCESS'		=> '¡El comentario se ha publicado correctamente!',
	'REPLY_UNDELETED'			=> 'El comentario ha sido restaurado.',

	'SUBSCRIPTION_NOTICE'		=> 'Aviso de suscripción de User Blog Mod',

	'UNDELETE_BLOG'				=> 'Restaurar entrada del blog',
	'UNDELETE_BLOG_CONFIRM'		=> '¿Está seguro de que quiere restaurar esta entrada del blog?',
	'UNDELETE_REPLY'			=> 'Restaurar comentario',
	'UNDELETE_REPLY_CONFIRM'	=> '¿Está seguro de que quiere restaurar este comentario?',
	'USER_SUBSCRIPTION_NOTICE'	=> 'Este es un mensaje enviado automáticamente por User Blog Mod para avisarle de que %1$s ha publicado una nueva entrada de blog. Puede verla [url=%2$s]aquí[/url].<br /><br />Si no desea recibir más estos avisos, haga clic [url=%3$s]aquí[/url] para cancelar la suscripción.',

	'VIEW_PERMISSIONS_SINGLE'	=> 'Puede leer esta entrada del blog.',
));

