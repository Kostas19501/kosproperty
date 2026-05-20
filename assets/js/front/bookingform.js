jQuery(document).ready(function ($) {

    $('#kosproperty_booking_submit').on('click', function (e) {

        e.preventDefault();

        $.ajax({
            url: kosproperty_bookingform_var.ajaxurl,
            type: 'post',
            data: {
                action: 'booking_form',
                nonce: kosproperty_bookingform_var.nonce,
                name: $('#kosproperty_name').val(),
                email: $('#kosproperty_email').val(),
                phone: $('#kosproperty_phone').val(),
                price: $('#kosproperty_price').val(),
                location: $('#kosproperty_location').val(),
                agent: $('#kosproperty_agent').val(),
            },
            success: function (data) {
                $('#kosproperty_result').html(data);
            },
            error: function (errorThrown) {
                console.log(errorThrown);
            }
        });

    });
});