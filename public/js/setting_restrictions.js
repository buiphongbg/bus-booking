const { createApp } = Vue
createApp({
    data() {
        return {
            bookFromLocations: {},
            usersBookFromLocation: {}
        }
    },
    mounted() {
        this.bookFromLocations = Object.values(BookFromLocations);
        this.usersBookFromLocation = Object.values(UsersBookFromLocation);
    },
    methods: {
        updateRestriction(key, event) {
            const settingValue = $('[name=' + key + ']').val()
            $.post('/settings/restrictions', {key: key, value: settingValue}, function (res) {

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
            }
            if (index === -1) {
                $.post('/settings/restrictions/item', {key: key, value: settingValue}, function (res) {
                    if (res.success) {
                        switch (key) {
                            case 'only_book_from_locations':
                                currentApp.bookFromLocations.push({
                                    id: settingValue,
                                    name: $('[name=' + key + '] option:selected').text()
                                });
                                break;
                            case 'users_booking_from_location':
                                currentApp.usersBookFromLocation.push({
                                    id: settingValue,
                                    name: $('[name=' + key + '] option:selected').text()
                                });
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
