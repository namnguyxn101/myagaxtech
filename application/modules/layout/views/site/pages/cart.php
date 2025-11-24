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

  <div class="cart py-5">
    <div class="container">
      <?php if ($this->cart->contents()):
        $cart = $this->cart->contents();
        $count = count($cart);
      ?>
        <form action="<?php echo base_url('cap-nhat-gio-hang'); ?>" method="post">
          <div class="row">
            <div class="col-lg-8">
              <div class="cart-box">
                <div class="cart-title">
                  <h4>Giỏ hàng:</h4>
                  <p class="total-item"><?php echo $count; ?> Sản phẩm</p>
                </div>
                <div class="cart-wrap">
                  <ul class="items-list">
                    <?php foreach ($cart as $items): ?>

                      <input type="hidden" name="rowid[]" id="rowid" value="<?php echo $items['rowid']; ?>" />
                      <li class="item-info">
                        <a href="<?php echo $items['url']; ?>" class="item-thumb">
                          <img src="<?php echo $items['img']; ?>" alt="">
                        </a>
                        <div class="group-item-option">
                          <a href="<?php echo $items['url']; ?>" class="item-name">
                            <?php echo $items['name']; ?>
                          </a>
                          <p class="item-price"><?php echo formatRice($items['price']); ?>&nbsp;₫</p>
                        </div>
                        <div class="quantity-area">
                          <button type="button" class="decrease-btn" data-rowid="<?php echo $items['rowid']; ?>">
                            <span class="ti-minus"></span>
                          </button>
                          <input type="number" class="no-spinner quantity-input"
                            name="quantity[]" id="" data-rowid="<?php echo $items['rowid']; ?>"
                            value="<?php echo $items['qty']; ?>" step="1" min="1">
                          <button type="button" class="increase-btn" data-rowid="<?php echo $items['rowid']; ?>">
                            <span class="ti-plus"></span>
                          </button>
                        </div>
                        <p class="item-total-price"><?php echo formatRice($items['subtotal']); ?>&nbsp;₫</p>
                        <a href="<?php echo site_url('xoa-san-pham-gio-hang?rowid=' . $items['rowid']); ?>"
                          class="delete-item-btn" onclick="return confirm('Bạn có muốn xóa sản phẩm này khỏi giỏ hàng?')">
                          <span class="ti-trash"></span>
                        </a>
                      </li>

                    <?php endforeach; ?>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="checkout-box mt-5 mt-lg-0">
                <div class="checkout-title">
                  <h4>Thông tin đơn hàng</h4>
                </div>
                <div class="order-checkout-wrap">
                  <p class="order-total-amount">
                    Tổng tiền:
                    <span><?php echo formatRice($this->cart->total()); ?>&nbsp;₫</span>
                  </p>
                  <button class="cart-update-btn">Cập nhật giỏ hàng</button>
                  <a href="<?php echo site_url('thanh-toan'); ?>" class="checkout-btn">Tiến hành thanh toán</a>
                </div>
              </div>
            </div>
          </div>
        </form>
      <?php else: ?>
        <h2 class="text-center">GIỎ HÀNG ĐANG TRỐNG</h2>
      <?php endif; ?>
    </div>
  </div>
</main>