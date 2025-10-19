<div class="categories-list">
    <div class="container-fluid">
        <div class="row">

            <?php
                $args = array(  
                    'hide_empty' => 1,    
                    'exclude'    =>array(1,1137, 1138, 1161) // desire id
                ); 
                
                $cat_list = get_categories($args);
            ?>

            <?php 
                $i = 100; 
                foreach($cat_list as $cat) :  
            ?>

                <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?php echo $i; ?>">
                    <div class="cat">
                        <a href="/category/<?php echo $cat->slug; ?>">
                            <?php echo $cat->name; ?>
                        </a>
                    </div>
                </div>

            <?php 
                $i = $i + 100; 
                endforeach; 
            ?>
        </div>
    </div>
</div>
