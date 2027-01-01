<?php
/**
*
*  [Spanish]
*
* @package phpBB3 User Blog
* @version $Id: setup.php 485 2008-08-15 23:33:57Z exreaction@gmail.com $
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
	'ALREADY_INSTALLED'				=> 'Ya ha instalado User Blog Mod.<br /><br />Haga clic %saquí%s para volver a la página principal de blogs.',
	'ALREADY_UPDATED'				=> 'Está usando la última versión de User Blog Mod.<br /><br />Haga clic %saquí%s para volver a la página principal de blogs.',

	'BACKUP_NOTICE'					=> 'Asegúrese de hacer una copia de seguridad de TODOS los datos de AMBOS foros ANTES de intentar la actualización. Si algo sale mal durante el proceso y no ha hecho la copia, podría perderlo todo.',

	'CLEANUP'						=> 'Limpieza',
	'CLEANUP_COMPLETE'				=> 'Las tablas se han limpiado correctamente.',
	'CONVERTED_BLOG_IDS_MISSING'	=> 'Faltan en la caché los identificadores de los blogs convertidos. Restaure la copia de seguridad de la base de datos y vuelva a intentar la actualización.',
	'CONVERT_COMPLETE'				=> 'El proceso de conversión se ha completado correctamente.',
	'CONVERT_FOES'					=> 'Convertir ignorados',
	'CONVERT_FOES_EXPLAIN'			=> 'Convierte a los usuarios de weblog_blocked en ignorados.',
	'CONVERT_FRIENDS'				=> 'Convertir amigos',
	'CONVERT_FRIENDS_EXPLAIN'		=> 'Convierte a los usuarios de weblog_friends en amigos.',

	'DB_TABLE_NOT_EXIST'			=> 'Falta la tabla %s en la base de datos seleccionada.',

	'FINAL'							=> 'Final',

	'INDEX_COMPLETE'				=> 'Los blogs y las respuestas se han indexado para el sistema de búsqueda.',
	'INSTALL_BLOG_DB'				=> 'Instalar User Blog Mod',
	'INSTALL_BLOG_DB_CONFIRM'		=> '¿Está listo para instalar la parte de la base de datos de este MOD?',
	'INSTALL_BLOG_DB_FAIL'			=> 'La instalación de User Blog Mod ha fallado.<br />Por favor, comunique los siguientes errores a EXreaction:<br />',
	'INSTALL_BLOG_DB_SUCCESS'		=> 'Ha instalado correctamente la parte de la base de datos de User Blog Mod.<br /><br />Haga clic %saquí%s para volver a la página principal de blogs de usuarios.',

	'LIMIT_EXPLAIN'					=> 'Número de elementos que se procesan a la vez. Si indica un valor demasiado alto, es posible que tenga que repetir toda la actualización, pero cuanto más bajo sea, más tardará.',
	'LIMIT_INCORRECT'				=> 'Debe indicar un límite de al menos 1. Se recomienda encarecidamente usar al menos 100, pero probablemente no más de 1000, según su configuración de PHP.',

	'NEXT_PART'						=> 'Pasar a la siguiente parte',
	'NOT_INSTALLED'					=> 'Debe instalar User Blog Mod antes de ejecutar el script de actualización.',
	'NO_STAGE'						=> 'No ha indicado ninguna etapa en la que trabajar.',

	'PRE_UPGRADE_COMPLETE'			=> 'Todos los pasos previos a la conversión se han completado correctamente. Ya puede comenzar el proceso de conversión. Tenga en cuenta que, tras la conversión automática, es posible que tenga que ajustar varias cosas manualmente; compruebe sobre todo los permisos asignados.',

	'REINDEX'						=> 'Reindexar',
	'RESYNC'						=> 'Resincronizar',
	'RESYNC_COMPLETE'				=> 'User Blog Mod se ha resincronizado.',
	'RETURN_LAST_STEP'				=> 'Haga clic aquí para volver al paso anterior.',

	'SCHEMA_NOT_EXIST'				=> 'Falta el archivo de esquema para instalar la base de datos. Descargue una copia nueva de este MOD y vuelva a subir todos los archivos necesarios. Si eso no soluciona el problema, póngase en contacto con EXreaction.',
	'SEARCH_BREAK_CONTINUE_NOTICE'	=> 'Se ha completado la sección %1$s de %2$s, parte %3$s de %4$s, pero quedan más secciones y/o partes por terminar.<br />Haga clic en Continuar si no se le redirige automáticamente a la página siguiente.',
	'SUCCESS'						=> 'Correcto',
	'SUCCESSFULLY_UPDATED'			=> 'User Blog Mod se ha actualizado a la versión %1$s.<br /><br />Haga clic %2$saquí%3$s para volver a la página principal de blogs.',

	'TRUNCATE_TABLES'				=> 'Vaciar las tablas existentes',
	'TRUNCATE_TABLES_EXPLAIN'		=> 'Esto borrará todos los datos de las tablas existentes de User Blog Mod. Si selecciona No, los datos nuevos se añadirán a los blogs y respuestas existentes.',

	'UNINSTALL_BLOG_DB'				=> 'Desinstalar User Blog Mod',
	'UNINSTALL_BLOG_DB_CONFIRM'		=> '¿Está seguro de que quiere eliminar los datos de User Blog Mod?<br /><br /><strong>Si lo hace, se perderán TODOS los datos de User Blog Mod.</strong>',
	'UNINSTALL_BLOG_DB_SUCCESS'		=> 'Los datos de User Blog Mod se han eliminado de la base de datos. Para eliminar completamente User Blog Mod, debe deshacer los cambios y borrar los archivos que añadió durante la instalación.',
	'UPDATE_INSTRUCTIONS'			=> 'Actualizar',
	'UPDATE_INSTRUCTIONS_CONFIRM'	=> 'Asegúrese de leer las instrucciones de actualización en la sección MOD History del documento principal de instalación del MOD <b>antes</b> de continuar.<br /><br />¿Está listo para actualizar la base de datos de User Blog Mod?',
	'UPGRADE_BLOGS'					=> 'Actualizar blogs',
	'UPGRADE_BREAK_CONTINUE_NOTICE'	=> 'Se ha completado la etapa %1$s, sección %2$s de %3$s, parte %4$s de %5$s, pero quedan más secciones y/o partes por terminar antes de que el conversor finalice esta etapa.<br />Haga clic en Continuar si no se le redirige automáticamente a la página siguiente.',
	'UPGRADE_COMPLETE'				=> '¡El proceso de actualización se ha completado correctamente!<br />Asegúrese de hacer copias de seguridad de la conversión terminada y de revisar que la configuración y los datos convertidos sean correctos.',
	'UPGRADE_LIST'					=> 'Lista de actualización',
	'UPGRADE_PHP'					=> 'Está usando una versión de PHP no compatible. Debe usar PHP 7.4.0 o superior para utilizar esta modificación.',
	'UPGRADE_REPLIES'				=> 'Actualizar respuestas',

	'WELCOME_MESSAGE'				=> '¡Bienvenido a User Blog Mod!',
	'WELCOME_SUBJECT'				=> '¡Bienvenido a User Blog Mod!',
));