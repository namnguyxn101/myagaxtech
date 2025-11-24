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

  <?php
  $current_user_level = get_current_user_level();
  $user_level_percent = get_user_level_percent($current_user_level);
  $product_code = $row['product_code'];
  $data_price = $row['product_price'];
  $data_sales_price = get_promotion_price($row['product_price'], $row['product_sales_price']);
  if ($user_level_percent > 0) {
    $data_price = get_discount_price_by_percent($data_price, $user_level_percent);
    $data_sales_price = get_discount_price_by_percent($data_sales_price, $user_level_percent);
  }
  $stock_status = isset($row['stock_status']) ? $this->config->item('stock_status')[$row['stock_status']] : '';
  ?>

  <div class="single-product py-3 py-lg-5">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <div class="product-image-zoom">
            <img class="product-big-image" src="<?php echo get_media('shops', $row['homeimgfile'], 'no-image.png') ?>" alt="">
            <div class="zoom-icon">
              <span class="ti-zoom-in"></span>
            </div>
          </div>
          <div class="product-thumbs">
            <div class="product-thumbs-track ps-slider owl-carousel">
              <?php if (!empty($row['options'])): ?>
                <div class="product-thumb-item" data-imgbigurl="<?php echo get_media('shops', $row['homeimgfile'], 'no-image.png') ?>">
                  <img src="<?php echo get_media('shops', $row['homeimgfile'], 'no-image.png') ?>" alt="">
                </div>
                <?php foreach ($row['options'] as $value): ?>
                  <div class="product-thumb-item" data-imgbigurl="<?php echo get_media('shops', $value['image'], 'no-image.png') ?>">
                    <img src="<?php echo get_media('shops', $value['image'], 'no-image.png') ?>" alt="">
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <div class="col-lg-6 mt-4 mt-lg-0">
          <p class="product-name"><?php echo $row['title']; ?></p>
          <?php if ($stock_status == "Hết hàng"): ?>
            <p class="stock-status"><?php echo $stock_status; ?></p>
          <?php endif; ?>
          <form action="#" id="f-add-to-cart" method="get" role="form">
            <?php if ($data_sales_price != 0 && $stock_status != "Hết hàng"): ?>
              <input type="hidden" name="product_id" id="product_id"
                value="<?php echo $row['id']; ?>" />
              <?php if (isset($get['param']) && trim($get['param']) != ''): ?>
                <input type="hidden" name="param" value="<?php echo $get['param']; ?>">
              <?php endif; ?>
              <?php if (isset($get['access']) && trim($get['access']) != ''): ?>
                <input type="hidden" name="access" value="<?php echo $get['access']; ?>">
              <?php endif; ?>
              <div class="quantity">
                <p class="quantity-head">Số lượng</p>
                <div class="quantity-body">
                  <button type="button" class="decrease-btn">
                    <span class="ti-minus"></span>
                  </button>
                  <input type="number" class="no-spinner quality-input" name="qty" id="" value="1" min="1">
                  <button type="button" class="increase-btn">
                    <span class="ti-plus"></span>
                  </button>
                </div>
              </div>
              <div class="add-cart-box">
                <button class="primary-btn pd-cart add-cart" name="add" value="Mua hàng">
                  <span class="product-price"><?php echo formatRice($data_sales_price); ?>&nbsp;₫</span>
                  Thêm vào giỏ
                </button>
              </div>
            <?php else: ?>
              <p>Liên hệ</p>
            <?php endif; ?>
          </form>
          <div class="product-description custom-scrollbar">
            <?php echo filter_content($row['bodyhtml']); ?>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- End single product -->

  <?php echo isset($related_products) ? $related_products : ''; ?>
  <!-- End related products -->
</main>