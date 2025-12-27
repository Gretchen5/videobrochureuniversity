<?php
$background_image = get_sub_field('background_image') ? 'background-image: url(' . get_sub_field('background_image') . ');' : '';
$video_title = get_sub_field('video_title');
$video_url = get_sub_field('video_url');
$heading = get_sub_field('heading');
$the_theme = get_stylesheet_directory_uri();
$video_modal_number = get_sub_field('video_modal_number');
$play_button = get_sub_field('play_button') ? get_sub_field('play_button') : '';

?>

<section class="component--video-modal overlay-black position-relative parallax" style="<?php echo $background_image; ?>">
  <div class="video-container col-12 col-lg-7 col-lg-10 d-flex flex-column justify-content-center align-items-center h-100 mx-auto text-center">
    <h2 class="cursive text-white px-3 pb-4 h2-mobile"><?php echo $heading; ?></h2>
    <!-- Button trigger modal -->
    <a class="video-btn" type="a" data-bs-toggle="modal" data-bs-target="#videoModal-<?php echo $video_modal_number; ?>"><img width="110" src="<?php echo $play_button; ?>" alt="play button"></a>
  </div>
  <!-- Modal -->
  <div class="modal fade" id="videoModal-<?php echo $video_modal_number; ?>" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-fulscreen">
      <div class="modal-content">
        <div class="modal-header">
          <h3 class="modal-title" id="videoModalLabel"><?php echo $video_title; ?></h3>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <iframe id="videoSrc" width="100%" style="min-height: 300px;" src="<?php echo $video_url; ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>

        </div>
        <div class="modal-footer justify-content-start">
          <button type="button" class="close btn btn-primary text-white" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

</section>

<script type="text/javascript">
  jQuery(document).ready(function($) {

    $('#videoModal-<?php echo $video_modal_number; ?>').on('hidden.bs.modal', function() {
      $("#videoModal-<?php echo $video_modal_number; ?> iframe").attr("src", $("#videoModal-<?php echo $video_modal_number; ?> iframe").attr("src"));
    });

  });
</script>