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


  <div class="contact py-5">
    <div class="container">
      <?php if (isset($iframe_map)): ?>
        <div class="row map">
          <div class="col-12">
            <?php echo $iframe_map; ?>
            <div class="location-icon">
              <i class="fas fa-map-marker-alt"></i>
            </div>
          </div>
        </div>
        <!-- End map -->
      <?php endif; ?>

      <div class="row contact-container mt-3 py-5">
        <div class="col-lg-6 pr-3 pr-lg-5">
          <div class="contact-info">
            <h2>Liên Hệ Chúng Tôi Qua:</h2>
            <ul class="contact-info-list mt-4">

              <?php if (!empty($info_address_none['title']) && !empty($info_address_none['content'])): ?>
                <li>
                  <div class="contact-info-icon">
                    <span class="ti-location-pin"></span>
                  </div>
                  <div class="contact-info-box">
                    <p class="contact-info-label"><?php echo $info_address_none['title']; ?></p>
                    <p class="contact-info-content"><?php echo $info_address_none['content']; ?></p>
                  </div>
                </li>
              <?php endif; ?>

              <?php if (!empty($info_hotline_none['title']) && !empty($info_hotline_none['content'])): ?>
                <li>
                  <div class="contact-info-icon">
                    <span class="ti-mobile"></span>
                  </div>
                  <div class="contact-info-box">
                    <p class="contact-info-label"><?php echo $info_hotline_none['title']; ?></p>
                    <p class="contact-info-content"><?php echo $info_hotline_none['content']; ?></p>
                  </div>
                </li>
              <?php endif; ?>

              <?php if (!empty($info_email_none['title']) && !empty($info_email_none['content'])): ?>
                <li>
                  <div class="contact-info-icon">
                    <span class="ti-email"></span>
                  </div>
                  <div class="contact-info-box">
                    <p class="contact-info-label"><?php echo $info_email_none['title']; ?></p>
                    <p class="contact-info-content"><?php echo $info_email_none['content']; ?></p>
                  </div>
                </li>
              <?php endif; ?>

            </ul>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="leave-comment mt-5 mt-lg-0">
            <h2>Để Lại Lời Nhắn</h2>
            <p>Nhân viên của chúng tôi sẽ phản hồi lại lời nhắn của bạn.</p>

            <?php $this->load->view('layout/notify'); ?>

            <form action="<?php echo site_url('lien-he') ?>" method="post" class="mt-4 contact-form">
              <div class="row">
                <div class="col-lg-6">
                  <input type="text" name="full_name" placeholder="Họ tên của bạn">
                </div>
                <div class="col-lg-6 mt-3 mt-lg-0">
                  <input type="text" name="email" placeholder="Email của bạn">
                </div>
              </div>
              <div class="row mt-4">
                <div class="col-12">
                  <textarea name="message" placeholder="Lời nhắn của bạn" rows="6"></textarea>
                  <button class="btn btn-secondary px-4 py-2 mt-2">Gửi đi</button>
                </div>
              </div>
              <input type="hidden" value="none" name="phone">
              <input type="hidden" value="NULL" name="subject">
              <input type="hidden" value="NULL" name="address">
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>