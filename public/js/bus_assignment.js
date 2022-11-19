const { createApp } = Vue
createApp({
    data() {
        return {
            isHoliday: false,
            buses: BUSES || [],
            drivers: DRIVERS || [],
            busOrders: BUS_ORDERS || [],
            countdown: {},
            intervalCountdown: []
        }
    },
    mounted() {
        const currentApp = this;
        const fromSelect = $('#from-select-chosen');
        fromSelect.change(function() {
            currentApp.loadToLocations();
        });

        $('#to-select-chosen, [name=pickup_date]').change(function() {
            currentApp.loadRouteHours();
        });

        fromSelect.trigger('change');

        this.busOrders.forEach((busOrder, index) => {
            currentApp.busOrders[index]['disabled'] = false;
            if (busOrder.bus_assign) {
                currentApp.busOrders[index]['disabled'] = true;
                switch (busOrder.bus_assign.status) {
                    case 'started':
                        currentApp.initTimer(busOrder.bus_assign);
                        break;
                }
                let findIndex = this.drivers.findIndex(driver => driver.id == busOrder.bus_assign.bus_driver_id_01);
                if (findIndex >= 0) {
                    this.drivers[findIndex].bus_order = busOrder.id + 'bus_driver_1';
                }
                findIndex = this.drivers.findIndex(driver => driver.id == busOrder.bus_assign.bus_driver_id_02);
                if (findIndex >= 0) {
                    this.drivers[findIndex].bus_order = busOrder.id + 'bus_driver_2';
                }
                findIndex = this.buses.findIndex(bus => bus.id == busOrder.bus_assign.bus_id);
                if (findIndex >= 0) {
                    this.buses[findIndex].bus_order = busOrder.id + 'bus_id';
                }
            }
        })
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
                $(event.target).waitMe();
                $.post('/booking/assign/confirm', data, function (result) {
                    $(event.target).waitMe('hide');
                    if (result.code === 200) {
                        currentApp.busOrders[busOrderIndex]['status'] = 'finish';
                        if (result.bus_assign) {
                            currentApp.busOrders[busOrderIndex]['bus_assign'] = result.bus_assign;
                            currentApp.busOrders[busOrderIndex]['disabled'] = true;
                            currentApp.changeStatusRelation(result.bus_assign, 'assigned');
                        }
                    } else {
                        alert("Assign Fail!! Error: " + result.msg);
                    }
                });
            }
        },
        cancelAssign(busAssignId, event) {
            if (confirm('Xác nhận thay đổi thông tin chuyến xe?')) {
                const currentApp = this;
                $(event.target).waitMe();
                $.post('/booking/assign/cancel', {bus_assign_id: busAssignId}, function (result) {
                    $(event.target).waitMe('hide');
                    if (result.code === 200) {
                        currentApp.resetBusState(busAssignId);
                    } else {
                        alert("Cancel Fail!! Error: " + result.msg);
                    }
                });
            }
        },
        busStart(busAssignId, event) {
            if (confirm('Xác nhận khởi hành chuyến xe?')) {
                const currentApp = this;
                $(event.target).waitMe();
                $.post('/booking/assign/start', {bus_assign_id: busAssignId}, function (result) {
                    $(event.target).waitMe('hide');
                    if (result.code === 200) {
                        if (result.bus_assign) {
                            const busOrderIndex = currentApp.busOrders.findIndex(item => item.bus_assign.id == busAssignId);
                            currentApp.busOrders[busOrderIndex].bus_assign = result.bus_assign;
                            currentApp.initTimer(result.bus_assign);
                        }
                    } else {
                        alert("Start Fail!! Error: " + result.msg);
                    }
                });
            }
        },
        changeStatusRelation(busAssign, status) {
            let index = 0;
            if (busAssign.bus_driver_id_01) {
                index = this.drivers.findIndex(driver => driver.id == busAssign.bus_driver_id_01);
                if (index >= 0) {
                    this.drivers[index].work_status = status;
                    if (status === 'free') {
                        this.drivers[index].bus_order = '';
                    }
                }
            }
            if (busAssign.bus_driver_id_02) {
                index = this.drivers.findIndex(driver => driver.id == busAssign.bus_driver_id_02);
                if (index >= 0) {
                    this.drivers[index].work_status = status;
                    if (status === 'free') {
                        this.drivers[index].bus_order = '';
                    }
                }
            }
            if (busAssign.bus_id) {
                index = this.buses.findIndex(bus => bus.id == busAssign.bus_id);
                if (index >= 0) {
                    this.buses[index].work_status = status;
                    if (status === 'free') {
                        this.buses[index].bus_order = '';
                    }
                }
            }
        },
        resetStartedBus(busAssignId, event) {
          if (confirm('Xác nhận reset chuyến xe?')) {
              const currentApp = this;
              $(event.target).waitMe();
              $.post('/booking/assign/reset', {bus_assign_id: busAssignId}, function (result) {
                  $(event.target).waitMe('hide');
                  if (result.code === 200) {
                      currentApp.resetBusState(busAssignId);
                  } else {
                      alert("Reset Fail!! Error: " + result.msg);
                  }
              });
          }
        },
        initTimer(busAssign) {
            const currentApp = this;
            const timer = busAssign.timer.split(':');
            const seconds = (+timer[0]) * 60 * 60 + (+timer[1]) * 60 + (+timer[2]);
            const endTime = moment.tz(busAssign.hour_start, TIMEZONE).add(seconds, 'seconds');
            let remainingSeconds = endTime.diff(moment().tz(TIMEZONE), 'seconds');
            this.intervalCountdown[busAssign.bus_order_id] = setInterval(function () {
                if (remainingSeconds > 0) {
                    currentApp.countdown[busAssign.bus_order_id] = new Date(remainingSeconds * 1000).toISOString().slice(11, 19);
                    remainingSeconds -= 1;
                } else {
                    currentApp.completed(busAssign);
                    clearInterval(currentApp.intervalCountdown[busAssign.bus_order_id]);
                }
            }, 1000);
        },
        completed(busAssign) {
            const busOrderIndex = this.busOrders.findIndex(item => item.bus_assign.id == busAssign.id);
            this.busOrders[busOrderIndex].bus_assign.status = 'completed';
        },
        handleSelectDriver(event) {
            const prevValue = parseInt($(event.target).attr('data-prev')) || 0;
            const driverId = parseInt(event.target.value) || 0;
            if (prevValue !== driverId) {
                let index = 0;
                if (prevValue > 0) {
                    index = this.drivers.findIndex(driver => driver.id == prevValue);
                    if (index >= 0) {
                        this.drivers[index].work_status = 'free';
                        this.drivers[index].bus_order = '';
                    }
                }
                if (driverId > 0) {
                    index = this.drivers.findIndex(driver => driver.id == driverId);
                    if (index >= 0) {
                        this.drivers[index].work_status = 'busy';
                        this.drivers[index].bus_order = $(event.target).closest('.bus-assign-item').find('[name=bus_order_id]').val() + $(event.target).attr('name');
                    }
                }
            }
            $(event.target).attr('data-prev', driverId);
        },
        handleSelectBus(event) {
            const prevValue = parseInt($(event.target).attr('data-prev')) || 0;
            const busId = parseInt(event.target.value) || 0;
            if (prevValue !== busId) {
                let index = 0;
                if (prevValue > 0) {
                    index = this.buses.findIndex(bus => bus.id == prevValue);
                    if (index >= 0) {
                        this.buses[index].work_status = 'free';
                        this.buses[index].bus_order = '';
                    }
                }
                if (busId > 0) {
                    index = this.buses.findIndex(bus => bus.id == busId);
                    if (index >= 0) {
                        this.buses[index].work_status = 'busy';
                        this.buses[index].bus_order = $(event.target).closest('.bus-assign-item').find('[name=bus_order_id]').val() + $(event.target).attr('name');
                    }
                }
            }
            $(event.target).attr('data-prev', busId);
        },
        resetBusState(busAssignId) {
            const busOrderIndex = this.busOrders.findIndex(item => item.bus_assign.id == busAssignId);
            clearInterval(this.intervalCountdown[this.busOrders[busOrderIndex]['id']]);
            this.busOrders[busOrderIndex]['status'] = 'pending';
            this.busOrders[busOrderIndex]['disabled'] = false;
            this.changeStatusRelation(this.busOrders[busOrderIndex].bus_assign, 'free');
            delete this.busOrders[busOrderIndex].bus_assign;
        }
    }
}).mount('#bus-assignment-app');
