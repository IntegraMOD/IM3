<?php
/**
*
* acp Kiss Engine [English]
*
* @package language
* @version $Id$
* @copyright (c) 2005-2011 phpbbireland
* @license http://opensource.org/licenses/gpl-license.php GNU Public License
*
*/

/**
* DO NOT CHANGE
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

// DEVELOPERS PLEASE NOTE
//
// All language files should use UTF-8 as their encoding and the files must not contain a BOM.
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine


$lang = array_merge($lang, array(
	'ACP_FILE_BACKUP'		=> 'Hacer copia de seguridad de los archivos',
	'ACP_MINI'				=> 'Admin',
	'ACP_SMALL'				=> 'ACP',
	'ACRO_1'				=> 'Stargate Portal (también conocido como Kiss Portal), el portal original de phpBB3 &copy; Michael O’Toole 2005-2011',
	'ACRO_2'				=> 'Kiss Portal Engine (Stargate Portal sin adornos)... &copy; Michael O’Toole 2011',
	'ACRO_3'				=> 'Probablemente el mejor software de foros de la historia...',
	'ADD_SMILIES'			=> 'Añadir emoticonos',

	'ALL_COMMON'			=> 'Todas las variables comunes están ahora disponibles para todo el código de los bloques',
	'ARRANGE_ON'			=> 'Organizar bloques',
	'ARRANGE_OFF'			=> 'Guardar la disposición de los bloques',
	'ATTACH_SIG'			=> 'Adjuntar su firma',

	'AUTO_LOGIN'			=> 'Inicio de sesión automático',
	'AUTOPLAY_OFF'			=> 'La reproducción automática está desactivada...',
	'AUTOPLAY_ON'			=> 'La reproducción automática está activada...',

	'BASIC_RULES' 			=> "<h2>Nuestra comunidad está moderada, pero los moderadores no pueden revisar cada publicación de inmediato.<br>
                                Todo el contenido refleja las opiniones de sus autores individuales, no las del equipo del foro ni de los propietarios.<br>

                                Al participar, aceptas no publicar contenido abusivo, obsceno, vulgar, difamatorio, lleno de odio, amenazante,
                                acosador o sexualmente explícito, ni ningún material que viole las leyes aplicables. Las infracciones pueden
                                resultar en advertencias, suspensión temporal o eliminación permanente de la comunidad. Las direcciones IP de
                                las publicaciones se registran para ayudar a hacer cumplir estas normas.<br><br>

                                Reconoces que el equipo del foro puede editar, mover o eliminar contenido, o cerrar discusiones cuando sea
                                necesario para mantener un entorno seguro y constructivo. La información que proporciones durante el registro
                                o la actualización de tu perfil puede almacenarse en nuestra base de datos. Aunque no compartimos tu información
                                personal sin tu consentimiento, ningún sistema en línea es completamente inmune a brechas de seguridad.<br><br>

                                Este foro utiliza cookies para mejorar tu experiencia de navegación. Las cookies no contienen información personal
                                que hayas proporcionado; simplemente ayudan a mantener datos de sesión y preferencias. Tu dirección de correo
                                electrónico se utiliza para la verificación de la cuenta, la recuperación de contraseña y las notificaciones
                                opcionales sobre actividad en los temas que sigas.<br><br>

                                Las directrices de la comunidad pueden actualizarse periódicamente. Por favor, revísalas con regularidad para
                                mantenerte informado.</h2>",


	'BASIC_RULES_HEADER'	=> 'Reglas del sitio.',
	'BBCODE_ST_HELP'		=> 'Tachado: [strike]texto[/strike]', // More BBCodes
	'BB_CODE_LINK'					=> '<img scr="./images/bbcode/link.png" />',

	'BLOCK_BOT_TRACKER'			=> 'Kiss Portal Rastreador de bots',
	'BLOCK_CALENDAR'			=> 'Kiss Portal Calendario',
	'BLOCK_CATEGORIES'			=> 'Kiss Portal Categorías',
	'BLOCK_CACHE_TIME_HEAD'		=> 'Tiempo de caché de los bloques',
	'BLOCK_CACHE_TIME'			=> 'Tiempo de caché predeterminado de los bloques.',
	'BLOCK_CACHE_TIME_EXPLAIN'	=> 'Se utiliza si no se ha establecido un tiempo de caché (normalmente 600).',
	'BLOCK_CLOCK'				=> 'Kiss Portal Reloj',
	'BLOCK_CLOUD'				=> 'Kiss Portal Cloud 9',
	'BLOCK_CURRENTLY_DISABLED'	=> '¡Bloque deshabilitado!',
	'BLOCK_DEV_STATUS'			=> 'Kiss Portal Estado del desarrollo',
	'BLOCK_IRC'					=> 'Kiss Portal IRC',
	'BLOCK_LAYOUT_RESET'		=> 'Se han borrado todas las disposiciones de bloques de los usuarios...',
	'BLOCK_MP3'					=> 'Kiss Portal MP3',
	'BLOCK_PORTAL_STATUS'		=> 'Kiss Portal Estado',
	'BLOCK_RECENT_TOPICS'		=> 'Kiss Portal Temas recientes',
	'BLOCK_RSS_FEED'			=> 'Kiss Portal Canales RSS',
	'BLOCK_STATS'				=> 'Kiss Portal Estadísticas',
	'BLOCK_TOP_POSTERS'			=> 'Kiss Portal Autores más activos',
	'BLOCK_TOP_TOPICS'			=> 'Kiss Portal Temas principales',
	'BLOCK_WEB_PAGES'			=> 'Kiss Portal Páginas web',
	'BLOCK_WEB_TEAM'			=> 'Kiss Portal Equipo web',

	'BOARD_DEFAULT_STYLE'   => 'Estilo predeterminado',
	'CHAT_LINK'				=> 'Chat en línea',
	'CLICK_TO_ENLARGE'		=> 'Haga clic para ampliar',
	'CLICK_TO_EXPAND'		=> 'Haga clic para expandir/contraer',
	'CLOSE_VIDEO'			=> 'Cerrar vídeo',

	'COLOR_DARK_RED' 		=> 'Rojo oscuro',
	'COLOR_RED' 			=> 'Rojo',
	'COLOR_ORANGE' 			=> 'Naranja',
	'COLOR_BROWN' 			=> 'Marrón',
	'COLOR_YELLOW' 			=> 'Amarillo',
	'COLOR_GREEN' 			=> 'Verde',
	'COLOR_OLIVE' 			=> 'Oliva',
	'COLOR_CYAN' 			=> 'Cian',
	'COLOR_BLUE' 			=> 'Azul',
	'COLOR_DARK_BLUE' 		=> 'Azul oscuro',
	'COLOR_INDIGO' 			=> 'Índigo',
	'COLOR_VIOLET' 			=> 'Violeta',
	'COLOR_WHITE' 			=> 'Blanco',
	'COLOR_BLACK' 			=> 'Negro',

	'COPY_RIGHT_BOTTOM'				=> 'Sitio de soporte y afiliados',
	'COULD_NOT_ADD_BLOCK'			=> '¡Error! ¡No se pudo añadir el bloque!',
	'COULD_NOT_EDIT_BLOCK'			=> '¡Error! No se pudo editar el bloque',
	'COULD_NOT_RETRIEVE_BLOCK'		=> '¡Error! No se pudieron obtener los datos del bloque',
	'COULD_NOT_REINDEX_BLOCKS'		=> '¡Error! No se pudieron reindexar los bloques',
	'COULD_NOT_REINDEX_MENUS'		=> '¡Error! No se pudieron reindexar los menús',
	'COULD_NOT_QUERY_K_MODULES'		=> '¡Error! No se pudo consultar la tabla k_modules del portal',
	'COULD_NOT_UPDATE_K_MODULES'	=> '¡Error! No se pudo actualizar la tabla k_modules',
	'COULD_NOT_RESET_BLOCKS'        => '¡Error! No se pudieron restablecer las posiciones de los bloques',
	'CURRENT_STYLE'			=> 'Información del estilo actual',
	'CURRENTLY_DISABLED'	=> 'El código está deshabilitado a la espera de actualizaciones',

	'DISABLE_BBCODE'		=> 'Deshabilitar BBCode',
	'DISABLE_MAGIC_URL'		=> 'No convertir automáticamente las URL',
	'DISABLE_SMILIES'		=> 'Deshabilitar emoticonos',
	'DONT_HAVE_ACCOUNT' 	=> 'Somos una comunidad libre<br />y abierta, todos son bienvenidos.<br />',

	'ERROR_PORTAL_MODULE'			=> '¡Error! No se pudo consultar la información de los módulos del portal: ',
	'ERROR_PORTAL_ANNOUNCE'			=> '¡Error! No se pudo consultar la información de los anuncios',
	'ERROR_PORTAL_BLOCKS'			=> '¡Error! No se pudieron obtener los datos del bloque',
	'ERROR_PORTAL_CLOUD'			=> '¡Error! No se pudieron obtener los datos de la nube',
	'ERROR_PORTAL_CONFIG'			=> '¡Error! No se pudieron obtener los datos de configuración del portal',
	'ERROR_PORTAL_FORUMS'			=> '¡Error! No se pudo consultar la información de los foros',
	'ERROR_PORTAL_HTTP'				=> '¡Error! No se pudieron obtener los datos de referencias HTTP',
	'ERROR_PORTAL_HTTP_DELETE'		=> '¡Error! No se pudieron eliminar las referencias HTTP',
	'ERROR_PORTAL_HTTP_QUERY'		=> '¡Error! No se pudieron consultar las referencias HTTP',
	'ERROR_FORUM_INFO'				=> '¡Error! No se pudo consultar la información del foro',
	'ERROR_PORTAL_MENUS'			=> '¡Error! No se pudo consultar la información de los menús del portal ',
	'ERROR_PORTAL_MODULE'			=> '¡Error! No se pudo consultar la información de los módulos del portal: ',
	'ERROR_PORTAL_NEWS'				=> '¡Error! No se pudieron consultar los datos de las noticias',
	'ERROR_PORTAL_QUOTES'			=> '¡Error! No se pudieron consultar las citas del portal',
	'ERROR_PORTAL_RECENT_TOPICS'	=> '¡Error! No se pudieron consultar los datos de los temas recientes',
	'ERROR_PORTAL_STATUS'			=> '¡Error! Error en la tabla de estado del portal.',
	'ERROR_PORTAL_STYLE_SELECT'		=> '¡Error! Selección de estilo',
	'ERROR_PORTAL_STYLE_STATUS'		=> '¡Error! No se pudo consultar la información de estado de los estilos',
	'ERROR_PORTAL_VIDEO'			=> '¡Error! Tabla de vídeos de YouTube del portal',
	'ERROR_PORTAL_SUB_MENU'			=> '¡Error! No se pudo consultar la información de los submenús del portal',
	'ERROR_PORTAL_LINKS_MENU'		=> '¡Error! No se pudo consultar la información de los menús de enlaces del portal',
	'ERROR_PORTAL_WEB_TABLE'		=> '¡Error! Tabla web del portal',
	'ERROR_PORTAL_WELCOME'			=> '¡Error! No se pudieron consultar los mensajes (bienvenida, etc.)',
	'ERROR_PORTAL_WORDS'			=> '¡Error! Tabla de palabras...',
	'ERROR_SMILIES_DATA'			=> '¡Error! No se pudieron obtener los datos de los emoticonos',
	'ERROR_USER_TABLE'				=> '¡Error! No se pudieron obtener los datos de la tabla de usuarios',
	'EXAMPLE_CODE'					=> 'Código de ejemplo aquí',


	'FLASH_IS_OFF'			=> '[flash] está <em>DESACTIVADO</em>',
	'FLASH_IS_ON'			=> '[flash] está <em>ACTIVADO</em>',
	'FLOOD_ERROR'			=> 'No puede publicar otro mensaje tan pronto después del anterior.',
	'FORUM_INDEX'			=> 'Foro',
	'FORUM_IMAGES_EXPLAIN'	=> 'Iconos de los foros',
	'FM_RADIO'				=> 'Radio FM emergente',
	'FONT_COLOR'			=> 'Color de la fuente',
	'FONT_HUGE'				=> 'Enorme',
	'FONT_LARGE'			=> 'Grande',
	'FONT_NORMAL'			=> 'Normal',
	'FONT_SIZE'				=> 'Tamaño de la fuente',
	'FONT_SMALL'			=> 'Pequeña',
	'FONT_TINY'				=> 'Diminuta',

	'FORUM_PORTAL'			=> 'Portal',
	'FORUM_RULES'			=> 'Reglas del foro',
	'FULL_SEARCH'			=> 'Búsqueda completa: ',

	'GOTO_BOTTOM_IMG' 	=> 'Ir abajo',
	'GOTO_DEV_SITE'		=> 'Ir al sitio de desarrollo',
	'GOTO_TOP_IMG' 		=> 'Ir arriba',


	'HIDE_BLOCKS'	=> 'Ocultar bloques*',
	'HTTP_HOST'		=> 'Host',

	'ICON_ANNOUNCEMENT'			=> 'Anuncio',
	'ICONS_EXPLAIN'         	=> 'Explicación de los iconos',
	'ICON_ANNOUNCEMENT_UNREAD'	=> 'Anuncio no leído',
	'IN_HOUSE_DESIGNS'			=> 'Diseños propios',

	'INDEX_OF_FORUMS'		=> 'Índice de foros',


	'IRC_TITLE'				=> 'Ventana emergente de IRC de Stargate Portal',

	'K_QUICK_REPLY'			=> 'Respuesta rápida sencilla de Kiss',
	'K_RECENT_SEARCH_DAYS'	=> 'Días de búsqueda: ',
	'LOCAL_TIME'			=> 'Hora local',


	'LINKS_FORUM'			=> 'Enviar un enlace',
	'LINKS_FORUM_REQU'		=> 'Publique aquí su solicitud... requiere aprobación... ¡debe crear un foro para el envío de enlaces!',
	'LOG_ME_IN_SHORT'   	=> 'Recordar sesión',
	'LOGOUT_REDIRECT_P'		=> 'Ha cerrado la sesión... volviendo al portal',

	'MAKE_PERMANENT'			=> 'Si lo marca, el estilo elegido se establecerá como su estilo predeterminado.',

	'MEMBER_INFO'				=> 'Información de los miembros',
	'MERITS'					=> 'Méritos',
	'MESSAGE_BODY_EXPLAIN'		=> 'Escriba aquí su mensaje...',
	'MINI_SAMPLE_1'				=> 'Este bloque se escribió con el módulo MiniMod... No se necesitaron entradas en la base de datos ni consultas SQL. Aquí solo se mostrarán los estilos instalados... El bloque es exclusivo para stargatestyles... Quien quiera utilizar este código tendrá que pedírselo a Mitch.',
	'MISSING_BLOCK_DATA'		=> '¡No ha introducido todos los datos necesarios!',
	'MISSING_FILES'				=> ' error:<br /><br />El archivo %1$s o <br />el archivo %2$s no existe o está vacío.',
	'MISSING_FILE_OR_FOLDER'	=> 'Falta el archivo o la carpeta: %s',
	'MORE_SMILIES'				=> 'Ver más emoticonos',

	'MP3_POPUP'			=> 'Reproductor emergente',
	'MP3_PLAYER'		=> 'Reproductor MP3 de SGP',


	'NEWS_BREAKING'		=> 'Última hora... ',
	'NEWS_FLASH_GLOBAL'	=> 'Avance informativo global... ',
	'NEWS_FLASH_LOCAL'	=> 'Avance informativo local... ',
	'NO_ADMINS'			=> 'No hay administradores asignados.',
	'NO_ANNOUNCEMENTS'	=> 'No hay anuncios actualmente',
	'NO_BLOCK_ID'		=> '¿Falta el ID?',
	'NO_BOT_DATA'		=> 'No hay datos de bots que mostrar',
	'NO_COMMENTS'		=> 'No hay comentarios que mostrar.',
	'NO_ID_GIVEN'		=> 'No se ha indicado ningún ID<br />',
	'NO_LANG_VALUE'		=> 'Falta el valor de idioma',
	'NO_MODS'			=> 'No hay moderadores asignados.',
	'NO_MENU'			=> 'No se ha definido ningún elemento de menú',
	'NO_NEWS'           => 'Hoy no hay noticias',
	'NO_TEAMS'			=> '¡No hay equipos seleccionados!<br />Se pueden añadir en<br /> ACP > PORTAL > BLOQUES (variables del bloque de equipos)',
	'NO_TOP_TOPICS'		=> 'No hay temas activos',
	'NO_POLL'			=> 'No hay ninguna encuesta seleccionada',
	'NO_RECENT_TOPICS'	=> ' No hay temas recientes que mostrar',
	'NO_SEARCH'			=> 'Lo sentimos, no tiene permiso para utilizar el sistema de búsqueda.',
	'NO_SEARCHS'		=> 'No se encontraron palabras.',
	'NO_UNRESOLVED'		=> 'No hay errores que notificar...',
	'NO_VIEW_USERS_R'	=> 'No está autorizado para ver la lista de usuarios conectados.',
	'NO_VIEW_USERS_A'	=> 'Para ver la lista de usuarios conectados debe registrarse e iniciar sesión.',

	'NOT_PROCESSED_FOR_PAGE'	=> 'No procesado para esta página',
	'NUMBER_OF_FORUMS'			=> 'Número de foros',

	'OF_TYPE'				=> ' de tipo: ',

	'ONLINE_USERS'			=> 'Usuarios conectados',
	'ONLINE_USERS_SHOW'		=> '[ Ver lista de conectados ]',


	'PERFORMED_BY'			=> 'Realizado por',
	'PLURAL'				=> 'S',
	'POSTED_BY'				=> 'Publicado por',
	'POST_COMMENTS'			=> 'Publicar comentarios',
	'POSTERS_COMMENT'		=> 'Comentarios de %1$s: %2$s.',
	'PORTAL_DEVELOPMENT'	=> 'Desarrollo del portal',
	'PHP_SUPPORT_SITES' 	=> 'Sitios de soporte de PHP',

	'POST_BY_AUTHOR'		=> 'Autor:',
	'POST_NEWS_UNREAD'		=> 'Noticia no leída',
	'POSTED_MINE'			=> 'Mis mensajes',
	'POST_BY_POSTER'		=> 'por',
	'PORTED_BY'				=> 'Adaptado por',
	'PORTAL_DEBUG_QUERIES'	=> 'Q = %d, C = %d, T = %d',
	'PORTAL_DEBUG_RUNTOT'	=> 'En ejecución: %d',

	'POST_IMG'				=> 'Mensaje',
	'POST_NEWS'				=> 'Noticias',
	'POST_NEWS_GLOBAL'		=> 'Noticias globales',
	'POST_NEW_IMG'			=> 'Mensaje nuevo',
	'POST_NEW_HOT_IMG'		=> 'Mensaje nuevo popular',
	'POST_LOCKED_IMG'		=> 'Mensaje cerrado',
	'POST_REPLY' 			=> 'Publicar una respuesta',
	'PRINT_IT'				=> 'Imprimir',
	'PROFILE_SMALL'			=> 'UCP',
	'POST_ANNOUNCEMENT_NEW'	=> 'Anuncio nuevo',
	'POST_ANNOUNCEMENT'		=> 'Anuncio',
	'POSTED_BY'				=> 'Publicado por',
	'PORTED_STYLES'			=> 'Estilos adaptados',
	'POST_IMAGES_EXPLAIN'	=> 'Iconos de los mensajes',
	'POLL_BLOCK'			=> 'Bloque de encuesta',
	'PROFILE_SMALL'			=> 'UCP',

	'QUICK_STATISTICS'		=> 'Estadísticas del sitio',
	'QUICK_REPLY'			=> 'Respuesta rápida',
	'QUICK_REPLY_NO'		=> 'Ocultar respuesta rápida',

	'UCF_MOD'					=> 'Este mod requiere una ubicación válida',
	'UCP_SMALL'					=> 'UCP',

	'UPDATING'					=> 'Procesando...',
	'UNDER_CONSTRUCTION'		=> 'En construcción...',

	'UPLOAD_LINK'				=> 'Publicar enlace',

	'USED_BY'					=> '%d usuario%s, usa%s este estilo',
	'USERS_CURRENT_STYLE'		=> 'Su estilo actual es',
	'USER_COUNTRY_FLAG'			=> 'Bandera del país',
	'USER_COUNTRY_FLAG_EXPLAIN'	=> 'El mod completo requiere los datos de <strong>ubicación</strong> anteriores (Google Map).',
	'USER_REAL_NAME'			=> 'Nombre real',
	'USER_REAL_NAME_EXPLAIN'	=> 'Nombre de pila del usuario',
	'USERS_STYLE'				=> 'Estilo actual',
	'RAND_BANNER'			=> 'Banner aleatorio del portal',

	'READ_ARTICLE'			=> 'Leer el artículo completo',
	'READ_FULL'				=> 'Leer el mensaje completo',
	'RECENT_TOPICS'			=> 'Temas recientes',
	'RECENT_REPLY'			=> 'Ver la última respuesta...',
	'REGISTRATION'       	=> '<b>Haga clic aquí para registrarse</b>',
	'RE-INDEXING BLOCKS'	=> '¡Aviso! Reindexe los bloques (es un proceso de mantenimiento normal cuando los bloques pierden el orden)',
	'RETURN_INDEX'			=> '%s Volver a la página del portal%s',
	'RETURN_PORTAL'			=> '%s Volver a la página del portal%s',
	'SEARCH_OPTION'					=> 'Opción de búsqueda',
	'SEARCH_ACTIVE_TOPICS_SMALL'	=> '¡Temas activos!',
	'SEARCH_DAYS'					=> 'Días de búsqueda: ',
	'SEARCH_NEW_SMALL'				=> '¡Mensajes nuevos!',
	'SEARCH_SELF_SMALL'				=> '¡Sus mensajes!',
	'SEARCH_UNANSWERED_SMALL'		=> '¡Mensajes sin respuesta!',
	'SCROLLING_BLOCKS_DISABLED'	=> 'Los bloques desplazables están deshabilitados mientras se organizan los bloques',
	'SELECT_STYLE_EXPLAINED'	=> '<br /><strong>Leyenda de la lista desplegable</strong><br /><span class="green"><strong>Publicado</strong></span><br /><span class="orange"><strong>Estilo RC</strong></span><br /><span class="gray"><strong>Estilo beta</strong></span><br /><span class="red"><strong>Estilo alfa</strong></span><hr />',
	'SGP_IN_DEVELOPMENT'		=> 'Páginas web de YouTube de Stargate-Portal (en desarrollo)',
	'SGP_IRC_POPUP'				=> 'Ventana emergente de IRC de Stargate Portal',
	'SGP_REFRESH_ALL'			=> 'SGP Refresh All - versión',
	'SGP_TOOLS'					=> 'Herramientas de Stargate',
	'SGP_STYLE_ERROR_10'		=> 'La opción de estilo no se utiliza actualmente en las páginas web... Elimínela de la barra de direcciones y pulse Intro para continuar...',
	'SGP_SUPPORTING'			=> 'Stargate Portal &bull; Apoyando a comunidades de todo el mundo',
	'SHOW_BLOCKS'				=> 'Mostrar bloques*',
	'SHOWHIDE'					=> 'Mostrar / Ocultar',
	'SHOW_ALL'					=> 'Mostrar todos los anuncios',
	'SHOWHIDE_BABEL'			=> 'Mostrar/Ocultar traducciones de Babel Fish',
	'SHOWHIDE_GOOGLE'			=> 'Mostrar/Ocultar traducciones de Google',
	'SHOWHIDE_LIVE'				=> 'Mostrar/Ocultar traducciones de Windows Live',
	'SITE_LINK_TXT_EXPLAIN'		=> 'El siguiente código HTML contiene todo lo necesario para enlazar con <strong>%s</strong>. Puede añadirlo libremente a su sitio.<br /><br />',
	'SITE_LINK_TXT_EXPLAIN2' 	=> 'Este código produce:',
	'SITE_NAME'					=> 'phpbbireland',
	'SITE_SURVEY'				=> 'Encuesta del sitio',
	'SOMETHING_WENT_WRONG'		=> 'Se ha producido un error, esto no debería ocurrir... Revise el código en la línea indicada: ',
	'STYLE_USERS'				=> 'Estilo utilizado por %d usuario%s',
	'STYLE_SELECT_ALLOW'		=> 'Permitir el cambio de estilo',
	'STYLE_SELECT_DISABLED'		=> 'El cambio de estilo está deshabilitado',
	'STYLEREG'					=> 'Debe iniciar sesión para utilizar el selector de estilos',
	'SUBMITTED_BY'				=> 'Enviado por',
	'SUBMIT_LINK'				=> 'Enviar enlace',
	'SUBMITTED_BY'				=> 'Enviado por',
	'SWPYVL'					=> 'Páginas web de Stargate: enlaces a vídeos de YouTube',

	'TEAM_MAX_COUNT'			=> '(límite: %s por equipo)',
	'TEMPORARILY_HIDE_BLOCKS'	=> 'Ocultar bloques temporalmente',
	'THEME_INFO'				=> 'Información del tema visual',
	'THEME_NEWS_UPDATES'		=> 'Novedades y actualizaciones del tema visual',
	'THE_COLLECTIVE'			=> 'El colectivo',
	'THIS_MEANS_YOU'			=> 'usted ;-)',
	'TIME_BEING'				=> 'De momento, utilice la actualización del ACP...',
	'TIMEX'						=> 'Hora %s',

	'TITLE_LEGEND'				=> 'Leyenda del título',
	'T_LIMITS'					=> 'Límite: ',
	'TO_DAY'					=> 'Fecha: %s',
	'TOOLS_ON'					=> 'Herramientas del portal',
	'TOOLS_OFF'					=> 'Guardar cambios',
	'TOPICS_PER_FORUM_DISPLAY'	=> ' temas por foro &bull; Mostrar: ',
	'TOTAL_LANGUAGES'			=> 'Total de idiomas disponibles',
	'TOTAL_STYLES'				=> 'Total de estilos disponibles',

	'UNDER_CONSTRUCTION'	=> "<strong>La página solicitada está actualmente en construcción...</strong><br /><br />Utilice el botón «Atrás» para volver a la página anterior.",

	'VIDEO_COMMENTS'		=> 'Comentarios',
	'VIDEO_POSTER'			=> 'Publicado por',
	'VIDEO_WHO'				=> 'Artista',
	'VIEW_COMMENTS'			=> 'Ver comentarios',
	'VIEW_FULL_ARTICLE'		=> 'Leer el artículo completo',
	'VIEW_NEXT_MONTH'		=> 'Ver el mes siguiente',
	'VIEW_PREVIOUS_MONTH'	=> 'Ver el mes anterior',
	'VIEW_POSTS'			=> 'Ver mensajes',
	'VIEW_TOPIC_NEWS'		=> 'Noticias: ',

	'WARNINGIMG_COPYRIGHT'			=> 'Sin información de copyright',
	'WARNING_LOGIN_STYLE_SELECT'	=> 'Inicie sesión para utilizar el bloque de selección de estilo',
	'WARNINGIMG_DIR'				=> '¡Compruebe si ha añadido el directorio de imágenes!',
	'WEB_PAGE'						=> 'Página web',
	'WEB_PAGE_EXAMPLES_1'			=> 'Ejemplos de páginas web:',
	'WEB_PAGE_EXAMPLES_2'			=> 'Estas páginas se presentan solo como ejemplo, no todos los enlaces son válidos...<br />',

	'WIDE2'					=> 'Ancho del estilo (100%)',
	'WIDE_VERSION'			=> 'Versión ancha',

	// Use this version to display debug info //
	//'WELCOME_MESSAGE'	=> "Welcome back [you]...<br /><br /><strong>{SITENAME} </strong> is powered by <strong>IntegraMOD</strong> {IMOD_VERSION} and <strong> the Kiss Portal Engine </strong>{PORTAL_VERSION}."

	// Translators don’t edit "[you]" in next line, it's code... //
	'WELCOME_MESSAGE'	=> "Bienvenido de nuevo, [you]...<br /><br /><strong>{SITENAME} </strong> funciona con <strong>IntegraMOD</strong> y <strong> Kiss Portal Engine </strong>.",
	'WELCOME_TO_MOD'	=> 'Bienvenido a',

	'YOUTUBE'				=> 'YouTube',
	'YOUTUBE_PAGE'			=> 'Página de YouTube',
	'YOUTUBE_LINK_LIMIT'	=> 'Número de vídeos que mostrar (0 = sin límite)',
	'YOUTUBE_LIMIT'			=> 'limitado a %d vídeos',
));
//- stargate aka Kiss portal engine lang definitions -//

// optional style width
$lang = array_merge($lang, array(
	'ALT_WIDTH'				=> 'Ancho alternativo',
	'DEFAULT_WIDTH'			=> 'Ancho predeterminado',
	'UCP_K_INFO_WIDTH_NO'	=> 'Tenga en cuenta que esta opción no está disponible en todos los estilos...',
));

// one word and common short terms //
$lang = array_merge($lang, array(
	'ACP'              => 'Panel de administración',
	'ACRONYMS'         => 'Acrónimos',
	'ADVANCED_SEARCH'  => 'Búsqueda avanzada',
	'ALBUM'            => 'Álbum',
	'ANNOUNCEMENTS'    => 'Anuncios',
	'AUTHOR'           => 'Autor',
	'BEGIN'            => 'INICIO',
	'BIRTHDAY'         => 'Cumpleaños',
	'BOOKS'            => 'Libros',
	'BOOKMARKS'        => 'Favoritos',
	'BLOCK'            => 'Bloque',
	'BLOCK_DISABLE'    => '<b>Bloque habilitado</b>',
	'BLOCK_ENABLE'     => '<b>Bloque deshabilitado</b>',
	'BLOG'             => 'Blog',
	'BOOKMARK_OFF'     => 'Quitar de Favoritos',
	'BOOKMARK_ON'      => 'Añadir a Favoritos',
	'BOOKMARKS'        => 'Favoritos',
	'BOTTOM'           => 'Abajo',
	'BY'               => 'Por',
	'CALENDAR'         => 'Calendario',
	'CATEGORIES'       => 'Categorías',
	'CATEGORY'         => 'Categoría',
	'CHAT'             => 'Chat',
	'CLOCK'            => 'Reloj',
	'COMMENT'          => 'Comentario',
	'COMMENTS'         => 'Comentarios',
	'COUNT'            => 'Cantidad',
	'CURRENT_VERSION'  => 'Versión actual',
	'DESIGNED_BY'      => 'Diseñado por',
	'DEV_VERSION'      => 'Versión (RC)',
	'DISABLE'          => 'Deshabilitar',
	'DISABLED'         => 'Deshabilitado',
	'DOWNLOADS'        => 'Descargas',
	'EDITED'           => 'Editado*',
	'END'              => 'FIN',
	'ENABLE'           => 'Habilitar',
	'FEED'             => 'Canal',
	'FIRST_VISIT'      => 'Primera visita',
	'FLAG'             => 'Bandera',
	'FORUM'            => 'Foro',
	'FOUND'            => 'Encontrados: ',
	'GALLERY'          => 'Galería',
	'HIDE'             => 'Ocultar',
	'HITS'             => 'Visitas',
	'HOME'             => 'Inicio',
	'HOST'             => 'Host',
	'INFO'             => 'Información',
	'IN_PROGRESS'      => 'En curso',
	'INTRODUCTION'     => 'Introducción',
	'IRC'              => 'IRC',
	'LATEST_VERSION'   => 'Última versión',
	'LEFT'             => 'Izquierda',
	'LIMITS'           => 'Límites',
	'LINE'             => 'línea ',
	'LINKS'            => 'Enlaces',
	'MEMBERS'          => 'Miembros',
	'MOVE'             => 'Mover',
	'NAME'             => 'Nombre',
	'NARROW'           => 'Estrecho',
	'NEWS'             => 'Noticias',
	'NONE_FOUND'       => 'No se encontró ninguno.',
	'NORMAL'           => 'Normal',
	'NOT_INSTALLED'    => 'No instalado',
	'NOT_SET'          => 'No establecido',
	'ON'               => 'el',
	'OPTION'           => 'Opción',
	'ORDER'            => 'Orden',
	'PLEASE_CONFIRM'   => 'Confirme, por favor.',
	'PERMANENT'        => 'Guardar mi elección:',
	'PICTURES'         => 'Imágenes',
	'PORTAL'           => 'Portal',
	'PERCENT'          => 'Porcentaje',
	'POSTER'           => 'Autor del mensaje',
	'PROGRESS'         => 'Progreso',
	'PROGRESS_BAR'     => 'barra de progreso',
	'RATING'           => 'Valoración',
	'REPORT_INSTALLED' => 'El mod ya está instalado',
	'RESET_FEED'       => 'Restablecer',
	'REVERT'           => 'Restablecer valores predeterminados',
	'RIGHT'            => 'Derecha',
	'ROWS'             => 'filas',
	'RSS'              => 'RSS',
	'SECONDS'          => 'segundos',
	'SELECT_MOD'       => 'Mod seleccionado',
	'SELECT_LANG'      => 'Seleccionar idioma',
	'SHOW'             => 'Mostrar',
	'SHOWN'            => 'mostrado.',
	'SMILIES'          => 'Emoticonos',
	'SORT'             => 'Ordenar',
	'SORT_ASCENDING'   => 'Ascendente',
	'SORT_DESCENDING'  => 'Descendente',
	'STAFF'            => 'Personal',
	'STATISTICS'       => 'Estadísticas',
	'STATUS'           => 'Estado',
	'STICKY'           => 'Fijo',
	'STYLE'            => 'Estilo',
	'SUPPORT'          => 'Soporte',
	'TEAM'             => 'Equipo',
	'THE_TEAM'         => 'El equipo',
	'TITLE'            => 'Título',
	'TRANSLATE'        => 'Traducir',
	'UCP'              => 'Panel de usuario',
	'UNRESOLVED'       => 'Sin resolver',
	'URL'              => 'URL',
	'UPLOAD'           => 'Subir',
	'UPDATED'          => 'Actualizado ',
	'USER_INFO'        => 'Información del usuario',
	'VERSION'          => 'Versión',
	'VIEW'             => 'Ver',
	'WELCOME'          => 'Bienvenido',
	'WELCOME_SITE'     => 'Bienvenido a %s',
	'WIDE'             => 'Ancho',
	'WIDTH'            => 'Anchura',
	'YEARS'            => 'años.',

	// for version checking //
	'VERSION_CHECK'          => 'Comprobación de versión',
	'VERSION_CHECK_EXPLAIN'  => 'Comprueba si la versión del mod que utiliza está actualizada.',
	'VERSION_OUT_OF_DATE'    => 'Su versión del mod no está actualizada. Continúe con el proceso de actualización.',
	'VERSION_CANT_RETRIEVE'  => 'No se puede obtener la información de la versión...',

));

?>