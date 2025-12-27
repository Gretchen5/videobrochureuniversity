<?php

$heading = get_sub_field('heading');


?>

<section class="component-horizontal-cards">
    <div class="horizontal-cards-wrapper py-5">
        <div class="horizontal-cards-container container">
            <h2 class="text-center"><?php echo $heading; ?></h2>
            <ul class="horizontal-cards-flex-container d-flex flex-column justify-content-center align-items-center p-0 m-0 list-unstyled">
                <?php if (have_rows('horizontal_card_repeater')) :
                    while (have_rows('horizontal_card_repeater')) :
                        the_row();

                        $image = get_sub_field('image');
                        $card_heading = get_sub_field('card_heading');
                        $icon = get_sub_field('icon');
                        $icon_title = get_sub_field('icon_title');
                        $description = get_sub_field('description');


                ?>
                        <li class="each-horizontal-card col-11 col-md-12 py-4">
                            <div class="each-horizontal-card-flex-container d-flex flex-md-row align-items-start justify-content-md-start justify-content-center">
                                <div class="horizontal-image-container bg-gray col-4 col-md-3 d-flex align-items-center" style="width: 250px; height: 250px;">
                                    <img width="100%" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                                </div>
                                <div class="horizontal-content-container container col-8 mx-4">
                                    <h3 class="pt-3 pb-3"><?php echo $card_heading; ?></h3>
                                    <div class="icon-container pb-4">
                                        <img class="pe-2" width="45" src="<?php echo $icon['url']; ?>" alt="<?php echo $icon['alt']; ?>">
                                        <p><?php echo $icon_title; ?></p>
                                    </div>
                                    <p><?php echo $description; ?></p>
                                </div>
                            </div>
                        </li>


                <?php endwhile;
                endif; ?>

            </ul>
        </div>
    </div>
</section>