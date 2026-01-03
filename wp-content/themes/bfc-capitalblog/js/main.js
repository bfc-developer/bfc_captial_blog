function bws_ready(callbackFunc) {
  if (document.readyState !== 'loading') {
    // Document is already ready, call the callback directly
    callbackFunc();
  } else if (document.addEventListener) {
    // All modern browsers to register DOMContentLoaded
    document.addEventListener('DOMContentLoaded', callbackFunc);
  } else {
    // Old IE browsers
    document.attachEvent('onreadystatechange', function() {
      if (document.readyState === 'complete') {
        callbackFunc();
      }
    });
  }
}

bws_ready(function() {

	// scroll to top button start
	var toTopBtn = document.getElementById('to-top-btn');
	function handleToTopBtn(){
		if( isScrollingUp ) {
			toTopBtn.classList.add('top-top-btn-active');
		} else {
			toTopBtn.classList.remove('top-top-btn-active');
		}
	}
	// scroll to top button end

	// detect scroll direction start
	var isScrollingUp = false,
		prevScroll = 0;
	function handleScrolling(){
		var currentScroll = window.pageYOffset || document.documentElement.scrollTop;
        if ( currentScroll > 100 && currentScroll < prevScroll ) {
            isScrollingUp = true;
            console.log('show')
        } else {
            isScrollingUp = false;
            console.log('hide')
        }
        prevScroll = currentScroll;
        handleToTopBtn()
	}
    window.addEventListener('scroll', handleScrolling);
	// detect scroll direction end








});



$(".counter").each(function () {
  var $this = $(this),
    countTo = $this.attr("data-countto");
  countDuration = parseInt($this.attr("data-duration"));
  $({ counter: $this.text() }).animate(
    {
      counter: countTo
    },
    {
      duration: countDuration,
      easing: "linear",
      step: function () {
        $this.text(Math.floor(this.counter));
      },
      complete: function () {
        $this.text(this.counter);
      }
    }
  );
});

$(window).scroll(function() {    
  var scroll = $(window).scrollTop();    
  if (scroll <= 30) {
    $(".header-shrink").removeClass("header-shrink").addClass("custom-shadow");
  }else{

    $(".custom-shadow").removeClass("custom-shadow").addClass("header-shrink");
  }
});

$('.featured-book').owlCarousel({
    loop:true,
    margin:20,
    nav:false,
    dots:true,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:2
        },
        1000:{
            items:2
        }
    }
})

$('.featured-authors').owlCarousel({
    loop:true,
    margin:20,
    nav:true,
    dots:false,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:3
        },
        1000:{
            items:4
        }
    }
})


$('.bfc_publication_related_post').owlCarousel({
  loop:true,
  margin:20,
  nav:false,
  autoplay:true,
  responsive:{
      0:{
          items:1
      },
      600:{
          items:3
      },
      1000:{
          items:4
      }
  }
})



// var name = $("#author").val();
// var email = $("#email").val();
// var comment = $("#comment").val();

jQuery(document).ready(function () {

  $('#commentform').validate({
      rules: {
        author: {
              required: true,
          },
          email: {
              required: true,
              email: true,
          },
          comment: {
              required: true,
          },
          url:{
            required: false,
          },
      }
  });



    $('.socialgenericons.service a').live('click', function(){
  
        newwindow=window.open($(this).attr('href'),'','height=450,width=700');
  
        if (window.focus) {newwindow.focus()}
  
        return false;
  
    });
  


});




