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

  <div class="shop-products py-5">
    <?php if (empty($rows)): ?>
      <div class="container not-found">
        <div class="row">
          <div class="col-12 text-center">
            <h1>Không tìm thấy nội dung bạn yêu cầu</h1>
            <p>Không tìm thấy <b>"<?php echo isset($q) ? $q : ''; ?>"</b>. Vui lòng kiểm tra chính tả, sử dụng các từ tổng quát hơn và thử lại!</p>
            <a href="<?php echo base_url(); ?>" class="btn btn-outline-dark mt-4">Về trang chủ</a>
          </div>
        </div>
      </div>
    <?php else: ?>
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-4">
            <p>Kết quả tìm kiếm cho <b>"<?php echo isset($q) ? $q : ''; ?>"</b></p>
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

          <?php if (isset($pagination) && $pagination != ''): ?>
            <div class="col-12">

              <?php echo $pagination; ?>

            </div>
          <?php endif; ?>
          <!-- End pagination -->
        </div>
      </div>
    <?php endif; ?>
  </div>
  <!-- End shop products -->
</main>