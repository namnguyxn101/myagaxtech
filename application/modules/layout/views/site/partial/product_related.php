<?php if (isset($data) && is_array($data) && !empty($data)): ?>
  <div class="related-products products-list mt-4">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <h2 class="text-center py-3">Sản Phẩm Liên Quan</h2>
        </div>
      </div>
      <div class="row related-products-slider">

        <?php
        $current_user_level = get_current_user_level();
        $user_level_percent = get_user_level_percent($current_user_level);
        foreach ($data as $value):
          $data_params = (isset($value['params']) && trim($value['params']) != '') ? $value['params'] : '';
          $data_id = $value['id'];
          $data_title = word_limiter($value['title'], 4);
          $data_hometext = word_limiter($value['hometext'], 16);
          $data_link = site_url($this->config->item('url_shops_rows') . '/' . $value['cat_alias'] . '/' . $value['alias'] . '-' . $data_id) . $data_params;
          $data_image = array(
            'src' => get_media('shops', $value['homeimgfile'], 'no-image.png', '480x480x1'),
            'alt' => ''
          );
          $data_cat_name = word_limiter($value['cat_name'], 4);
          $data_price = $value['product_price'];
          $data_sales_price = get_product_discounts($value['product_price'], $value['product_sales_price']);
          if ($user_level_percent > 0) {
            $data_price = get_discount_price_by_percent($data_price, $user_level_percent);
            $data_sales_price = get_discount_price_by_percent($data_sales_price, $user_level_percent);
          }
          $data_is_new = ($value['is_new'] == 1) ? TRUE : FALSE;
        ?>

          <div class="col-12">
            <div class="product-item mb-1">
              <a href="<?php echo $data_link; ?>" class="d-block product-thumb">
                <img src="<?php echo $data_image['src']; ?>" alt="">
              </a>
              <div class="py-3 px-2">
                <a href="<?php echo $data_link; ?>" title="<?php echo $value['title']; ?>" class="product-name"><?php echo $data_title; ?></a>
                <p class="product-price">
                  <?php if ($data_sales_price != 0): ?>
                    <?php echo formatRice($data_sales_price); ?>&nbsp;₫
                    <?php if ($data_sales_price != $data_price): ?>
                      <span><?php echo formatRice($data_price); ?>&nbsp;₫</span>
                    <?php endif; ?>
                  <?php else: ?>
                    Liên hệ
                  <?php endif; ?>
                </p>
              </div>
            </div>
          </div>

        <?php endforeach; ?>

      </div>
    </div>
  </div>
<?php endif; ?>