<?php
$heading = get_sub_field('heading');
$background_color = get_sub_field('background_color') ? 'background-color: ' . get_sub_field('background_color') . ';' : '';
$accordion_id = get_sub_field('accordion_id');
?>


<section id="<?php echo $accordion_id; ?>" class="component--accordion" style="<?php echo $background_color; ?>">
    <div class="accordion-container d-flex flex-column flex-md-row justify-content-center">
        <div class="accordion-wrapper col-12 col-md-10 bg-white py-5 mt-5 px-lg-5">
            <div class="accordion-container">
                <h2 class="pb-4 text-center"><?php echo $heading; ?></h2>
                <!-- <div id="accordion_search_bar_container">
                    <input class="px-4" type="search" id="accordion_search_bar" placeholder="Search" />
                </div> -->
                <div class="accordion accordion-flush panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                    <?php if (have_rows('accordion_repeater')) : $i = 1;
                        while (have_rows('accordion_repeater')) :
                            the_row();

                            $accordion_heading = get_sub_field('accordion_heading');
                            $accordion_body = get_sub_field('accordion_body');

                    ?>
                            <div id="collapse<?php echo $i; ?>_container" class="accordion-item">
                                <div class="accordion-header" id="flush-heading<?php echo $i; ?>">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-parent="#accordion" data-bs-target="#flush-collapse<?php echo $i; ?>" aria-expanded="false" aria-controls="flush-collapse<?php echo $i; ?>">
                                        <h3 class="accordion-h3 text-dk-blue mb-0"><?php echo $accordion_heading; ?></h3>
                                    </button>
                                </div>
                                <div id="flush-collapse<?php echo $i; ?>" class="accordion-collapse collapse" aria-labelledby="flush-heading<?php echo $i; ?>" data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <?php echo $accordion_body; ?>
                                    </div>
                                </div>
                            </div>
                    <?php $i++;
                        endwhile;
                    endif; ?>
                </div>
            </div>
        </div>

    </div>
</section>