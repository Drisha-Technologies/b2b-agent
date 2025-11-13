<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script type="text/javascript">
    $(function() {

        $('input[name="datefilter"]').daterangepicker({
            "autoApply": true,
            autoUpdateInput: false,
            locale: {
                cancelLabel: 'Clear'
            }
        });

        $('.flight_type_btn').click(function() {
            $('.hovermenu').css('display', 'none');
        });
        $('.select-menu li a').click(function() {
            $('.hovermenu').css('display', 'none');
        });
        $('.close_h').click(function() {
            $('.hovermenu').css('display', 'none');
        });
        // $(" .travel_type ").click(function(e) {
        //     e.preventDefault();
        //     e.stopPropagation();
        //     $('.hovermenu').toggle();
        // });
        $(" .travel_type ").click(function(e) {
            e.preventDefault();
            e.stopPropagation();

            // Hide all other hovermenus except the one associated with the clicked travel_type
            $('.hovermenu').not($(this).siblings('.hovermenu')).hide();

            // Toggle the hovermenu associated with the clicked travel_type
            $(this).siblings('.hovermenu').toggle();
        });

        $(" .hovermenu ").click(function(e) {
            e.stopPropagation();
        });

        $('body').click(function() {
            $('.hovermenu').hide();
        });



        $(" #hoverMenu ").click(function(e) {
            e.stopPropagation();
        });

        $('body').click(function() {
            $('#hoverMenu').hide();
        });

        // $('input[name="datefilter"]').on('apply.daterangepicker', function(ev, picker) {
        //     $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY')).html($(this).html() + "<br> Rs 500");

        // });

        // $('input[name="datefilter"]').on('cancel.daterangepicker', function(ev, picker) {
        //     $(this).val('').html($(this).html() + "<br> Rs 500");

        // });

    });
</script>
<script>
    $(document).ready(function() {
        $('.minus').click(function() {
            var target = $(this).data('target');
            var input = $('#' + target);
            var value = parseInt(input.val());
            if (value > 0) {
                input.val(value - 1);
            }
        });

        $('.plus').click(function() {
            var target = $(this).data('target');
            var input = $('#' + target);
            var value = parseInt(input.val());
            input.val(value + 1);
        });

        $('#loginForm button').click(function() {
            $('#login-content').hide();
            $('.serchBox_mi').show();

        });

    });
</script>
<script>
    const Toast = new bootstrap.Toast('.toast');
</script>
@include('front.parts.forgot-password-modal')
