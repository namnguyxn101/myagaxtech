// Xử lý pre loader
$(window).on('load', function () {
  $(".loader").fadeOut();
  $("#preloder").delay(200).fadeOut("slow");
});


// Xử lý nút search
$("#search .search-btn").click(function (e) {
  var searchBtn = $(this);
  var searchForm = searchBtn.parent();

  if (!searchForm.hasClass('open')) {
    e.preventDefault();
  }

  searchForm.addClass('open');
});


// Xử lý tắt thanh search
$("#search .search-close-btn").click(function () {
  var searchBtn = $(this);
  var searchForm = searchBtn.parent();

  searchForm.removeClass('open');
});

function searchResponsive() {
  if ($(window).width() < 768) {
    $("#search").addClass('open');
  }
  else {
    $("#search").removeClass('open');
  }
}

searchResponsive();


// Xử lý nút bật navbar menu trên mobile
$("#menu-open-btn").click(function () {
  $(".container-menu-btn .navbar-menu").removeAttr('style');
  $(".menu-overlay").addClass('open');
});


// Xử lý nút tắt navbar menu trên mobile
$("#menu-close-btn").click(function () {
  $(".menu-overlay").removeClass('open');
  $(".container-menu-btn .navbar-menu").css('transition', 'all 0.2s linear');
  $(".container-menu-btn .sub-navbar-menu").stop(true, true).slideUp(500);
  $(".container-menu-btn .navbar-menu-title").removeClass('open');
});


// Xử lý toggle cho các sub navbar menu
$(".container-menu-btn .navbar-menu-title").click(function () {
  var $this = $(this);
  var allNavBarMenuTitleLevel1 = $(".container-menu-btn .navbar-menu > li").children(".navbar-menu-title");
  var allSubNavBarMenuLevel1 = allNavBarMenuTitleLevel1.next(".sub-navbar-menu");
  var allSubNavBarMenuLevel2 = $(".container-menu-btn .sub-navbar-menu[level='2']");
  var allNavBarMenuTitleLevel2 = allSubNavBarMenuLevel2.prev(".navbar-menu-title");

  var thisSubNavBarMenu = $this.next(".sub-navbar-menu");

  if (!thisSubNavBarMenu.is(':visible')) {
    if (thisSubNavBarMenu.attr('level') == "1") {
      allSubNavBarMenuLevel1.stop(true, true).slideUp(500);
      allNavBarMenuTitleLevel1.removeClass('open');
      allSubNavBarMenuLevel2.stop(true, true).slideUp(500);
      allNavBarMenuTitleLevel2.removeClass('open');
    }

    thisSubNavBarMenu.stop(true, true).slideDown(500);
    $this.addClass('open');
  }
  else {
    if (thisSubNavBarMenu.attr('level') == "1") {
      allSubNavBarMenuLevel2.stop(true, true).slideUp(500);
      allNavBarMenuTitleLevel2.removeClass('open');
    }

    thisSubNavBarMenu.stop(true, true).slideUp(500);
    $this.removeClass('open');
  }
});


// Khi vị trí cuộn lớn hơn 400px hiển thị nút về đầu trang
$(window).scroll(function () {
  if ($(this).scrollTop() > 400) {
    $("#back-to-top").fadeIn(400);
    $("#back-to-top").css('display', 'flex');
  }
  else {
    $("#back-to-top").fadeOut(400, 'swing', function () {
      $("#back-to-top").removeAttr('style');
    });
  }
});


// Xử lý nút về đầu trang
$("#back-to-top").click(function () {
  $('html, body').animate({
    scrollTop: 0
  }, 1000);
});


// Slideshow cho banner ở trang chủ
$(".banner-slider").slick({
  slidesToShow: 1,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 4000,
  arrows: false,
  dots: true,
  responsive: [
    {
      breakpoint: 1024,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
      },
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
      },
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
      }
    }
  ],
});


// Nice select cho nút chọn sắp xếp, hiển thị
$(".sort-select, .show-select").niceSelect();


