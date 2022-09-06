function getAgentCode() {
    $.get('/agents/get-code', function (res) {
        if (res.code) {
            $('[name=code]').val(res.code);
        }
    })
}
