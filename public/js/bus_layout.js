const { createApp } = Vue
createApp({
    data() {
        return {
            levels: parseInt(LAYOUT_CONFIG.levels),
            rows: parseInt(LAYOUT_CONFIG.rows),
            columns: parseInt(LAYOUT_CONFIG.columns),
            //backSeats: parseInt(LAYOUT_CONFIG.back_seats),
            backSeats: 5,
            selectedAction: '',
            selectedCells: [],
            seatIds: LAYOUT_CONFIG.seat_ids,
            cellsType: LAYOUT_CONFIG.cells_type
        }

    },
    methods: {
        selectCell(event) {
            const id = $(event.target).data('id').toString();
            if (this.selectedCells.indexOf(id) === -1) {
                this.selectedCells.push(id);
            }
        },
        applySelectedCells() {
            switch (this.selectedAction) {
                case 'aisle':
                    this.setAisle();
                    break;
                case 'non_seat':
                    this.setNonSeat();
                    break;
                case 'seat_id':
                    this.setSeatId();
                    break;
            }
        },
        removeSelectedCells() {
            this.selectedCells = [];
            this.selectedAction = '';
        },
        setAisle() {
            const currentApp = this;
            this.selectedCells.forEach(function (id) {
                currentApp.cellsType[id] = 'aisle';
                currentApp.seatIds[id] = '';
            });
            this.selectedCells = [];
        },
        setNonSeat() {
            const currentApp = this;
            this.selectedCells.forEach(function (id) {
                currentApp.cellsType[id] = 'non-seat';
                currentApp.seatIds[id] = '';
            });
            this.selectedCells = [];
        },
        setSeatId() {
            const currentApp = this;
            for (let level = 1; level <= currentApp.levels; level++) {
                let seatIndex = 1;
                for (let row = currentApp.rows; row >= 1; row--) {
                    for (let column = currentApp.columns; column >= 1; column--) {
                        const cellId = level + '' + row + '' + column;
                        if (currentApp.cellsType[cellId] === undefined || currentApp.cellsType[cellId] !== 'aisle') {
                            currentApp.seatIds[cellId] = seatIndex;
                            seatIndex++;
                        }
                    }
                }
            }
        },
        buildBusLayout() {
            $.post('/bus-types/draw/' + BUS_TYPE_ID, {
                levels: this.levels,
                rows: this.rows,
                columns: this.columns,
                back_seats: this.backSeats,
                seat_ids: this.seatIds,
                cells_type: this.cellsType
            }, function (res) {

            })
        }
    }
}).mount('#build-bus-layout');
