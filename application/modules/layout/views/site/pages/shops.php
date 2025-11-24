<main>
  <div class="breadcrumb mb-0">
    <div class="container">
      <div class="row">
        <div class="col-12">

          <?php $this->load->view('breadcrumb'); ?>

        </div>
      </div>
    </div>
  </div>
  <!-- End breadcrumb -->

  <?php if (isset($product_categories) && is_array($product_categories) && !empty($product_categories)): ?>
    <div class="shop-categories">
      <div class="container">

        <div class="row">
          <div class="col-12">
            <h3 class="text-center py-4">Sản phẩm</h3>
          </div>
        </div>
        
        <div class="row shop-categories-slider mt-4">

          <?php foreach ($product_categories as $value): ?>
            <div class="col-12">
              <div class="shop-categories-item">
                <a href="<?php echo $value['lurl']; ?>" class="category-thumb">
                  <img src="<?php echo get_media('shops_cat', $value['image'], 'no-image.png', '480x480x1') ?>" alt="">
                </a>
                <a href="<?php echo $value['lurl']; ?>" class="category-name" title="<?php echo $value['lname']; ?>"><?php echo word_limiter($value['lname'], 5); ?></a>
              </div>
            </div>
          <?php endforeach; ?>

        </div>
      </div>
    </div>
  <?php endif; ?>

  <div class="shop-products py-5">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-4">
          <h5>Sản phẩm</h5>
        </div>
        <div class="col-lg-5 mt-3 mt-lg-0">
          <div class="select-action">
            <select name="" id="filter-sort" class="sort-select">
              <?php echo get_option_select($this->config->item('sort', 'filter_shops'), isset($get['sort']) ? $get['sort'] : ''); ?>
            </select>
            <select name="" id="per-page-by" class="show-select">
              <?php echo get_option_select($this->config->item('per_page', 'filter_shops'), isset($get['per_page']) ? $get['per_page'] : ''); ?>
            </select>
          </div>
        </div>
        <div class="col-lg-3 mt-3 mt-lg-0">
          <?php
          echo "<p>Hiển thị {$number_of_shown_products} / {$total} sản phẩm</p>"
          ?>
        </div>
      </div>
      <div class="row products-list mt-4 mt-lg-5">

        <?php echo isset($rows) ? $rows : ''; ?>

        <?php if (!empty($pagination) && isset($pagination)): ?>
          <div class="col-12">

            <?php echo $pagination; ?>

          </div>
          <!-- End pagination -->
        <?php endif; ?>
      </div>
    </div>
  </div>
  <!-- End shop products -->
</main>