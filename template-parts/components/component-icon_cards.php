<?php

$heading = get_sub_field('heading');
$cta_button = get_sub_field('cta_button');

?>

<section class="component--icon-cards py-5 d-flex flex-column justify-content-center bg-gray">
    <div class="container wrapper">

        <h2 class="mb-5 text-center px-2 px-lg-0"><?php echo $heading; ?></h2>
        <?php if (have_rows('card_repeater')) { ?>
            <div class="flexbox d-flex flex-wrap justify-content-center align-items-center align-items-md-stretch gap-3">
                <?php while (have_rows('card_repeater')) {
                    the_row();
                    $image = get_sub_field('image');
                    $card_heading = get_sub_field('card_heading');
                    $card_description = get_sub_field('card_description');
                ?>
                    <div class="card p-3 shadow col-12 col-lg-3">
                        <div class="d-flex flex-column align-items-lg-center justify-content-stretch">

                            <img width="90" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">

                            <div class="card-body text-center text-md-start">
                                <h3 class="h5 card-title fw-bold text-dk-blue"><?php echo $card_heading; ?></h3>
                                <p class="card-text"><?php echo $card_description; ?></p>
                            </div>


                        </div>

                    </div>
                <?php } ?>
            </div>
        <?php } ?>
        <?php if ($cta_button) { ?>
            <div class="cta-button-container py-4 text-center text-lg-start">
                <a class="cta-btn-primary" href="<?php echo $cta_button['url']; ?>" target="<?php echo $cta_button['target']; ?>"><?php echo $cta_button['title']; ?></a>
            </div>
        <?php } ?>
    </div>
</section>