let isHoliday = false;
let currentStartTime = null;

$(document).ready(function() {
    $('#from-select-chosen').change(function() {
        loadToLocations();
    });
    loadToLocations();

    $('#to-select-chosen, [name=pickup_date], #bus-select-chosen').change(function() {
        loadRouteHours();
    });

    $('#filter-booking-form').submit(function () {
        if (this.checkValidity()) {
            let agentCode = $('[name=agent_code]').val();
            if (!agentCode) {
                modalConfirmAgentCode(function (res, agentCode) {
                    submitBookingForm(agentCode)
                })
            } else {
                submitBookingForm(agentCode)
            }
            return false;
        } else {
            this.reportValidity();
        }
    });

    $('#booking-seats-form').on('click', '.seat-item.available', function () {
        let orderCode = $(this).closest('.order-item').find('[name=bus_order_code]').val();
        let bookId = $(this).attr('data-book-id');
        if (bookId) {
            cancelBooking(bookId);
        } else {
            makeBooking($(this).data('id'), orderCode);
        }
        checkSeatInfo(orderCode);
    });

    $('#booking-seats-form').on('click', '.seat-item.booked-item.hold', function () {
        if ($(this).find('input').length > 0) {
            if (confirm('Xác nhận hủy chọn ghế?')) {
                let orderCode = $(this).closest('.order-item').find('[name=bus_order_code]').val();
                let bookId = $(this).attr('data-book-id');
                if (bookId) {
                    cancelBooking(bookId, orderCode);
                }
            }
        }
    });

    $(document).on('change', '.can-check-price-input', function () {
        let busTypeId = $('[name=bus_type_id]').val();
        let pickupDate = $('[name=pickup_date]').val();
        let pickupHour = $('[name=route_hour_id]').val();
        $('#booking-seats-form').html('');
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
            if (response.vip_number) {
                $('#modal-confirm-booking [name=vip_number]').val(response.vip_number);
            }
            if (response.alt_phone) {
                $('#modal-confirm-booking [name=alt_phone]').val(response.alt_phone);
            }
        },
        onSearchComplete: function (query, suggestions) {
            if (suggestions.length !== 1 || (suggestions.length === 1 && suggestions[0].data !== $('#modal-confirm-booking [name=phone]').val())) {
                $('#modal-confirm-booking [name=email]').val('');
                $('#modal-confirm-booking [name=vip_number]').val('');
                $('#modal-confirm-booking [name=name]').val('');
                $('#modal-confirm-booking [name=alt_phone]').val('');
            }
        }
    });

    $('#booking-seats-form').on('click', '.bus-order-item', function () {
        $('#booking-seats-form .bus-order-item').removeClass('active');
        $(this).addClass('active');
        loadSeatLayout($(this).data('code'), $(this).data('route-hour-id'));
    });

    $(document).on('keydown', '.booked-seat-note', function (event) {
        if (event.keyCode === 13) {
            event.preventDefault();
            if ($(this).text().length > 100) {
                alert('Nội dung ghi chú không quá 100 ký tự. Ghi chú chưa được lưu!');
            } else {
                $(this).blur();
                updateBookingNote(event.target);
            }
        } else {
            if (event.which !== 8 && $(this).text().length >= 100) {
                event.preventDefault();
            }
        }
    });

    $(document).on('keyup', '.booked-seat-note', function (event) {
        if (event.which !== 8 && $(this).text().length >= 100) {
            event.preventDefault();
        }
    });

    handleHolidayUpdate();
});

$(window).scroll(function(e){
    const $el = $('.bus-booking-info');
    const currentWidth = $el.innerWidth();
    const parentOffset = $('#booking-seats-form').get(0).offsetTop;
    if ($(document).scrollTop() >= parentOffset) {
        $el.addClass('fixed').css('width', currentWidth);
    } else {
        $el.removeClass('fixed').css('width', 'auto');
    }
});

