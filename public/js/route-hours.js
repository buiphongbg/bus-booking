const { createApp } = Vue

createApp({
    data() {
        return {
            routeHours: {},
            editingItems: [],
            expandedRoutes: []
        }
    },
    methods: {
        toggleRouteHours(routeId) {
            const index = this.expandedRoutes.indexOf(routeId);
            if (index >= 0) {
                this.expandedRoutes.splice(index, 1);
            } else {
                this.expandedRoutes.push(routeId);
                if (this.routeHours[routeId] === undefined) {
                    this.loadRouteHours(routeId)
                }
                setTimeout(function () {
                    $('select.select-select2').select2();
                }, 200);
            }
        },
        loadRouteHours(id) {
            const currApp = this;
            $.get('/route-hours/get-list', {route_id: id}, function (res) {
                if (res.success) {
                    currApp.routeHours[id] = res.route_hours;
                    setTimeout(function () {
                        $('select.select-select2').select2();
                    }, 200);
                }
            })
        },
        addRouteHour(event) {
            const currApp = this;
            const wrapperElm = $(event.target).closest('tr');
            const formData = this.getInputsData(wrapperElm);
            const routeId = wrapperElm.find('[name=route_id]').val();
            $.post('/route-hours', formData, function (res) {
                if (res.success) {
                    wrapperElm.find('input.form-control').val('');
                    wrapperElm.find('[type=checkbox]').prop('checked', false);
                    currApp.loadRouteHours(routeId);
                }
            });
        },
        editRouteHour(routeHourId, event) {
            this.editingItems.push(routeHourId);
            const wrapperElm = $(event.target).closest('tr');
            wrapperElm.find('input').prop('readonly', false);
            wrapperElm.find('input[type=checkbox]').prop('disabled', false);
            wrapperElm.find('select').prop('disabled', false);
            wrapperElm.find('input').first().focus();
        },
        cancelEditRouteHour(routeHourId, event) {
            const index = this.editingItems.indexOf(routeHourId);
            if (index > -1) {
                this.editingItems.splice(index, 1);
            }
            const wrapperElm = $(event.target).closest('tr');
            wrapperElm.find('input').prop('readonly', true);
            wrapperElm.find('select').prop('disabled', true);
            wrapperElm.find('input[type=checkbox]').prop('disabled', true);
        },
        updateRouteHour(routeHourId, event) {
            const currApp = this;
            const wrapperElm = $(event.target).closest('tr');
            const formData = this.getInputsData(wrapperElm);
            $.ajax({
                url: '/route-hours/' + routeHourId,
                type: 'PUT',
                data: formData,
                success: function (res) {
                    if (res.success) {
                        currApp.loadRouteHours(res.route_hour.route_id);
                        currApp.cancelEditRouteHour(routeHourId, event);
                    }
                }, error: function () {

                }
            });
        },
        deleteRouteHour(routeHourId, event) {
            if (confirm('Confirm delete?')) {
                const currApp = this;
                $.ajax({
                    url: '/route-hours/' + routeHourId,
                    type: 'DELETE',
                    success: function (res) {
                        if (res.success) {
                            currApp.routeHours[res.route_id] = currApp.routeHours[res.route_id].
                                filter(item => item.id !== routeHourId);
                        }
                    }, error: function () {

                    }
                });
            }
        },
        getInputsData(wrapperElm) {
            let data = {};
            wrapperElm.find('input, select').each(function () {
                if ($(this).is(':checkbox')) {
                    if ($(this).is(':checked')) {
                        data[$(this).attr('name')] = $(this).val();
                    } else {
                        data[$(this).attr('name')] = '';
                    }
                } else {
                    data[$(this).attr('name')] = $(this).val();
                }
            });
            return data;
        }
    }
}).mount('#route-hours-app')
