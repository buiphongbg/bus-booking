function verifyAgentCode() {
    let agentCode = prompt('Nhập mã nhân viên của bạn:');
    $.get('/start/check-agent-code', {agent_code: agentCode}, function (res) {
        if (res.success) {
            if (res.url) {
                window.location.href = res.url;
            }
        } else {
            alert(res.message);
        }
    });
}
