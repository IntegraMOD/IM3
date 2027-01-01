<?php
/**
*
*  [Spanish]
*
* @package phpBB3 User Blog
* @version $Id: acp.php 485 2008-08-15 23:33:57Z exreaction@gmail.com $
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
	'ACP_BLOG_CATEGORIES_EXPLAIN'			=> 'Aquí puede añadir, editar y gestionar las categorías de blogs.',
	'ACP_BLOG_PLUGINS_EXPLAIN'				=> 'Aquí puede activar, desactivar, instalar y desinstalar plugins para User Blog Mod.<br /><br />También puede mover los plugins hacia arriba o hacia abajo en la lista, lo que cambia su prioridad (cuáles se muestran primero).',
	'ALLOWED_IN_BLOG'						=> 'Permitido en los blogs de usuarios',
	'ALLOW_IN_BLOG'							=> 'Permitir en los blogs de usuarios',

	'BLOG_ALWAYS_SHOW_URL'					=> 'Mostrar siempre el enlace al blog en el perfil',
	'BLOG_ALWAYS_SHOW_URL_EXPLAIN'			=> 'Si selecciona No, el enlace al blog solo se mostrará en el perfil de los usuarios que hayan publicado una entrada.',
	'BLOG_ATTACHMENT_SETTINGS'				=> 'Configuración de adjuntos',
	'BLOG_ENABLE_ATTACHMENTS'				=> 'Adjuntos',
	'BLOG_ENABLE_ATTACHMENTS_EXPLAIN'		=> 'Activar o desactivar todo el sistema de adjuntos para los blogs y sus respuestas',
	'BLOG_ENABLE_FEEDS'						=> 'Feeds RSS/ATOM/Javascript',
	'BLOG_ENABLE_RATINGS'					=> 'Valoraciones de blogs',
	'BLOG_ENABLE_RATINGS_EXPLAIN'			=> 'Desactive esta opción para no permitir valoraciones en los blogs.',
	'BLOG_ENABLE_SEARCH'					=> 'Búsqueda',
	'BLOG_ENABLE_SEARCH_EXPLAIN'			=> 'Activar el sistema de búsqueda de User Blog Mod (es independiente del sistema de búsqueda del foro).',
	'BLOG_ENABLE_SEO'						=> 'URLs SEO',
	'BLOG_ENABLE_SEO_EXPLAIN'				=> 'DEBE tener activado mod_rewrite para que esto funcione. Si las URLs de los blogs no funcionan, desactive esta opción.',
	'BLOG_ENABLE_USER_PERMISSIONS'			=> 'Permisos de usuario',
	'BLOG_ENABLE_USER_PERMISSIONS_EXPLAIN'	=> 'Activar el sistema de permisos de usuario para que los usuarios puedan indicar los permisos de cada blog (para invitados, usuarios registrados, ignorados y amigos). Los administradores y moderadores siempre pueden ver los blogs y responder en ellos.',
	'BLOG_ENABLE_ZEBRA'						=> 'Secciones de amigos e ignorados',
	'BLOG_ENABLE_ZEBRA_EXPLAIN'				=> 'Si desactiva esta opción, los usuarios no podrán establecer permisos para los amigos e ignorados que vean su blog, y es posible que se desactiven algunas otras funciones.',
	'BLOG_GUEST_CAPTCHA'					=> 'Exigir a los invitados que completen el Captcha antes de publicar',
	'BLOG_INFORM'							=> 'Usuarios a los que avisar por MP de los informes y de los mensajes que necesiten aprobación',
	'BLOG_INFORM_EXPLAIN'					=> 'Introduzca los user_id de los usuarios que recibirán un mensaje privado cuando se reporte una entrada o respuesta de blog, o cuando una nueva entrada o respuesta necesite aprobación. Separe varios usuarios con comas, sin espacios.',
	'BLOG_MAX_ATTACHMENTS'					=> 'Número máximo de adjuntos permitidos por mensaje',
	'BLOG_MAX_ATTACHMENTS_EXPLAIN'			=> 'Tenga en cuenta que este valor puede anularse para cada usuario en los permisos de usuario.',
	'BLOG_MAX_RATING'						=> 'Valoración máxima del blog',
	'BLOG_MAX_RATING_EXPLAIN'				=> 'La valoración más alta que se puede dar.',
	'BLOG_MESSAGE_FROM'						=> 'Remitente de los mensajes',
	'BLOG_MESSAGE_FROM_EXPLAIN'				=> 'El user_id del usuario que enviará los mensajes de suscripción y notificación. Si este usuario no existe, se producirán errores.',
	'BLOG_MIN_RATING'						=> 'Valoración mínima del blog',
	'BLOG_MIN_RATING_EXPLAIN'				=> 'La valoración más baja que se puede dar.',
	'BLOG_POST_VIEW_SETTINGS'				=> 'Configuración de visualización y publicación de blogs',
	'BLOG_QUICK_REPLY'						=> 'Respuesta rápida',
	'BLOG_QUICK_REPLY_EXPLAIN'				=> 'Mostrar la respuesta rápida al ver un blog.',
	'BLOG_SETTINGS'							=> 'Configuración de los blogs de usuarios',
	'BLOG_SETTINGS_EXPLAIN'					=> 'Aquí puede cambiar la configuración de User Blog Mod.',

	'CATEGORY_CREATED'						=> '¡Categoría creada correctamente!',
	'CATEGORY_DELETE'						=> 'Borrar categoría',
	'CATEGORY_DELETED'						=> '¡La categoría se ha borrado correctamente!',
	'CATEGORY_DELETE_EXPLAIN'				=> '¿Está seguro de que quiere borrar esta categoría?',
	'CATEGORY_DESCRIPTION_EXPLAIN'			=> 'Descripción de la finalidad de la categoría.',
	'CATEGORY_EDIT_EXPLAIN'					=> 'Aquí puede cambiar la configuración de la categoría.',
	'CATEGORY_INDEX'						=> 'Índice de categorías',
	'CATEGORY_NAME_EMPTY'					=> 'Tiene que introducir un nombre para la categoría',
	'CATEGORY_PARENT'						=> 'Categoría padre',
	'CATEGORY_RULES_EXPLAIN'				=> 'Aquí puede escribir las reglas que se mostrarán encima de cada categoría.',
	'CATEGORY_SETTINGS'						=> 'Configuración de la categoría',
	'CATEGORY_UPDATED'						=> '¡Categoría actualizada correctamente!',
	'CLICK_CHECK_NEW_VERSION'				=> 'Haga clic %saquí%s para comprobar si hay una nueva versión de User Blog Mod',
	'CLICK_GET_NEW_VERSION'					=> 'Haga clic %saquí%s para obtener la última versión de User Blog Mod',
	'CLICK_UPDATE'							=> 'Haga clic %saquí%s para actualizar la base de datos de User Blog Mod',
	'CONTINUE'								=> 'Continuar',
	'COPYRIGHT'								=> 'Copyright',
	'CREATE_CATEGORY'						=> 'Crear categoría',

	'DATABASE_VERSION'						=> 'Versión de la base de datos',
	'DEFAULT_TEXT_LIMIT'					=> 'Límite de texto por defecto para las páginas principales de blogs',
	'DEFAULT_TEXT_LIMIT_EXPLAIN'			=> 'A partir de esta cantidad se recortará el resto del texto del mensaje (para acortarlo)',
	'DELETE_SUBCATEGORIES'					=> 'Borrar subcategorías',

	'EDIT_CATEGORY'							=> 'Editar categoría',
	'ENABLE_BLOG_CUSTOM_PROFILES'			=> 'Mostrar los campos personalizados de perfil en las páginas de blogs de usuarios',
	'ENABLE_SUBSCRIPTIONS'					=> 'Suscripciones a usuarios y blogs',
	'ENABLE_SUBSCRIPTIONS_EXPLAIN'			=> 'Permite a los usuarios registrados suscribirse a blogs o usuarios y recibir avisos cuando se añada una nueva entrada o respuesta.',
	'ENABLE_USER_BLOG'						=> 'User Blog Mod',
	'ENABLE_USER_BLOG_EXPLAIN'				=> 'Tenga en cuenta que las secciones de User Blog Mod en el panel de administración y en el panel de control de usuario seguirán activas mientras esté instalado (a menos que desactive o elimine esos módulos).',
	'ENABLE_USER_BLOG_PLUGINS'				=> 'Sistema de plugins',
	'ENABLE_USER_BLOG_PLUGINS_EXPLAIN'		=> 'Si desactiva esta opción, se desactivarán todos los plugins instalados. Sin embargo, la sección de plugins del panel de administración se seguirá mostrando.',

	'FILE_VERSION'							=> 'Versión de los archivos',

	'INSTALLED_PLUGINS'						=> 'Plugins instalados',

	'LATEST_VERSION'						=> 'Última versión',

	'MOVE_BLOGS_TO'							=> 'Mover los blogs a',
	'MOVE_SUBCATEGORIES_TO'					=> 'Mover subcategorías a',

	'NOT_ALLOWED_IN_BLOG'					=> 'No permitido en los blogs de usuarios',
	'NO_DESTINATION_CATEGORY'				=> 'No hay categoría de destino',
	'NO_INSTALLED_PLUGINS'					=> 'No hay plugins instalados',
	'NO_PARENT'								=> 'Sin categoría padre',
	'NO_UNINSTALLED_PLUGINS'				=> 'No hay plugins sin instalar',

	'OUTPUT_CPLINKS_BLOCK'					=> 'Mostrar los enlaces al blog en los campos personalizados de perfil',
	'OUTPUT_CPLINKS_BLOCK_EXPLAIN'			=> 'Si selecciona No, el enlace para ver los blogs no se mostrará en los perfiles mediante los campos personalizados. En ese caso, si desea mostrarlo, tendrá que añadir los enlaces manualmente en la plantilla.',

	'PARENT_NOT_EXIST'						=> 'La categoría padre seleccionada no existe.',
	'PLUGINS_DISABLED'						=> 'Los plugins están desactivados.',
	'PLUGINS_NAME'							=> 'Nombre del plugin',
	'PLUGIN_ACTIVATE'						=> 'Activar',
	'PLUGIN_ALREADY_INSTALLED'				=> 'El plugin seleccionado ya está instalado.',
	'PLUGIN_DEACTIVATE'						=> 'Desactivar',
	'PLUGIN_INSTALL'						=> 'Instalar',
	'PLUGIN_NOT_EXIST'						=> 'El plugin seleccionado no existe.',
	'PLUGIN_NOT_INSTALLED'					=> 'El plugin seleccionado no está instalado.',
	'PLUGIN_UNINSTALL'						=> 'Desinstalar',
	'PLUGIN_UNINSTALL_CONFIRM'				=> '¿Está seguro de que quiere desinstalar este plugin?<br /><strong>¡Esto eliminará de la base de datos todos los datos añadidos por él (se perderán todos los datos que haya guardado)!</strong><br /><br />Para eliminar completamente el plugin, debe deshacer manualmente los cambios que haya hecho en los archivos y borrar los archivos del plugin.',
	'PLUGIN_UPDATE'							=> 'Actualizar BD',

	'REMOVE_ALL_BLOGS'						=> 'Solo borrar la categoría.',

	'SELECT_CATEGORY'						=> 'Seleccionar categoría',

	'UNINSTALLED_PLUGINS'					=> 'Plugins sin instalar',
	'USER_TEXT_LIMIT'						=> 'Límite de texto por defecto para la página de blog del usuario',
	'USER_TEXT_LIMIT_EXPLAIN'				=> 'Igual que el límite de texto por defecto, pero para la página de vista del usuario',

	'VERSION'								=> 'Versión',
));
