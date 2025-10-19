
<div class="accordion-section">
    <div class="container-fluid">

        <div class="accordion accordion-flush" id="accordionExample">
        
        <?php
        $i = 0;
        if( have_rows('accordion') ):
            while( have_rows('accordion') ) : the_row();
        ?>

            <div class="accordion-item">
                <h2 class="accordion-header" id="headingOne-<?php echo $i; ?>">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne-<?php echo $i; ?>" aria-expanded="false" aria-controls="collapseOne">
                        <?php echo get_sub_field('ask'); ?>
                    </button>
                </h2>
                <div id="collapseOne-<?php echo $i; ?>" class="accordion-collapse collapse" aria-labelledby="headingOne-<?php echo $i; ?>" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        <?php echo get_sub_field('answer'); ?>
                    </div>
                </div>
            </div>

            <?php
                $i++;
                endwhile;
            endif;
            ?>

        </div>
    
    </div>
</div>
  