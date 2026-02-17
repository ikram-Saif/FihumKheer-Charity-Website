<?php include 'head.php'; ?>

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

    <!-- Sidebar area start here -->
    <div id="targetElement" class="sidebar-area sidebar__hide">
        <div class="sidebar__overlay"></div>
        <a href="index.php" class="logo mb-40">
            <img src="assets/images/logo/logo2-t.png" alt="logo">
        </a>
        <div class="mobile-menu overflow-hidden"></div>
        <ul class="info pt-40">
            <li><i class="fa-solid primary-color fa-location-dot"></i> <a href="">Khartoum - Sudan</a>
            </li>
            <li class="py-2"><i class="fa-solid primary-color fa-phone-volume"></i> <a href="tel:+249 99 530 2206">+249
                    99 530 2206</a>
            </li>
            <li><i class="fa-solid primary-color fa-paper-plane"></i> <a
                    href="fkhch.media@gmail.com">fkhch.media@gmail.com</a></li>
        </ul>
        <div class="social-icon mt-20">
            <a href="https://www.facebook.com/Fihum5heer"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://x.com/Fihum5heer"><i class="fa-brands fa-twitter"></i></a>
            <a href="https://x.com/Fihum5heer"><i class="fa-brands fa-linkedin"></i></a>
            <a href="https://www.tiktok.com/@fihum5heer"><i class="fa-brands fa-tiktok"></i></a>
            <a href="https://www.instagram.com/fihum5heer"><i class="fa-brands fa-instagram"></i></a>
            <a href="https://youtube.com/@-fihumkheercharity7188"><i class="fa-brands fa-youtube"></i></a>
        </div>
        <button id="closeButton" class="text-white"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <!-- Sidebar area end here -->


    <main>
        <!-- Page banner area start here -->
        <section class="banner__inner-page bg-image pt-160 pb-160 bg-image"
            data-background="assets/images/banner/banner-single2.jpg">
            <div class="container">
                <h2 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">Medical Assistance Project
                </h2>
                <div class="breadcrumb-list wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                    <a href="index.php">Home</a><span><i class="fa-regular fa-angles-right mx-2"></i>Project
                        Details</span>
                </div>
            </div>
        </section>
        <!-- Page banner area end here -->

        <!-- Blog single area start here -->
        <section class="blog-single-area pt-120 pb-120">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-8 order-2 order-lg-1">
                        <div class="blog__item blog-single__left-item shadow-none">
                            <div id="carouselExample" class="carousel slide">
                                <div class="carousel-indicators">
                                    <?php
                                    $images = glob('assets/images/project/medical-aid/*.{jpg,JPG,png,PNG}', GLOB_BRACE);
                                    foreach ($images as $index => $image) {
                                        // Add "active" class only for the first button
                                        $activeClass = ($index === 0) ? ' class="active" aria-current="true"' : '';
                                        echo '<button type="button" data-bs-target="#carouselExample" data-bs-slide-to="' . $index . '"' . $activeClass . ' aria-label="Slide ' . ($index + 1) . '"></button>';
                                    }
                                    ?>
                                </div>

                                <div class="carousel-inner">
                                    <?php
                                    foreach ($images as $index => $image) {
                                        // Add "active" class only for the first carousel item
                                        $activeClass = ($index === 0) ? ' active' : '';
                                        echo '<div class="carousel-item' . $activeClass . '">';
                                        echo '<img class="d-block w-100" src="' . htmlspecialchars($image) . '" alt="Slide ' . ($index + 1) . '">';
                                        echo '</div>';
                                    }
                                    ?>
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample"
                                    data-bs-slide="prev">
                                    <i class="fa-solid fa-angle-left"></i>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample"
                                    data-bs-slide="next">
                                    <!-- <span class="carousel-control-next-icon" aria-hidden="true"></span> -->
                                    <i class="fa-solid fa-angle-right"></i>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>

                            <div class="progress-area px-4 pb-4 pt-35 bor border-top-0">
                                <div class="progress__item">
                                    <div class="progress__content" style="width: 80%;"><span>80%</span></div>
                                </div>
                                <div class="progress__goal mt-15">
                                    <h6>Goal : <span>$40.000</span></h6>
                                    <h6>Raised : <span>$35.000</span></h6>
                                </div>
                            </div>
                            <div class="blog__content p-0">
                                <h4 class="mt-20 mb-20 fs-30">Medical Assistance Project:</h4>
                                <p class="mb-20 mt-20">
                                    The Fihumkheer Charity Organization previously worked on health-related projects to
                                    provide medical assistance services to vulnerable groups within Khartoum State. This
                                    included community health days inside and outside the state. With the worsening
                                    health conditions in Sudan due to war, the need for medical intervention became
                                    urgent. Egypt has become a primary destination for Sudanese seeking medical
                                    treatment, prompting the organization to launch the Medical Assistance Project to
                                    provide
                                    comprehensive medical services and support patients during their treatment journeys.
                                </p>
                                <h5>Objectives of the Medical Assistance Program:</h5>
                                <p class="mb-10 mt-10"> <strong>Medical Clinics:</strong> Includes doctor consultations,
                                    laboratory tests, diagnoses, and provision of
                                    medications.</p>
                                <p class="mb-10 mt-10"><strong>Medical Treatments and Surgeries:</strong>Contributions
                                    towards medication doses and surgical
                                    procedures both inside Sudan and in Egypt.</p>
                                <h5>Project Management:</h5>
                                <p class="mb-10 mt-10">The project is overseen by the Fihumkheer Charity Organization's
                                    offices in Omdurman, Sudan (main office), and Cairo, Egypt.</p>
                                <h5 class="mb-10 mt-10"> The project team includes:</h5>
                                <ol>
                                    <li>- Work Team</li>
                                    <li>- Financial Management </li>
                                    <li>- Volunteer and Project Coordination Management</li>

                                </ol>


                                <h4 class="mb-10 mt-10">Workflow of the Medical Assistance Project:</h4>
                                <p>The program offers medical services through the Medical Assistance Office by
                                    registering beneficiaries. This process involves completing a Medical Assistance
                                    Form to determine the type of service required and the organization’s financial
                                    contribution.
                                </p>
                                <h5 class="mb-10 mt-10">Steps for Providing Services:</h5>
                                <ol>
                                    <li>1. Meeting with the medical assistance officer.</li>
                                    <li>2. Assessing the beneficiary’s needs.</li>
                                    <li>3. Determining the financial cap for the requested service.</li>
                                    <li>4. Completing the Medical Assistance Form.</li>
                                    <li>5. Categorizing beneficiaries into groups based on their cases.</li>
                                </ol>

                                <h4 class="mb-10 mt-10">Regulations for Providing Medical Assistance:</h4>
                                <p><strong>Services are provided based on the beneficiary's needs, such as:</strong></p>
                                <ol>
                                    <li>Doctor consultations, laboratory tests, diagnoses</li>
                                    <li>Medications and medical treatments.</li>
                                    <li>Surgical procedures and palliative care.</li>

                                </ol>
                                <h5>Contribution Caps:</h5>
                                <h6 class="mb-10 mt-10">Inside Sudan (Main Office):</h6>
                                <ol>
                                    <li><strong>Surgeries and Palliative Care:</strong> Contributions range from
                                        30%-35%. In critical cases, the cap
                                        may rise to 50%.</li>
                                    <li><strong>Doctor Consultations and Laboratory Tests:</strong> Contributions range
                                        from 40%-50%.</li>
                                    <li><strong>Medications:</strong> Contributions range from 25%-75%.</li>
                                    <li><strong>Physical Therapy and Rehabilitation:</strong>Contributions are set at
                                        35%.</li>

                                </ol>

                                <h6 class="mb-10 mt-10">Outside Sudan (Egypt Office):</h6>
                                <ol>
                                    <li><strong>Travel Tickets: </strong>Contributions are 50% for land travel and 25%
                                        for air travel.</li>
                                    <li><strong>Surgical Procedures and Chemotherapy: </strong> Contributions are 20%.
                                    </li>
                                    <li><strong>Doctor Consultations and Laboratory Tests:</strong> Contributions are
                                        30%.</li>
                                    <li><strong>Physical Therapy and Rehabilitation: </strong> Contributions are 30%.
                                    </li>

                                </ol>
                                <h5>Categories of Support:</h5>
                                <p><strong>Beneficiaries are divided into three main categories:</strong></p>
                                <ol>
                                    <li><strong>Category 1:</strong>Basic services for low-income individuals (costs not
                                        exceeding SDG 80,000). Contributions are 40% or more.</li>
                                    <li><strong>Category 2:</strong>Advanced services with higher costs (exceeding SDG
                                        200,000). Contributions range from 25%-35%.</li>
                                    <li><strong>Category 3:</strong>Services in Egypt, with contributions determined
                                        based on case evaluation and
                                        service type (e.g., medical consultations, surgeries, etc.), generally not
                                        exceeding 35%.</li>
                                </ol>
                                <h5 class="mb-10 mt-10">Financial Regulations:</h5>
                                <p>Beneficiaries do not receive financial contributions in cash. Instead,
                                    the financial management directly transfers payments to service providers, whether
                                    inside or outside Sudan.
                                </p>
                                <h5 class="mb-10 mt-10">Project Duration:</h5>
                                <p>The project operates for one year, with possible renewal.</p>
                                <h5 class="mb-10 mt-10">Methods of Support and Donations:</h5>
                                <p>Direct support includes medical supplies and medications at the organization's
                                    offices
                                    in Cairo, Port Sudan, and Omdurman. Financial contributions can be made to the
                                    organization's account (2261058) at the Bank of Khartoum, Al-Sajana Branch.
                                </p>
                                <h5 class="mb-10 mt-10">Communication Channels:</h5>
                                <p>Direct communication with the organization is facilitated via designated contact
                                    numbers and emails:</p>
                                <ol>
                                    <li><strong>Phone Numbers:</strong>+249928087769, +249100639158, +249903907711</li>
                                    <li><strong>Email:</strong>fihumkheercharitable@gmail.com</li>
                                </ol>





                            </div>
                            <div class="btn-two d-none d-lg-inline-block mt-30">
                                <span class=" btn-circle">
                                </span>
                                <a href="index.php?recent-pro" class="btn-inner">
                                    <span class="btn-text">
                                        DONATE NOW
                                    </span>
                                </a>
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-4 order-1 order-lg-2">
                        <div class="blog-single__right-item">

                            <div class="item shadow">
                                <h5 class="title">Domain</h5>
                                <ul class="single-post">
                                    <li>
                                        <img src="assets/images/logo/blsm.png" alt="image">
                                        <div class="con">
                                            <h6><a href="balsm-domain.php" class="primary-hover">Balsam Project</a></h6>

                                        </div>
                                    </li>

                                </ul>
                            </div>
                            <div class="item shadow">
                                <h5 class="title">Join Us</h5>
                                <div class="btn-two gradiant-color">
                                    <span class="btn-circle">
                                    </span>
                                    <a href="volunteer-form.php" class="btn-inner">
                                        <span class="btn-text">
                                            Become a Volunteer
                                        </span>
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Blog single area end here -->
    </main>

    <!-- Footer area start here -->

    <?php include 'script.php'; ?>
    <!-- Footer area end here -->
</body>

</html>