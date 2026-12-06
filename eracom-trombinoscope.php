<?php
/**
 * Plugin Name: Trombinoscope Eracom
 * Description: Affiche un tableau du trombinoscope (CPT "trombinoscope" géré par ACF) sur la page dont le slug est "trombinoscope".
 * Version: 1.0
 * Author: Manuel Schmalstieg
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
        'meta_key'       => 'nom_de_famille',
        'orderby'        => 'meta_value',
        'order'          => 'ASC',
    ] );

    if ( ! $query->have_posts() ) {
        return '<p>Aucune fiche trouvée.</p>';
    }

    ob_start();
    ?>
    <nav id="Interface">
        <div class="filtre">
            <h3>Filtre:</h3>
            <ul class="tags">
            <?php
                $termes_filtre = get_terms( [
                    'taxonomy'   => 'filiere',
                    'hide_empty' => false,
                ] );
                if ( ! empty( $termes_filtre ) && ! is_wp_error( $termes_filtre ) ) {
                    foreach ( $termes_filtre as $terme_filtre ) {
                        $slug_filtre = sanitize_html_class( $terme_filtre->slug );
                        echo '<li class="inactive">';
                        echo '<input type="checkbox" id="filtre-' . esc_attr( $slug_filtre ) . '" class="' . esc_attr( $slug_filtre ) . '" onchange="change()">';
                        echo '<label for="filtre-' . esc_attr( $slug_filtre ) . '">';
                        echo '<span class="filiere ' . esc_attr( $slug_filtre ) . '">' . esc_html( $terme_filtre->slug ) . '</span>';
                        echo esc_html( $terme_filtre->name );
                        echo '</label>';
                        echo '</li>';
                    }
                }
            ?>
            </ul>
        </div>
        <div class="search">
            <h3>Recherche:</h3>
            <input type="search" id="searchInput" oninput="filtreNom()">
        </div>
    </nav>
    <h2 id="FiltresActives"><!-- eracom --></h2>
    <div id="Trombinoscope">
    <?php while ( $query->have_posts() ) : $query->the_post();

        $prenom   = get_field( 'prenom' );
        $nom      = get_field( 'nom_de_famille' );
        $fonction = get_field( 'fonction' );
        $photo    = get_field( 'photo' ); // champ ACF de type Image

        // Termes de la taxonomie "filiere" : utilisés en classe CSS et en affichage
        $termes    = get_the_terms( get_the_ID(), 'filiere' );
        $classes   = array();
        $tags_html = '';
        if ( ! empty( $termes ) && ! is_wp_error( $termes ) ) {
            foreach ( $termes as $terme ) {
                $classe    = sanitize_html_class( $terme->slug );
                $classes[] = $classe;
                $tags_html .= sprintf( '<span class="%1$s">%2$s</span>', esc_attr( $classe ), esc_html( $terme->slug ) );
            }
        }

        // ID sous la forme "nom_prenom" (ex: buclin_christine)
        $id = sanitize_title( $nom . '-' . $prenom );
        if ( $id === '' ) {
            $id = get_post_field( 'post_name', get_the_ID() );
        }
        $id = str_replace( '-', '_', $id );
        ?>
        <div id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
            <?php
            // Le champ ACF "image" peut retourner un tableau, un ID ou une URL
            // selon le "Return Format" configuré dans ACF. On gère les 3 cas.
            if ( is_array( $photo ) && ! empty( $photo['ID'] ) ) {
                echo wp_get_attachment_image( $photo['ID'], 'large' );
            } elseif ( is_numeric( $photo ) ) {
                echo wp_get_attachment_image( $photo, 'large' );
            } elseif ( is_string( $photo ) && $photo !== '' ) {
                echo '<img src="' . esc_url( $photo ) . '" alt="">';
            } else {
                echo '<img src="' . esc_url( plugin_dir_url( __FILE__ ) . 'placeholder.webp' ) . '" alt="" width="480" height="640">';
            }
            ?>
            <?php if ( $tags_html !== '' ) : ?>
                <p class="tags filieres"><?php echo $tags_html; ?></p>
            <?php endif; ?>
            <p class="name">
                <span class="firstName"><?php echo esc_html( $prenom ); ?></span>
                <span class="lastName"><?php echo esc_html( $nom ); ?></span>
            </p>
            <p class="description"><?php echo esc_html( $fonction ); ?></p>
        </div>
    <?php endwhile; wp_reset_postdata(); ?>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Injection automatique du tableau dans le contenu de la page "trombinoscope"
 */
add_filter( 'the_content', function ( $content ) {
    if ( is_page( 'trombinoscope' ) && in_the_loop() && is_main_query() ) {
        return trombinoscope_generer_tableau();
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
        wp_enqueue_script( 'trombinoscope', plugin_dir_url( __FILE__ ) . 'script.js', [], false, true );
    }
} );