function submitBookingForm(agentCode) {
    $('#filter-booking-form [name=agent_code]').val(agentCode);
    $('#filter-booking-form').waitMe();
    $.post('/booking/create', $('#filter-booking-form').serialize(), function (res) {
        $('#filter-booking-form').waitMe('hide');
        $('[name=agent_code]').val('');
        if (res.list_bus) {
            currentStartTime = $('#hour-select-choosen option:selected').text();
            initSubscriber(res.booking_code);
            $('#booking-seats-form').html(res.list_bus);
            $('#booking-seats-form .bus-order-item:first-child').trigger('click');
            checkCanMakeConfirm();

            const preloadBusCode = $('[name=preload_bus_code]').val();
            if (preloadBusCode) {
                $('.bus-order-item[data-code="' + preloadBusCode + '"]').click();
            }
        } else {
            if (!res.success && res.message) {
                alert(res.message);
            }
        }
    }).fail(function (error) {
        $('[name=agent_code]').val('');
        $('#filter-booking-form').waitMe('hide');
        if (error.status == 422) {
            alert(error.responseJSON.message);
        } else {
            alert('Có lỗi xảy ra, vui lòng thử lại sau');
        }
    });
}

function loadSeatLayout(bookingCode, routeHourId) {
    $.get('/booking/seat-layout', {
        booking_code: bookingCode,
        route_hour_id: routeHourId,
        start_time: $('[name=route_hour_id]').find(':selected').text()
    }, function (res) {
        $('#filter-booking-form').waitMe('hide');
        if (res.html) {
            initSubscriber(res.booking_code);
            /*if (res.booking_id) {
                disableCustomerInfoForm();
            }*/
            $('#current-booking-id').val(res.booking_id);
            $('#bus-layout').html(res.html);
            checkCanMakeConfirm();
            if (res.customer) {
                loadCustomerInfo(res.customer);
            }
            checkSeatInfo(res.booking_code);
            checkStyleBookedSeats();

            var ce = document.querySelector('[contenteditable]')
            if (ce) {
                ce.addEventListener('paste', function (e) {
                    e.preventDefault()
                    var text = e.clipboardData.getData('text/plain')
                    document.execCommand('insertText', false, text)
                })
            }
        } else {
            if (!res.success && res.message) {
                alert(res.message);
            }
        }
    });
}

function makeBooking(seatId, orderCode) {
    let seatItem = $('#booking-order-' + orderCode + ' .seat-item[data-id="' + seatId + '"]');
    let formWrapper = seatItem.closest('.order-item');
    formWrapper.waitMe();
    $.post('/booking/book-seat', {
        start_location_id: $('#from-select-chosen').val(),
        pickup_time: $('#hour-select-choosen option:selected').text(),
        seat_id: seatId,
        order_code: orderCode,
        route_hour_id: $('[name=route_hour_id]').val(),
        agent_id: $('[name=agent_id]').val()
    }, function (res) {
        formWrapper.waitMe('hide');
        if (res.success) {
            updateSeatStatus(seatId, 'hold', res.id, orderCode, null, true);
            checkCanMakeConfirm();
        } else {
            alert(res.message);
        }
    });
}

function cancelBooking(orderDetailId, orderCode) {
    let seatItem = $('.seat-item[data-book-id="' + orderDetailId + '"]');
    let formWrapper = seatItem.closest('.order-item');
    formWrapper.waitMe();
    $.ajax({
        url: '/booking/' + orderDetailId,
        type: 'DELETE',
        success: function (res) {
            formWrapper.waitMe('hide');
            if (res.success) {
                removeBookedSeat(orderDetailId);
            } else {
                alert(res.message);
            }
        }
    });
}

function confirmBooking() {
    let bookDetailIds = $("[name='book_ids[]']").map(function() { return $(this).val();}).get();
    let customerInfo = {};
    let paymentMethod = '';
    let note = '';

    const form = $('#modal-confirm-booking .customer-booking-form');

    if (form.get(0).checkValidity()) {
        $.each($('#modal-confirm-booking').find('form').serializeArray(), function() {
            switch (this.name) {
                case 'payment_method':
                    paymentMethod = this.value;
                    break;
                case 'note':
                    note = this.value;
                    break;
                default:
                    customerInfo[this.name] = this.value;
                    break;
            }
        });
        $.post('/booking/confirm', {
            book_detail_ids: bookDetailIds,
            customer_info: customerInfo,
            payment_method: paymentMethod,
            booking_id: $('#current-booking-id').val(),
            note: note
        }, function (res) {
            if (res.success) {
                alert('Xác nhận đặt chỗ thành công!');
                $('#modal-confirm-booking').modal('hide');
                $('#current-booking-id').val('');
                form.get(0).reset();
                if (res.summary_url) {
                    window.location.href = res.summary_url;
                } else {
                    $('.bus-order-item.active').trigger('click');
                }
            } else {
                alert(res.message);
            }
        });
    } else {
        form.get(0).reportValidity();
    }
}

