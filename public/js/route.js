function confirmDeleteRoute(routeId) {
    $.get('/routes/check-relation/' + routeId, function (res) {
        let confirmMsg = 'Route sẽ ảnh hưởng tới ' + res.child_route + ' route con, ' + res.route_hours + ' route hours và ' +
            res.booking + ' bản ghi đặt chỗ. Xác nhận xóa?';
        if (confirm(confirmMsg)) {
            $.ajax({
                url: '/routes/' + routeId,
                type: 'DELETE',
                success: function (res) {
                    if (res.success) {
                        window.location.reload();
                    } else {
                        alert(res.message);
                    }
                }, error: function (res) {
                    alert('Đã có lỗi xảy ra, vui lòng liên hệ quản trị viên.');
                    console.log(res);
                }
            });
        }
    });
    return false;
}
