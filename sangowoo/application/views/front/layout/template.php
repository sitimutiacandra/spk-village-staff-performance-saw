<!DOCTYPE html>
<html lang="en">

<head>
    <?php $this->load->view('front/layout/header') ?>
</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="fixed-top d-flex align-items-center <?= $bg_type ?>">
        <?php $this->load->view('front/layout/main_header') ?>
    </header><!-- End Header -->

    <?= $contents ?>

    <!-- ======= Footer ======= -->
    <footer id="footer" data-aos="fade-up" data-aos-easing="ease-in-out" data-aos-duration="500">
        <?php $this->load->view('front/layout/footer') ?>
    </footer><!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="<?= base_url() ?>assets/template/front/assets/vendor/purecounter/purecounter.js"></script>
    <script src="<?= base_url() ?>assets/template/front/assets/vendor/aos/aos.js"></script>
    <script src="<?= base_url() ?>assets/template/front/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url() ?>assets/template/front/assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="<?= base_url() ?>assets/template/front/assets/vendor/isotope-front/layout/isotope.pkgd.min.js">
    </script>
    <script src="<?= base_url() ?>assets/template/front/assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="<?= base_url() ?>assets/template/front/assets/vendor/waypoints/noframework.waypoints.js"></script>
    <script src="<?= base_url() ?>assets/template/front/assets/vendor/php-email-form/validate.js"></script>

    <!-- Template Main JS File -->
    <script src="<?= base_url() ?>assets/template/front/assets/js/main.js"></script>

</body>

</html>