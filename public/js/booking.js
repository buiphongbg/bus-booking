$(document).ready(function() {
    $('#from-select-chosen').change(function() {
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

    $('#to-select-chosen').change(function() {
        let from_id = $('#from-select-chosen').val();
        let to_id = $('#to-select-chosen').val();

        $.ajax({
            url : "/tuyen-hour/ajax/getAll",
            data : {'from_id' : from_id, 'to_id': to_id},
            type : 'POST',
            dataType : 'json',
            success : function(result) {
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
        $('#filter-booking-form').waitMe();
        $.post('/booking/create', $(this).serialize(), function (res) {
            $('#filter-booking-form').waitMe('hide');
            if (res.html) {
                $('#booking-seats-form').html(res.html);
            }
        });
        return false;
    });

    $('#booking-seats-form').on('click', '.seat-item', function () {
        let orderId = $(this).closest('.order-item').find('#xe-order-id').val();
        let bookId = $(this).attr('data-book-id');
        if (bookId) {
            cancelBooking(bookId);
        } else {
            makeBooking($(this).data('id'), orderId);
        }
    });
});

function makeBooking(seatId, orderId) {
    $('#filter-booking-form').waitMe();
    $.post('/booking/book-seat', {seat_id: seatId, order_id: orderId}, function (res) {
        $('#filter-booking-form').waitMe('hide');
        if (res.success) {
            $('.seat-item[data-id="' + seatId + '"]').attr('data-status', 'incomplete');
        } else {
            alert(res.message);
        }
    });
}

function cancelBooking(orderDetailId) {
    $('#filter-booking-form').waitMe();
    $.ajax({
        url: '/booking/' + orderDetailId,
        type: 'DELETE',
        success: function (res) {
            $('#filter-booking-form').waitMe('hide');
            if (res.success) {
                $('.seat-item[data-book-id="' + orderDetailId + '"]').attr('data-status', '').attr('data-book-id', '');
            } else {
                alert(res.message);
            }
        }
    });
}
