<div class="google-map">
    <?php
    $location = get_field('google_map');
    if( $location ): ?>
        <div class="acf-map" data-zoom="20">
            <div class="marker" data-lat="<?php echo esc_attr($location['lat']); ?>" data-lng="<?php echo esc_attr($location['lng']); ?>"></div>
        </div>
    <?php endif; ?>
</div>