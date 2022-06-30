$(document).ready(function(){
    $('#from-select-chosen').change(function(){
        let from_id = $('#from-select-chosen').val();
        $.ajax({
            url : "/location/ajax/getAllTo",
            data : {'from_id' : from_id},
            type : 'POST',
            dataType : 'json',
            success : function(result){
                $('#to-select-chosen').empty();
                $('#to-select-chosen').append($('<option>',{
                    value: "0",
                    text : "Chon noi den"
                }));
                result.forEach(element => {
                    $('#to-select-chosen').append($('<option>',
                        {
                            value: element.id,
                            text : element.name
                        }));
                });
            }
        });
    });

    $('#to-select-chosen').change(function(){
        let from_id = $('#from-select-chosen').val();
        let to_id = $('#to-select-chosen').val();

        $.ajax({
            url : "/tuyen-hour/ajax/getAll",
            data : {'from_id' : from_id, 'to_id': to_id},
            type : 'POST',
            dataType : 'json',
            success : function(result){
                console.log(result);
                if(null != result){
                    $('#hour-select-choosen').empty();
                    result.forEach(element => {
                        $('#hour-select-choosen').append($('<option>',
                            {
                                value: element.id,
                                text : element.hour
                            }));
                    });
                }
            }
        });
    });

    $('#filter-booking-form').submit(function () {
        $.post('/booking/create', $(this).serialize(), function (res) {
            if (res.html) {
                $('#booking-seats-form').html(res.html);
            }
        });
        return false;
    });

    $('#booking-seats-form').on('click', '.seat-item', function () {
        let orderId = $(this).closest('.order-item').find('#xe-order-id').val();
        makeBooking($(this).data('id'), orderId);
    });
});

function makeBooking(seatId, orderId) {

}
