<?php
include 'head.php';
?>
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
                 data-background="assets/images/banner/banner-single2.jpg">
            <div class="container">
                <h2 id="project-title" class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms"></h2>
                <div class="breadcrumb-list wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                    <a href="index.php" data-i18n="pages.home">Home</a><i class="fa-regular fa-angles-right mx-2"></i><span data-i18n="pages.projectDetails">Project Details</span>
                </div>
            </div>
        </section>
        <!-- Page banner area end here -->

        <!-- Blog single area start here -->
        <section class="blog-single-area pt-120 pb-120">
            <div class="container" id = "project-detail-container">
                <!-- Dynamic Content Here -->
            
            </div>
        </section>
        <!-- Blog single area end here -->
        
       <?php include 'projectDonateCanvas.php' ?>
    </main>

    <!-- Footer area start here -->
    
    <!-- Footer area end here -->

    <?php include 'script.php'; ?>
    <?php include 'footer.php'; ?>
 
   <script src="assets/js/project-details.js"></script>

    <!-- Dynamic project JS -->
    
</body>
</html>
