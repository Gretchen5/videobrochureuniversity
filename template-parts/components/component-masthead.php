<?php

$heading = get_sub_field('heading');
$background_image = get_sub_field('background_image') ? 'background-image: url(' . get_sub_field('background_image')  . ');' : '';
$description = get_sub_field('description');
$expanded_description = get_sub_field('expanded_description');


?>

<section class="component--masthead">

    <?php if (is_front_page()) { ?>
        <div class="masthead-image overlay-white position-relative" style="<?php echo $background_image; ?>">
        <?php } else { ?>
            <div class="masthead-image pages-masthead-height" style="<?php echo $background_image; ?>">
            <?php } ?>
            <?php if (is_front_page()) { ?>
                <div class="masthead-content-container container wrapper homepage-masthead-height position-relative">
                <?php } else { ?>
                    <div class="masthead-content-container container wrapper pages-masthead-height">
                    <?php } ?>
                    <div class="content-flex d-flex flex-column justify-content-end justify-content-md-center align-items-start h-100 pb-4">
                        <div class="masthead-content content-col col-12 text-center text-md-start">
                            <h1 class="mb-0 text-center text-md-start"><?php echo $heading; ?></h1>
                            <div class="ps-4 col-12 col-md-8">
                                <p class="subheading"><?php echo $description; ?></p>
                                <p class="mb-0"><?php echo $expanded_description; ?></p>
                            </div>
                        </div>

                    </div>

                    </div>
                </div>
</section>