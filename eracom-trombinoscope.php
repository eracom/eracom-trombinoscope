<?php
/**
 * Plugin Name: Trombinoscope Eracom
 * Description: Affiche un tableau du trombinoscope (CPT "trombinoscope" géré par ACF) sur la page dont le slug est "trombinoscope".
 * Version: 1.0
 * Author: 
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Sécurité : empêche l'accès direct au fichier

/**
 * Génère le tableau HTML à partir des posts du CPT "trombinoscope"
 */
function trombinoscope_generer_tableau() {

    // Sécurité : si ACF n'est pas actif, on prévient plutôt que de planter
    if ( ! function_exists( 'get_field' ) ) {
        return '<p><em>ACF n\'est pas actif : impossible d\'afficher le trombinoscope.</em></p>';
    }

    $query = new WP_Query( [
        'post_type'      => 'trombinoscope',
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
    ] );

    if ( ! $query->have_posts() ) {
        return '<p>Aucune fiche trouvée.</p>';
    }

    ob_start();
    ?>
    <table class="trombinoscope-tableau">
        <thead>
            <tr>
                <th>Photo</th>
                <th>Prénom</th>
                <th>Nom de famille</th>
                <th>Fonction</th>
                <th>Filière</th>
            </tr>
        </thead>
        <tbody>
        <?php while ( $query->have_posts() ) : $query->the_post();

            $prenom   = get_field( 'prenom' );
            $nom      = get_field( 'nom_de_famille' );
            $fonction = get_field( 'fonction' );
            $photo    = get_field( 'photo' ); // champ ACF de type Image
            ?>
            <tr>
                <td>
                    <?php
                    // Le champ ACF "image" peut retourner un tableau, un ID ou une URL
                    // selon le "Return Format" configuré dans ACF. On gère les 3 cas.
                    if ( is_array( $photo ) && ! empty( $photo['ID'] ) ) {
                        echo wp_get_attachment_image( $photo['ID'], 'thumbnail' );
                    } elseif ( is_numeric( $photo ) ) {
                        echo wp_get_attachment_image( $photo, 'thumbnail' );
                    } elseif ( is_string( $photo ) && $photo !== '' ) {
                        echo '<img src="' . esc_url( $photo ) . '" alt="" width="80">';
                    }
                    ?>
                </td>
                <td><?php echo esc_html( $prenom ); ?></td>
                <td><?php echo esc_html( $nom ); ?></td>
                <td><?php echo esc_html( $fonction ); ?></td>
                <td>
                    <?php
                    $termes = get_the_terms( get_the_ID(), 'filiere' );
                    if ( ! empty( $termes ) && ! is_wp_error( $termes ) ) {
                        $noms = wp_list_pluck( $termes, 'name' );
                        echo esc_html( implode( ', ', $noms ) );
                    }
                    ?>
                </td>
            </tr>
        <?php endwhile; wp_reset_postdata(); ?>
        </tbody>
    </table>
    <?php
    return ob_get_clean();
}

/**
 * Injection automatique du tableau dans le contenu de la page "trombinoscope"
 */
add_filter( 'the_content', function ( $content ) {
    if ( is_page( 'trombinoscope' ) && in_the_loop() && is_main_query() ) {
        $content .= trombinoscope_generer_tableau();
    }
    return $content;
} );

/**
 * Chargement des feuilles de style uniquement sur la page "trombinoscope"
 */
add_action( 'wp_enqueue_scripts', function () {
    if ( is_page( 'trombinoscope' ) ) {
        wp_enqueue_style( 'trombinoscope', plugin_dir_url( __FILE__ ) . 'style.css' );
        wp_enqueue_style( 'trombinoscope-screen', plugin_dir_url( __FILE__ ) . 'style-screen-only.css' );
        wp_enqueue_style( 'trombinoscope-print', plugin_dir_url( __FILE__ ) . 'style-print-only.css' );
    }
} );
