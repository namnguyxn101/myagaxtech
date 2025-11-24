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
  $cart_total = $this->cart->total();
  ?>

  <div class="checkout py-5">
    <div class="container">
      <form action="<?php echo current_url(); ?>" id="f-checkout" method="post">
        <div class="row">
          <div class="col-lg-7">
            <div class="order-info">
              <h4>Chi Tiết Đơn</h4>
              <p class="mb-3">Chúng tôi cam kết bảo mật thông tin thanh toán của quý khách</p>
              <div class="row">
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="address_full_name">Họ và tên <abbr class="required" title="Bắt buộc"><span>*</span></abbr></label>
                    <input type="text" class="form-control" id="address_full_name" name="address_full_name" value="" required placeholder="Họ và tên">
                  </div>
                  <div class="form-group">
                    <label for="email">Email <abbr class="required" title="Bắt buộc"><span>*</span></abbr></label>
                    <input type="email" class="form-control" id="email" name="email" value="" required placeholder="Địa chỉ Email">
                  </div>
                  <div class="form-group">
                    <label for="address_phone">Số điện thoại <abbr class="required" title="Bắt buộc"><span>*</span></abbr></label>
                    <input type="text" class="form-control" id="address_phone" name="address_phone" value="" required placeholder="Số điện thoại">
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="el-province-shipping">Tỉnh / thành phố <abbr class="required" title="Bắt buộc"><span>*</span></abbr></label>
                    <select class="address-shipping-select" name="province_id" id="el-province-shipping">
                      <option value="0">-- Chọn tỉnh/thành phố --</option>
                      <?php echo display_option_select($provinces, 'pId', 'pNameVi', 0); ?>
                    </select>
                  </div>
                  <div class="form-group">
                    <label for="el-district-shipping">Quận / huyện <abbr class="required" title="Bắt buộc"><span>*</span></abbr></label>
                    <select class="address-shipping-select" name="district_id" id="el-district-shipping">
                      <option value="0">-- Chọn quận/huyện --</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label for="el-commune-shipping">Phường / xã <abbr class="required" title="Bắt buộc"><span>*</span></abbr></label>
                    <select class="address-shipping-select" name="commune_id" id="el-commune-shipping">
                      <option value="0">-- Chọn phường / xã --</option>
                    </select>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-group">
                    <label for="place_of_receipt">Số nhà, tên đường <abbr class="required" title="Bắt buộc"><span>*</span></abbr></label>
                    <input type="text" class="form-control" id="place_of_receipt" name="place_of_receipt" value="" required placeholder="Địa chỉ giao hàng (số nhà, tên đường)">
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-12">
                  <div class="form-group">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="el-checkout-with-other-info" name="is_checkout_with_other_info" value="1">
                      <label class="form-check-label" for="el-checkout-with-other-info" style="cursor: pointer;">
                        Thông tin thanh toán khác với thông tin giao hàng
                      </label>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-12">
                  <h4 class="title container-checkout-with-other-info d-none">Thông Tin Thanh Toán</h4>
                  <div class="row container-checkout-with-other-info d-none">
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label>Họ và tên <abbr class="required" title="Bắt buộc"><span>*</span></abbr></label>
                        <input type="text" class="form-control" name="full_name" value="<?php echo isset($user['full_name']) ? $user['full_name'] : ''; ?>" placeholder="Họ và tên" size="35">
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label>Số điện thoại <abbr class="required" title="Bắt buộc"><span>*</span></abbr></label>
                        <input type="text" class="form-control" name="phone" value="<?php echo isset($user['phone']) ? $user['phone'] : ''; ?>" placeholder="Số điện thoại" size="35">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-12">
                  <h4>Thông Tin Thêm</h4>
                  <div class="py-3 border-top border-secondary">
                    <label for="">Ghi chú đơn hàng</label>
                    <textarea class="form-control" placeholder="Ghi chú đơn hàng" name="order_note"
                      rows="3"></textarea>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-5 mt-5 mt-lg-0">

            <div class="order-detail">
              <h4 class="mb-3">Đơn Hàng Của Bạn</h4>
              <div class="order-items-wrap">
                <div class="order-items-head">
                  <h5>Sản phẩm</h5>
                  <!-- <h5>Giá</h5> -->
                </div>
                <div class="order-items-body">
                  <ul class="order-items">
                    <?php if ($this->cart->contents()): ?>
                      <?php foreach ($this->cart->contents() as $items): ?>
                        <li title="<?php echo $items['name']; ?>" class="order-item">
                          <a href="<?php echo $items['url']; ?>">
                            <?php echo word_limiter($items['name'], 4); ?> <strong>x <?php echo $items['qty']; ?></strong>
                          </a>
                          <span><?php echo formatRice($items['subtotal']); ?>&nbsp;₫</span>
                        </li>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </ul>
                </div>
              </div>

              <div class="order-total">
                <ul>
                  <li class="price-item">
                    <span class="font-weight-bold">Tạm tính</span>
                    <span><?php echo formatRice($cart_total); ?>&nbsp;₫</span></span>
                  </li>
                  <li class="price-item">
                    <span class="font-weight-bold">Phí vận chuyển</span>
                    <span class="fee-value"><?php echo $fee > 0 ? formatRice($fee) . ' ₫' : 'Miễn phí'; ?></span>
                  </li>
                  <li class="price-item">
                    <span class="font-weight-bold">Thành tiền</span>
                    <span class="total-value"><?php echo formatRice($cart_total + $fee); ?>&nbsp;₫</span>
                  </li>
                </ul>
              </div>

              <?php $forms_of_payment = $this->config->item('forms_of_payment'); ?>
              <?php if (is_array($forms_of_payment) && !empty($forms_of_payment)): ?>
                <div class="payment-check mt-4">
                  <h5>Chọn hình thức thanh toán</h5>
                  <ul class="list-unstyled">
                    <?php $i = 0;
                    foreach ($forms_of_payment as $key => $payment): ?>
                      <?php if (!empty(array_filter($payment))): $i++; ?>
                        <li class="mb-3">
                          <input id="payment-method-<?php echo $key; ?>" type="radio"
                            value="<?php echo $key; ?>" name="forms_of_payment"
                            <?php echo $i == 1 ? ' checked="checked"' : ''; ?>>
                          <label for="payment-method-<?php echo $key; ?>" class="ml-2 mb-0">
                            <?php echo $payment['title']; ?>
                          </label>
                          <p class="payment-content" id="payment-<?php echo $key; ?>">
                            <?php echo $payment['info']; ?>
                          </p>
                        </li>
                      <?php endif; ?>
                    <?php endforeach; ?>
                  </ul>
                </div>
              <?php endif; ?>

              <div class="checkout-btn">
                <button type="submit" class="site-btn place-btn">Đặt hàng</button>
              </div>

            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</main>