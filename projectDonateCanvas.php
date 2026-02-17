<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
  <div class="offcanvas-header">
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>

  </div>
  <div class="offcanvas-body pb-120 pt-60">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <div class="team-single__image">
            <img src="" alt="image" id="canvas_project_img">
            <div class="title pb-20">


            </div>

          </div>
        </div>
        <div class="col-lg-8 col-md-12 col-sm-12">
          <div class="team-single__content ps-5">
            <h3 class="pb-1"><span data-i18n="projects.donateFor">Donate For :</span><span class="primary-color h3"
                id="canvas_project_name"></span></h3>



            <div class="progress-area  pb-5 pt-35">
              <div class="progress__item">
                <div class="progress__content" style="width: 80%;"><span id="canvas_project_progress">%</span></div>
              </div>
              <div class="progress__goal mt-15">
                <h6><span data-i18n="projects.goal">Goal : </span> <span id="canvas_project_goal">$</span></h6>
                <h6><span data-i18n="projects.raised">Raised : </span> <span id="canvas_project_raised"
                    class="text-danger">$</span></h6>
              </div>
            </div>
            <div id="canvas-urgent-tags" class="mb-20"></div>
            <!-- <div class="donation-amount-area d-none d-lg-block">
                                    <div class="amount-group mb-40">
                                        <button class="amount-btn">$99</button>
                                        <button class="amount-btn">$125</button>
                                        <button class="active amount-btn">$250</button>
                                        <button class="amount-btn custom-amount" data-i18n="payment.customDonate">Custom Amount</button>
    
                                    </div>
                                    
                                </div> -->

          </div>


        </div>
      </div>
      <div class="row g-4">
        <div class="col-sms-12">
          <div class="team-single__content ps-5 pt-3">

            <div class="donation-amount-area">

              <h5 class="mb-40" data-i18n="payment.title">Select payment Method</h5>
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

  </div>
</div>