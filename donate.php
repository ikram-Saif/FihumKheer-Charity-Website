<?php include 'head.php' ?>

<body>

  <!-- Preloader area start -->
  <div id="loading">
    <div id="loading-center">
      <div id="loading-center-absolute">
        <div class="loading-icon text-center d-flex flex-column align-items-center justify-content-center">
          <img class="loading-logo" src="assets/images/logo/logo-t.png" alt="icon">
        </div>
      </div>
    </div>
  </div>
  <!-- Preloader area end -->

  <!-- Header area start here -->
  <?php include 'header.php'; ?>
  <!-- Header area end here -->




  <main>
    <!-- Page banner area start here -->
    <section class="banner__inner-page bg-image pt-160 pb-160 bg-image"
      data-background="assets/images/banner/donate-banner3.jpg">
      <div class="container">
        <h2 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms" data-i18n="pages.donate">Donate</h2>
        <div class="breadcrumb-list wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
          <a href="index.php" data-i18n="pages.home">Home</a><i class="fa-regular fa-angles-right mx-2"></i>
          <span data-i18n="pages.donate">Donate</span>
        </div>
      </div>
    </section>
    <!-- Page banner area end here -->

    <!-- Blog single area start here -->
    <section class="blog-single-area pb-120">
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-12">

            <div class="blog-single__review shadow p-4 mt-60">
              <div class="donation-amount-area">

                <h3 class="mb-40" data-i18n="payment.title">Select payment Method</h3>
                <div class="payment-btns pb-40">
                  <button class="payment-btn active" data-bs-toggle="collapse" data-bs-target="#bank" role="button"
                    aria-expanded="true" aria-controls="bank" data-i18n="payment.buttons.accountTransfer">ِِAccount
                    Transfer</button>
                  <button class="payment-btn" data-bs-toggle="collapse" data-bs-target="#balance" role="button"
                    aria-expanded="false" aria-controls="balance" data-i18n="payment.buttons.balanceTransfer">Balance
                    Transfer</button>
                  <button class="payment-btn" data-bs-toggle="collapse" data-bs-target="#offline" role="button"
                    aria-expanded="false" aria-controls="Offline" data-i18n="payment.buttons.offlineDonation">Offline
                    Donation</button>
                </div>
                <div id="myGroup">
                  <div class="collapse show bank-content" id="bank" data-bs-parent="#myGroup">
                    <div class="table-responsive ">
                      <table class="table p-40">
                        <thead>
                          <tr">
                            <th data-i18n="payment.bankTable.headers.bankName">Bank Name</th>
                            <th data-i18n="payment.bankTable.headers.branch">Branch</th>
                            <th data-i18n="payment.bankTable.headers.account">Account</th>
                            <th data-i18n="payment.bankTable.headers.iban">IBAN</th>
                            </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <th data-i18n="payment.bankTable.rows.0.bankName">Omdurmab Bank</th>
                            <td data-i18n="payment.bankTable.rows.0.branch">Qiada Branch</td>
                            <td data-i18n="payment.bankTable.rows.0.account">518770</td>
                            <td data-i18n="payment.bankTable.rows.0.iban">SD123456789000001</td>

                          </tr>
                          <tr>
                            <th data-i18n="payment.bankTable.rows.1.bankName">Khartoum Bank</th>
                            <td data-i18n="payment.bankTable.rows.1.branch">Al-Sagana Branch</td>
                            <td data-i18n="payment.bankTable.rows.1.account">2261058</td>
                            <td data-i18n="payment.bankTable.rows.1.iban">SD1204022610580001</td>

                          </tr>

                        </tbody>
                      </table>
                    </div>


                  </div>
                  <div class="collapse balance-content" id="balance" data-bs-parent="#myGroup">
                    <div class="table-responsive">
                      <table class="table table-responsive p-40">
                        <thead>
                          <tr>
                            <th class="primary-color" data-i18n="payment.balanceTable.headers.sdn">SDN</th>
                            <th class="primary-color" data-i18n="payment.balanceTable.headers.number">Number</th>

                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <th data-i18n="payment.balanceTable.rows.0.company">Zain</th>
                            <td data-i18n="payment.balanceTable.rows.0.number">0903907711</td>

                          </tr>
                          <tr>
                            <th data-i18n="payment.balanceTable.rows.1.company">MTN</th>
                            <td data-i18n="payment.balanceTable.rows.1.number">0995302206</td>

                          </tr>
                          <tr>
                            <th data-i18n="payment.balanceTable.rows.2.company">Sudani</th>
                            <td data-i18n="payment.balanceTable.rows.2.number">0115661711</td>

                          </tr>

                        </tbody>
                      </table>
                    </div>

                  </div>
                  <div class="collapse offline-content" id="offline" data-bs-parent="#myGroup">

                    <div class="p-3">
                      <p>
                        <i class="fa-solid fa-location-dot me-1 primary-color"></i>
                        <span data-i18n="payment.offlineDonation.locations.0"> 3891
                          Ranchview California
                          62639</span>
                      </p>

                    </div>
                    <div class="p-3">
                      <p>
                        <i class="fa-solid fa-location-dot me-1 primary-color"></i>
                        <span data-i18n="payment.offlineDonation.locations.1.address">3891
                          Ranchview California
                          62639</span>
                      </p>
                    </div>
                  </div>
                </div>

              </div>

            </div>
          </div>

        </div>
      </div>
    </section>
    <!-- Blog single area end here -->
  </main>

  <?php include 'script.php'; ?>

</body>

</html>