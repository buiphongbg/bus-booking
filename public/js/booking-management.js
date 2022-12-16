const { createApp } = Vue
createApp({
    data() {
        return {
            currentOrderDetail: {},
            routeHours: {},
            agentCode: '',
            listBusOrders: {},
            availableSeats: {},
            selectedBusOrder: {},
            selectedHour: '',
            selectedSeatId: '',
            selectedCustomerId: 0,
            selectedStatus: '',
            selectedCheckId: '',
            selectedBookingIds: [],
            selectedOrderDetails: [],
            processBookingIds: [],
            cancelRefundType: ''
        }
    },
    mounted() {
        const currentApp = this;
        $('#select-route-id').select2({
            ajax: {
                url: '/booking-management/routes',
                dataType: 'json',
                data: function (term, page) {
                    return {
                        q: term,
                        page_limit: 30,
                        page: page
                    };
                },
                results: function (data, page) {
                    return {results: data.items, more: page};
                }
            }
        });
        $('#from-select-chosen').change(function() {
            currentApp.loadToLocations();
        });
        $('#from-select-chosen').trigger('change');
        dayjs.extend(window.dayjs_plugin_customParseFormat);
    },
    watch: {
        currentOrderDetail() {
            if (this.currentOrderDetail.cancel_fee > 0) {
                if (this.currentOrderDetail.cancel_fee >= this.currentOrderDetail.price) {
                    this.cancelRefundType = 'no_refund'
                } else {
                    this.cancelRefundType = 'charge'
                }
            } else {
                this.cancelRefundType = 'full'
            }
        }
    },
    methods: {
        resetCurrentOrderDetail() {
            this.currentOrderDetail = {
                id: 0,
                route_name: '',
                price: 0,
                seat_id: '',
                cancel_fee: 0
            };
        },
        loadModalCancelBooking(event) {
            const currentApp = this;
            modalConfirmAgentCode(function (res, agentCode) {
                $.post('/booking-management/verify-agent-code', {code: agentCode}, function (res) {
                    if (res.success) {
                        currentApp.agentCode = agentCode;
                        const orderDetailId = $(event.target).data('id');
                        const modalItem = $('#modal-cancel-booking');

                        currentApp.resetCurrentOrderDetail();

                        modalItem.modal('show');
                        modalItem.waitMe();
                        $.get('/booking-management/bus-orders/' + orderDetailId, function (res) {
                            modalItem.waitMe('hide');
                            if (res.success) {
                                currentApp.currentOrderDetail = res.order_detail;
                            }
                        });
                    } else {
                        alert(res.message);
                    }
                });
            })
        },
        loadModalConfirmPaymentBooking(event) {
            const currentApp = this;

            modalConfirmAgentCode(function (res, agentCode) {
                $.post('/booking-management/verify-agent-code', {code: agentCode}, function (res) {
                    if (res.success) {
                        currentApp.agentCode = agentCode;
                        const orderDetailId = $(event.target).data('id');
                        currentApp.processBookingIds = currentApp.selectedBookingIds;
                        if (orderDetailId) {
                            currentApp.processBookingIds = [orderDetailId]
                        }

                        const modalItem = $('#modal-confirm-payment-booking');

                        currentApp.resetCurrentOrderDetail();

                        modalItem.modal('show');
                        modalItem.waitMe();
                        $.get('/booking-management/bus-orders', {booking_ids: currentApp.processBookingIds}, function (res) {
                            modalItem.waitMe('hide');
                            if (res.success) {
                                if (res.order_details) {
                                    currentApp.selectedOrderDetails = res.order_details;
                                }
                            }
                        });
                    } else {
                        alert(res.message);
                    }
                });
            });
        },
        confirmCancelBooking() {
            const modal = $('#modal-cancel-booking');
            const form = $('#modal-cancel-booking .form-cancel-booking');
            if (form.get(0).checkValidity()) {
                modal.waitMe();
                const orderDetailId = $('#modal-cancel-booking .form-cancel-booking [name=bus_order_detail_id]').val();
                $.ajax({
                    url: '/booking-management/bus-orders/' + orderDetailId,
                    type: 'DELETE',
                    data: form.serialize(),
                    success: function (res) {
                        modal.waitMe('hide');
                        if (res.success) {
                            if (res.message) {
                                alert(res.message);
                            }
                            if (res.invoice_url) {
                                window.open(res.invoice_url);
                            }
                            window.location.reload();
                        } else {
                            alert(res.message);
                        }
                    }, error: function (res) {
                        console.log(res);
                        alert('Đã có lỗi xảy ra.')
                        modal.waitMe('hide');
                    }
                });
            } else {
                form.get(0).reportValidity();
            }
        },
        confirmPaymentBooking() {
            const modal = $('#modal-confirm-payment-booking');
            const form = $('#modal-confirm-payment-booking .form-payment-booking');
            if (form.get(0).checkValidity()) {
                modal.waitMe();
                let data = form.serializeArray();
                this.processBookingIds.forEach(function (bookId) {
                    data.push({name: 'order_detail_ids[]', value: bookId});
                });
                data.push({name: 'agent_code', value: this.agentCode});

                $.ajax({
                    url: '/booking-management/bus-orders/confirm-payment',
                    type: 'PUT',
                    data: data,
                    success: function (res) {
                        modal.waitMe('hide');
                        if (res.success) {
                            if (res.summary_url) {
                                window.open(res.summary_url, '_blank').focus();
                            }
                            window.location.reload();
                        } else {
                            alert(res.message);
                        }
                    }, error: function (res) {
                        console.log(res);
                        alert('Đã có lỗi xảy ra.')
                        modal.waitMe('hide');
                    }
                });
            } else {
                form.get(0).reportValidity();
            }
        },
        loadOrderDetailInfo(orderDetailId) {
            const currentApp = this;
            $.get('/booking-management/bus-orders/' + orderDetailId, function (res) {
                if (res.success) {
                    currentApp.currentOrderDetail = res.order_detail;
                }
            });
        },
        loadModalChangeDate(event) {
            const currentApp = this;
            modalConfirmAgentCode(function (res, agentCode) {
                $.post('/booking-management/verify-agent-code', {code: agentCode}, function (res) {
                    if (res.success) {
                        currentApp.agentCode = agentCode;
                        const orderDetailId = $(event.target).data('id');
                        const modalItem = $('#modal-change-date-booking');
                        currentApp.loadOrderDetailInfo(orderDetailId);
                        modalItem.modal('show');
                    } else {
                        alert(res.message);
                    }
                });
            });
        },
        getListRouteHours() {
            const currentApp = this;
            let pickupDate = dayjs($('#modal-change-date-booking [name=pickup_date]').val(), "DD-MM-YYYY").format('YYYY-MM-DD');
            if (pickupDate < dayjs().format('YYYY-MM-DD')) {
                alert('Không thể chọn lại ngày trong quá khứ.');
            } else {
                $.ajax({
                    url : "/route-hour/ajax/getAll",
                    data : {
                        from_id: this.currentOrderDetail.from_id,
                        to_id: this.currentOrderDetail.to_id,
                        pickup_date: $('#modal-change-date-booking [name=pickup_date]').val()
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
        },
        getListBusForChange() {
            const currentApp = this;
            currentApp.selectedHour = '';
            $.get('/booking-management/buses-for-change', $('#modal-change-date-booking form').serialize(), function (res) {
                if (res.success) {
                    if (res.bus_orders) {
                        currentApp.listBusOrders = res.bus_orders;
                        currentApp.selectedHour = $('#modal-change-date-booking form [name=route_hour_id] option:selected').text();
                    }
                } else {
                    alert(res.message);
                }
            })
        },
        selectBusOrder(busOrder) {
            this.selectedBusOrder = busOrder;
            this.getAvailableSeats(busOrder.code);
        },
        getAvailableSeats(busOrderCode) {
            const currentApp = this;
            $.get('/booking-management/available-seats', {
                bus_order_code: busOrderCode,
                route_hour_id: currentApp.selectedBusOrder.route_hour_id,
                start_time: $('#modal-change-date-booking [name=route_hour_id]').find(':selected').text()
            }, function (res) {
                currentApp.availableSeats = [];
                if (res.success) {
                    if (res.seats) {
                        const modalItem = $('#modal-select-seat');
                        modalItem.modal('show');
                        currentApp.availableSeats = res.seats;
                    }
                }
            })
        },
        confirmChangeDate(seatId) {
            $('#modal-confirm-change-date').modal('show');
            $('#modal-confirm-change-date .change-to-date').html(this.selectedBusOrder.date_to_start);
            this.selectedSeatId = seatId;
        },
        submitChangeDate(seatId, busOrderCode, routeHourId) {
            $('#modal-select-seat').waitMe();
            $.post('/booking-management/change-date', {
                start_date: $('#modal-change-date-booking [name=pickup_date]').val(),
                seat_id: seatId,
                bus_order_code: busOrderCode,
                route_hour_id: routeHourId,
                current_order_detail_id: this.currentOrderDetail.id,
                agent_code: this.agentCode
            }, function (res) {
                if (res.success) {
                    if (res.summary_url) {
                        window.open(res.summary_url, '_blank').focus();
                    }
                    window.location.reload();
                } else {
                    $('#modal-select-seat').waitMe('hide');
                    alert(res.message);
                }
            });
        },
        selectBooking(event) {
            const target = event.target;
            if ($(target).prop('checked')) {
                if (this.selectedBookingIds.length === 0) {
                    this.selectedStatus = $(target).data('status');
                    this.selectedCustomerId = $(target).data('customer');
                    this.selectedCheckId = $(target).data('check-id');
                }
                this.selectedBookingIds.push($(target).val());
            } else {
                const index = this.selectedBookingIds.indexOf($(target).val());
                if (index > -1) {
                    this.selectedBookingIds.splice(index, 1);
                }
                if (this.selectedBookingIds.length === 0) {
                    this.selectedStatus = '';
                    this.selectedCustomerId = 0;
                    this.selectedCheckId = '';
                }
            }
        },
        loadToLocations() {
            if ($('[name=from_id]').val()) {
                $.get('/booking/to-locations', {
                    from_location_id: $('[name=from_id]').val()
                }, function (result) {
                    $('#to-select-chosen').empty();
                    $('#to-select-chosen').append($('<option>',{
                        value: "0",
                        text : "Chon noi den"
                    }));
                    for (const [key, element] of Object.entries(result)) {
                        $('#to-select-chosen').append($('<option>', {
                            value: element.id,
                            text : element.name
                        }));
                    }
                    $('#to-select-chosen').val($('#to-select-chosen').data('id'));
                });
            }
        },
        loadBookingForm(bookingId, event) {
            const form = $(event.target).parent().find('form');
            modalConfirmAgentCode(function (res, agentCode) {
                $.post('/booking-management/verify-agent-code', {code: agentCode}, function (res) {
                    if (res.success) {
                        form.find('[name=agent_code]').val(agentCode);
                        form.submit();
                    } else {
                        alert(res.message);
                    }
                });
            });
        }
    }
}).mount('#page-booking-management');

