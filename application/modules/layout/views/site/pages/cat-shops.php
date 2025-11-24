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
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-4">
          <h5 class="pl-3 font-weight-normal"><?php echo $row['name']; ?></h5>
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

        <div class="col-12">

          <?php echo $pagination; ?>

        </div>
        <!-- End pagination -->
      </div>
    </div>
  </div>
  <!-- End shop products -->
</main>