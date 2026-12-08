<?php
/**
 * La configuration de base de votre installation WordPress.
 *
 * Ce fichier contient les réglages de configuration suivants : réglages MySQL,
 * préfixe de table, clés secrètes, langue utilisée, et ABSPATH.
 * Vous pouvez en savoir plus à leur sujet en allant sur
 * {@link https://fr.wordpress.org/support/article/editing-wp-config-php/ Modifier
 * wp-config.php}. C’est votre hébergeur qui doit vous donner vos
 * codes MySQL.
 *
 * Ce fichier est utilisé par le script de création de wp-config.php pendant
 * le processus d’installation. Vous n’avez pas à utiliser le site web, vous
 * pouvez simplement renommer ce fichier en "wp-config.php" et remplir les
 * valeurs.
 *
 * @link https://fr.wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Réglages MySQL - Votre hébergeur doit vous fournir ces informations. ** //
/** Nom de la base de données de WordPress. */
define( 'DB_NAME', 'wordpress' );

/** Utilisateur de la base de données MySQL. */
define( 'DB_USER', 'root' );

/** Mot de passe de la base de données MySQL. */
define( 'DB_PASSWORD', '' );

/** Adresse de l’hébergement MySQL. */
define( 'DB_HOST', 'localhost' );

/** Jeu de caractères à utiliser par la base de données lors de la création des tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Type de collation de la base de données.
  * N’y touchez que si vous savez ce que vous faites.
  */
define('DB_COLLATE', '');

/**#@+
 * Clés uniques d’authentification et salage.
 *
 * Remplacez les valeurs par défaut par des phrases uniques !
 * Vous pouvez générer des phrases aléatoires en utilisant
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ le service de clés secrètes de WordPress.org}.
 * Vous pouvez modifier ces phrases à n’importe quel moment, afin d’invalider tous les cookies existants.
 * Cela forcera également tous les utilisateurs à se reconnecter.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'S1<4^mj{Bn=K*WxjZ34R*ko)J0sR7DZWxyIc2zi5>[WoPgUK8Y>8p_TkwI/ />$0' );
define( 'SECURE_AUTH_KEY',  'F&ol=cZ6d/oe3)?RNGkY8pYK5%4:VF#.I*^ap-FBoUQNz(R]tw%,B;c]jrfDVK%j' );
define( 'LOGGED_IN_KEY',    'HokMcS8:;sZ+Ru4I3y)J@[cLmJK_PgC `}hhM^r$Fa=]Lfsd[<o69awsm[TtS.?$' );
define( 'NONCE_KEY',        '_H?dk=)M5u>Gsk}0kVQTq,p^sicib{C+K7ziS{N/p;*-fd{.RHCP+O)x${3z?>w|' );
define( 'AUTH_SALT',        'GKPpZ@U(ogaY99hK@yl5cgVY/Nk&ip+[V5$UhXj;e[/eW>5Y0Rl#u{mP<-shB9 Q' );
define( 'SECURE_AUTH_SALT', 'H#gs`Y6S4($KJE{eFp* tXrz;r/!F;tzheHk{uN][f6Z`c?6TAAd|-Ms.G|*i>W]' );
define( 'LOGGED_IN_SALT',   '<,yZtY#X@T;02OL?=B e6IpdSk%]slDLjq^),fZNx =aa-3V9k88gw|`jaowZ$S=' );
define( 'NONCE_SALT',       '(A,3;7PZa[:*+vAFoF5]Ecn-HC6.uSo|;oDG[4* (z678E9ePTlZ4v2g|n#7[S4E' );
/**#@-*/

/**
 * Préfixe de base de données pour les tables de WordPress.
 *
 * Vous pouvez installer plusieurs WordPress sur une seule base de données
 * si vous leur donnez chacune un préfixe unique.
 * N’utilisez que des chiffres, des lettres non-accentuées, et des caractères soulignés !
 */
$table_prefix = 'wp_';

/**
 * Pour les développeurs et développeuses : le mode déboguage de WordPress.
 *
 * En passant la valeur suivante à "true", vous activez l’affichage des
 * notifications d’erreurs pendant vos essais.
 * Il est fortement recommandé que les développeurs et développeuses d’extensions et
 * de thèmes se servent de WP_DEBUG dans leur environnement de
 * développement.
 *
 * Pour plus d’information sur les autres constantes qui peuvent être utilisées
 * pour le déboguage, rendez-vous sur la documentation.
 *
 * @link https://fr.wordpress.org/support/article/debugging-in-wordpress/
 */
define('WP_DEBUG', false);

/* C’est tout, ne touchez pas à ce qui suit ! Bonne publication. */

/** Chemin absolu vers le dossier de WordPress. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Réglage des variables de WordPress et de ses fichiers inclus. */
require_once(ABSPATH . 'wp-settings.php');
