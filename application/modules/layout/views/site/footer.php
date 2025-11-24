<footer>

  <div class="container py-5">
    <div class="row">
      <div class="col-md-6 col-lg-3">
        <div class="contact-info">
          <h4 class="contact-info-head">Thông Tin Liên Hệ</h4>
          <div class="contact-info-body my-3 mb-lg-0 mt-lg-4">
            <ul>
              <li>
                <?php echo isset($info_address_none['title']) ? $info_address_none['title'] : ''; ?>:
                <?php echo isset($info_address_none['content']) ? $info_address_none['content'] : ''; ?>
              </li>
              <?php if (isset($info_hotline_none['title']) && isset($info_hotline_none['content'])): ?>
                <li>
                  <?php echo $info_hotline_none['title']; ?>:
                  <a href="tel:+<?php echo $info_hotline_none['content']; ?>">
                    <?php echo $info_hotline_none['content']; ?>
                  </a>
                </li>
              <?php endif; ?>
              <?php if (isset($info_email_none['title']) && isset($info_email_none['content'])): ?>
              <li>
                <?php echo $info_email_none['title']; ?>:
                <a href="mailto:<?php echo $info_email_none['content'] ?>">
                  <?php echo $info_email_none['content'] ?>
                </a>
              </li>
              <?php endif; ?>
            </ul>
          </div>
        </div>
        <!-- End contact info body -->
      </div>
      <div class="col-md-6 col-lg-2">
        <div class="link-pages">
          <h4 class="link-pages-head">Liên Kết</h4>
          <div class="link-pages-body my-3 mb-lg-0 mt-lg-4">
            <ul>
              <?php echo isset($html_menu_link) ? $html_menu_link : ''; ?>
            </ul>
          </div>
          <!-- End link pages -->
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="policys">
          <h4 class="policys-head">Chính Sách</h4>
          <div class="policys-body my-3 mb-lg-0 mt-lg-4">
            <ul>
              <?php echo isset($html_menu_policy) ? $html_menu_policy : ''; ?>
            </ul>
          </div>
        </div>
        <!-- End policys -->
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="fanpage">
          <h4 class="fanpage-head">Fanpage</h4>
          <?php echo isset($fb_page) ? $fb_page : ''; ?>
          <ul class="social-media-list">
            <?php if (!empty($facebook_fanpage)): ?>
              <li>
                <a href="<?php echo $facebook_fanpage; ?>"><i class="fab fa-facebook"></i></a>
              </li>
            <?php endif; ?>
            <?php if (!empty($google_plus)): ?>
              <li>
                <a href="<?php echo $google_plus; ?>"><i class="fab fa-google-plus-g"></i></a>
              </li>
            <?php endif; ?>
            <?php if (!empty($skype_page)): ?>
              <li>
                <a href="<?php echo $skype_page; ?>"><i class="fab fa-skype"></i></a>
              </li>
            <?php endif; ?>
            <?php if (!empty($twitter_page)): ?>
              <li>
                <a href="<?php echo $twitter_page; ?>"><i class="fab fa-twitter"></i></a>
              </li>
            <?php endif; ?>
            <?php if (!empty($linkedin_page)): ?>
              <li>
                <a href="<?php echo $linkedin_page; ?>"><i class="fab fa-linkedin"></i></a>
              </li>
            <?php endif; ?>
            <?php if (!empty($instagram_page)): ?>
              <li>
                <a href="<?php echo $instagram_page; ?>"><i class="fab fa-instagram"></i></a>
              </li>
            <?php endif; ?>
            <?php if (!empty($youtube_page)): ?>
              <li>
                <a href="<?php echo $youtube_page; ?>"><i class="fab fa-youtube"></i></a>
              </li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
      <!-- End fanpage -->
    </div>
  </div>
  </div>
</footer>
<div class="copyright text-center text-dark bg-secondary px-4 py-2">
  &copy; 2025 My Aga - Vòng trầm hương thiên nhiên.
</div>

<a href="javascript:void(0)" id="back-to-top">
  <span class="ti-angle-double-up"></span>
</a>