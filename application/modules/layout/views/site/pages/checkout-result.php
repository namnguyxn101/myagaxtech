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

  <div class="checkout py-5">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <h2 class="text-center mb-5">KẾT QUẢ THANH TOÁN</h2>
        </div>
      </div>

      <div class="row">
        <div class="col-lg-7">
          <div class="order-info">
            <div class="row align-items-center">
              <div class="col-3 col-sm-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="72px" height="72px">
                  <g fill="none" stroke="#8EC343" stroke-width="2">
                    <circle cx="36" cy="36" r="35" style="stroke-dasharray:240px, 240px; stroke-dashoffset: 480px;"></circle>
                    <path d="M17.417,37.778l9.93,9.909l25.444-25.393" style="stroke-dasharray:50px, 50px; stroke-dashoffset: 0px;"></path>
                  </g>
                </svg>
              </div>
              <div class="col-9 col-sm-10">
                <h5>Cảm ơn bạn đã đặt hàng. Mã đơn hàng của bạn là <strong><?php echo isset($order['order_code']) ? $order['order_code'] : ''; ?></strong></h5>
              </div>
            </div>

            <div class="row mt-4">
              <div class="col-lg-6">
                <h4>Thông tin thanh toán</h4>
                <p><b>Họ tên</b> <?php echo isset($order['customer_full_name']) ? $order['customer_full_name'] : ''; ?></p>
                <p><b>Email:</b> <?php echo isset($order['order_email']) ? $order['order_email'] : ''; ?></p>
                <p><b>Điện thoại:</b> <?php echo isset($order['customer_phone']) ? $order['customer_phone'] : ''; ?></p>
              </div>
              <div class="col-lg-6 mt-4 mt-lg-0">
                <h4>Địa chỉ giao hàng</h4>
                <p><b>Họ tên:</b> <?php echo isset($order['order_full_name']) ? $order['order_full_name'] : ''; ?></p>
                <p><b>Địa chỉ:</b> <?php echo isset($order['order_address']) ? $order['order_address'] : ''; ?></p>
                <p><b>Điện thoại:</b> <?php echo isset($order['order_phone']) ? $order['order_phone'] : ''; ?></p>
              </div>
            </div>

            <div class="row mt-4">
              <div class="col-lg-6">
                <h4>Hình thức thanh toán</h4>
                <p><?php echo display_value_array($this->config->item($order['forms_of_payment'], 'forms_of_payment'), 'title'); ?></p>
                <p class="payment-content pl-0"><?php echo display_value_array($this->config->item($order['forms_of_payment'], 'forms_of_payment'), 'info'); ?></p>
              </div>
              <div class="col-lg-6 mt-4 mt-lg-0">
                <h4>Ngày đặt hàng</h4>
                <p><?php echo date('d/m/Y', $order['created']); ?> lúc <?php echo date('h:i A', $order['created']); ?></p>
              </div>
            </div>

            <?php if (isset($order['order_note']) && trim($order['order_note']) != ''): ?>
              <div class="row mt-3">
                <div class="col-12">
                  <h4>Ghi chú</h4>
                  <p><?php echo nl2br($order['order_note']); ?></p>
                </div>
              </div>
            <?php endif; ?>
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
                  <?php foreach ($products as $product): ?>
                    <li title="<?php echo $product['name']; ?>" class="order-item">
                      <a href="#">
                        <?php echo word_limiter($product['name'], 4); ?> <strong>x <?php echo $product['quantity']; ?></strong>
                      </a>
                      <span><?php echo formatRice($product['monetized']); ?>&nbsp;₫</span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </div>
            </div>

            <div class="order-total">
              <ul>
                <li class="price-item">
                  <span class="font-weight-bold">Tạm tính</span>
                  <span><?php echo formatRice($order['order_amount']); ?>&nbsp;₫</span></span>
                </li>
                <li class="price-item">
                  <span class="font-weight-bold">Phí vận chuyển</span>
                  <span class="fee-value"><?php echo $order['order_shipping'] > 0 ? formatRice($order['order_shipping']) . '&nbsp;₫' : 'Miễn phí'; ?></span>
                </li>
                <li class="price-item">
                  <span class="font-weight-bold">Thành tiền</span>
                  <span class="total-value"><?php echo formatRice($order['order_monetized']); ?>&nbsp;₫</span>
                </li>
              </ul>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</main>