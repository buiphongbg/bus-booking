const { createApp } = Vue

createApp({
    data() {
        return {
            routeHours: {},
            editingItems: []
        }
    },
    methods: {
        loadRouteHours(id) {
            const currApp = this;
            $.get('/route-hours/get-list', {route_id: id}, function (res) {
                if (res.success) {
                    currApp.routeHours[id] = res.route_hours;
                }
            })
        },
        addRouteHour(event) {
            const formData = this.getInputsData($(event.target).closest('tr'));
            $.post('/route-hours', formData, function (res) {

            });
        },
        editRouteHour(routeHourId, event) {
            this.editingItems.push(routeHourId);
            const wrapperElm = $(event.target).closest('tr');
            wrapperElm.find('select, input').prop('readonly', false);

        },
        cancelEditRouteHour(routeHourId, event) {
            const index = this.editingItems.indexOf(routeHourId);
            if (index > -1) {
                this.editingItems.splice(index, 1);
            }
            const wrapperElm = $(event.target).closest('tr');
            wrapperElm.find('select, input').prop('readonly', true);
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
                        currApp.cancelEditRouteHour(routeHourId, event);
                    }
                }, error: function () {

                }
            });
        },
        getInputsData(wrapperElm) {
            let data = {};
            wrapperElm.find('input, select').each(function () {
                data[$(this).attr('name')] = $(this).val();
            });
            return data;
        }
    }
}).mount('#route-hours-app')
