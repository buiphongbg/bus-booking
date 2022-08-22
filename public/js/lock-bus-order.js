const { createApp } = Vue
createApp({
    data() {
        return {
            listBusOrders: {},
            toLocations: {},
            routeHours: {},
            startDate: '',
            fromLocationId: 0,
            toLocationId: 0,
            routeHourId: '',
            urlParams: {},
            changedItems: []
        }
    },
    mounted() {
        $('.input-datepicker').datepicker().on(
            'changeDate', () => { this.startDate = $('[name=start_date]').val() }
        );
        const urlParams = new URLSearchParams(window.location.search);
        this.urlParams = urlParams;
        if (urlParams.has('start_date')) {
            this.startDate = urlParams.get('start_date');
        }
        if (urlParams.has('from_id')) {
            this.fromLocationId = urlParams.get('from_id');
            this.loadToLocations();
        }
        dayjs.extend(window.dayjs_plugin_customParseFormat);
    },
    watch: {
        startDate() {
            this.getListRouteHours();
        },
        fromLocationId() {
            this.getListRouteHours();
        },
        toLocationId() {
            this.getListRouteHours();
        }
    },
    methods: {
        loadToLocations() {
            const currentApp = this;
            $.get('/booking/to-locations', {
                from_location_id: currentApp.fromLocationId
            }, function (result) {
                currentApp.toLocations = result;
                if (currentApp.urlParams.has('to_id')) {
                    currentApp.toLocationId = currentApp.urlParams.get('to_id');
                }
            });
        },
        getListRouteHours() {
            if (!this.startDate || this.toLocationId === 0) {
                this.routeHours = {};
            } else {
                const currentApp = this;
                let pickupDate = dayjs($('[name=pickup_date]').val(), "DD-MM-YYYY").format('YYYY-MM-DD');
                if (pickupDate < dayjs().format('YYYY-MM-DD')) {
                    alert('Không thể chọn lại ngày trong quá khứ.');
                } else {
                    $.ajax({
                        url : "/route-hour/ajax/getAll",
                        data : {
                            from_id: currentApp.fromLocationId,
                            to_id: currentApp.toLocationId,
                            pickup_date: currentApp.startDate
                        },
                        type : 'POST',
                        dataType : 'json',
                        success : function(result) {
                            if (result.route_hours) {
                                currentApp.routeHours = result.route_hours;
                                if (currentApp.urlParams.has('route_hour_id')) {
                                    currentApp.routeHourId = currentApp.urlParams.get('route_hour_id');
                                }
                            } else {
                                currentApp.routeHours = {};
                            }
                        }, error: function (e) {
                            console.log(e);
                            currentApp.routeHours = {};
                        }
                    });
                }
            }
        },
        getListBusOrder() {
            const currentObject = this;
            const form = $('#page-lock-bus-management .form-filter');
            if (history.pushState) {
                const formData = new FormData(form.get(0));
                const queryString = new URLSearchParams(formData).toString();
                const newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + '?' + queryString;
                window.history.pushState({path: newUrl},'', newUrl);
            }
            currentObject.listBusOrders = {};
            currentObject.changedItems = [];
            $.get('/bus-orders/lock-management/list-bus', form.serialize(), function (res) {
                if (res.list_bus) {
                    currentObject.listBusOrders = res.list_bus;
                }
            })
        },
        handleChangeOption(bookingCode) {
            if (this.changedItems.indexOf(bookingCode) === -1) {
                this.changedItems.push(bookingCode)
            }
        },
        updateConfig(busOrder, event) {
            const currentApp = this;
            const trElm = $(event.target).closest('tr');
            trElm.waitMe();
            $.post('/bus-orders/lock-management/lock-bus', {
                bus_route_id: busOrder.route.id,
                route_hour_id: busOrder.pick_up_route_hour_id,
                bus_index: busOrder.index,
                bus_type_id: busOrder.bus_type.id,
                date_to_start: currentApp.startDate,
                lock: trElm.find("[name='lock_bus_order[" + busOrder.booking_code + "]']:checked").val()
            }, function (res) {
                trElm.waitMe('hide');
                if (res.success) {
                    const index = currentApp.changedItems.indexOf(busOrder.booking_code);
                    if (index > -1) {
                        currentApp.changedItems.splice(index, 1);
                    }
                } else {
                    alert(res.message)
                }
            });
        },
        cancelUpdateConfig(busOrder, event) {
            const index = this.changedItems.indexOf(busOrder.booking_code);
            if (index > -1) {
                this.changedItems.splice(index, 1);
            }
            const parentElm = $(event.target).closest('tr');
            const lockStatus = parentElm.attr('data-lock-status');
            if (lockStatus === 'true') {
                parentElm.find('[type=radio][value=1]').prop('checked', true);
            } else {
                parentElm.find('[type=radio][value=0]').prop('checked', true);
            }
        }
    }
}).mount('#page-lock-bus-management');
