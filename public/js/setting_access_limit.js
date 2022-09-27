const { createApp } = Vue
createApp({
    data() {
        return {
            limitDomains: SETTINGS.limit_domains || [],
            limitIPs: SETTINGS.limit_ips || [],
            selectedDomains: [],
            selectedIPs: [],
            watchlistIPs: SETTINGS.ip_watchlist,
            selectedWatchlistKeys: []
        }
    },
    methods: {
        addLimitIP() {
            const currentApp = this;
            const settingValue = $('[name=limit_ip]').val();
            if (!settingValue) {
                $('[name=limit_ip]').focus();
            } else {
                if (this.limitIPs.indexOf(settingValue) >= 0) {
                    alert('IP đã được chọn');
                } else {
                    $.post('/settings/access-limit', {key: 'limit_ips', value: settingValue}, function (res) {
                        if (res.success) {
                            $('[name=limit_ip]').val('');
                            currentApp.limitIPs.push(settingValue);
                        } else {
                            alert(res.message);
                        }
                    })
                }
            }
        },
        toggleSelectIP(ip) {
            const index = this.selectedIPs.indexOf(ip);
            if (index >= 0) {
                this.selectedIPs.splice(index, 1);
            } else {
                this.selectedIPs.push(ip);
            }
        },
        removeLimitIP() {
            const currentObj = this;
            if (confirm('Xác nhận xóa?')) {
                $.ajax({
                    url: '/settings/access-limit',
                    type: 'DELETE',
                    data: {
                        key: 'limit_ips',
                        value: this.selectedIPs
                    },
                    success: function(res) {
                        if (res.items) {
                            currentObj.limitIPs = res.items;
                        }
                    }
                });
            }
        },
        addLimitDomain() {
            const currentApp = this;
            const settingValue = $('[name=limit_domain]').val();
            if (!settingValue) {
                $('[name=limit_domain]').focus();
            } else {
                if (this.limitDomains.indexOf(settingValue) >= 0) {
                    alert('Domain đã được chọn');
                } else {
                    $.post('/settings/access-limit', {key: 'limit_domains', value: settingValue}, function (res) {
                        if (res.success) {
                            $('[name=limit_domain]').val('');
                            currentApp.limitDomains.push(settingValue);
                        } else {
                            alert(res.message);
                        }
                    })
                }
            }
        },
        toggleSelectDomain(domain) {
            const index = this.selectedDomains.indexOf(domain);
            if (index >= 0) {
                this.selectedDomains.splice(index, 1);
            } else {
                this.selectedDomains.push(domain);
            }
        },
        removeLimitDomain() {
            const currentObj = this;
            if (confirm('Xác nhận xóa?')) {
                $.ajax({
                    url: '/settings/access-limit',
                    type: 'DELETE',
                    data: {
                        key: 'limit_domains',
                        value: this.selectedDomains
                    },
                    success: function(res) {
                        if (res.items) {
                            currentObj.limitDomains = res.items;
                        }
                    }
                });
            }
        },
        toggleSelectWatchlistIP(key) {
            const index = this.selectedWatchlistKeys.indexOf(key);
            if (index >= 0) {
                this.selectedWatchlistKeys.splice(index, 1);
            } else {
                this.selectedWatchlistKeys.push(key);
            }
        },
        updateWatchlistIpLimit() {
            $.post('/settings/access-limit', {key: 'ip_watchlist_limit', value: $('[name=ip_watchlist_limit]').val()}, function (res) {
                if (res.success) {
                    $.notify('Cập nhật thành công!', 'success');
                } else {
                    $.notify(res.message, 'error');
                }
            })
        },
        removeWatchlistIp() {
            const currentObj = this;
            if (confirm('Xác nhận xóa?')) {
                $.ajax({
                    url: '/settings/access-limit',
                    type: 'DELETE',
                    data: {
                        key: 'ip_watchlist',
                        value: this.selectedWatchlistKeys
                    },
                    success: function(res) {
                        if (res.items) {
                            currentObj.selectedWatchlistKeys = [];
                            currentObj.watchlistIPs = res.items;
                        }
                    }
                });
            }
        },
        removeAllWatchlistIp() {
            const currentObj = this;
            if (confirm('Xác nhận xóa?')) {
                $.ajax({
                    url: '/settings/access-limit',
                    type: 'DELETE',
                    data: {
                        key: 'ip_watchlist',
                        value: 'all'
                    },
                    success: function(res) {
                        if (res.items) {
                            currentObj.watchlistIPs = res.items;
                        }
                    }
                });
            }
        }
    }
}).mount('#access-limit-form');
