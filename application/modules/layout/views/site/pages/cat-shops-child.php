<!-- Breadcrumb Section Begin -->
<div class="breacrumb-section mt-5" style="background: none !important;">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <?php $this->load->view('breadcrumb'); ?>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Section Begin -->

<!-- Product Shop Section Begin -->
<section class="product-shop spad">
    <div class="container">
        <div class="row">
            <?php $this->load->view('block-left-shop'); ?>
            <div class="col-lg-9 order-1 order-lg-2">
                <div class="product-show-option">
                    <div class="row">
                        <div class="col-lg-7 col-md-7">
                            <div class="select-option">
                                <select class="sorting" id="filter-sort">
                                    <?php echo get_option_select($this->config->item('sort', 'filter_shops'), isset($get['sort']) ? $get['sort'] : ''); ?>
                                </select>
                                <select class="p-show" id="per-page-by">
                                    <?php echo get_option_select($this->config->item('per_page', 'filter_shops'), isset($get['per_page']) ? $get['per_page'] : ''); ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-5 col-md-5 text-right">
                            <?php
                            echo "<p>Hiển thị {$number_of_shown_products} trên {$total} sản phẩm</p>"
                            ?>
                        </div>
                    </div>
                </div>
                <div class="product-list">
                    <div class="row">
                        <?php echo isset($rows) ? $rows : ''; ?>
                    </div>
                    <?php if (isset($pagination) && !empty($pagination)): ?>
                        <div class="row">
                            <div class="col-md-12">
                                <nav>
                                    <?php echo $pagination; ?>
                                </nav>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Product Shop Section End -->