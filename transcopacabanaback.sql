-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         5.7.24 - MySQL Community Server (GPL)
-- SO del servidor:              Win32
-- HeidiSQL Versión:             10.2.0.5599
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;


-- Volcando estructura de base de datos para kawsay
CREATE DATABASE IF NOT EXISTS `kawsay` /*!40100 DEFAULT CHARACTER SET latin1 */;
USE `kawsay`;

-- Volcando estructura para tabla kawsay.categorias
CREATE TABLE IF NOT EXISTS `categorias` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `imagen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla kawsay.categorias: ~0 rows (aproximadamente)
/*!40000 ALTER TABLE `categorias` DISABLE KEYS */;
/*!40000 ALTER TABLE `categorias` ENABLE KEYS */;

-- Volcando estructura para tabla kawsay.ciudads
CREATE TABLE IF NOT EXISTS `ciudads` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla kawsay.ciudads: ~1 rows (aproximadamente)
/*!40000 ALTER TABLE `ciudads` DISABLE KEYS */;
INSERT INTO `ciudads` (`id`, `nombre`, `descripcion`, `deleted_at`, `created_at`, `updated_at`) VALUES
	(1, 'Cochabamba', 'ciudad de cochabamba', NULL, '2023-08-01 17:14:39', '2023-08-01 17:14:39');
/*!40000 ALTER TABLE `ciudads` ENABLE KEYS */;

-- Volcando estructura para tabla kawsay.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla kawsay.failed_jobs: ~0 rows (aproximadamente)
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;

-- Volcando estructura para tabla kawsay.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla kawsay.migrations: ~14 rows (aproximadamente)
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2014_10_10_000000_create_pais_table', 1),
	(2, '2014_10_11_000000_create_ciudads_table', 1),
	(3, '2014_10_12_000000_create_users_table', 1),
	(4, '2014_10_12_100000_create_password_resets_table', 1),
	(5, '2016_06_01_000001_create_oauth_auth_codes_table', 1),
	(6, '2016_06_01_000002_create_oauth_access_tokens_table', 1),
	(7, '2016_06_01_000003_create_oauth_refresh_tokens_table', 1),
	(8, '2016_06_01_000004_create_oauth_clients_table', 1),
	(9, '2016_06_01_000005_create_oauth_personal_access_clients_table', 1),
	(10, '2019_08_19_000000_create_failed_jobs_table', 1),
	(11, '2021_02_19_223346_create_categorias_table', 1),
	(12, '2021_02_19_225858_create_subcategorias_table', 1),
	(13, '2021_02_19_235254_create_muros_table', 1),
	(14, '2021_02_20_000207_create_files_table', 1),
	(15, '2021_02_20_000208_create_contenidos_table', 1),
	(16, '2021_02_22_032236_create_seguidors_table', 1),
	(17, '2021_08_14_063609_create_permission_tables', 2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;

-- Volcando estructura para tabla kawsay.model_has_permissions
CREATE TABLE IF NOT EXISTS `model_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla kawsay.model_has_permissions: ~0 rows (aproximadamente)
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;

