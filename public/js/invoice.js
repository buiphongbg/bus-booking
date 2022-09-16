function sendETicket() {
    let email = $('[name=email]').val();
    let invoiceCode = $('[name=invoice_code]').val();
    if (!email) {
        email = prompt('Nhập email của khách hàng:');
    }
    if (email && invoiceCode) {
        $.post('/booking/send-e-ticket', {
            email: email,
            invoice_code: invoiceCode
        }, function (res) {

        })
    }
}
