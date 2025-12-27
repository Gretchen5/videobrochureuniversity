<?php

$card_display = get_sub_field('card_display');

?>

<section class="component--card-slider">
  <div id="carouselCards" class="carousel carousel-light" data-bs-ride="carousel">
    <div class="carousel-inner">
      <?php $i = 1;
      if (have_rows('card_display')) {
        while (have_rows('card_display')) {
          the_row();
          $image = get_sub_field('image') ? get_sub_field('image') : '';
      ?>
          <div class="carousel-item <?php if ($i == 1) echo 'active'; ?>" data-bs-interval="10000">
            <div class="card border-0 bg-gray">
              <div class="image-wrapper d-flex justify-content-center align-items-start">
                <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
              </div>
            </div>
          </div>


      <?php $i++;
        }
      } ?>
    </div>



    <button id="carouselCards-scroll-prev" class="carousel-control-prev" type="button" data-bs-target="#carouselCards" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button id="carouselCards-scroll-next" class="carousel-control-next" type="button" data-bs-target="#carouselCards" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>

    <!-- <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselQuotes" data-bs-slide-to="<?php echo $i; ?>" class="<?php if ($i == 1) echo 'active'; ?>" aria-current="true" aria-label="Slide <?php echo $i; ?>"></button>
      </div> -->

  </div>

</section>