-- Volcando estructura para tabla kawsay.model_has_roles
CREATE TABLE IF NOT EXISTS `model_has_roles` (
  `role_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla kawsay.model_has_roles: ~1 rows (aproximadamente)
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
	(5, 'App\\Models\\User', 8),
	(6, 'App\\Models\\User', 15),
	(6, 'App\\Models\\User', 16);
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;

-- Volcando estructura para tabla kawsay.movimiento_boca
CREATE TABLE IF NOT EXISTS `movimiento_boca` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `estado` varchar(50) NOT NULL DEFAULT '0',
  `alarma` int(11) NOT NULL DEFAULT '0',
  `user_id` int(11) unsigned NOT NULL DEFAULT '0',
  `accion` varchar(50) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `hora` time DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  KEY `Índice 1` (`id`),
  KEY `FK_movimiento_boca_users` (`user_id`),
  CONSTRAINT `FK_movimiento_boca_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla kawsay.movimiento_boca: ~14 rows (aproximadamente)
/*!40000 ALTER TABLE `movimiento_boca` DISABLE KEYS */;
INSERT INTO `movimiento_boca` (`id`, `estado`, `alarma`, `user_id`, `accion`, `fecha`, `hora`, `created_at`, `updated_at`) VALUES
	(1, 'BOSQUEJO', 0, 3, NULL, '2023-08-12', '12:47:45', NULL, NULL),
	(2, 'BOSQUEJO', 0, 3, NULL, '2023-08-12', '12:47:51', NULL, NULL),
	(3, 'BOSQUEJO', 0, 3, NULL, '2023-08-12', '12:47:52', NULL, NULL),
	(4, 'BOSQUEJO', 0, 3, NULL, '2023-08-12', '12:47:53', NULL, NULL),
	(5, 'BOSQUEJO', 0, 3, NULL, '2023-08-12', '12:47:54', NULL, NULL),
	(6, 'BOSQUEJO', 0, 3, NULL, '2023-08-12', '12:47:54', NULL, NULL),
	(7, 'BOSQUEJO', 0, 3, NULL, '2023-08-12', '12:47:54', NULL, NULL),
	(8, 'BOSQUEJO', 0, 3, NULL, '2023-08-12', '13:13:19', NULL, NULL),
	(9, 'BOSQUEJO', 0, 3, NULL, '2023-08-12', '13:13:20', NULL, NULL),
	(10, 'BOSQUEJO', 0, 3, NULL, '2023-08-12', '13:13:20', NULL, NULL),
	(11, 'BOSQUEJO', 0, 3, NULL, '2023-08-12', '13:13:20', NULL, NULL),
	(12, 'BOSQUEJO', 0, 2, NULL, '2023-08-12', '13:13:21', NULL, NULL),
	(13, 'BOSQUEJO', 0, 2, NULL, '2023-08-12', '13:13:21', NULL, NULL),
	(14, 'BOSQUEJO', 0, 2, NULL, '2023-08-12', '13:22:55', NULL, NULL);
/*!40000 ALTER TABLE `movimiento_boca` ENABLE KEYS */;

-- Volcando estructura para tabla kawsay.movimiento_ojos
CREATE TABLE IF NOT EXISTS `movimiento_ojos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `fecha` date DEFAULT NULL,
  `hora` time DEFAULT NULL,
  `estado` varchar(50) DEFAULT NULL,
  `alarma` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  KEY `Índice 1` (`id`),
  KEY `FK_movimiento_ojos_users` (`user_id`),
  CONSTRAINT `FK_movimiento_ojos_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=667 DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla kawsay.movimiento_ojos: ~9 rows (aproximadamente)
/*!40000 ALTER TABLE `movimiento_ojos` DISABLE KEYS */;
INSERT INTO `movimiento_ojos` (`id`, `user_id`, `fecha`, `hora`, `estado`, `alarma`, `created_at`, `updated_at`) VALUES
	(658, 3, '2023-08-12', '13:22:47', 'CERRADO', NULL, NULL, NULL),
	(659, 3, '2023-08-12', '13:23:13', 'CERRADO', NULL, NULL, NULL),
	(660, 3, '2023-08-12', '13:23:13', 'CERRADO', NULL, NULL, NULL),
	(661, 3, '2023-08-12', '13:23:16', 'PARPADEO', NULL, NULL, NULL),
	(662, 2, '2023-08-12', '13:23:16', 'CERRADO', NULL, NULL, NULL),
	(663, 3, '2023-08-28', '15:05:39', 'CERRADO', NULL, '2023-08-28 15:05:39', '2023-08-28 15:05:39'),
	(664, 8, '2023-08-29', '16:02:57', 'CERRADO', NULL, '2023-08-29 16:02:57', '2023-08-29 16:02:57'),
	(665, 8, '2023-08-29', '16:03:22', 'CERRADO', NULL, '2023-08-29 16:03:22', '2023-08-29 16:03:22'),
	(666, 8, '2023-09-29', '16:06:23', 'CERRADO', NULL, '2023-08-29 16:06:23', '2023-08-29 16:06:23');
/*!40000 ALTER TABLE `movimiento_ojos` ENABLE KEYS */;

-- Volcando estructura para tabla kawsay.musicas
CREATE TABLE IF NOT EXISTS `musicas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) DEFAULT NULL,
  `archivo` varchar(255) DEFAULT NULL,
  `tipo` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  KEY `Índice 1` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

-- Volcando datos para la tabla kawsay.musicas: ~3 rows (aproximadamente)
/*!40000 ALTER TABLE `musicas` DISABLE KEYS */;
INSERT INTO `musicas` (`id`, `nombre`, `archivo`, `tipo`, `created_at`, `updated_at`) VALUES
	(2, 'Alerta 1', 'canciones/2GNo9aww4i44xHn8qQ05T2Qk9PZEtyR8o4gI0UGB.wav', 'Alerta', '2023-08-27 15:38:21', '2023-08-27 15:38:21'),
	(3, 'Alerta 2', 'canciones/xLxl6jSwrJNDJvnNhwnjzPxUduGelVAuLhupRwLx.wav', 'Alerta', '2023-08-27 15:39:23', '2023-08-27 15:39:23'),
	(4, 'Alerta 3', 'canciones/9iQQ394sG9N2oJHsTvZWGsmndIIL3Rw65r2TUh6O.wav', 'Alerta', '2023-08-27 15:40:13', '2023-08-27 15:40:13');
/*!40000 ALTER TABLE `musicas` ENABLE KEYS */;

-- Volcando estructura para tabla kawsay.oauth_access_tokens
CREATE TABLE IF NOT EXISTS `oauth_access_tokens` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `client_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scopes` text COLLATE utf8mb4_unicode_ci,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_access_tokens_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla kawsay.oauth_access_tokens: ~56 rows (aproximadamente)
/*!40000 ALTER TABLE `oauth_access_tokens` DISABLE KEYS */;
INSERT INTO `oauth_access_tokens` (`id`, `user_id`, `client_id`, `name`, `scopes`, `revoked`, `created_at`, `updated_at`, `expires_at`) VALUES
	('07e746a2290c0fedc9dddc915d30f3b1411c0868ab74cd3c064a3c07469e8752a318982e0f4ceca1', 8, 1, 'authToken', '[]', 1, '2023-08-19 22:30:55', '2023-08-19 22:30:55', '2123-08-19 22:30:53'),
	('0bcd33bc94ce85dd6ace36eca6cd158f6fa6a40559e3198e86a30caf9b1f776b30f2d073d217638d', 2, 1, 'authToken', '[]', 1, '2023-08-18 21:47:30', '2023-08-18 21:47:30', '2123-08-18 21:47:26'),
	('11f85b326710629f8f0d73285f5b2225bad6238e662db44a2e6cf58e51bbe8c2efd327a0d9669a3b', 8, 1, 'authToken', '[]', 1, '2023-08-29 14:44:33', '2023-08-29 14:44:33', '2123-08-29 14:44:27'),
	('137d0a51ac47732ab79d8ce4ef06e2f10747c70b1900f13138a124f302ebd588f687fc040ccb6055', 8, 1, 'authToken', '[]', 1, '2023-08-28 13:49:29', '2023-08-28 13:49:29', '2123-08-28 13:49:27'),
	('18f754b8c72cc6f67523fb5114c373a220bce85e8baedf3964641aca6b593fbe346ec3a5ce728276', 8, 1, 'authToken', '[]', 1, '2023-08-29 00:44:53', '2023-08-29 00:44:53', '2123-08-29 00:44:51'),
	('19ad981a769bfbec61a7f4cfbf8d9f4d166a2ae23968fc0bed492a51771d55b26a561615a388519d', 8, 1, 'authToken', '[]', 1, '2023-08-29 13:52:19', '2023-08-29 13:52:19', '2123-08-29 13:52:16'),
	('1bb3cd3678f2f7b71998aa9f0cc8286f70d4c8a234426499c7d791c3144cf45b9af048441f8384ce', 8, 1, 'authToken', '[]', 1, '2023-08-19 14:53:08', '2023-08-19 14:53:08', '2123-08-19 14:53:06'),
	('1f7afe59e3c614d328af67315da3d1dfeea7dbda30fea3bbf9aa22390bafc0fea749876a3f3430a4', 2, 1, 'authToken', '[]', 1, '2023-08-18 21:47:34', '2023-08-18 21:47:34', '2123-08-18 21:47:33'),
	('2198151350d7a261150205150ff89e787bb5058e79f3d2ca0a3636e627fcc7dc02e7dff9dd790285', 8, 1, 'authToken', '[]', 1, '2023-08-28 23:00:29', '2023-08-28 23:00:29', '2123-08-28 23:00:28'),
	('25a3b4f06c5ab8025ac008acce532f6b1db4274bb8e269380a3273b7f3cec3124fba6405d3322734', 8, 1, 'authToken', '[]', 1, '2023-08-28 19:06:28', '2023-08-28 19:06:28', '2123-08-28 19:06:28'),
	('2929b26f5b5d5beac3451ad0c9308b30295c5a370af675fe00ecc9370ad6639d3d4d9c5426b80f63', 8, 1, 'authToken', '[]', 1, '2023-08-28 20:51:59', '2023-08-28 20:51:59', '2123-08-28 20:51:57'),
	('2a8ae89af1e455aaf93fbf61d4816dc55f5a9ad66374fb8260143045ccd2df336389ce6369d4f00a', 8, 1, 'authToken', '[]', 1, '2023-08-28 16:44:23', '2023-08-28 16:44:23', '2123-08-28 16:44:21'),
	('2e7de3e5c1e5d45c104f2701c2f8c54620b49aaefada478f752819e08f8b9ca42278ca1b4f3e5ac2', 8, 1, 'authToken', '[]', 1, '2023-08-29 14:57:06', '2023-08-29 14:57:06', '2123-08-29 14:57:05'),
	('31d11f552c7f09a6bf3c28e5d10e57ed3a06de7631613ab57e8db3a1b882496add695e3fcbeb7456', 2, 1, 'authToken', '[]', 1, '2023-08-18 21:48:39', '2023-08-18 21:48:39', '2123-08-18 21:48:39'),
	('3b8bfc8a388606247cef15f7d560b24761f2001a0afeaa2ed06d7aa6cad262c9a6991c1994bdd0aa', 8, 1, 'authToken', '[]', 1, '2023-08-29 02:18:00', '2023-08-29 02:18:00', '2123-08-29 02:17:46'),
	('3e077613ff9073be31823f29ac4f54f765b37b40b59faa293faa0f8469e6a66b12f3c78c1dccb224', 8, 1, 'authToken', '[]', 1, '2023-08-27 00:37:16', '2023-08-27 00:37:16', '2123-08-27 00:37:14'),
	('48c10899ffe76c249707e113a0a7b509c6c746b72be0d937f6d3302312842ce33247283c8b656491', 8, 1, 'authToken', '[]', 1, '2023-08-28 13:49:19', '2023-08-28 13:49:19', '2123-08-28 13:49:07'),
	('4935b8ba0226f8b845f7ecaddfb77dd0df7a623195488e4f02b8ad97fafb0f19ccb7b07f83504281', 2, 1, 'authToken', '[]', 1, '2023-08-18 20:24:23', '2023-08-18 20:24:23', '2123-08-18 20:24:23'),
	('500cd911f4ae327f8667dcddc4e482cf3678affb0d07dd70ee2cb628f4b31e519c26a306f58fc628', 8, 1, 'authToken', '[]', 1, '2023-08-28 20:45:07', '2023-08-28 20:45:07', '2123-08-28 20:45:05'),
	('508aade364b2113934f6573cea3e7366647897099de279ddb6ec17005f36487682b4fa75ce20f520', 8, 1, 'authToken', '[]', 1, '2023-08-28 16:10:33', '2023-08-28 16:10:33', '2123-08-28 16:10:32'),
	('6339c8422045d4f854d3e9fd47b54568e1e3a3dd925cbf8ba3e123c10eeffa49cff2b4790bea22f0', 8, 1, 'authToken', '[]', 1, '2023-08-25 19:39:09', '2023-08-25 19:39:09', '2123-08-25 19:39:00'),
	('64370018cb0ca725b34cc6434c5ee764a20f034c520efec618d8f3ec5c7f377a7a6676f49bb72cb7', 8, 1, 'authToken', '[]', 1, '2023-08-28 14:15:30', '2023-08-28 14:15:30', '2123-08-28 14:15:26'),
	('6751550e4d0e11d2c02b59d982824e88ccfb11964ef27b15decadf18d045bd64298c3ac714e0e8c9', 8, 1, 'authToken', '[]', 1, '2023-08-28 16:02:47', '2023-08-28 16:02:47', '2123-08-28 16:02:45'),
	('67844e8f36ab3411584958638df0c69cf2660f39b1616f908c1a122fc715d7e1a870cfe384d1e4da', 8, 1, 'authToken', '[]', 0, '2023-08-29 15:40:12', '2023-08-29 15:40:12', '2123-08-29 15:40:08'),
	('7175a1f007d6fe87a15640d276ef636651f6fb142556485a98c2b9371eca21645773764757335dd4', 8, 1, 'authToken', '[]', 1, '2023-08-28 22:33:06', '2023-08-28 22:33:06', '2123-08-28 22:33:01'),
	('738c68e3631f153c7a42958af04676fc8c8ca44661c30e6ec19845e09f68fe1c04e96446ad1eee86', 8, 1, 'authToken', '[]', 1, '2023-08-29 02:32:32', '2023-08-29 02:32:32', '2123-08-29 02:32:30'),
	('769f94c753857cd9621ec1b8353f5866208f66d1aa76a3119994e21bbf22f9d345b58311ebc952d0', 8, 1, 'authToken', '[]', 1, '2023-08-29 02:46:06', '2023-08-29 02:46:06', '2123-08-29 02:46:05'),
	('8272484e5deb32e8a4a5b9b9ccee0dd30e0c4eb4586cdff89ecfd5a88cbb5cba8871fa7b2e3ff457', 8, 1, 'authToken', '[]', 1, '2023-08-29 13:58:24', '2023-08-29 13:58:24', '2123-08-29 13:58:20'),
	('83e9277033c0d5b0245bd73c73e8198678142cb09dc5e5e5f8c63d23c6d02b4b36c870d706ba90dc', 8, 1, 'authToken', '[]', 1, '2023-08-28 00:06:58', '2023-08-28 00:06:58', '2123-08-28 00:06:43'),
	('87eb68874ced961b2fa9847cf173a9a59c3e9df060292e03592eaf7dc703896ff8c33b12180069d9', 8, 1, 'authToken', '[]', 1, '2023-08-28 16:39:49', '2023-08-28 16:39:49', '2123-08-28 16:39:46'),
	('89a92adb2f57a3eb2f9d77f46ee5c41e9f0866ac49042763e0bbe034b79658ba589400ae9f7c816c', 8, 1, 'authToken', '[]', 1, '2023-08-28 21:33:35', '2023-08-28 21:33:35', '2123-08-28 21:33:34'),
	('89e57d28dc5820981a49df895eb5f7cf915253b9591691fb4b04b559c851e5247a8a91d4f224df30', 8, 1, 'authToken', '[]', 1, '2023-08-28 16:00:32', '2023-08-28 16:00:32', '2123-08-28 16:00:29'),
	('8d898c85dfe747d150a6cd59e7001fedb023161277ba695c5a6b600efd69a26ea4e76b04a09c84d9', 8, 1, 'authToken', '[]', 1, '2023-08-28 20:13:24', '2023-08-28 20:13:24', '2123-08-28 20:13:20'),
	('8ea10f56b9465adfb87abc56dd30c6d89467507285342e68d31c8f9c72fe154b743614e94463e476', 8, 1, 'authToken', '[]', 1, '2023-08-27 00:37:04', '2023-08-27 00:37:04', '2123-08-27 00:36:51'),
	('90432c62ca7867a267417d9ffe7a0f265cb6d92f0f548177303ec322ae683557befadf72ec350772', 8, 1, 'authToken', '[]', 1, '2023-08-29 14:54:59', '2023-08-29 14:54:59', '2123-08-29 14:54:56'),
	('9f71e3b6c92cd11dd99c32e910940bb2b35743840c3edaf0ad0d8ef8ff720069ec77cf426dfe5196', 8, 1, 'authToken', '[]', 1, '2023-08-28 16:17:52', '2023-08-28 16:17:52', '2123-08-28 16:17:50'),
	('9fe4e5e98b14d1d81b07c35fbe6cf6b650de05f7f05203ce8e49a81947520219630fa3a1a6954b18', 8, 1, 'authToken', '[]', 1, '2023-08-28 19:06:26', '2023-08-28 19:06:26', '2123-08-28 19:06:24'),
	('a3f5f91e83cd05bd22546485c285b37b817663e1d616839e5a9c47b23bf435bcc5b9aaa19afe51d5', 2, 1, 'authToken', '[]', 1, '2023-08-18 21:54:05', '2023-08-18 21:54:05', '2123-08-18 21:54:04'),
	('ac330484d4abe8a5731c0fc80fb9d3ca6e277b8d2f988ab0b1b99d7d177bc9a09400b07d11014cb8', 8, 1, 'authToken', '[]', 1, '2023-08-28 19:35:19', '2023-08-28 19:35:19', '2123-08-28 19:35:17'),
	('adfe931e096b22b121cd6366c6575006e8ab80cdfea15361d16b780162be3d8731f5f662eaddd6f4', 8, 1, 'authToken', '[]', 1, '2023-08-28 19:09:41', '2023-08-28 19:09:41', '2123-08-28 19:09:39'),
	('b269ff0cce7bf69a2c68b992dc6b362be229b3cefc54836b0f255c5810cee16f868104b154bbb407', 8, 1, 'authToken', '[]', 1, '2023-08-29 01:10:24', '2023-08-29 01:10:24', '2123-08-29 01:10:23'),
	('b5a022e58124006fed8d7456a03079903ee9813197a910d520029aa4bebed905cf699c864decc039', 8, 1, 'authToken', '[]', 1, '2023-08-28 22:40:42', '2023-08-28 22:40:42', '2123-08-28 22:40:39'),
	('bbb35a828c23c0f1de831497e154c627dfa4556bf81d1e2e7b1765e7a569f7a86c74a0d2490216ab', 2, 1, 'authToken', '[]', 1, '2023-08-18 21:53:24', '2023-08-18 21:53:24', '2123-08-18 21:53:24'),
	('c064ed19fd47a2fde94f753742f20dc95c13be76461e59f5d2a3c617e4feed8262dd16934f8a83b6', 2, 1, 'authToken', '[]', 0, '2023-08-18 21:56:45', '2023-08-18 21:56:45', '2123-08-18 21:56:45'),
	('c5fcc0987274529d627cd6dfd33c01e3422ca2d252b8ac9e98238c264874da9617ed0b68bc46374e', 2, 1, 'authToken', '[]', 1, '2023-08-18 21:48:06', '2023-08-18 21:48:06', '2123-08-18 21:48:06'),
	('c914121c4fec027de864d6ed9ce42c0fc8821f97bd74d74396538f24f75898c684025ec66d7ff5e0', 8, 1, 'authToken', '[]', 1, '2023-08-28 16:50:44', '2023-08-28 16:50:44', '2123-08-28 16:50:42'),
	('c9e9a905d8bdb501bf3fadbaccbdc758d474c7f6ca22e550b4bfcdcc765016774be19c13a4e11c76', 8, 1, 'authToken', '[]', 1, '2023-08-28 19:06:10', '2023-08-28 19:06:10', '2123-08-28 19:05:44'),
	('d7d5093e2ee04f2808f76ed17c88af88ed6de78487d3f084ae53d3f259900e0a1b4b81423b7a91aa', 8, 1, 'authToken', '[]', 1, '2023-08-29 15:11:55', '2023-08-29 15:11:55', '2123-08-29 15:11:52'),
	('d9f37680ab84698575d7afb2b08174bdfaae7e12e83dfd9cca7e98d5c6854f845382685b6698b9e9', 8, 1, 'authToken', '[]', 1, '2023-08-28 22:32:45', '2023-08-28 22:32:45', '2123-08-28 22:32:32'),
	('e09c362b1999e94161c75960823d0b16e28944fdd4122b80cf96a19e617486fc79cd35988a97b7de', 8, 1, 'authToken', '[]', 1, '2023-08-28 13:49:32', '2023-08-28 13:49:32', '2123-08-28 13:49:31'),
	('e73a7408c4e7a562ae456edc67020a193933cb523923b38206b8c1bf4b513a6d02ebf76e38adbafb', 8, 1, 'authToken', '[]', 1, '2023-08-29 14:44:38', '2023-08-29 14:44:38', '2123-08-29 14:44:37'),
	('e7530a41d8525d21bc7680280b4f56989750fcd30470248bf5e1746843a80c581632d9c90c3b6424', 8, 1, 'authToken', '[]', 1, '2023-08-28 20:24:20', '2023-08-28 20:24:20', '2123-08-28 20:24:13'),
	('f41cdebf2731f1427d3547792a4c5aac57216de4d89554500ef5a6128bd5f661094db1c72a94d358', 8, 1, 'authToken', '[]', 1, '2023-08-28 20:57:26', '2023-08-28 20:57:26', '2123-08-28 20:57:26'),
	('f4455b25365dbc8bdf16000b9adb0324a4eb4b50c2de128aa93cc3439dc4789ac8b9fac4c608582f', 8, 1, 'authToken', '[]', 1, '2023-08-29 01:15:12', '2023-08-29 01:15:12', '2123-08-29 01:15:11'),
	('f9084e2e0e18de54304b9189c7bf30a124fda2f1d791a279380347d2b8bb34240609db2d958e838f', 8, 1, 'authToken', '[]', 1, '2023-08-28 14:15:35', '2023-08-28 14:15:35', '2123-08-28 14:15:33'),
	('fa4eaa62a8a31d44a8a7a0e8166a5d33a4481200b0423b82c44736f2d57998899e915f126d1aa826', 8, 1, 'authToken', '[]', 1, '2023-08-29 02:38:51', '2023-08-29 02:38:51', '2123-08-29 02:38:51'),
	('fef548032cef9013c86462641db892c333e156c557296b0ed03bd343b02d93f06a7f2390dc6c5d79', 8, 1, 'authToken', '[]', 1, '2023-08-28 20:28:37', '2023-08-28 20:28:37', '2123-08-28 20:28:36'),
	('ff22e90bbce3ba9440db16c7aa895a31f769c7a9d66d0bf3c7bda8a0e8d720d04139786bb1b4f087', 8, 1, 'authToken', '[]', 1, '2023-08-28 19:06:32', '2023-08-28 19:06:32', '2123-08-28 19:06:30'),
	('ff61fe6ea7ed1531d6d6c62a01b55038681d7bd28a98f7e0b0dce18d8a57ea0ab7ba33181a257459', 8, 1, 'authToken', '[]', 1, '2023-08-29 02:57:03', '2023-08-29 02:57:03', '2123-08-29 02:57:02');
/*!40000 ALTER TABLE `oauth_access_tokens` ENABLE KEYS */;

-- Volcando estructura para tabla kawsay.oauth_auth_codes
CREATE TABLE IF NOT EXISTS `oauth_auth_codes` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `client_id` bigint(20) unsigned NOT NULL,
  `scopes` text COLLATE utf8mb4_unicode_ci,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_auth_codes_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla kawsay.oauth_auth_codes: ~0 rows (aproximadamente)
/*!40000 ALTER TABLE `oauth_auth_codes` DISABLE KEYS */;
/*!40000 ALTER TABLE `oauth_auth_codes` ENABLE KEYS */;

-- Volcando estructura para tabla kawsay.oauth_clients
CREATE TABLE IF NOT EXISTS `oauth_clients` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `secret` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `redirect` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `personal_access_client` tinyint(1) NOT NULL,
  `password_client` tinyint(1) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_clients_user_id_index` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla kawsay.oauth_clients: ~0 rows (aproximadamente)
/*!40000 ALTER TABLE `oauth_clients` DISABLE KEYS */;
INSERT INTO `oauth_clients` (`id`, `user_id`, `name`, `secret`, `provider`, `redirect`, `personal_access_client`, `password_client`, `revoked`, `created_at`, `updated_at`) VALUES
	(1, NULL, 'Mi Cliente Personal', 'lgcR7G0iQzvxoCT6Axh5SqJ0IqZbVcKixZjRrFs2', NULL, 'http://localhost', 1, 0, 0, '2023-08-18 20:24:05', '2023-08-18 20:24:05');
/*!40000 ALTER TABLE `oauth_clients` ENABLE KEYS */;

-- Volcando estructura para tabla kawsay.oauth_personal_access_clients
CREATE TABLE IF NOT EXISTS `oauth_personal_access_clients` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla kawsay.oauth_personal_access_clients: ~0 rows (aproximadamente)
/*!40000 ALTER TABLE `oauth_personal_access_clients` DISABLE KEYS */;
INSERT INTO `oauth_personal_access_clients` (`id`, `client_id`, `created_at`, `updated_at`) VALUES
	(1, 1, '2023-08-18 20:24:06', '2023-08-18 20:24:06');
/*!40000 ALTER TABLE `oauth_personal_access_clients` ENABLE KEYS */;

-- Volcando estructura para tabla kawsay.oauth_refresh_tokens
CREATE TABLE IF NOT EXISTS `oauth_refresh_tokens` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `access_token_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_refresh_tokens_access_token_id_index` (`access_token_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla kawsay.oauth_refresh_tokens: ~0 rows (aproximadamente)
/*!40000 ALTER TABLE `oauth_refresh_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `oauth_refresh_tokens` ENABLE KEYS */;

-- Volcando estructura para tabla kawsay.password_resets
CREATE TABLE IF NOT EXISTS `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla kawsay.password_resets: ~0 rows (aproximadamente)
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;

-- Volcando estructura para tabla kawsay.permissions
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla kawsay.permissions: ~7 rows (aproximadamente)
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
	(1, 'ver usuarios', 'web', '2023-08-30 12:17:45', '2023-08-30 12:17:46'),
	(2, 'editar usuarios', 'web', '2023-08-30 12:18:05', '2023-08-30 12:18:06'),
	(3, 'ver categorias', 'web', '2023-08-30 18:54:38', '2023-08-30 18:54:38'),
	(4, 'ver visuales', 'web', '2023-08-30 18:55:24', '2023-08-30 18:55:24'),
	(5, 'ver orales', 'web', '2023-08-30 18:55:44', '2023-08-30 18:55:44'),
	(6, 'ver roles', 'web', '2023-08-30 18:56:03', '2023-08-30 18:56:03'),
	(7, 'ver graficos', 'web', '2023-08-30 20:25:07', '2023-08-30 20:25:07');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;

-- Volcando estructura para tabla kawsay.roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla kawsay.roles: ~2 rows (aproximadamente)
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
	(4, 'Administrador', 'web', '2023-08-30 16:30:45', '2023-08-30 16:30:45'),
	(5, 'Super administrador', 'web', '2023-08-30 21:07:12', '2023-08-30 21:07:12'),
	(6, 'pruebas', 'web', '2023-09-11 21:43:31', '2023-09-11 21:43:31');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;

-- Volcando estructura para tabla kawsay.role_has_permissions
CREATE TABLE IF NOT EXISTS `role_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla kawsay.role_has_permissions: ~9 rows (aproximadamente)
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
	(1, 4),
	(2, 4),
	(1, 5),
	(2, 5),
	(3, 5),
	(4, 5),
	(5, 5),
	(6, 5),
	(7, 5),
	(4, 6);
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;

-- Volcando estructura para tabla kawsay.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `apellido` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rol` enum('root','administrador','usuario') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` int(11) DEFAULT NULL,
  `ciudad_id` bigint(20) unsigned DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `ci` int(11) DEFAULT NULL,
  `numero_placa` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` int(11) DEFAULT NULL,
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_ciudad_id_foreign` (`ciudad_id`),
  KEY `KEY` (`id`),
  CONSTRAINT `users_ciudad_id_foreign` FOREIGN KEY (`ciudad_id`) REFERENCES `ciudads` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla kawsay.users: ~4 rows (aproximadamente)
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `deleted_at`, `nombre`, `email`, `email_verified_at`, `apellido`, `password`, `rol`, `activo`, `ciudad_id`, `remember_token`, `created_at`, `updated_at`, `ci`, `numero_placa`, `telefono`) VALUES
	(8, NULL, 'ramiro', '201601ramiro@gmail.com', '2023-08-19 14:40:08', NULL, '$2y$10$ZNK/0OinmLmU7Tb7rt7O5eqg8ffDxf9mbWI3Der45ghmxtPfm6Jwa', 'usuario', 1, 1, NULL, '2023-08-19 14:40:08', '2023-08-19 14:40:08', 8759623, '56892312at', 67470820),
	(16, NULL, 'testerweb', '67470820', NULL, NULL, '$2y$10$PPgu2f4pCebbHfI5AUnqleo7u7q7nmhX.OtXwxqLgb8p/t9FRiGfO', NULL, 1, NULL, NULL, '2023-09-23 21:03:51', '2023-09-23 21:05:16', NULL, NULL, NULL),
	(3, NULL, 'chofer1', 'choferactualizado@email.com', '2023-08-18 16:16:18', NULL, '$2y$10$o4Iq.W3GVUFBoLrOZYsFOOmyblU6duUK1lOOCz4hcsVHeNYckuGLe', 'usuario', 1, NULL, NULL, '2023-07-17 16:31:46', '2023-09-23 20:59:32', 67470820, '54812CBA', NULL),
	(15, NULL, 'jhuliza', 'jhuliza@gmail.com', NULL, NULL, '$2y$10$TJBbxWRotRSwwpnh1COulOk3GiHb/30fWo1fO11HZYNznoWxCbUoq', NULL, 1, 1, NULL, '2023-09-20 23:33:34', '2023-09-20 23:50:39', NULL, NULL, NULL),
	(2, NULL, 'pruebas', 'owner@email.com', '2023-08-18 16:16:16', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'administrador', 1, 1, NULL, '2023-07-17 16:31:46', '2023-07-17 16:31:46', 8759621, '3254AT', NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IF(@OLD_FOREIGN_KEY_CHECKS IS NULL, 1, @OLD_FOREIGN_KEY_CHECKS) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
