<section class="component--image-slider">
  <div class="image-slider-container d-flex flex-column justify-content-center text-center">
    <div id="image-slider">
      <?php
      if (have_rows('card_display')) :
        while (have_rows('card_display')) :
          the_row();

          $image = get_sub_field('image') ?  get_sub_field('image') : '';

      ?>
          <div class="each-slide container py-2 mx-1 col d-flex justify-content-center align-items-center bg-gray">
            <img height="200" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
          </div>
      <?php
        endwhile;
      endif;
      ?>
    </div>
  </div>
</section>