<?php

/**

Plugin Name: Gestion des Artistes
Description: Ajoute un back-office pour gérer des artistes (Nom, Prénom, Type d'artiste, Biographie) et un shortcode d'affichage avec tags de filtrage cliquables.
Version: 1.4
Author: epfc
Text Domain: gestion-artistes
*/



// Sécurité : empêche l'accès direct au fichier

if ( ! defined( 'ABSPATH' ) ) {

exit;

}



/**

1. Création du Custom Post Type "Artiste"
*/

function ga_register_artiste_cpt() {

$labels = array(

'name' => 'Artistes',

'singular_name' => 'Artiste',

'menu_name' => 'Artistes',

'add_new' => 'Ajouter un artiste',

'add_new_item' => 'Ajouter un nouvel artiste',

'edit_item' => 'Modifier l\'artiste',

'new_item' => 'Nouvel artiste',

'view_item' => 'Voir l\'artiste',

'search_items' => 'Rechercher un artiste',

'not_found' => 'Aucun artiste trouvé',

'not_found_in_trash' => 'Aucun artiste dans la corbeille',

);



$args = array(

'labels' => $labels,

'public' => true,

'has_archive' => true,

'menu_icon' => 'dashicons-admin-users',

'supports' => array( 'title', 'thumbnail', 'editor' ), // 'editor' sert de biographie détaillée

'show_in_rest' => true,

);



register_post_type( 'artiste', $args );

}

add_action( 'init', 'ga_register_artiste_cpt' );



/**

2. Ajout de la Metabox (Champs personnalisés : Nom, Prénom, Type)
*/

function ga_add_artiste_metabox() {

add_meta_box(

'ga_artiste_details',

'Informations de l\'artiste',

'ga_render_artiste_metabox',

'artiste',

'normal',

'high'

);

}

add_action( 'add_meta_boxes', 'ga_add_artiste_metabox' );



/**

3. Affichage des champs dans le back-office
*/

function ga_render_artiste_metabox( $post ) {

wp_nonce_field( 'ga_save_artiste_data', 'ga_artiste_nonce' );



$nom = get_post_meta( $post->ID, '_ga_nom', true );

$prenom = get_post_meta( $post->ID, '_ga_prenom', true );

$type = get_post_meta( $post->ID, '_ga_type', true );



$types_disponibles = array('Musicien', 'Danseur', 'Comédien', 'Peintre', 'Autre' );

?>

<table class="form-table">

<tr>

<th><label for="ga_nom">Nom</label></th>

<td><input type="text" id="ga_nom" name="ga_nom" value="<?php echo esc_attr( $nom ); ?>" class="regular-text" required /></td>

</tr>

<tr>

<th><label for="ga_prenom">Prénom</label></th>

<td><input type="text" id="ga_prenom" name="ga_prenom" value="<?php echo esc_attr( $prenom ); ?>" class="regular-text" required /></td>

</tr>

<tr>

<th><label for="ga_type">Type d'artiste</label></th>

<td>

<select id="ga_type" name="ga_type" class="regular-text" required>

<option value="">-- Sélectionnez un type --</option>

<?php foreach ( $types_disponibles as $t ) : ?>

<option value="<?php echo esc_attr( $t ); ?>" <?php selected( $type, $t ); ?>>

<?php echo esc_html( $t ); ?>

</option>

<?php endforeach; ?>

</select>

</td>

</tr>

</table>

<p class="description" style="margin-top: 10px;"><em>Note : Utilisez l'éditeur principal WordPress ci-dessous pour rédiger la biographie complète et détaillée de l'artiste.</em></p>

<?php

}



/**

4. Sauvegarde des données
*/

function ga_save_artiste_data( $post_id ) {

if ( ! isset( $_POST['ga_artiste_nonce'] ) || ! wp_verify_nonce( $_POST['ga_artiste_nonce'], 'ga_save_artiste_data' ) ) {

return;

}

if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {

return;

}

if ( ! current_user_can( 'edit_post', $post_id ) ) {

return;

}



if ( isset( $_POST['ga_nom'] ) ) {

update_post_meta( $post_id, '_ga_nom', sanitize_text_field( $_POST['ga_nom'] ) );

}

if ( isset( $_POST['ga_prenom'] ) ) {

update_post_meta( $post_id, '_ga_prenom', sanitize_text_field( $_POST['ga_prenom'] ) );

}

if ( isset( $_POST['ga_type'] ) ) {

update_post_meta( $post_id, '_ga_type', sanitize_text_field( $_POST['ga_type'] ) );

}

}

add_action( 'save_post_artiste', 'ga_save_artiste_data' );



/**

5. Personnalisation des colonnes dans la liste des artistes (Back-office)
*/

