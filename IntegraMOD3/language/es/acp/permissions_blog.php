<?php
/**
*
* acp_permissions_blog [Spanish]
*
* @version $Id: permissions_blog.php 485 2008-08-15 23:33:57Z exreaction@gmail.com $
* @copyright (c) 2008 EXreaction, Lithium Studios
* @license http://opensource.org/licenses/gpl-license.php GNU Public License
*/

// Create the lang array if it does not already exist
if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

// Create a new category named Blog
$lang['permission_cat']['blog'] = 'Blog';

// User Permissions
$lang = array_merge($lang, array(
	'acl_u_blogview'			=> array('lang' => 'Puede ver las entradas de blog', 'cat' => 'blog'),
	'acl_u_blogpost'			=> array('lang' => 'Puede publicar entradas de blog', 'cat' => 'blog'),
	'acl_u_blogedit'			=> array('lang' => 'Puede editar sus propias entradas de blog', 'cat' => 'blog'),
	'acl_u_blogdelete'			=> array('lang' => 'Puede borrar sus propias entradas de blog', 'cat' => 'blog'),
	'acl_u_blognoapprove'		=> array('lang' => 'Las entradas de blog no necesitan aprobación antes de mostrarse públicamente', 'cat' => 'blog'),
	'acl_u_blogreport'			=> array('lang' => 'Puede reportar entradas de blog y respuestas', 'cat' => 'blog'),
	'acl_u_blogreply'			=> array('lang' => 'Puede comentar las entradas de blog', 'cat' => 'blog'),
	'acl_u_blogreplyedit'		=> array('lang' => 'Puede editar sus propios comentarios', 'cat' => 'blog'),
	'acl_u_blogreplydelete'		=> array('lang' => 'Puede borrar sus propios comentarios', 'cat' => 'blog'),
	'acl_u_blogreplynoapprove'	=> array('lang' => 'Los comentarios no necesitan aprobación antes de mostrarse públicamente', 'cat' => 'blog'),
	'acl_u_blogbbcode'			=> array('lang' => 'Puede usar BBCode en entradas de blog y comentarios', 'cat' => 'blog'),
	'acl_u_blogsmilies'			=> array('lang' => 'Puede usar emoticonos en entradas de blog y comentarios', 'cat' => 'blog'),
	'acl_u_blogimg'				=> array('lang' => 'Puede publicar imágenes en entradas de blog y comentarios', 'cat' => 'blog'),
	'acl_u_blogurl'				=> array('lang' => 'Puede publicar URLs en entradas de blog y comentarios', 'cat' => 'blog'),
	'acl_u_blogflash'			=> array('lang' => 'Puede publicar Flash en entradas de blog y comentarios', 'cat' => 'blog'),
	'acl_u_blogmoderate'		=> array('lang' => 'Puede moderar (editar y borrar) los comentarios de su propio blog.', 'cat' => 'blog'),
	'acl_u_blogattach'			=> array('lang' => 'Puede publicar adjuntos en entradas de blog y comentarios', 'cat' => 'blog'),
	'acl_u_blognolimitattach'	=> array('lang' => 'Puede ignorar los límites de tamaño y cantidad de los adjuntos', 'cat' => 'blog'),

	'acl_u_blog_create_poll'	=> array('lang' => 'Puede crear encuestas', 'cat' => 'blog'),
	'acl_u_blog_vote'			=> array('lang' => 'Puede votar en encuestas', 'cat' => 'blog'),
	'acl_u_blog_vote_change'	=> array('lang' => 'Puede cambiar su voto', 'cat' => 'blog'),
	'acl_u_blog_style'			=> array('lang' => 'Puede seleccionar un estilo para su propio blog', 'cat' => 'blog'),
	'acl_u_blog_css'			=> array('lang' => 'Puede introducir su propio código CSS para personalizar el estilo de su blog.', 'cat' => 'blog'),
));

// Moderator Permissions
$lang = array_merge($lang, array(
	'acl_m_blogapprove'			=> array('lang' => 'Puede ver las entradas de blog sin aprobar y aprobarlas para mostrarlas públicamente', 'cat' => 'blog'),
	'acl_m_blogedit'			=> array('lang' => 'Puede editar entradas de blog', 'cat' => 'blog'),
	'acl_m_bloglockedit'		=> array('lang' => 'Puede bloquear la edición de entradas de blog', 'cat' => 'blog'),
	'acl_m_blogdelete'			=> array('lang' => 'Puede borrar y restaurar entradas de blog', 'cat' => 'blog'),
	'acl_m_blogreport'			=> array('lang' => 'Puede cerrar y borrar los informes de entradas de blog.', 'cat' => 'blog'),
	'acl_m_blogreplyapprove'	=> array('lang' => 'Puede ver los comentarios sin aprobar y aprobarlos para mostrarlos públicamente', 'cat' => 'blog'),
	'acl_m_blogreplyedit'		=> array('lang' => 'Puede editar comentarios', 'cat' => 'blog'),
	'acl_m_blogreplylockedit'	=> array('lang' => 'Puede bloquear la edición de comentarios', 'cat' => 'blog'),
	'acl_m_blogreplydelete'		=> array('lang' => 'Puede borrar y restaurar comentarios', 'cat' => 'blog'),
	'acl_m_blogreplyreport'		=> array('lang' => 'Puede cerrar y borrar los informes de comentarios.', 'cat' => 'blog'),
));

// Administrator Permissions
$lang = array_merge($lang, array(
	'acl_a_blogmanage'			=> array('lang' => 'Puede cambiar la configuración de los blogs', 'cat' => 'blog'),
	'acl_a_blogdelete'			=> array('lang' => 'Puede borrar permanentemente entradas de blog', 'cat' => 'blog'),
	'acl_a_blogreplydelete'		=> array('lang' => 'Puede borrar permanentemente los comentarios de las entradas de blog', 'cat' => 'blog'),
));
?>