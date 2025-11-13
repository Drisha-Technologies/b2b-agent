<script src="/flight-assets/js/jquery.js"></script>
<script src="/flight-assets/js/popper.min.js"></script>
<script src="/flight-assets/js/bootstrap.min.js"></script>
<script src="/flight-assets/js/magnific-popup.min.js"></script>
<script src="/flight-assets/js/appear.js"></script>
<script src="/flight-assets/js/parallax.min.js"></script>
<script src="/flight-assets/js/tilt.jquery.min.js"></script>
<script src="/flight-assets/js/owl.js"></script>
<script src="/flight-assets/js/swiper.min.js"></script>
<script src="/flight-assets/js/wow.js"></script>

<script src="/flight-assets/js/odometer.js"></script>
<script src="/flight-assets/js/isotope.js"></script>
<script src="/flight-assets/js/jquery.marquee.min.js"></script>
<script src="/flight-assets/js/parallax-scroll.js"></script>
<script src="/flight-assets/js/nav-tool.js"></script>
<script src="/flight-assets/js/mixitup.js"></script>
<script src="/flight-assets/js/jquery-ui.js"></script>
<script src="/flight-assets/js/select2.min.js"></script>
<script src="/flight-assets/js/flatpickr.min.js"></script>
<script src="/flight-assets/js/price-range.js"></script>

<script src="https://fly380.sauravsadangi.com/v1/assets/js/script.js"></script>
<script>
    const Toast = new bootstrap.Toast('.toast');
</script>
<script>
    $(document).ready(function() {
        $('.minus').click(function() {
            var $input = $(this).parent().find('input');
            var count = parseInt($input.val()) - 1;
            count = count < 1 ? 1 : count;
            $input.val(count);
            $input.change();
            return false;
        });
        $('.plus').click(function() {
            var $input = $(this).parent().find('input');
            $input.val(parseInt($input.val()) + 1);
            $input.change();
            return false;
        });

        $(".toggleButton").click(function() {
            $(".toggleDiv").slideToggle();
        });

        $("#cancellation-hover1").mouseenter(function() {
            $('#cancellation-hover-content1').css("display", "block");
        }).mouseleave(function() {
            $('#cancellation-hover-content1').css("display", "none");
        });

        $("#cancellation-hover2").mouseenter(function() {
            $('#cancellation-hover-content2').css("display", "block");
        }).mouseleave(function() {
            $('#cancellation-hover-content2').css("display", "none");
        });
        $("#cancellation-hover3").mouseenter(function() {
            $('#cancellation-hover-content3').css("display", "block");
        }).mouseleave(function() {
            $('#cancellation-hover-content3').css("display", "none");
        });

        $("#room-price1").mouseenter(function() {
            $('#room-price-content1').css("display", "block");
        }).mouseleave(function() {
            $('#room-price-content1').css("display", "none");
        });
        $("#room-price2").mouseenter(function() {
            $('#room-price-content2').css("display", "block");
        }).mouseleave(function() {
            $('#room-price-content2').css("display", "none");
        });

    });
</script>

