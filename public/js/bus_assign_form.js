let isHoliday = false;

$(document).ready(function() {
    $('#listDriverId02').click(function(){
        var driver01 = $('#listDriverId01').val();
        if(driver01 == ""){
            alert("Please choose bus dirver 01 first!!!");
        }

        $.get('/bus-driver/get-list-driver2', {
            driver1 : driver01
        }, function(result){
            var list = $.parseJSON(result);
            $.each(list, function(key, val){
                $('#listDriverId02').append('<option value="' + key + '">' + val + '</option>')
            });
        });
    });

    $('#load_bus_listing').click(function() {
        var toLocation = $('#listToId').val();
        var hourStart = $('#listHourId').val();
        var fromLocation = $('#fromLocation').val();
        loadBusListing(fromLocation, toLocation, hourStart);
    });
});

function busStart(bus_order_id){
    $.post('/booking/assign/start', {
        bus_order_id    : bus_order_id,
    }, function (result) {
        var data = $.parseJSON(result);
       
        if(data.code == 200){
            var item = '#btn-start-' + bus_order_id;
            $(item).addClass('disabled');
            alert(data.msg);
        }else{
            alert("Bus Start Fail!! <br>Error: " + data.msg);
        }
    });
}

function busConfirm(bus_order_id, route_time, route_hour, location_id){
    $.post('/booking/assign/confirm', {
        bus_order_id    : bus_order_id,
        route_time      : route_time,
        route_hour      : route_hour,
        location_id     : location_id,
        bus_id          : $('#listBusId').val(),
        bus_driver_id_01   : $('#listDriverId01').val(),
        bus_driver_id_02   : $('#listDriverId02').val()
    }, function (result) {
        var data = $.parseJSON(result);
       
        if(data.code == 200){
            var item = '#btn-confirm-' + bus_order_id;
            $(item).addClass('disabled');
            alert(data.msg);
        }else{
            alert("Assign Fail!! <br>Error: " + data.msg);
        }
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
