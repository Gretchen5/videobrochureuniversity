<?php
$background_image = get_sub_field('background_image') ? 'background-image: url(' . get_sub_field('background_image') . ');' : '';
$image = get_sub_field('image') ? get_sub_field('image') : '';
$heading = get_sub_field('heading');
$description = get_sub_field('description');
$card_heading = get_sub_field('card_heading');
$card_description = get_sub_field('card_description');

?>

<section id="packages-pricing" class="component--content-image-block d-flex align-items-center" style="<?php echo $background_image; ?>">
    <div class="container">
        <?php if ($heading) { ?>
            <div class="heading-container col-12 col-md-8 mx-auto pt-5">
                <h2 class="text-center"><?php echo $heading; ?></h2>
                <p class="text-center"><?php echo $description; ?></p>
            </div>
        <?php } ?>
        <div class="content-image-block-flex d-flex flex-column flex-lg-row justify-content-center align-items-center py-5">
            <div class="image-container col-12 col-lg-5 col-xxl-6 d-flex justify-content-center">
                <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
            </div>
            <div class="content-outer-container container col-12 col-lg-8 px-0 col-xxl-6 d-flex flex-column align-items-center justify-content-center">
                <div class="card-container bg-white w-100 shadow">
                    <div class="card-inner-container p-5">
                        <h3 class="cursive cursive-h3 m-0 text-center"><?php echo $card_heading; ?></h3>
                        <p class="text-center"><?php echo $card_description; ?></p>
                        <?php if (have_rows('card_repeater')) { ?>
                            <div class="flexbox d-flex flex-row gap-3 justify-content-center align-items-center align-items-lg-stretch">
                                <?php while (have_rows('card_repeater')) {
                                    the_row();
                                    $hours = get_sub_field('hours');
                                    $cost = get_sub_field('cost');
                                ?>
                                    <div class="col-4 col-lg-3 d-flex justify-content-center">
                                        <div class="card-body py-4 d-flex flex-column">
                                            <h4 class="hours text-green text-center"><?php echo $hours; ?></h4>
                                            <p class="cost text-green text-center mb-0"><?php echo $cost; ?></p>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>


        </div>
    </div>
</section>