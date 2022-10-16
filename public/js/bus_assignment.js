const { createApp } = Vue
createApp({
    data() {
        return {
            isHoliday: false,
            buses: BUSES || [],
            drivers: DRIVERS || [],
            busOrders: BUS_ORDERS || []
        }
    },
    mounted() {
        console.log(this.busOrders);
        const currentApp = this;
        const fromSelect = $('#from-select-chosen');
        fromSelect.change(function() {
            currentApp.loadToLocations();
        });

        $('#to-select-chosen, [name=pickup_date]').change(function() {
            currentApp.loadRouteHours();
        });

        fromSelect.trigger('change');

        dayjs.extend(window.dayjs_plugin_customParseFormat);
    },
    methods: {
        loadToLocations() {
            const toSelectElm = $('#to-select-chosen');
            $.get('/booking/to-locations', {
                from_location_id: $('[name=from_id]').val()
            }, function (result) {
                let selectedItem = toSelectElm.data('value');
                toSelectElm.empty();
                toSelectElm.append($('<option>',{
                    value: "0",
                    text : "Chon noi den"
                }));
                for (const [key, element] of Object.entries(result)) {
                    toSelectElm.append($('<option>', {
                        value: element.id,
                        text : element.name
                    }));
                }
                if (selectedItem) {
                    $('#to-select-chosen option[value=' + selectedItem + ']').prop('selected', true);
                }
                $('[name=pickup_date]').trigger('change');
            });
        },
        loadRouteHours() {
            const currentApp = this;
            let canCheck = true;
            const pickupDateElem = $('[name=pickup_date]');
            const hourSelectElm = $('#hour-select-choosen');

            if (!pickupDateElem.val()) {
                pickupDateElem.focus();
                canCheck = false;
            }
            if (canCheck) {
                $.ajax({
                    url: "/route-hour/ajax/getAll",
                    data: {
                        from_id: $('#from-select-chosen').val(),
                        to_id: $('#to-select-chosen').val(),
                        bus_type_id: $('[name=bus_type_id]').val(),
                        pickup_date: pickupDateElem.val()
                    },
                    type: 'POST',
                    dataType: 'json',
                    success: function (result) {
                        if (null != result.route_hours && !$.isEmptyObject(result.route_hours)) {
                            hourSelectElm.empty();
                            for (const [hour, value] of Object.entries(result.route_hours)) {
                                hourSelectElm.append($('<option>', {
                                    value: value,
                                    text: hour
                                }));
                            }
                            let selectedValue = hourSelectElm.data('value');
                            if (selectedValue) {
                                $('#hour-select-choosen option[value="' + selectedValue + '"]').prop('selected', true);
                            }
                        } else {
                            hourSelectElm.html('<option value="">Không có chuyến xe nào</option>');
                        }
                        if (result.is_holiday) {
                            currentApp.isHoliday = true;
                        } else {
                            currentApp.isHoliday = false;
                        }
                    }, error: function (res) {
                        console.log(res);
                    }
                });
            }
        },
        busConfirm(event) {
            const currentApp = this;
            const inputs = $(event.target).closest('.bus-assign-item').find('input, select');
            let data = {};
            let dataValid = true;
            inputs.each(function () {
                if (this.checkValidity()) {
                    data[$(this).attr('name')] = $(this).val();
                } else {
                    dataValid = false;
                    this.reportValidity();
                }
            });
            const busOrderIndex = this.busOrders.findIndex(item => item.id == data['bus_order_id']);

            if (dataValid) {
                $.post('/booking/assign/confirm', data, function (result) {
                    if(result.code === 200){
                        currentApp.busOrders[busOrderIndex]['status'] = 'finish';
                    }else{
                        alert("Assign Fail!! Error: " + result.msg);
                    }
                });
            }
        },
        busStart(event) {

        }
    }
}).mount('#bus-assignment-app');
