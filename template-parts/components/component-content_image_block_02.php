<?php
$background_image = get_sub_field('background_image') ? 'background-image: url(' . get_sub_field('background_image') . ');' : '';
$image = get_sub_field('image');
$image_position = get_sub_field('image_position');
$heading = get_sub_field('heading');
$heading_description = get_sub_field('heading_description');
$border = get_sub_field('border');

$superheading = get_sub_field('superheading');
$content_heading = get_sub_field('content_heading');
$description = get_sub_field('description');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';

?>

<section id="faqs" class="component--content-image-block-02 d-flex align-items-center <?php echo $border; ?>">
    <div class="background-image" style="<?php echo $background_image; ?>"></div>
    <div class="container">
        <?php if ($heading) { ?>
            <div class="heading-container row justify-content-center pt-5 mt-5">
                <h2 class="m-0 text-center pb-3"><?php echo $heading; ?></h2>
                <?php if ($heading_description) { ?>
                    <p class="text-center text-uppercase"><?php echo $heading_description; ?></p>
                <?php } ?>
            </div>
        <?php } ?>
        <div class="content-image-block-flex d-flex flex-column <?php echo $image_position; ?> justify-content-center align-items-center">
            <div class="content-container container col-12 col-md-6 col-xl-6 d-flex flex-column align-items-center align-items-md-start px-4 pb-md-0 pb-5 text-center text-md-start">
                <p class="superheading"><?php echo $superheading; ?></p>
                <h2 class="text-dk-blue pb-3 text-center text-md-start"><?php echo $content_heading; ?></h2>
                <p class="text-center text-md-start"><?php echo $description; ?></p>
                <?php if ($cta_button) { ?>
                    <div class="cta-button-container py-4">
                        <a class="cta-btn-primary" href="<?php echo $cta_button['url']; ?>" target="<?php echo $cta_button['target']; ?>"><?php echo $cta_button['title']; ?></a>
                    </div>
                <?php } ?>
            </div>
            <div class="image-container col-12 col-md-5 col-lg-6 d-flex justify-content-center">
                <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
            </div>

        </div>
    </div>
</section>