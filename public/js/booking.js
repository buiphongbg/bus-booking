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
            url : "/route-hour/ajax/getAll",
            data : {'from_id' : from_id, 'to_id': to_id},
            type : 'POST',
            dataType : 'json',
            success : function(result) {
                if (null != result) {
                    $('#hour-select-choosen').empty();
                    for (const [hour, value] of Object.entries(result)) {
                        $('#hour-select-choosen').append($('<option>', {
                                value: value,
                                text : hour
                            }));
                    }
                    $('#hour-select-choosen').trigger('change');
                }
            }
        });
    });

    $('#filter-booking-form').submit(function () {
        $('#filter-booking-form').waitMe();
        $.post('/booking/create', $(this).serialize(), function (res) {
            $('#filter-booking-form').waitMe('hide');
            if (res.list_bus) {
                initSubscriber(res.booking_code);
                $('#booking-seats-form').html(res.list_bus);
                $('#booking-seats-form .bus-order-item:first-child').trigger('click');
                checkCanMakeConfirm();
            } else {
                if (!res.success && res.message) {
                    alert(res.message);
                }
            }
        });
        return false;
    });

    $('#booking-seats-form').on('click', '.seat-item.available', function () {
        let orderId = $(this).closest('.order-item').find('[name=bus_order_id]').val();
        let bookId = $(this).attr('data-book-id');
        checkSeatInfo(orderId, $(this).data('id'));
        /*if (bookId) {
            cancelBooking(bookId);
        } else {
            makeBooking($(this).data('id'), orderId);
        }*/
    });

    $('.can-check-price-input').on('change', function () {
        let busTypeId = $('[name=bus_type_id]').val();
        let pickupDate = $('[name=pickup_date]').val();
        let pickupHour = $('[name=route_hour_id]').val();
        if (busTypeId && pickupDate && pickupHour) {
            checkPrice();
        }
    });

    $('#modal-confirm-booking [name=phone]').autocomplete({
        serviceUrl: '/customers/auto-complete',
        paramName: 'phone_number',
        onSelect: function (response) {
            if (response.name) {
                $('#modal-confirm-booking [name=name]').val(response.name);
            }
            if (response.email) {
                $('#modal-confirm-booking [name=email]').val(response.email);
            }
        },
        onSearchComplete: function (query, suggestions) {

        }
    });

    $('#booking-seats-form').on('click', '.bus-order-item', function () {
        $('#booking-seats-form .bus-order-item').removeClass('active');
        $(this).addClass('active');
        loadSeatLayout($(this).data('code'), $(this).data('route-hour-id'));
    });
});

function loadSeatLayout(bookingCode, routeHourId) {
    $.get('/booking/seat-layout', {
        booking_code: bookingCode,
        route_hour_id: routeHourId
    }, function (res) {
        $('#filter-booking-form').waitMe('hide');
        if (res.html) {
            initSubscriber(res.booking_code);
            $('#bus-layout').html(res.html);
            checkCanMakeConfirm();
        } else {
            if (!res.success && res.message) {
                alert(res.message);
            }
        }
    });
}

function makeBooking(seatId, orderId) {
    let seatItem = $('#booking-order-' + orderId + ' .seat-item[data-id="' + seatId + '"]');
    let formWrapper = seatItem.closest('.order-item');
    formWrapper.waitMe();
    $.post('/booking/book-seat', {
        seat_id: seatId,
        order_id: orderId,
        route_hour_id: $('[name=route_hour_id]').val(),
        agent_id: $('[name=agent_id]').val()
    }, function (res) {
        formWrapper.waitMe('hide');
        if (res.success) {
            updateSeatStatus(seatId, 'incomplete', res.id, orderId);
            checkCanMakeConfirm();
        } else {
            alert(res.message);
        }
    });
}

function cancelBooking(orderDetailId) {
    let seatItem = $('.seat-item[data-book-id="' + orderDetailId + '"]');
    let formWrapper = seatItem.closest('.order-item');
    formWrapper.waitMe();
    $.ajax({
        url: '/booking/' + orderDetailId,
        type: 'DELETE',
        success: function (res) {
            formWrapper.waitMe('hide');
            if (res.success) {
                seatItem.attr('data-status', '').attr('data-book-id', '');
                seatItem.find('input').remove();
            } else {
                alert(res.message);
            }
        }
    });
}

function confirmBooking() {
    let bookDetailIds = $("[name='book_ids[]']").map(function() { return $(this).val();}).get();
    let customerInfo = {};
    $.each($('#modal-confirm-booking').find('form').serializeArray(), function() {
        customerInfo[this.name] = this.value;
    });
    $.post('/booking/confirm', {
        book_detail_ids: bookDetailIds,
        customer_info: customerInfo
    }, function (res) {
        if (res.success) {
            alert('Đặt vé thành công!');
            $('#modal-confirm-booking').modal('hide');
            if (res.summary_url) {
                window.location.href = res.summary_url;
            }
        } else {
            alert(res.message);
        }
    });
}

function updateSeatStatus(seatId, status, bookId, orderId) {
    let seatItem = $('#booking-order-' + orderId + ' .seat-item[data-id="' + seatId + '"]');
    switch (status) {
        case 'complete':
            seatItem.attr('data-status', 'complete').attr('data-book-id', '');
            seatItem.find('input').remove();
            break;
        case 'incomplete':
            seatItem.attr('data-status', 'incomplete').attr('data-book-id', bookId);
            if (seatItem.find('input').length === 0) {
                seatItem.append('<input type="hidden" name="book_ids[]" value="' + bookId + '"/>');
            }
            break;
    }
}

function removeBookedSeat(seatId, bookId) {
    let seatItem = $('.seat-item[data-book-id="' + bookId + '"]');
    seatItem.attr('data-status', '').attr('data-book-id', '');
    seatItem.find('input').remove();
}

function initSubscriber(bookingCode) {
    Echo.channel('booking.' + bookingCode)
        .listen('.booking.updated', (data) => {
            console.log('Booking updated.', data);
            updateSeatStatus(data.seat_id, data.status, data.book_detail_id, data.order_id);
        })
        .listen('.booking.cancelled', (data) => {
            console.log('Booking cancelled.', data);
            removeBookedSeat(data.seat_id, data.book_detail_id);
        });
}

function checkCanMakeConfirm() {
    let bookingItems = $(".order-item [name='book_ids[]']");
    let canMake = false;
    bookingItems.each(function (index, item) {
        if ($(item).parent().data('status') === 'incomplete') {
            canMake = true;
        }
    });
    if (canMake) {
        $('.confirm-booking-items').removeClass('hidden');
    } else {
        $('.confirm-booking-items').addClass('hidden');
    }
}

function checkPrice()
{
    $('#gia-ve-xe').waitMe();
    $.get('/booking/check-price', {
        route_hour_id: $('[name=route_hour_id]').val(),
        bus_type_id: $('[name=bus_type_id]').val(),
        pickup_date: $('[name=pickup_date]').val()
    }, function (res) {
        $('#gia-ve-xe').waitMe('hide');
        if (res.success) {
            $('#gia-ve-xe').html(res.formatted_price);
        } else {
            alert(res.message);
        }
    });
}

function checkSeatInfo(bookingCode, seatId) {
    $.get('/booking/seat-info', {
        order_id: bookingCode,
        seat_id: seatId
    }, function (res) {

    });
}

