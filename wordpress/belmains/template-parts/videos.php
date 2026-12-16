<?php
/** Landing section: the gallery clips as round previews that open one shared player. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$videos = belmains_gallery_videos();
if ( ! $videos ) { return; }
?>
<div id="shopify-section-bulles_videos" class="theme-section"><section class="bulles" id="videos" aria-labelledby="bulles-title">
 <div class="bulles-header"><div class="eyebrow"><span class="eyebrow-dash"></span>En vidéo</div><h2 class="bulles-title" id="bulles-title">Belmains en <em>mouvement</em>.</h2><p class="bulles-intro">Découvrez le gant Belmains en action et des idées pour l’offrir à ceux que vous aimez.</p></div>
 <ul class="bulles-list">
 <?php foreach ( $videos as $index => $video ) : $base = get_theme_file_uri( 'assets/gallery/' . $video['file'] ); $length = sprintf( '%d:%02d', intdiv( $video['seconds'], 60 ), $video['seconds'] % 60 ); ?>
  <li class="bulle-item">
   <a class="bulle" href="<?php echo esc_url( $base . '.mp4' ); ?>" data-bulle="<?php echo esc_attr( $index ); ?>" data-poster="<?php echo esc_url( $base . '.webp' ); ?>" data-title="<?php echo esc_attr( $video['title'] ); ?>" data-description="<?php echo esc_attr( $video['description'] ); ?>" aria-label="<?php echo esc_attr( 'Lire la vidéo « ' . $video['title'] . ' », ' . $video['seconds'] . ' secondes' ); ?>">
    <span class="bulle-float"><span class="bulle-disc"><img src="<?php echo esc_url( $base . '-bulle.webp' ); ?>" alt="" width="512" height="512" loading="lazy" decoding="async"></span><span class="bulle-play" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l11-6.5z"/></svg><?php echo esc_html( $length ); ?></span></span>
   </a>
   <h3 class="bulle-name"><?php echo esc_html( $video['title'] ); ?></h3>
   <p class="bulle-description"><?php echo esc_html( $video['description'] ); ?></p>
  </li>
 <?php endforeach; ?>
 </ul>
</section></div>
<dialog class="bulles-dialog" id="bulles-dialog" aria-labelledby="bulles-dialog-title">
 <div class="bulles-dialog-top"><p id="bulles-dialog-count" aria-live="polite"></p><button type="button" data-close aria-label="Fermer la vidéo">×</button></div>
 <div class="bulles-dialog-media"><video id="bulles-player" controls playsinline preload="none" width="540" height="960"></video></div>
 <div class="bulles-dialog-text">
  <h2 id="bulles-dialog-title"></h2>
  <p id="bulles-dialog-description"></p>
  <?php if ( count( $videos ) > 1 ) : ?><div class="bulles-dialog-nav"><button type="button" data-bulle-prev aria-label="Vidéo précédente"><span aria-hidden="true">←</span></button><button type="button" data-bulle-next aria-label="Vidéo suivante"><span aria-hidden="true">→</span></button></div><?php endif; ?>
  <a class="bulles-dialog-cta" href="#fiche-produit" data-bulle-cta>Découvrir le gant <span aria-hidden="true">→</span></a>
 </div>
</dialog>
