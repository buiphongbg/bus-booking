function modalConfirmAgentCode(callback) {
    $('#modal-confirm-agent-code').modal('show');
    setTimeout(function () {
        $('#modal-confirm-agent-code [name=agent_code]').focus();
    }, 500);
    let submitBtn = $('#modal-confirm-agent-code [type=submit]');
    let agentCodeInput = $('#modal-confirm-agent-code [name=agent_code]');
    submitBtn.off();
    submitBtn.click(function () {
        $.post('/booking-management/verify-agent-code', {code: agentCodeInput.val()}, function (res) {
            if (res.success) {
                $('#modal-confirm-agent-code').modal('hide');
                callback(res, agentCodeInput.val());
                agentCodeInput.val('');
            } else {
                alert(res.message);
                $('#modal-confirm-agent-code [name=agent_code]').val('');
            }
        })
    });
}
