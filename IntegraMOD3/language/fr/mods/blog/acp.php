<?php
/**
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
	'ACP_BLOG_CATEGORIES_EXPLAIN'			=> 'Vous pouvez ajouter, modifier et gérer ici les catégories de blogs.',
	'ACP_BLOG_PLUGINS_EXPLAIN'				=> 'Vous pouvez activer, désactiver, installer et désinstaller ici les plugins de User Blog Mod.<br /><br />Vous pouvez également déplacer les plugins vers le haut ou vers le bas dans la liste, ce qui modifie leur priorité (ceux qui s’affichent en premier).',
	'ALLOWED_IN_BLOG'						=> 'Autorisé dans les blogs des utilisateurs',
	'ALLOW_IN_BLOG'							=> 'Autoriser dans les blogs des utilisateurs',

	'BLOG_ALWAYS_SHOW_URL'					=> 'Toujours afficher le lien du blog dans le profil',
	'BLOG_ALWAYS_SHOW_URL_EXPLAIN'			=> 'Si vous sélectionnez Non, le lien du blog ne sera affiché que dans le profil des utilisateurs ayant publié une entrée de blog.',
	'BLOG_ATTACHMENT_SETTINGS'				=> 'Réglages des pièces jointes',
	'BLOG_ENABLE_ATTACHMENTS'				=> 'Pièces jointes',
	'BLOG_ENABLE_ATTACHMENTS_EXPLAIN'		=> 'Activer ou désactiver l’ensemble du système de pièces jointes pour les blogs et leurs réponses',
	'BLOG_ENABLE_FEEDS'						=> 'Flux RSS/ATOM/Javascript',
	'BLOG_ENABLE_RATINGS'					=> 'Évaluation des blogs',
	'BLOG_ENABLE_RATINGS_EXPLAIN'			=> 'Désactivez cette option pour ne pas autoriser l’évaluation des blogs.',
	'BLOG_ENABLE_SEARCH'					=> 'Recherche',
	'BLOG_ENABLE_SEARCH_EXPLAIN'			=> 'Activer le système de recherche de User Blog Mod (il est distinct du système de recherche du forum).',
	'BLOG_ENABLE_SEO'						=> 'URLs SEO',
	'BLOG_ENABLE_SEO_EXPLAIN'				=> 'Le module mod_rewrite DOIT être activé pour que cela fonctionne. Si les URLs des blogs ne fonctionnent pas, désactivez cette option.',
	'BLOG_ENABLE_USER_PERMISSIONS'			=> 'Permissions des utilisateurs',
	'BLOG_ENABLE_USER_PERMISSIONS_EXPLAIN'	=> 'Activer le système de permissions des utilisateurs afin qu’ils puissent définir les permissions de chaque blog (pour les invités, les utilisateurs inscrits, les ignorés et les amis). Les administrateurs et les modérateurs peuvent toujours consulter les blogs et y répondre.',
	'BLOG_ENABLE_ZEBRA'						=> 'Sections amis et ignorés',
	'BLOG_ENABLE_ZEBRA_EXPLAIN'				=> 'Si vous désactivez cette option, les utilisateurs ne pourront pas définir de permissions pour les amis et les ignorés qui consultent leur blog, et quelques autres fonctions pourront être désactivées.',
	'BLOG_GUEST_CAPTCHA'					=> 'Obliger les invités à remplir le Captcha avant de publier',
	'BLOG_INFORM'							=> 'Utilisateurs à avertir par MP des signalements et des messages à approuver',
	'BLOG_INFORM_EXPLAIN'					=> 'Saisissez les user_id des utilisateurs qui recevront un message privé lorsqu’une entrée de blog ou une réponse est signalée, ou lorsqu’une nouvelle entrée ou réponse doit être approuvée. Séparez les utilisateurs par une virgule, sans ajouter d’espaces.',
	'BLOG_MAX_ATTACHMENTS'					=> 'Nombre maximal de pièces jointes autorisées par message',
	'BLOG_MAX_ATTACHMENTS_EXPLAIN'			=> 'Veuillez noter que cette valeur peut être remplacée pour chaque utilisateur dans les permissions des utilisateurs.',
	'BLOG_MAX_RATING'						=> 'Évaluation maximale du blog',
	'BLOG_MAX_RATING_EXPLAIN'				=> 'La note la plus élevée qu’il est possible d’attribuer.',
	'BLOG_MESSAGE_FROM'						=> 'Expéditeur des messages',
	'BLOG_MESSAGE_FROM_EXPLAIN'				=> 'Le user_id de l’utilisateur qui enverra les messages d’abonnement et de notification. Si cet utilisateur n’existe pas, des erreurs se produiront.',
	'BLOG_MIN_RATING'						=> 'Évaluation minimale du blog',
	'BLOG_MIN_RATING_EXPLAIN'				=> 'La note la plus basse qu’il est possible d’attribuer.',
	'BLOG_POST_VIEW_SETTINGS'				=> 'Réglages de consultation et de publication des blogs',
	'BLOG_QUICK_REPLY'						=> 'Réponse rapide',
	'BLOG_QUICK_REPLY_EXPLAIN'				=> 'Afficher la réponse rapide lors de la consultation d’un blog.',
	'BLOG_SETTINGS'							=> 'Réglages des blogs des utilisateurs',
	'BLOG_SETTINGS_EXPLAIN'					=> 'Vous pouvez modifier ici les réglages de User Blog Mod.',

	'CATEGORY_CREATED'						=> 'La catégorie a été créée !',
	'CATEGORY_DELETE'						=> 'Supprimer la catégorie',
	'CATEGORY_DELETED'						=> 'La catégorie a été supprimée !',
	'CATEGORY_DELETE_EXPLAIN'				=> 'Êtes-vous sûr(e) de vouloir supprimer cette catégorie ?',
	'CATEGORY_DESCRIPTION_EXPLAIN'			=> 'Description de l’objet de la catégorie.',
	'CATEGORY_EDIT_EXPLAIN'					=> 'Vous pouvez modifier ici les réglages de la catégorie.',
	'CATEGORY_INDEX'						=> 'Index des catégories',
	'CATEGORY_NAME_EMPTY'					=> 'Vous devez saisir un nom pour la catégorie',
	'CATEGORY_PARENT'						=> 'Catégorie parente',
	'CATEGORY_RULES_EXPLAIN'				=> 'Vous pouvez rédiger ici des règles qui seront affichées au-dessus de chaque catégorie.',
	'CATEGORY_SETTINGS'						=> 'Réglages de la catégorie',
	'CATEGORY_UPDATED'						=> 'La catégorie a été mise à jour !',
	'CLICK_CHECK_NEW_VERSION'				=> 'Cliquez %sici%s pour vérifier si une nouvelle version de User Blog Mod est disponible',
	'CLICK_GET_NEW_VERSION'					=> 'Cliquez %sici%s pour obtenir la dernière version de User Blog Mod',
	'CLICK_UPDATE'							=> 'Cliquez %sici%s pour mettre à jour la base de données de User Blog Mod',
	'CONTINUE'								=> 'Continuer',
	'COPYRIGHT'								=> 'Copyright',
	'CREATE_CATEGORY'						=> 'Créer une catégorie',

	'DATABASE_VERSION'						=> 'Version de la base de données',
	'DEFAULT_TEXT_LIMIT'					=> 'Limite de texte par défaut pour les pages principales des blogs',
	'DEFAULT_TEXT_LIMIT_EXPLAIN'			=> 'Au-delà de cette limite, le reste du texte du message sera tronqué (afin de le raccourcir)',
	'DELETE_SUBCATEGORIES'					=> 'Supprimer les sous-catégories',

	'EDIT_CATEGORY'							=> 'Modifier la catégorie',
	'ENABLE_BLOG_CUSTOM_PROFILES'			=> 'Afficher les champs de profil personnalisés dans les pages des blogs des utilisateurs',
	'ENABLE_SUBSCRIPTIONS'					=> 'Abonnements aux utilisateurs et aux blogs',
	'ENABLE_SUBSCRIPTIONS_EXPLAIN'			=> 'Permet aux utilisateurs inscrits de s’abonner à des blogs ou à des utilisateurs et d’être avertis lorsqu’une nouvelle entrée ou réponse est ajoutée.',
	'ENABLE_USER_BLOG'						=> 'User Blog Mod',
	'ENABLE_USER_BLOG_EXPLAIN'				=> 'Veuillez noter que les sections de User Blog Mod dans le panneau d’administration et le panneau de l’utilisateur resteront activées tant qu’il est installé (sauf si vous désactivez ou supprimez ces modules).',
	'ENABLE_USER_BLOG_PLUGINS'				=> 'Système de plugins',
	'ENABLE_USER_BLOG_PLUGINS_EXPLAIN'		=> 'Si vous désactivez cette option, tous les plugins installés seront désactivés. La section des plugins du panneau d’administration restera toutefois affichée.',

	'FILE_VERSION'							=> 'Version des fichiers',

	'INSTALLED_PLUGINS'						=> 'Plugins installés',

	'LATEST_VERSION'						=> 'Dernière version',

	'MOVE_BLOGS_TO'							=> 'Déplacer les blogs dans',
	'MOVE_SUBCATEGORIES_TO'					=> 'Déplacer les sous-catégories dans',

	'NOT_ALLOWED_IN_BLOG'					=> 'Non autorisé dans les blogs des utilisateurs',
	'NO_DESTINATION_CATEGORY'				=> 'Aucune catégorie de destination',
	'NO_INSTALLED_PLUGINS'					=> 'Aucun plugin installé',
	'NO_PARENT'								=> 'Aucune catégorie parente',
	'NO_UNINSTALLED_PLUGINS'				=> 'Aucun plugin non installé',

	'OUTPUT_CPLINKS_BLOCK'					=> 'Afficher les liens des blogs dans les champs de profil personnalisés',
	'OUTPUT_CPLINKS_BLOCK_EXPLAIN'			=> 'Si vous sélectionnez Non, le lien vers les blogs ne sera pas affiché dans les profils au moyen des champs de profil personnalisés. Dans ce cas, vous devrez ajouter manuellement les liens dans le template si vous souhaitez les afficher.',

	'PARENT_NOT_EXIST'						=> 'La catégorie parente sélectionnée n’existe pas.',
	'PLUGINS_DISABLED'						=> 'Les plugins sont désactivés.',
	'PLUGINS_NAME'							=> 'Nom du plugin',
	'PLUGIN_ACTIVATE'						=> 'Activer',
	'PLUGIN_ALREADY_INSTALLED'				=> 'Le plugin sélectionné est déjà installé.',
	'PLUGIN_DEACTIVATE'						=> 'Désactiver',
	'PLUGIN_INSTALL'						=> 'Installer',
	'PLUGIN_NOT_EXIST'						=> 'Le plugin sélectionné n’existe pas.',
	'PLUGIN_NOT_INSTALLED'					=> 'Le plugin sélectionné n’est pas installé.',
	'PLUGIN_UNINSTALL'						=> 'Désinstaller',
	'PLUGIN_UNINSTALL_CONFIRM'				=> 'Êtes-vous sûr(e) de vouloir désinstaller ce plugin ?<br /><strong>Toutes les données qu’il a ajoutées à la base de données seront supprimées (toutes les données qu’il a enregistrées seront donc perdues) !</strong><br /><br />Pour supprimer complètement ce plugin, vous devez annuler manuellement les modifications qu’il a apportées aux fichiers et supprimer les fichiers du plugin.',
	'PLUGIN_UPDATE'							=> 'Mettre à jour la BDD',

	'REMOVE_ALL_BLOGS'						=> 'Supprimer uniquement la catégorie.',

	'SELECT_CATEGORY'						=> 'Sélectionner une catégorie',

	'UNINSTALLED_PLUGINS'					=> 'Plugins non installés',
	'USER_TEXT_LIMIT'						=> 'Limite de texte par défaut pour la page de blog de l’utilisateur',
	'USER_TEXT_LIMIT_EXPLAIN'				=> 'Identique à la limite de texte par défaut, mais pour la page de consultation de l’utilisateur',

	'VERSION'								=> 'Version',
));
