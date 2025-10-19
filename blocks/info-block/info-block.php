<?php 
    $text = get_field( 'text' );
    $background_image = get_field( 'background_image' );
    $font_color = get_field( 'font_color' );
    $link = get_field( 'link' );
?>

<div class="info-block">
    <div class="container-fluid">
        <div class="block-container" style="background-image: url(<?php if(!empty($background_image)) : echo $background_image; endif; ?>); color: <?php echo $font_color; ?>"> 
            <div class="row align-items-center">
                <div class="col-md-8 content-container">
                    <?php echo $text; ?>
                </div>

                <?php if(!empty($link)) : ?>
                    <div class="col-md-4 button-container">
                        <a class="button" target="<?php echo $link['target']; ?>" href="<?php echo $link['url']; ?>">
                            <?php echo $link['title']; ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            
        </div>
    </div>
</div>