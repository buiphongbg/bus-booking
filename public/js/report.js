$(document).ready(function () {
    $('#select-route-id').select2({
        ajax: {
            url: '/booking-management/routes',
            dataType: 'json',
            data: function (term, page) {
                return {
                    q: term,
                    page_limit: 30,
                    page: page
                };
            },
            results: function (data, page) {
                return {results: data.items, more: page};
            }
        }
    });

    $('[name=start_date]').change(function() {
        loadRouteHours();
    });
})

function loadRouteHours() {
    let canCheck = true;

    if (!$('[name=start_date]').val()) {
        $('[name=start_date]').focus();
        canCheck = false;
    }
    if (canCheck) {
        $.ajax({
            url : "/route-hour/ajax/getAll",
            data : {
                route_id: $('[name=route_id]').val(),
                bus_type_id: $('[name=bus_type_id]').val(),
                pickup_date: $('[name=start_date]').val()
            },
            type : 'POST',
            dataType : 'json',
            success : function(result) {
                if (null != result.route_hours && !$.isEmptyObject(result.route_hours)) {
                    $('#hour-select-choosen').empty();
                    for (const [hour, value] of Object.entries(result.route_hours)) {
                        $('#hour-select-choosen').append($('<option>', {
                            value: value,
                            text : hour
                        }));
                    }
                    let selectedValue = $('#hour-select-choosen').data('value');
                    if (selectedValue) {
                        $('#hour-select-choosen option[value="' + selectedValue + '"]').prop('selected', true);
                    }
                } else {
                    $('#hour-select-choosen').html('<option value="">Không có chuyến xe nào</option>');
                }
                if (result.is_holiday) {
                    isHoliday = true;
                } else {
                    isHoliday = false;
                }
            }, error: function (res) {
                console.log(res);
            }
        });
    }
}
