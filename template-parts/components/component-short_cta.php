<?php
$background_image = get_sub_field('background_image') ? 'background-image: url(' . get_sub_field('background_image') . ');' : '';
$heading = get_sub_field('heading');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';

?>

<section class="component--short-cta p-4" style="<?php echo $background_image; ?>">
    <div class="short-cta-container container d-flex flex-column justify-content-center align-items-center text-white py-5">
        <h2 class="h2-basic text-center pb-4"><?php echo $heading; ?></h2>
        <?php if ($cta_button) { ?>
            <div class="button-container mt-3 mt-md-0 d-flex align-items-center justify-content-center">
                <a class="cta-btn-primary" href="<?php echo $cta_button['url']; ?>"><?php echo $cta_button['title']; ?></a>
            </div>
        <?php } ?>
    </div>
</section>