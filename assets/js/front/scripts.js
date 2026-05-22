jQuery(document).ready(function ($) {

    $('.kosproperty_add_to_wishlist').on('click', function (e) {
        e.preventDefault();
        var id = $(this).data('property-id');

        var kosproperty_add_to_wishlist = {
            success: function () {
                $('#post-' + id + ' .kosproperty_add_to_wishlist').hide(0, function () {
                    $('#post-' + id + ' .succesfull_added').delay(700).show();
                });
            }
        }

        $('#kosproperty_add_to_wishlist_form_' + id).ajaxSubmit(kosproperty_add_to_wishlist);
    });


    $('.kosproperty_remove_property').on('click', function (e) {
        e.preventDefault();

        var id = $(this).data('property-id');

        $.ajax({
            url: $(this).attr('href'),
            type: "POST",
            data: {
                kos_property_id: $(this).data('property-id'),
                kos_user_id: $(this).data('user-id'),
                action: "kosproperty_remove_wishlist",
            },
            dataType: "html",
            success: function (result) {
                $('#post-' + id).hide();
            }
        });
    });
});