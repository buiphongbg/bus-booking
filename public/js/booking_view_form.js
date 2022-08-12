let isHoliday = false;

$(document).ready(function() {
    $('#from-select-chosen').change(function() {
        loadToLocations();
    });

    $('#to-select-chosen, [name=pickup_date]').change(function() {
        loadRouteHours();
    });

    $('#from-select-chosen').trigger('change');

    $('.btn-toggle-booking-info').click(function () {
        $(this).find('.fa').toggleClass('fa-plus').toggleClass('fa-minus');
        $('.booking-items-' + $(this).data('code')).toggleClass('hidden');
        return false;
    })

    dayjs.extend(window.dayjs_plugin_customParseFormat);
});

function loadToLocations() {
    $.get('/booking/to-locations', {
        from_location_id: $('[name=from_id]').val()
    }, function (result) {
        let selectedItem = $('#to-select-chosen').data('value');
        $('#to-select-chosen').empty();
        $('#to-select-chosen').append($('<option>',{
            value: "0",
            text : "Chon noi den"
        }));
        for (const [key, element] of Object.entries(result)) {
            $('#to-select-chosen').append($('<option>', {
                value: element.id,
                text : element.name
            }));
        }
        if (selectedItem) {
            $('#to-select-chosen option[value=' + selectedItem + ']').prop('selected', true);
        }
        $('[name=pickup_date]').trigger('change');
    });
}

function loadRouteHours() {
    let canCheck = true;

    if (!$('[name=pickup_date]').val()) {
        $('[name=pickup_date]').focus();
        canCheck = false;
    }
    if (canCheck) {
        $.ajax({
            url : "/route-hour/ajax/getAll",
            data : {
                from_id: $('#from-select-chosen').val(),
                to_id: $('#to-select-chosen').val(),
                bus_type_id: $('[name=bus_type_id]').val(),
                pickup_date: $('[name=pickup_date]').val()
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