function updateSeatStatus(seatId, status, bookId, orderCode, seatInfo, isOwner) {
    let seatItem = $('#booking-order-' + orderCode + ' .seat-item[data-id="' + seatId + '"]');
    switch (status) {
        case 'complete':
            seatItem.attr('data-status', 'complete').attr('data-book-id', bookId);
            seatItem.addClass('complete');
            seatItem.removeClass('available hold booked-item confirm');
            seatItem.find('input').remove();
            break;
        case 'confirm':
            seatItem.attr('data-status', 'confirm').attr('data-book-id', bookId);
            seatItem.addClass('confirm');
            seatItem.removeClass('available hold booked-item');
            seatItem.find('input').remove();
            break;
        case 'hold':
            seatItem.attr('data-status', 'hold').attr('data-book-id', bookId);
            seatItem.addClass('booked-item hold');
            seatItem.removeClass('available');
            if (isOwner === true) {
                if (seatItem.find('input').length === 0) {
                    seatItem.append('<input type="hidden" name="book_ids[]" value="' + bookId + '"/>');
                }
            }
            break;
    }
    if (seatInfo && seatInfo.customer_name) {
        seatItem.find('.seat-info').html('<span>' + seatInfo.customer_name + '</span><span>' + seatInfo.customer_phone + '</span>');
    }
    checkSeatInfo($('.order-item [name=bus_order_code]').val());
    checkCanMakeConfirm();
    checkStyleBookedSeats();
}

function removeBookedSeat(bookId) {
    let seatItem = $('.seat-item[data-book-id="' + bookId + '"]');
    seatItem.attr('data-status', '').attr('data-book-id', '');
    seatItem.removeClass('booked-item hold complete confirm').addClass('available');
    seatItem.find('input').remove();
    seatItem.find('.seat-info').html('');
    checkSeatInfo(seatItem.closest('.order-item').find('[name=bus_order_code]').val());
    checkCanMakeConfirm();
}

function updateBookingNote(noteElm) {
    $.post('/booking/seat-note', {
        book_id: $(noteElm).data('id'),
        note: $(noteElm).html()
    }, function (res) {
        if (!res.success) {
            alert(res.message);
        }
    });
}

function initSubscriber(bookingCode) {
    console.log('InitSubscriber: ' + bookingCode);
    Echo.channel('booking.' + bookingCode)
        .listen('.booking.updated', (data) => {
            console.log('Booking updated.', data);
            if (data.start_time <= currentStartTime && (!data.end_time || data.end_time > currentStartTime)) {
                updateSeatStatus(data.seat_id, data.status, data.book_detail_id, data.order_code, data.seat_info,false);
            }
        })
        .listen('.booking.cancelled', (data) => {
            console.log('Booking cancelled.', data);
            if (data.reason && data.reason === 'hold_timeout') {
                if ($('.seat-item[data-book-id="' + data.book_detail_id + '"] input').length > 0) {
                    alert('The seat ' + data.seat_id + ' selected too long');
                }
            }
            removeBookedSeat(data.book_detail_id);
        });
}

