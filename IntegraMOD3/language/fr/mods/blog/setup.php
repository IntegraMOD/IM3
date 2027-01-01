<?php
/**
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
	'ALREADY_INSTALLED'				=> 'Vous avez déjà installé User Blog Mod.<br /><br />Cliquez %sici%s pour revenir à la page principale des blogs.',
	'ALREADY_UPDATED'				=> 'Vous utilisez la dernière version de User Blog Mod.<br /><br />Cliquez %sici%s pour revenir à la page principale des blogs.',

	'BACKUP_NOTICE'					=> 'Assurez-vous de sauvegarder TOUTES les données des DEUX forums AVANT de tenter la mise à niveau. Si un problème survient pendant l’opération et que vous n’avez pas sauvegardé les données, vous risquez de tout perdre.',

	'CLEANUP'						=> 'Nettoyage',
	'CLEANUP_COMPLETE'				=> 'Les tables ont été nettoyées.',
	'CONVERTED_BLOG_IDS_MISSING'	=> 'Les identifiants des blogs convertis sont absents du cache. Veuillez restaurer la sauvegarde de la base de données et recommencer la mise à niveau.',
	'CONVERT_COMPLETE'				=> 'Le processus de conversion est terminé.',
	'CONVERT_FOES'					=> 'Convertir les ignorés',
	'CONVERT_FOES_EXPLAIN'			=> 'Convertit les utilisateurs de weblog_blocked en ignorés.',
	'CONVERT_FRIENDS'				=> 'Convertir les amis',
	'CONVERT_FRIENDS_EXPLAIN'		=> 'Convertit les utilisateurs de weblog_friends en amis.',

	'DB_TABLE_NOT_EXIST'			=> 'La table %s est absente de la base de données sélectionnée.',

	'FINAL'							=> 'Fin',

	'INDEX_COMPLETE'				=> 'Les blogs et les réponses ont été indexés pour le système de recherche.',
	'INSTALL_BLOG_DB'				=> 'Installer User Blog Mod',
	'INSTALL_BLOG_DB_CONFIRM'		=> 'Êtes-vous prêt(e) à installer la partie base de données de ce MOD ?',
	'INSTALL_BLOG_DB_FAIL'			=> 'L’installation de User Blog Mod a échoué.<br />Veuillez signaler les erreurs suivantes à EXreaction :<br />',
	'INSTALL_BLOG_DB_SUCCESS'		=> 'Vous avez installé la partie base de données de User Blog Mod.<br /><br />Cliquez %sici%s pour revenir à la page principale des blogs des utilisateurs.',

	'LIMIT_EXPLAIN'					=> 'Nombre d’éléments à traiter à la fois. Si cette valeur est trop élevée, vous devrez peut-être recommencer toute la mise à niveau, mais plus elle est basse, plus l’opération sera longue.',
	'LIMIT_INCORRECT'				=> 'Vous devez indiquer une limite d’au moins 1. Il est fortement recommandé d’utiliser au moins 100, mais probablement pas plus de 1000, selon vos réglages PHP.',

	'NEXT_PART'						=> 'Passer à la partie suivante',
	'NOT_INSTALLED'					=> 'Vous devez installer User Blog Mod avant d’exécuter le script de mise à niveau.',
	'NO_STAGE'						=> 'Vous n’avez indiqué aucune étape à exécuter.',

	'PRE_UPGRADE_COMPLETE'			=> 'Toutes les étapes préalables à la conversion sont terminées. Vous pouvez maintenant commencer la conversion proprement dite. Veuillez noter que vous devrez peut-être effectuer plusieurs réglages manuellement après la conversion automatique ; vérifiez en particulier les permissions attribuées.',

	'REINDEX'						=> 'Réindexer',
	'RESYNC'						=> 'Resynchroniser',
	'RESYNC_COMPLETE'				=> 'User Blog Mod a été resynchronisé.',
	'RETURN_LAST_STEP'				=> 'Cliquez ici pour revenir à l’étape précédente.',

	'SCHEMA_NOT_EXIST'				=> 'Le fichier de schéma d’installation de la base de données est manquant. Veuillez télécharger une nouvelle copie de ce MOD et transférer à nouveau tous les fichiers requis. Si cela ne résout pas le problème, contactez EXreaction.',
	'SEARCH_BREAK_CONTINUE_NOTICE'	=> 'La section %1$s sur %2$s, partie %3$s sur %4$s, est terminée, mais il reste d’autres sections et/ou parties à traiter.<br />Cliquez sur Continuer ci-dessous si vous n’êtes pas redirigé(e) automatiquement vers la page suivante.',
	'SUCCESS'						=> 'Succès',
	'SUCCESSFULLY_UPDATED'			=> 'User Blog Mod a été mis à jour vers la version %1$s.<br /><br />Cliquez %2$sici%3$s pour revenir à la page principale des blogs.',

	'TRUNCATE_TABLES'				=> 'Vider les tables existantes',
	'TRUNCATE_TABLES_EXPLAIN'		=> 'Cela supprimera toutes les données des tables existantes de User Blog Mod. Si vous sélectionnez Non, les nouvelles données seront ajoutées à vos blogs et réponses existants.',

	'UNINSTALL_BLOG_DB'				=> 'Désinstaller User Blog Mod',
	'UNINSTALL_BLOG_DB_CONFIRM'		=> 'Êtes-vous sûr(e) de vouloir supprimer les données de User Blog Mod ?<br /><br /><strong>Si vous le faites, TOUTES les données de User Blog Mod seront perdues.</strong>',
	'UNINSTALL_BLOG_DB_SUCCESS'		=> 'Les données de User Blog Mod ont été supprimées de la base de données. Pour supprimer complètement User Blog Mod, vous devez annuler les modifications et supprimer les fichiers ajoutés pendant l’installation.',
	'UPDATE_INSTRUCTIONS'			=> 'Mise à jour',
	'UPDATE_INSTRUCTIONS_CONFIRM'	=> 'Assurez-vous de lire les instructions de mise à niveau dans la section MOD History du document d’installation principal du MOD <b>avant</b> de continuer.<br /><br />Êtes-vous prêt(e) à mettre à niveau la base de données de User Blog Mod ?',
	'UPGRADE_BLOGS'					=> 'Mettre à niveau les blogs',
	'UPGRADE_BREAK_CONTINUE_NOTICE'	=> 'L’étape %1$s, section %2$s sur %3$s, partie %4$s sur %5$s, est terminée, mais il reste d’autres sections et/ou parties à traiter avant que le convertisseur ait fini cette étape.<br />Cliquez sur Continuer ci-dessous si vous n’êtes pas redirigé(e) automatiquement vers la page suivante.',
	'UPGRADE_COMPLETE'				=> 'La mise à niveau est terminée !<br />Veuillez sauvegarder le résultat de la conversion et vérifier que les réglages et les données convertis sont corrects.',
	'UPGRADE_LIST'					=> 'Liste des mises à niveau',
	'UPGRADE_PHP'					=> 'Vous utilisez une version de PHP non prise en charge. Vous devez utiliser PHP 7.4.0 ou une version supérieure pour cette modification.',
	'UPGRADE_REPLIES'				=> 'Mettre à niveau les réponses',

	'WELCOME_MESSAGE'				=> 'Bienvenue dans User Blog Mod !',
	'WELCOME_SUBJECT'				=> 'Bienvenue dans User Blog Mod !',
));