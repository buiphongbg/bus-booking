const { createApp } = Vue
createApp({
    data() {
        return {
            levels: {},
            upperRows: parseInt(LAYOUT_CONFIG.upper_rows) || 0,
            lowerRows: parseInt(LAYOUT_CONFIG.lower_rows) || 0,
            columns: parseInt(LAYOUT_CONFIG.columns) || 0,
            //backSeats: parseInt(LAYOUT_CONFIG.back_seats),
            backSeats: 5,
            selectedAction: '',
            selectedCells: [],
            seatIds: LAYOUT_CONFIG.seat_ids,
            cellsType: LAYOUT_CONFIG.cells_type,
            preview: false
        }
    },
    created() {
        this.loadBusLevels();
    },
    watch: {
        upperRows() {
            this.loadBusLevels();
        },
        lowerRows() {
            this.loadBusLevels();
        }
    },
    methods: {
        loadBusLevels() {
            let levels = [
                {
                    id: 'A',
                    title: 'Tầng dưới',
                    rows: this.lowerRows
                }
            ];
            if (this.upperRows > 0) {
                levels = [
                    {
                        id: 'B',
                        title: 'Tầng trên',
                        rows: this.upperRows
                    },
                    {
                        id: 'A',
                        title: 'Tầng dưới',
                        rows: this.lowerRows
                    }
                ];
            }
            this.levels = levels;
        },
        selectCell(event) {
            const id = $(event.target).data('id').toString();
            const key = this.selectedCells.indexOf(id);
            if (key === -1) {
                this.selectedCells.push(id);
            } else {
                this.selectedCells.splice(key, 1);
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
            for (let key in this.levels) {
                let level = this.levels[key];
                let seatIndex = 1;
                for (let row = level.rows; row >= 1; row--) {
                    for (let column = this.columns; column >= 1; column--) {
                        const cellId = level.id + '' + row + '' + column;
                        if (this.cellsType[cellId] === undefined || (this.cellsType[cellId] !== 'aisle' && this.cellsType[cellId] !== 'non-seat')) {
                            this.seatIds[cellId] = level.id + seatIndex;
                            seatIndex++;
                        }
                    }
                }
                if (this.backSeats > 0) {
                    for (let index = this.backSeats; index >= 1; index--) {
                        const cellId = level.id + '' + index;
                        if (this.cellsType[cellId] === undefined || this.cellsType[cellId] !== 'aisle') {
                            this.seatIds[cellId] = level.id + seatIndex;
                            seatIndex++;
                        }
                    }
                }
            }
        },
        buildBusLayout() {
            $.post('/bus-types/draw/' + BUS_TYPE_ID, {
                levels: this.levels,
                upper_rows: this.upperRows,
                lower_rows: this.lowerRows,
                columns: this.columns,
                back_seats: this.backSeats,
                seat_ids: this.seatIds,
                cells_type: this.cellsType
            }, function (res) {
                if (res.success) {
                    alert('Cập nhật thành công!');
                } else {
                    alert(res.message);
                }
            })
        },
        previewBusLayout() {
            this.preview = true;
        },
        editBusLayout() {
            this.preview = false;
        }
    }
}).mount('#build-bus-layout');
