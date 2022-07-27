$(document).ready(function () {
    $('.btn-cancel-booking').click(function () {
        loadModalCancelBooking($(this).data('id'));
        return false;
    });
    $('.btn-confirm-payment').click(function () {
        loadModalConfirmPaymentBooking($(this).data('id'));
        return false;
    });
});

function loadModalCancelBooking(orderDetailId) {
    const modalItem = $('#modal-cancel-booking');
    modalItem.find('[name=bus_order_detail_id]').val(0);
    modalItem.find('.seat-id').html('');
    modalItem.find('.price').html('');
    modalItem.find('.route-name').html('');
    modalItem.modal('show');
    modalItem.waitMe();
    $.get('/booking-management/bus-orders/' + orderDetailId, function (res) {
        modalItem.waitMe('hide');
        if (res.success) {
            modalItem.find('[name=bus_order_detail_id]').val(res.order_detail.id);
            modalItem.find('.seat-id').html(res.order_detail.seat_id);
            modalItem.find('.price').html(res.order_detail.price);
            modalItem.find('.route-name').html(res.order_detail.route_name);
        }
    });
}

function loadModalConfirmPaymentBooking(orderDetailId) {
    const modalItem = $('#modal-confirm-payment-booking');
    modalItem.find('[name=bus_order_detail_id]').val(0);
    modalItem.find('.seat-id').html('');
    modalItem.find('.price').html('');
    modalItem.find('.route-name').html('');
    modalItem.modal('show');
    modalItem.waitMe();
    $.get('/booking-management/bus-orders/' + orderDetailId, function (res) {
        modalItem.waitMe('hide');
        if (res.success) {
            modalItem.find('[name=bus_order_detail_id]').val(res.order_detail.id);
            modalItem.find('.seat-id').html(res.order_detail.seat_id);
            modalItem.find('.price').html(res.order_detail.price);
            modalItem.find('.route-name').html(res.order_detail.route_name);
        }
    });
}

function confirmCancelBooking() {
    const modal = $('#modal-cancel-booking');
    const form = $('#modal-cancel-booking .form-cancel-booking');
    if (form.get(0).checkValidity()) {
        modal.waitMe();
        const orderDetailId = $('#modal-cancel-booking .form-cancel-booking [name=bus_order_detail_id]').val();
        $.ajax({
            url: '/booking-management/bus-orders/' + orderDetailId,
            type: 'DELETE',
            data: form.serialize(),
            success: function (res) {
                modal.waitMe('hide');
                if (res.success) {
                    window.location.reload();
                } else {
                    alert(res.message);
                }
            }, error: function (res) {
                console.log(res);
                alert('Đã có lỗi xảy ra.')
                modal.waitMe('hide');
            }
        });
    } else {
        form.get(0).reportValidity();
    }
}

function confirmPaymentBooking() {
    const modal = $('#modal-confirm-payment-booking');
    const form = $('#modal-confirm-payment-booking .form-payment-booking');
    if (form.get(0).checkValidity()) {
        modal.waitMe();
        const orderDetailId = $('#modal-confirm-payment-booking .form-payment-booking [name=bus_order_detail_id]').val();
        $.ajax({
            url: '/booking-management/bus-orders/confirm/' + orderDetailId,
            type: 'PUT',
            data: form.serialize(),
            success: function (res) {
                modal.waitMe('hide');
                if (res.success) {
                    window.location.reload();
                } else {
                    alert(res.message);
                }
            }, error: function (res) {
                console.log(res);
                alert('Đã có lỗi xảy ra.')
                modal.waitMe('hide');
            }
        });
    } else {
        form.get(0).reportValidity();
    }
}