// slideshow ảnh sản phẩm trong chi tiết sp
$(".ps-slider").owlCarousel({
  loop: false,
  margin: 10,
  nav: true,
  items: 3,
  dots: false,
  navText: ['<i class="fa fa-angle-left"></i>', '<i class="fa fa-angle-right"></i>'],
  smartSpeed: 1200,
  autoHeight: false,
  autoplay: true,
});


// Xử lý click chọn xem ảnh
$('.product-thumbs-track .product-thumb-item').on('click', function () {
  $('.product-thumbs-track .product-thumb-item').removeClass('active');
  $(this).addClass('active');
  var imgurl = $(this).data('imgbigurl');
  var bigImg = $('.product-big-image').attr('src');
  if (imgurl != bigImg) {
    $('.product-big-image').attr({ src: imgurl });
    $('.zoomImg').attr({ src: imgurl });
  }
});


// Phóng to ảnh sản phẩm
if ($(window).width() >= 768) {
  $(".product-image-zoom").zoom({ on:'grab' });
}



// Slideshow cho sản phẩm liên quan
$(".related-products-slider").slick({
  slidesToShow: 4,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 5000,
  infinite: false,
  responsive: [
    {
      breakpoint: 1234,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 1,
        autoplaySpeed: 5000,
        arrows: false
      },
    },
    {
      breakpoint: 1000,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,
        autoplaySpeed: 5000,
        arrows: false
      }
    },
    {
      breakpoint: 640,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplaySpeed: 5000,
        arrows: false
      }
    }
  ]
});


// Xử lý nút tăng giảm ở chi tiết sản phẩm
$("#f-add-to-cart .decrease-btn").on("click", function () {
  $number = $("#f-add-to-cart .quality-input").val();
  if ($number > 1) {
    --$number;
  }
  $("#f-add-to-cart .quality-input").val($number);
});

$("#f-add-to-cart .increase-btn").on("click", function () {
  $number = $("#f-add-to-cart .quality-input").val();
  if ($number < 99) {
    ++$number;
  }
  $("#f-add-to-cart .quality-input").val($number);
});

$(".related-posts-slider").slick({
  slidesToShow: 3,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 5000,
  responsive: [
    {
      breakpoint: 1234,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,
        autoplaySpeed: 5000,
        arrows: false
      },
    },
    {
      breakpoint: 768,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplaySpeed: 5000,
        arrows: false
      }
    }
  ]
});


$(".cart .item-info .decrease-btn").click(function () {
  $this = $(this);
  $number = $this.parent().find(".quantity-input").val();

  if ($number > 1) {
    --$number;
  }
  $this.parent().find(".quantity-input").val($number);
});


$(".cart .item-info .increase-btn").click(function () {
  $this = $(this);
  $number = $this.parent().find(".quantity-input").val();

  if ($number < 99) {
    ++$number;
  }
  $this.parent().find(".quantity-input").val($number);
});



$(".shop-categories-slider").slick({
  slidesToShow: 4,
  slidesToScroll: 2,
  autoplay: true,
  autoplaySpeed: 5000,
  infinite: false,
  responsive: [
    {
      breakpoint: 1200,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 1,
        autoplaySpeed: 5000,
        arrows: false
      },
    },
    {
      breakpoint: 991,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,
        autoplaySpeed: 5000,
        arrows: false
      }
    }
  ]
});


$('.cart-wrap .minus-btn').on("click", function() {
  $id = $(this).attr("data-rowid");
  $val = $(`.cart-wrap .quantity-input[data-rowid="${$id}"]`).val();
  if ($val > 1) {
      $val--;
  }
  $(`.cart-wrap .quantity-input[data-rowid="${$id}"]`).val($val);
})
$('.cart-wrap .plus-btn').on("click", function() {
  $id = $(this).attr("data-rowid");
  $val = $(`.cart-wrap .quantity-input[data-rowid="${$id}"]`).val();
  if ($val < 99) {
      $val++;
  }
  $(`.cart-wrap .quantity-input[data-rowid="${$id}"]`).val($val);
})


// Nice select cho địa chỉ ở trang checkout
$("#el-province-shipping, #el-district-shipping, #el-commune-shipping").niceSelect();


$(window).resize(function () {
  searchResponsive();
});
