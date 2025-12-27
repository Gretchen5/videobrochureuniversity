require('bootstrap');

// Add your custom JS here.
jQuery(document).ready(function($) {

    $('.grid').masonry({
        // options
        itemSelector: '.grid-item',
        columnWidth: 300
      });

    // Open and close navbar toggler menu on mobile

    const navbarToggler = document.querySelector('#navbar-toggler');
    const menu = document.querySelector('.navbar-collapse');
    const mobileImage = document.querySelector('.logo-container');

    navbarToggler.onclick = function() {
      navbarToggler.classList.toggle('active');
      menu.classList.toggle('active');
      mobileImage.classList.toggle('active');
    }

    document.addEventListener('click', e => {

      if(!navbarToggler.contains(e.target) && !menu.contains(e.target)) {
         
        navbarToggler.classList.remove('active');
        menu.classList.remove('active');
        mobileImage.classList.remove('active');
      }
    });

    //Search accordion

    $(document).ready(function(){
      var searchTerm, panelContainerId;
      // Create a new container that is case insensitive
      $.expr[':'].containsCaseInsensitive = function (n, i, m) {
        return jQuery(n).text().toUpperCase().indexOf(m[3].toUpperCase()) >= 0;
      };
      
      $('#accordion_search_bar').on('change keyup paste click', function () {
        searchTerm = $(this).val();
        $('#accordion > .accordion-item').each(function () {
          panelContainerId = '#' + $(this).attr('id');
          $(panelContainerId + ':not(:containsCaseInsensitive(' + searchTerm + '))').hide();
          $(panelContainerId + ':containsCaseInsensitive(' + searchTerm + ')').show();
        });
      });
    }());

    // Slick Slider

    if ($("#image-slider").length) {
      $('#image-slider').slick({
          infinite: true,
          autoplay: true,
          speed: 300,
          slidesToShow: 4,
          slidesToScroll: 1,
          arrows: false,
          dots: false,
          responsive: [
              {
                breakpoint: 1000,
                settings: {
                  infinite: true,
                  slidesToShow: 3,
                }
                
              },
              {
                breakpoint: 768,
                settings: {
                  infinite: true,
                  speed: 300,
                  slidesToShow: 2,
      
                }
                
              },
              {
                breakpoint: 1057,
                settings: {
                  arrows: true,
                }
                
              },
  
              {
                breakpoint: 500,
                settings: {
            
                  slidesToShow:  1
          
                }
                
              }
             
              // You can unslick at a given breakpoint now by adding:
              // settings: "unslick"
              // instead of a settings object
            ]
      });
    }

 

});


 jQuery(document).ready(function ($) {
  const modalElement = $('#cookieBanner');
  const closeButton = modalElement.find('[data-bs-dismiss="modal"]');

  // Check if the modal has already been shown
  if (!localStorage.getItem('cookieBannerShown')) {
    console.log('Showing the modal for the first time.');
      // Show the modal manually
      modalElement.css('display', 'block').addClass('show');

      // Set a flag to indicate the modal has been shown
      localStorage.setItem('cookieBannerShown', 'true');
  }

  // Handle the close button click
  closeButton.on('click', function () {
      modalElement.css('display', 'none').removeClass('show');
  });
});