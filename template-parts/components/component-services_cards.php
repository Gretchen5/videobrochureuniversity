<?php
$background_image = get_sub_field('background_image') ? 'background-image: url(' . get_sub_field('background_image') . ');' : '';

$background_color = get_sub_field('background_color') ? 'background-color: ' . get_sub_field('background_color') . ';' : '';
$superheading = get_sub_field('superheading');
$heading = get_sub_field('heading');
$description = get_sub_field('description');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';

$video_link_1 = get_sub_field('video_link_1');
$video_link_2 = get_sub_field('video_link_2');

?>

<section id="marketing" class="component--services-cards py-5 d-flex flex-column justify-content-center" style="<?php echo $background_image . ' ' . $background_color; ?>">

    <div class="container wrapper text-center">

        <p class="superheading"><?php echo $superheading; ?></p>
        <h2 class="m-0 pb-4"><?php echo $heading; ?></h2>
        <hr class="hr-short m-auto">
        <p class="pt-4 pb-5 w-75 m-auto"><?php echo $description; ?></p>

        <div class="video-masthead pt-3 pb-5">
            <div class="container">
                <div class="d-flex flex-column flex-md-row gap-3 justify-content-center align-items-center">


                    <div class="video-sbs-container col-12 col-md-6 border-white-7">
                        <iframe width="560" height="315" src="<?php echo $video_link_1; ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>

                    <div class="video-sbs-container col-12 col-md-6">
                        <iframe width="560" height="315" src=<?php echo $video_link_2; ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>


        <?php if (have_rows('card_repeater')) { ?>
            <div class="flexbox d-flex flex-wrap gap-4 justify-content-center align-items-center align-items-md-stretch">
                <?php while (have_rows('card_repeater')) {
                    the_row();
                    $image = get_sub_field('image') ? get_sub_field('image') : '';
                    $card_heading = get_sub_field('card_heading');
                    $card_description = get_sub_field('card_description');
                    $card_cta_button = get_sub_field('card_cta_button') ? get_sub_field('card_cta_button') : '';
                ?>
                    <div class="card border-0 d-flex flex-column align-items-center justify-content-stretch">
                        <div class="image-container card-img-top shadow d-flex justify-content-center align-items-center">
                            <img width="80%" src="<?php echo $image['url']; ?>" class="p-4" alt="<?php echo $image['alt']; ?>">
                        </div>
                        <div class="card-body py-4 d-flex flex-column justify-content-stretch">
                            <h3 class="h4 text-dk-blue card-title"><?php echo $card_heading; ?></h3>
                            <p class="card-text"><?php echo $card_description; ?></p>
                            <?php if ($card_cta_button) { ?>
                                <div class="button-container mx-auto">
                                    <a class="cta-btn-primary" href="<?php echo $card_cta_button['url']; ?>" target="<?php echo $card_cta_button['target']; ?>"><?php echo $card_cta_button['title']; ?></a>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                <?php $i++;
                } ?>
            </div>
        <?php } ?>
    </div>
</section>