function checkCanMakeConfirm() {
    let bookingItems = $(".booked-item [name='book_ids[]']");
    let canMake = false;
    bookingItems.each(function (index, item) {
        if ($(item).closest('.booked-item').attr('data-status') === 'hold') {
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

function checkSeatInfo(bookingCode) {
    let bookedSeatIds = [];
    $('.booked-item').each(function (index, item) {
        bookedSeatIds.push($(item).data('id'));
    });
    $.get('/booking/seat-info', {
        order_code: bookingCode,
        route_hour_id: $('.bus-order-item[data-code=' + bookingCode + ']').data('route-hour-id'),
        seat_ids: bookedSeatIds
    }, function (res) {
        if (res.booked_routes) {
            let totalMidpointCount = $('.order-item').data('midpoint-count');
            let tableContent = $('.list-booked-seats-info tbody');
            tableContent.html('');
            for (const [seatId, bookedInfo] of Object.entries(res.booked_routes)) {
                let listBookedRoute = '';
                let listReservedRoute = '';
                for (const [status, listLocation] of Object.entries(bookedInfo)) {
                    switch (status) {
                        case 'complete':
                            listBookedRoute = listLocation.map((element) => {
                                return element.from_name + ' - ' + element.to_name;
                            }).join('; ');
                            break;
                        case 'confirm':
                            listReservedRoute = listLocation.map((element) => {
                                return element.from_name + ' - ' + element.to_name;
                            }).join('<br>+ ');
                            break;
                    }
                }
                if (listBookedRoute || listReservedRoute) {
                    tableContent.append('<tr>' +
                        '<td>' + seatId + '</td>' +
                        '<td>' + bookedInfo.midpoint_count + '/' + totalMidpointCount + '</td>' +
                        '<td>' + listBookedRoute + '</td>' +
                        '<td>' + listReservedRoute + '</td>' +
                        '</tr>');
                }
            }
        }
        if (res.bus_info) {
            const routeName = $('#from-select-chosen option:selected').text() + ' - '
                + $('#to-select-chosen option:selected').text();
            $('#bus-order-start-date').html(res.bus_info.start_date);
            $('#bus-order-route').html(routeName);
            $('#bus-order-start-time').html($('#hour-select-choosen option:selected').text());
            $('#bus-order-seat-complete').html(res.bus_info.seat_statistic.complete);
            $('#bus-order-seat-confirm').html(res.bus_info.seat_statistic.confirm);
            $('#bus-order-seat-remaining').html(res.bus_info.seat_statistic.remaining);
        }
    });
}

function loadToLocations() {
    if ($('[name=from_id]').val()) {
        $.get('/booking/to-locations', {
            from_location_id: $('[name=from_id]').val()
        }, function (result) {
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
            $('#to-select-chosen').val($('#to-select-chosen').attr('data-id'));

            if ($('[name=agent_code]').val()) {
                setTimeout(function () {
                    $('#filter-booking-form').submit();
                }, 300);
            }
        });
    }
}

function loadRouteHours() {
    let canCheck = true;
    if (!$('[name=bus_type_id]').val()) {
        $('[name=bus_type_id]').focus();
        canCheck = false;
    }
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
                    $('#hour-select-choosen').trigger('change');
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

function disableCustomerInfoForm() {
    $('.customer-booking-form input').prop('disabled', true);
}

function enableCustomerInfoForm() {
    $('.customer-booking-form input').prop('disabled', false);
}

function loadCustomerInfo(customerInfo) {
    $('.customer-booking-form [name=phone]').val(customerInfo.phone);
    $('.customer-booking-form [name=email]').val(customerInfo.email);
    $('.customer-booking-form [name=name]').val(customerInfo.name);
    $('.customer-booking-form [name=alt_phone]').val(customerInfo.alt_phone);
    $('.customer-booking-form [name=vip_number]').val(customerInfo.vip_number);
}

function handleHolidayUpdate() {
    Echo.channel('holiday_config')
        .listen('.holiday.updated', (data) => {
            console.log('holiday updated.', data);
            handleHolidayChanged(data.holiday.start_date, data.holiday.end_date);
        })
        .listen('.holiday.deleted', (data) => {
            console.log('holiday deleted.', data);
        });
}

function handleHolidayChanged(fromDate, toDate) {
    if ($('[name=pickup_date]').val()) {
        let checkDate = dayjs($('[name=pickup_date]').val(), "DD-MM-YYYY").format('YYYY-MM-DD');
        if (checkDate <= toDate && checkDate >= fromDate) {
            if (!isHoliday) {
                loadRouteHours();
            }
        } else {
            if (isHoliday) {
                loadRouteHours();
            }
        }
    }
}

function checkStyleBookedSeats() {
    $('.seat-item.complete').each(function () {
        if ($(this).next().hasClass('complete')) {
            $(this).addClass('white-border');
        }
    });
}
function printBookingForm() {
    $('header, #page-sidebar, #filter-booking-form, footer, .list-bus-wrapper, #page-content h5, #nav-info').addClass('hide-print');
    javascript:window.print();
}

