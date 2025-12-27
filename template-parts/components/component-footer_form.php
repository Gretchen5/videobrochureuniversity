<?php

$heading = get_sub_field('heading');
$description = get_sub_field('description');

$footer_form = get_sub_field('footer_form');


?>

<section id="contact-us" class="section contact-section py-5">

    <div class="container">
        <div class="contact-form shadow p-4 h-100 col-12 col-lg-9 mx-auto">
            <h2 class="title text-center text-md-start"><?php echo $heading; ?></h2>
            <p><?php echo $description; ?></p>

            <div class="form-container">
                <?php echo $footer_form; ?>
            </div>
        </div>
    </div>

</section>