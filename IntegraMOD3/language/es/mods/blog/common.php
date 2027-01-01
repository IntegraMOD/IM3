<?php
/**
*
*  [Spanish]
*
* @package phpBB3 User Blog
* @version $Id: common.php 485 2008-08-15 23:33:57Z exreaction@gmail.com $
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
	'AVAILABLE_FEEDS'				=> 'Feeds disponibles',

	'BLOG'							=> 'Blog',
	'BLOGS'							=> 'Blogs',
	'BLOG_CONTROL_PANEL'			=> 'Panel de control del blog',
	'BLOG_CREDITS'					=> 'Blogs powered by <a href="#">User Blog Mod</a> &copy; EXreaction',
	'BLOG_DELETED_BY_MSG'			=> 'Esta entrada del blog fue borrada por %1$s el %2$s. Haga clic <b>%3$saquí%4$s</b> para restaurarla.',
	'BLOG_DESCRIPTION'				=> 'Descripción del blog',
	'BLOG_LINKS'					=> 'Enlaces del blog',
	'BLOG_MCP'						=> 'Moderación de blogs',
	'BLOG_NOT_EXIST'				=> 'La entrada del blog solicitada no existe.',
	'BLOG_SEARCH_BACKEND_NOT_EXIST'	=> 'No se ha encontrado el motor de búsqueda. Póngase en contacto con un administrador o moderador.',
	'BLOG_STATS'					=> 'Estadísticas del blog',
	'BLOG_SUBJECT'					=> 'Asunto de la entrada',
	'BLOG_TITLE'					=> 'Título del blog',

	'CATEGORIES'					=> 'Categorías',
	'CATEGORY'						=> 'Categoría',
	'CATEGORY_DESCRIPTION'			=> 'Descripción de la categoría',
	'CATEGORY_NAME'					=> 'Nombre de la categoría',
	'CATEGORY_RULES'				=> 'Reglas de la categoría',
	'CLICK_INSTALL_BLOG'			=> 'Haga clic %saquí%s para instalar User Blog Mod',
	'CNT_BLOGS'						=> '%s entradas de blog',
	'CNT_REPLIES'					=> '%s respuestas',
	'CNT_VIEWS'						=> 'Visto %s veces',
	'CONTINUE'						=> 'Continuar',
	'CONTINUED'						=> 'Continuación',

	'DELETE_BLOG'					=> 'Borrar entrada del blog',
	'DELETE_REPLY'					=> 'Borrar comentario',

	'EDIT_BLOG'						=> 'Editar entrada del blog',
	'EDIT_REPLY'					=> 'Editar respuesta',

	'FEED'							=> 'Feed',
	'FOE_PERMISSIONS'				=> 'Permisos de los ignorados',
	'FRIEND_PERMISSIONS'			=> 'Permisos de los amigos',

	'GUEST_PERMISSIONS'				=> 'Permisos de los invitados',

	'LIMIT'							=> 'Límite',

	'MUST_BE_FOUNDER'				=> 'Debe ser fundador del Sitio para acceder a esta página.',
	'MY_BLOG'						=> 'Mi blog',

	'NEW_BLOG'						=> 'Nueva entrada del blog',
	'NO_BLOGS'						=> 'No hay entradas de blog.',
	'NO_BLOGS_USER'					=> 'Este usuario no ha publicado ninguna entrada de blog.',
	'NO_BLOGS_USER_SORT_DAYS'		=> 'Este usuario no ha publicado ninguna entrada de blog en el último periodo de %s',
	'NO_CATEGORIES'					=> 'No hay categorías',
	'NO_CATEGORY'					=> 'La categoría seleccionada no existe.',
	'NO_PERMISSIONS_READ'			=> 'Lo sentimos, no tiene permiso para leer este blog.',
	'NO_REPLIES'					=> 'No hay comentarios.',

	'ONE_BLOG'						=> '1 entrada de blog',
	'ONE_REPLY'						=> '1 comentario',
	'ONE_VIEW'						=> 'Visto 1 vez',

	'PERMANENT_LINK'				=> 'Enlace permanente',
	'PLUGIN_TEMPLATE_MISSING'		=> 'Falta el archivo de plantilla del plugin.',
	'POPULAR_BLOGS'					=> 'Entradas de blog populares',
	'POST_A_NEW_BLOG'				=> 'Publicar una entrada de blog',
	'POST_A_NEW_REPLY'				=> 'Publicar un comentario',

	'RANDOM_BLOGS'					=> 'Entradas de blog al azar',
	'RECENT_BLOGS'					=> 'Entradas de blog recientes',
	'REGISTERED_PERMISSIONS'		=> 'Permisos de los miembros',
	'BLOG_REPLIES'					=> 'Comentarios',
	'REPLY'							=> 'Comentario',
	'REPLY_COUNT'					=> 'Número de comentarios',
	'REPLY_DELETED_BY_MSG'			=> 'Este comentario fue borrado por %1$s el %2$s. Haga clic <b>%3$saquí%4$s</b> para restaurarlo.',
	'REPLY_NOT_EXIST'				=> 'La respuesta solicitada no existe.',
	'REPORT_BLOG'					=> 'Reportar entrada del blog',
	'REPORT_REPLY'					=> 'Reportar comentario',
	'RETURN_BLOG_MAIN'				=> '%1$sVolver al blog de %2$s%3$s',
	'RETURN_BLOG_OWN'				=> '%sVolver a su blog%s',
	'RETURN_MAIN'					=> 'Haga clic %saquí%s para volver a la página principal de blogs',

	'SEARCH_BLOGS'					=> 'Buscar en los blogs',
	'SUBSCRIBE'						=> 'Suscribirse',
	'SUBSCRIBE_BLOG'				=> 'Suscribirse a este blog',
	'SUBSCRIBE_USER'				=> 'Suscribirse al blog de este usuario',
	'SUBSCRIPTION'					=> 'Suscripción',
	'SUBSCRIPTION_EXPLAIN'			=> 'Seleccione cómo desea que se le notifiquen las futuras respuestas a este blog.',
	'SUBSCRIPTION_EXPLAIN_REPLY'	=> 'Si ya está suscrito a este blog, se muestran sus opciones de suscripción actuales (lo que seleccione ahora las reemplazará).',

	'TOTAL_BLOG_ENTRIES'			=> 'Total de entradas de blog <strong>%s</strong>',

	'UNSUBSCRIBE'					=> 'Cancelar suscripción',
	'UNSUBSCRIBE_BLOG'				=> 'Cancelar la suscripción a este blog',
	'UNSUBSCRIBE_USER'				=> 'Cancelar la suscripción a este usuario',
	'USERNAMES_BLOGS'				=> 'Blog de %s',
	'USERNAMES_DELETED_BLOGS'		=> 'Entradas borradas de %s',
	'USER_BLOGS'					=> 'Blogs de usuarios',
	'USER_BLOG_MOD_DISABLED'		=> 'User Blog Mod ha sido desactivado.',
	'USER_BLOG_RATINGS_DISABLED'	=> 'El sistema de valoraciones ha sido desactivado.',

	'VIEW_BLOG'						=> 'Ver blog',
	'VIEW_REPLY'					=> 'Ver respuesta',

	'WARNING'						=> 'Advertencia',
));