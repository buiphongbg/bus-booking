let isHoliday = false;

$(document).ready(function() {
    $('#load_bus_listing').click(function() {
        var toLocation = $('#listToId').val();
        var hourStart = $('#listHourId').val();
        var fromLocation = $('#fromLocation').val();
        loadBusListing(fromLocation, toLocation, hourStart);
    });
});

function busConfirm(bus_order_id, route_time, route_hour, location_id){
    $.post('/booking/assign/confirm', {
        bus_order_id    : bus_order_id,
        route_time      : route_time,
        route_hour      : route_hour,
        location_id     : bus_order_id,
        bus_id          : $('#listBusId').val(),
        bus_driver_01   : $('#listDriverId01').val(),
        bus_driver_02   : $('#listDriverId02').val()
    }, function (result) {
        console.log('test');
    });
}

function loadBusListing(from, to, hour) {
    $.get('/booking/assign/bus-listing', {
        from_location_id: from,
        to_location_id: to,
        hour: hour,
    }, function (result) {
        console.log(result);
        // let selectedItem = $('#to-select-chosen').data('value');
        // $('#to-select-chosen').empty();
        // $('#to-select-chosen').append($('<option>',{
        //     value: "0",
        //     text : "Chon noi den"
        // }));
        // for (const [key, element] of Object.entries(result)) {
        //     $('#to-select-chosen').append($('<option>', {
        //         value: element.id,
        //         text : element.name
        //     }));
        // }
        // if (selectedItem) {
        //     $('#to-select-chosen option[value=' + selectedItem + ']').prop('selected', true);
        // }
        // $('[name=pickup_date]').trigger('change');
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
