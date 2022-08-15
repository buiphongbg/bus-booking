const { createApp } = Vue
createApp({
    data() {
        return {
            listBusOrders: {},
            toLocations: {},
            routeHours: {},
            startDate: '',
            fromLocationId: 0,
            toLocationId: 0
        }
    },
    mounted() {
        $('.input-datepicker').datepicker().on(
            'changeDate', () => { this.startDate = $('[name=start_date]').val() }
        );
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
            const currObj = this;
            $.get('/booking/to-locations', {
                from_location_id: $('[name=from_id]').val()
            }, function (result) {
                currObj.toLocations = result;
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
            $.get('/bus-orders/lock-management/list-bus', $('#page-lock-bus-management .form-filter').serialize(), function (res) {
                if (res.list_bus) {
                    currentObject.listBusOrders = res.list_bus;
                }
            })
        },
        updateConfig(busOrder) {
            console.log(busOrder)
        }
    }
}).mount('#page-lock-bus-management');