function ga_set_custom_columns( $columns ) {

return array(

'cb' => $columns['cb'],

'title' => 'Nom de scène / Titre',

'nom' => 'Nom',

'prenom' => 'Prénom',

'type' => 'Type d\'artiste',

'date' => $columns['date'],

);

}

add_filter( 'manage_artiste_posts_columns', 'ga_set_custom_columns' );



function ga_custom_column_content( $column, $post_id ) {

switch ( $column ) {

case 'nom':

echo esc_html( get_post_meta( $post_id, '_ga_nom', true ) );

break;

case 'prenom':

echo esc_html( get_post_meta( $post_id, '_ga_prenom', true ) );

break;

case 'type':

echo esc_html( get_post_meta( $post_id, '_ga_type', true ) );

break;

}

}

add_action( 'manage_artiste_posts_custom_column', 'ga_custom_column_content', 10, 2 );



/**

6. Rendre les colonnes triables
*/

function ga_sortable_columns( $columns ) {

$columns['nom'] = 'nom';

$columns['prenom'] = 'prenom';

$columns['type'] = 'type';

return $columns;

}

add_filter( 'manage_edit-artiste_sortable_columns', 'ga_sortable_columns' );



function ga_sort_artiste_columns( $query ) {

if ( ! is_admin() || ! $query->is_main_query() ) {

return;

}

if ( 'artiste' === $query->get( 'post_type' ) ) {

$orderby = $query->get( 'orderby' );

if ( 'nom' === $orderby ) {

$query->set( 'meta_key', '_ga_nom' );

$query->set( 'orderby', 'meta_value' );

} elseif ( 'prenom' === $orderby ) {

$query->set( 'meta_key', '_ga_prenom' );

$query->set( 'orderby', 'meta_value' );

} elseif ( 'type' === $orderby ) {

$query->set( 'meta_key', '_ga_type' );

$query->set( 'orderby', 'meta_value' );

}

}

}

add_action( 'pre_get_posts', 'ga_sort_artiste_columns' );



/**

7. Ajout d'un shortcode pour afficher les artistes avec filtres/tags cliquables
Utilisation : [liste_artistes]
*/

function ga_display_artistes_shortcode() {

$current_type = isset( $_GET['type_artiste'] ) ? sanitize_text_field( $_GET['type_artiste'] ) : '';



$args = array(

'post_type' => 'artiste',

'posts_per_page' => -1,

'orderby' => 'title',

'order' => 'ASC',

);



if ( ! empty( $current_type ) ) {

$args['meta_query'] = array(

array(

'key' => '_ga_type',

'value' => $current_type,

'compare' => '=',

),

);

}



$query = new WP_Query( $args );



$types_disponibles = array('Musicien', 'Danseur', 'Comédien', 'Peintre', 'Autre' );

$current_url = remove_query_arg( 'type_artiste' );



$output = '<div class="ga-container" style="font-family: inherit;">';



// Barre des Tags Cliquables

$output .= '<div class="ga-tags-bar" style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 25px;">';


$all_active_style = empty( $current_type ) ? 'background: #0073aa; color: #fff;' : 'background: #f1f1f1; color: #333;';

$output .= '<a href="' . esc_url( $current_url ) . '" style="padding: 6px 14px; border-radius: 20px; font-size: 0.9em; text-decoration: none; ' . $all_active_style . ' transition: 0.2s;">Tous</a>';



foreach ( $types_disponibles as $t ) {

$is_active = ( $current_type === $t );

$tag_style = $is_active ? 'background: #0073aa; color: #fff;' : 'background: #f1f1f1; color: #333;';

$tag_url = add_query_arg( 'type_artiste', urlencode( $t ), $current_url );


$output .= '<a href="' . esc_url( $tag_url ) . '" style="padding: 6px 14px; border-radius: 20px; font-size: 0.9em; text-decoration: none; ' . $tag_style . '">' . esc_html( $t ) . '</a>';

}

$output .= '</div>';



// Grille des Artistes

$output .= '<div class="ga-liste-artistes" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px;">';



if ( $query->have_posts() ) {

while ( $query->have_posts() ) {

$query->the_post();

$post_id = get_the_ID();

$nom = get_post_meta( $post_id, '_ga_nom', true );

$prenom = get_post_meta( $post_id, '_ga_prenom', true );

$type = get_post_meta( $post_id, '_ga_type', true );

$permalink = get_permalink( $post_id );



$output .= '<div class="ga-artiste-card" style="border: 1px solid #eaeaea; border-radius: 8px; background: #fff; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 2px 6px rgba(0,0,0,0.04); transition: transform 0.2s ease, box-shadow 0.2s ease;">';


if ( has_post_thumbnail() ) {

$output .= '<div style="width: 100%; height: 180px; overflow: hidden;">';

$output .= '<a href="' . esc_url( $permalink ) . '">' . get_the_post_thumbnail( $post_id, 'medium', array( 'style' => 'width:100%; height:100%; object-fit: cover;' ) ) . '</a>';

$output .= '</div>';

}



$output .= '<div style="padding: 15px; display: flex; flex-direction: column; flex-grow: 1;">';

$output .= '<h3 style="margin: 0 0 8px 0; font-size: 1.15em;"><a href="' . esc_url( $permalink ) . '" style="text-decoration: none; color: #2c3e50;">' . esc_html( get_the_title() ) . '</a></h3>';


if ( $nom || $prenom ) {

$output .= '<p style="margin: 0 0 4px 0; color: #666; font-size: 0.9em;">' . esc_html( $prenom . ' ' . $nom ) . '</p>';

}


if ( $type ) {

$output .= '<div style="margin-top: 8px;"><span style="display: inline-block; background: #eef2f7; color: #0073aa; padding: 2px 8px; border-radius: 4px; font-size: 0.8em; font-weight: 600;">' . esc_html( $type ) . '</span></div>';

}


$output .= '<div style="margin-top: 15px; text-align: right;">';

$output .= '<a href="' . esc_url( $permalink ) . '" style="font-size: 0.85em; text-decoration: none; color: #0073aa; font-weight: 600;">Voir la fiche &rarr;</a>';

$output .= '</div>';



$output .= '</div>';

$output .= '</div>';

}

wp_reset_postdata();

} else {

$output .= '<p style="grid-column: 1 / -1; color: #666; text-align: center; padding: 30px;">Aucun artiste trouvé pour ce filtre.</p>';

}



$output .= '</div>';

$output .= '</div>';



return $output;

}

