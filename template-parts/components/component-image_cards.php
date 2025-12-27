<?php

$heading = get_sub_field('heading');

?>

<section id="marketing" class="component--image-cards py-5 d-flex flex-column justify-content-center">

    <div class="container wrapper text-center">

        <h2 class="m-0 pb-5"><?php echo $heading; ?></h2>

        <?php if (have_rows('card_repeater')) { ?>
            <div class="flexbox d-flex flex-wrap gap-3 justify-content-center align-items-center align-items-md-stretch">
                <?php while (have_rows('card_repeater')) {
                    the_row();
                    $image = get_sub_field('image') ? get_sub_field('image') : '';
                    $card_heading = get_sub_field('card_heading');
                    $subheading = get_sub_field('subheading');
                    $card_description = get_sub_field('card_description');
                ?>
                    <div class="card border-0 d-flex flex-column align-items-center justify-content-stretch" style="width: 25%;">
                        <div class="image-container bg-gray d-flex justify-content-center align-items-center">
                            <img width="100%" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                        </div>
                        <div class="card-body py-4 d-flex flex-column justify-content-stretch">
                            <h3 class="text-dk-blue card-title"><?php echo $card_heading; ?></h3>
                            <h4 class="text-gray"><?php echo $subheading; ?></h4>
                            <p class="card-text"><?php echo $card_description; ?></p>
                        </div>
                    </div>
                <?php $i++;
                } ?>
            </div>
        <?php } ?>
    </div>
</section>