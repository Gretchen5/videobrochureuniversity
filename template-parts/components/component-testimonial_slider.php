<?php
$the_theme = get_stylesheet_directory_uri();
$background_color = get_sub_field('background_color') ? 'background-color: ' . get_sub_field('background_color') . ';' : '';
$heading = get_sub_field('heading');
$description = get_sub_field('description');
?>

<section id="testimonials" class="component--testimonial-slider bg-gray">
    <div class="row justify-contents-center align-items-center">
        <div class="py-5 mb-5">
            <div class="heading-container text-center">
                <h2><?php echo $heading; ?></h2>
                <p><?php echo $description; ?></p>
            </div>


            <div id="testimonialCarousel" class="carousel carousel-dark slide bg-gray" data-bs-ride="carousel">
                <?php if (have_rows('testimonials')) {
                    $indicator_index = 0; ?>
                    <div class="carousel-indicators">
                        <?php while (have_rows('testimonials')) {
                            the_row();
                            $indicator_class = ($indicator_index == 0) ? 'class="active"' : '';

                        ?>
                            <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="<?php echo $indicator_index; ?>" <?php echo $indicator_class ?> aria-current="true" aria-label="Slide 1"></button>
                        <?php $indicator_index++;
                        } ?>
                    </div>
                    <div class="carousel-inner pb-5">
                        <?php
                        $i = 1;
                        while (have_rows('testimonials')) {
                            the_row();


                            $testimonial = get_sub_field('testimonial');
                            $company = get_sub_field('company');
                            $link = get_sub_field('link') ? get_sub_field('link') : '';


                        ?>
                            <div class="carousel-item <?php if ($i == 1) echo 'active'; ?>" data-bs-slide="carousel">
                                <div class="testimonial-content w-75 m-auto row flex-column container justify-content-center align-items-center pb-5">
                                    <div class="testimonial-inner-content m-auto text-center pt-3 pb-3">
                                        <div class="my-3">
                                            <h3 class="text-center"><?php echo $company; ?></h3>
                                        </div>
                                        <p class="col-12 col-xl-8 mx-auto"><?php echo $testimonial; ?></p>
                                        <a class="cta-btn-secondary" href="<?php echo $link['url']; ?>" target="<?php echo $link['target']; ?>"><?php echo $link['title']; ?></a>


                                    </div>
                                </div>
                            </div>
                        <?php $i++;
                        } ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>

                <?php } ?>
            </div>
        </div>
    </div>
</section>