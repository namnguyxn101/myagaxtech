<header>
  <div class="header-top">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center flex-wrap py-2">

        <div class="container-menu-btn">
          <button type="button" id="menu-open-btn">
            <span class="ti-menu"></span>
          </button>

          <div class="menu-overlay">
            <ul class="navbar-menu custom-scrollbar">

              <?php echo isset($html_menu_main_responsive) ? $html_menu_main_responsive : ''; ?>

            </ul>

            <button type="button" id="menu-close-btn">
              <span class="ti-close"></span>
            </button>
          </div>
        </div>

        <div class="container-left">
          <form action="<?php echo base_url('search'); ?>" id="search" class="" autocomplete="off">
            <input type="text" name="q" placeholder="Bạn đang tìm gì ...">
            <button class="search-btn">
              <span class="ti-search"></span>
            </button>
            <button class="search-close-btn" type="button">
              <span class="ti-close"></span>
            </button>
          </form>
        </div>
        <!-- End container left -->

        <div class="container-center">
          <a href="<?php echo base_url(); ?>" class="logo">
            <img src="<?php echo get_media('logo', $site_logo); ?>" alt="logo" class="img-fluid">
          </a>
        </div>
        <!-- End container center -->

        <div class="container-right">
          <div class="popup-cart">
            <a href="javascript:void(0)" class="cart-btn">
              <span class="ti-bag"></span>
            </a>

            <div class="mini-cart">
              <?php $this->load->view('partial/mini-cart'); ?>
            </div>

          </div>
        </div>
        <!-- End container right -->
      </div>
    </div>
  </div>

  <div class="header-bottom">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-12">
          <ul class="navbar-menu">
            <?php echo isset($html_menu_main) ? $html_menu_main : ''; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>

</header>