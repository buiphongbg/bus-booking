const { createApp } = Vue
createApp({
    data() {
        return {
            allowBookingDaysAhead: SETTINGS.allow_booking_days_ahead || 15,
            allowBookingDaysAheadUpdate: false,
            allowBookingUntil: SETTINGS.allow_booking_until || '',
            allowBookingUntilUpdate: false,
            bookFromLocations: {},
            usersBookFromLocation: {},
            changeHolidayTicketRoles: SETTINGS.allow_change_holiday_ticket_roles || [],
        }
    },
    mounted() {
        const currentApp = this;
        this.bookFromLocations = Object.values(BookFromLocations);
        this.usersBookFromLocation = Object.values(UsersBookFromLocation);
        $('.booking-until-datepicker').datepicker().on('changeDate', function(e) {
            const inputElm = $(e.target).find('input');
            currentApp.allowBookingUntil = inputElm.val();
        });
        console.log(this.changeHolidayTicketRoles);
    },
    watch: {
        allowBookingDaysAhead(newValue, oldValue) {
            if (newValue !== oldValue) {
                this.allowBookingDaysAheadUpdate = true;
            } else {
                this.allowBookingDaysAheadUpdate = false;
            }
        },
        allowBookingUntil(newValue, oldValue) {
            if (newValue !== oldValue) {
                this.allowBookingUntilUpdate = true;
            } else {
                this.allowBookingUntilUpdate = false;
            }
        }
    },
    methods: {
        updateRestriction(key, event) {
            const currentObj = this;
            const settingValue = $('[name=' + key + ']').val()
            $.post('/settings/restrictions', {key: key, value: settingValue}, function (res) {
                if (res.success) {
                    switch (key) {
                        case 'allow_booking_days_ahead':
                            currentObj.allowBookingDaysAheadUpdate = false;
                            break;
                        case 'allow_booking_until':
                            currentObj.allowBookingUntilUpdate = false;
                            break;
                    }
                }
            });
        },
        updateRestrictionItem(key, event) {
            const currentApp = this;
            const settingValue = $('[name=' + key + ']').val();
            let index = -1;
            switch (key) {
                case 'only_book_from_locations':
                    index = currentApp.bookFromLocations.findIndex(element => {
                        if (element.id === settingValue) {
                            return true;
                        }
                        return false;
                    });
                    break;
                case 'users_booking_from_location':
                    index = currentApp.usersBookFromLocation.findIndex(element => {
                        if (element.id === settingValue) {
                            return true;
                        }
                        return false;
                    });
                    break;
                case 'allow_change_holiday_ticket_roles':
                    index = currentApp.changeHolidayTicketRoles.findIndex(role => {
                        if (role === settingValue) {
                            return true;
                        }
                        return false;
                    });
                    break;
            }
            if (index === -1) {
                $.post('/settings/restrictions/item', {key: key, value: settingValue}, function (res) {
                    if (res.success) {
                        const name = $('[name=' + key + '] option:selected').text();
                        switch (key) {
                            case 'only_book_from_locations':
                                currentApp.bookFromLocations.push({
                                    id: settingValue,
                                    name: name
                                });
                                break;
                            case 'users_booking_from_location':
                                currentApp.usersBookFromLocation.push({
                                    id: settingValue,
                                    name: name
                                });
                                break;
                            case 'allow_change_holiday_ticket_roles':
                                currentApp.changeHolidayTicketRoles.push(settingValue);
                                break;
                        }
                    }
                });
            }
        },
        removeRestrictionItem(key, id, event) {
            if (confirm('Confirm remove?')) {
                const currentApp = this;
                $.ajax({
                    url: '/settings/restrictions/item',
                    type: 'DELETE',
                    data: {
                        key: key,
                        value: id
                    },
                    success: function (res) {
                        if (res.success) {
                            switch (key) {
                                case 'only_book_from_locations':
                                    currentApp.bookFromLocations = currentApp.bookFromLocations.filter(function (user) {
                                        return user.id !== id;
                                    });
                                    break;
                                case 'users_booking_from_location':
                                    currentApp.usersBookFromLocation = currentApp.usersBookFromLocation.filter(function (user) {
                                        return user.id !== id;
                                    });
                                    break;
                                case 'allow_change_holiday_ticket_roles':
                                    currentApp.changeHolidayTicketRoles = currentApp.changeHolidayTicketRoles.filter(function (role) {
                                        return role !== id;
                                    });
                                    break;
                            }
                        }
                    }, error: function (res) {
                        console.log(res);
                    }
                })
            }
        }
    }
}).mount('#restrictions-form');
