<?php
$background_image = get_sub_field('background_image') ? 'background-image: url(' . get_sub_field('background_image') . ');' : '';
$superheading = get_sub_field('superheading');
$heading = get_sub_field('heading');
$description = get_sub_field('description');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';

?>

<section class="component--portfolio py-5" style="<?php echo $background_image; ?>">
    <div class="container">
        <div class="row">
            <div class="heading-container text-center d-flex flex-column align-items-center col-12 col-md-8 mx-auto">
                <p class="superheading"><?php echo $superheading; ?></p>
                <h2 class="m-0 pb-2"><?php echo $heading; ?></h2>
                <p class="pb-5 w-75 m-auto"><?php echo $description; ?></p>
            </div>
            <?php if (have_rows('image_repeater')) { ?>
                <div class="image-repeater-flexbox d-flex flex-wrap gap-2 justify-content-center">
                    <?php while (have_rows('image_repeater')) {
                        the_row();
                        $background_image = get_sub_field('background_image') ? 'background-image: url(' . get_sub_field('background_image') . ');' : '';
                        $caption = get_sub_field('caption');
                        $column_size = get_sub_field('column_size');
                    ?>
                        <div class="each-image <?php echo $column_size; ?> d-flex justify-content-center align-items-center overlay-black position-relative" style="<?php echo $background_image; ?>">
                            <h3 class="text-white"><?php echo $caption; ?></h3>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
            <?php if ($cta_button) { ?>
                <div class="button-container mx-auto py-5 text-center">
                    <a class="cta-btn-primary" href="<?php echo $cta_button['url']; ?>" target="<?php echo $cta_button['target']; ?>"><?php echo $cta_button['title']; ?></a>
                </div>
            <?php } ?>
        </div>
    </div>
</section>