add_shortcode( 'liste_artistes', 'ga_display_artistes_shortcode' );



/**

8. Personnalisation de l'affichage de la page détaillée de l'artiste
*/

function ga_template_single_artiste( $single_template ) {

global $post;



if ( 'artiste' === $post->post_type ) {

$theme_file = locate_template( array( 'single-artiste.php' ) );

if ( ! $theme_file ) {

add_filter( 'the_content', 'ga_display_single_artiste_content' );

}

}



return $single_template;

}

add_filter( 'single_template', 'ga_template_single_artiste' );



function ga_display_single_artiste_content( $content ) {

if ( is_singular( 'artiste' ) && in_the_loop() && is_main_query() ) {

$post_id = get_the_ID();

$nom = get_post_meta( $post_id, '_ga_nom', true );

$prenom = get_post_meta( $post_id, '_ga_prenom', true );

$type = get_post_meta( $post_id, '_ga_type', true );



// En-tête de la fiche détaillée (Photo + Nom + Type)

$custom_output = '<div class="ga-single-artiste" style="display: flex; gap: 30px; align-items: flex-start; flex-wrap: wrap; margin-bottom: 30px; background: #fafafa; padding: 25px; border-radius: 8px; border: 1px solid #eaeaea;">';


if ( has_post_thumbnail( $post_id ) ) {

$custom_output .= '<div style="flex: 0 0 280px;">' . get_the_post_thumbnail( $post_id, 'large', array( 'style' => 'width:100%; height:auto; border-radius:6px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);' ) ) . '</div>';

}



$custom_output .= '<div style="flex: 1; min-width: 250px;">';

$custom_output .= '<h1 style="margin-top: 0; margin-bottom: 15px; font-size: 1.8em; color: #2c3e50;">' . esc_html( get_the_title( $post_id ) ) . '</h1>';


if ( $prenom || $nom ) {

$custom_output .= '<p style="font-size: 1.1em; margin: 0 0 10px 0;"><strong>Nom complet :</strong> ' . esc_html( $prenom . ' ' . $nom ) . '</p>';

}

if ( $type ) {

$custom_output .= '<p style="font-size: 1.1em; margin: 0 0 10px 0;"><strong>Type d\'artiste :</strong> <span style="background: #eef2f7; color: #0073aa; padding: 3px 10px; border-radius: 4px; font-size: 0.9em;">' . esc_html( $type ) . '</span></p>';

}

$custom_output .= '</div>';


$custom_output .= '</div>';



// Section Biographie (Contenu rédigé dans l'éditeur WordPress)

$custom_output .= '<div class="ga-artiste-biographie" style="margin-top: 30px;">';

$custom_output .= '<h2 style="font-size: 1.4em; border-bottom: 2px solid #0073aa; padding-bottom: 8px; margin-bottom: 20px; color: #2c3e50;">Biographie</h2>';

$custom_output .= '<div style="line-height: 1.8; font-size: 1.05em; color: #333;">' . $content . '</div>';

$custom_output .= '</div>';



return $custom_output;

}



return $content;

}