function modalConfirmAgentCode(callback) {
    $('#modal-confirm-agent-code').modal('show');
    setTimeout(function () {
        $('#modal-confirm-agent-code [name=agent_code]').focus();
    }, 500);
    let form = $('#modal-confirm-agent-code form');
    let agentCodeInput = $('#modal-confirm-agent-code [name=agent_code]');
    form.off();
    form.submit(function () {
        $.post('/booking-management/verify-agent-code', {code: agentCodeInput.val()}, function (res) {
            if (res.success) {
                $('#modal-confirm-agent-code').modal('hide');
                callback(res, agentCodeInput.val());
                agentCodeInput.val('');
            } else {
                alert(res.message);
                $('#modal-confirm-agent-code [name=agent_code]').val('');
            }
        });
        return false;
    });
}
