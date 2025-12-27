<?php
$background_image = get_sub_field('background_image') ? 'background-image: url(' . get_sub_field('background_image') . ');' : '';
$heading = get_sub_field('heading');
?>

<section class="component--full-width-image overlay position-relative" style="<?php echo $background_image; ?>">
    <div class="content-container col-12 col-lg-7 col-lg-10 d-flex flex-column justify-content-center align-items-center h-100 mx-auto text-center position-relative">
        <h2 class="h1 cursive text-white px-3 pb-4"><?php echo $heading; ?></h2>

    </div>
</section>