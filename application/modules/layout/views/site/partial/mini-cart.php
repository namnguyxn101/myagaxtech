<?php $count = count($this->cart->contents()); ?>

<?php if ($count > 0): ?>
<span class="num-cart"><?php echo $count; ?></span>
<?php endif; ?>

<div class="popup-cart-box">
  <?php if ($this->cart->contents()): ?>
    <ul class="cart-product-list custom-scrollbar">
      <?php foreach ($this->cart->contents() as $items): ?>
        <li>
          <div class="row no-gutters">

            <div class="col-3">
              <a href="<?php echo $items['url']; ?>" class="d-block">
                <img src="<?php echo $items['img']; ?>" alt="" class="img-fluid">
              </a>
            </div>

            <div class="col-7 px-3">
              <a href="<?php echo $items['url']; ?>" class="product-name"><?php echo $items['name']; ?></a>
              <div class="d-flex align-items-center flex-wrap mt-2">
                <input data-rowid="<?php echo $items['rowid']; ?>" 
                type="number" class="no-spinner product-quantity mini-cart-qty" 
                value="<?php echo $items['qty']; ?>" min="1" max="10">
                <p class="product-price"><?php echo formatRice($items['price']); ?>&nbsp;₫</p>
              </div>
            </div>

            <div class="col-2">
              <button data-rowid="<?php echo $items['rowid']; ?>" type="button" class="btn btn-outline-danger mini-cart-remove-item">
                <span class="ti-trash"></span>
              </button>
            </div>

          </div>
        </li>
      <?php endforeach; ?>
    </ul>
    <!-- End cart product list -->

    <div class="container mt-3">
      <div class="d-flex justify-content-between">
        <p class="cart-total-title">Thành tiền</p>
        <p class="cart-total-content"><?php echo formatRice($this->cart->total()); ?>&nbsp;₫</p>
      </div>
    </div>

    <div class="container mt-3 cart-box-action">
      <div class="row">
        <div class="col-md-6">
          <a href="<?php echo site_url('thanh-toan'); ?>" class="btn btn-outline-secondary mb-2 mb-md-0">Thanh toán</a>
        </div>
        <div class="col-md-6">
          <a href="<?php echo site_url('gio-hang'); ?>" class="btn btn-secondary">Đến giỏ hàng</a>
        </div>
      </div>
    </div>
  <?php else: ?>
    <p class="text-center">Giỏ hàng đang trống</p>
  <?php endif; ?>
</div>
<!-- End popup-cart-box -->