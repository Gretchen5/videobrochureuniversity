<?php

$video_link_1 = get_sub_field('video_link_1');
$video_link_2 = get_sub_field('video_link_2');

?>

<section class="video-masthead py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row gap-4 justify-content-center align-items-center">
            <div class="video-container col-12 col-md-6 border-white-7">
                <video playsinline="playsinline" autoplay="autoplay" muted="muted" loop="loop">
                    <source src="<?php echo $video_link_1; ?>" type="video/mp4">
                </video>
            </div>

            <div class="video-container col-12 col-md-6">
                <video playsinline="playsinline" autoplay="autoplay" muted="muted" loop="loop">
                    <source src="<?php echo $video_link_2; ?>" type="video/mp4">
                </video>
            </div>
        </div>
    </div>
</section>