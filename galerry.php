<?php include 'head.php'; ?>
<link rel="stylesheet" href="assets/css/galerry.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lightgallery@2.8.2/css/lightgallery.min.css">
<script src="https://cdn.jsdelivr.net/npm/lightgallery@2.8.2/lightgallery.min.js"></script>

<style>
    /** Below CSS is completely optional **/
    .gallery-container {
        width: inherit;
    }

    .rtl .lg-container .lg-show .lg-show-in {
        direction: rtl !important;
    }

    .gallery-item {
        width: calc((93%) /4);
        height: 180px;
        margin: 10px;
        border-radius: 5px;
        box-shadow: 0 3px 5px lightgrey;

    }

    .gallery-item img {
        width: 100%;
        height: 100%;


    }

    .gallery-item img:hover {
        transform: scale(1.1);
    }



    @media (max-width: 1199px) {
        .gallery-item {
            width: calc((93%) /3);
            height: auto;
        }

    }

    @media (max-width: 919px) {
        .gallery-item {
            width: calc((93%) /2);
            height: auto;
        }
    }

    @media (max-width: 767px) {
        .gallery-item {
            width: calc((93%) /2);
            height: auto;
        }
    }

    @media (max-width: 575px) {
        .gallery-item {
            width: calc((93%) /1);
            height: auto;
        }
    }
</style>
</head>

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
        <section class="pt-20 pb-60">
            <div class="section-header text-center pb-20">
                <h5 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                    <i class="fa-regular fa-angles-left pe-1"></i><span data-i18n="pages.gallery"> Our Gallery </span><i
                        class="fa-regular fa-angles-right ps-1"></i>
                </h5>
            </div>
            <div class="container" dir="ltr">
                <div class="">
                    <div class="gallery-container fadeInLeft d-flex flex-wrap" id="animated-thumbnails-gallery"
                        data-wow-delay="00ms" data-wow-duration="1500ms">

                        <?php
                        // Path to the images folder
                        $imagesDir = 'assets/images/galery';

                        // Get all files in the directory
                        if (is_dir($imagesDir)) {
                            $files = scandir($imagesDir);

                            // Filter image files (extensions: jpg, jpeg, png, gif)
                            $images = array_filter($files, function ($file) use ($imagesDir) {
                                $filePath = $imagesDir . '/' . $file;
                                return is_file($filePath) && preg_match('/\.(jpg|jpeg|png|gif|JPG)$/i', $file);
                            });

                            // Display each image
                            foreach ($images as $image) {

                                echo '<a data-lg-size="1600-2400" class="gallery-item" data-src="' . $imagesDir . '/' . $image . '">
                                        <img class="img-responsive" src="' . $imagesDir . '/' . $image . '" alt="' . htmlspecialchars($image) . '" /></a>';
                            }
                        } else {
                            echo '<p>Images directory not found.</p>';
                        }
                        ?>
        </section>
    </main>

    <?php
    include 'script.php';
    ?>

    <script type="text/javascript">


        lightGallery(document.getElementById('animated-thumbnails-gallery'), {
            thumbnail: true,
            animateThumb: true,
            zoomFromOrigin: false,
            allowMediaOverlap: true,
        });

        // Force the lightbox container to LTR to fix positioning/visibility issues in RTL mode,
        // while the CSS fix above handles the icon fonts.
        const galleryElement = document.getElementById('animated-thumbnails-gallery');
        galleryElement.addEventListener('lgInit', (event) => {
            const pluginInstance = event.detail.instance;
            // LightGallery creates a container. We try to find it. 
            // The previous code used a specific ID 'lg-container-1'. We'll restore a safer version if possible, 
            // or just target .lg-container if it's unique, or stick to the previous code if it worked.
            // Previous code: document.getElementById('lg-container-1').dir = 'ltr';

            const lgContainer = document.querySelector('.lg-container');
            if (lgContainer) lgContainer.dir = 'ltr';
        });
        // Fallback for previous behavior directly
        setTimeout(() => {
            const el = document.getElementById('lg-container-1');
            if (el) el.dir = 'ltr';
        }, 500);

    </script>
</body>

</html>