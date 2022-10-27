const { createApp } = Vue
createApp({
    data() {
        return {
            levels: {},
            upperRows: parseInt(LAYOUT_CONFIG.upper_rows) || 0,
            lowerRows: parseInt(LAYOUT_CONFIG.lower_rows) || 6,
            columns: parseInt(LAYOUT_CONFIG.columns) || 5,
            upperBackSeats: parseInt(LAYOUT_CONFIG.upper_back_seats) || 5,
            lowerBackSeats: parseInt(LAYOUT_CONFIG.lower_back_seats) || 0,
            selectedAction: '',
            selectedCells: [],
            seatIds: LAYOUT_CONFIG.seat_ids || {},
            cellsType: LAYOUT_CONFIG.cells_type || {},
            preview: false,
            originalValues: {}
        }
    },
    created() {
        this.loadBusLevels();
        this.originalValues = JSON.parse(JSON.stringify(this));
    },
    watch: {
        upperRows() {
            this.loadBusLevels();
        },
        lowerRows() {
            this.loadBusLevels();
        },
        upperBackSeats() {
            this.loadBusLevels();
        },
        lowerBackSeats() {
            this.loadBusLevels();
        }
    },
    methods: {
        loadBusLevels() {
            let levels = [
                {
                    id: 'A',
                    title: 'Tầng dưới',
                    rows: this.lowerRows,
                    back_seats: this.lowerBackSeats
                }
            ];
            if (this.upperRows > 0) {
                levels = [
                    {
                        id: 'B',
                        title: 'Tầng trên',
                        rows: this.upperRows,
                        back_seats: this.upperBackSeats
                    },
                    {
                        id: 'A',
                        title: 'Tầng dưới',
                        rows: this.lowerRows,
                        back_seats: this.lowerBackSeats
                    }
                ];
            }
            this.levels = levels;
        },
        selectCell(event) {
            if (this.selectedAction !== 'seat_id') {
                const id = $(event.target).data('id').toString();
                const key = this.selectedCells.indexOf(id);
                if (key === -1) {
                    this.selectedCells.push(id);
                } else {
                    this.selectedCells.splice(key, 1);
                }
            } else {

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
        resetBuildForm() {
            console.log(this.originalValues.seatIds);
            this.levels = this.originalValues.levels;
            this.upperRows = this.originalValues.upperRows;
            this.lowerRows = this.originalValues.lowerRows;
            this.columns = this.originalValues.columns;
            this.upperBackSeats = this.originalValues.upperBackSeats;
            this.lowerBackSeats = this.originalValues.lowerBackSeats;
            this.selectedAction = '';
            this.selectedCells = [];
            this.seatIds = this.originalValues.seatIds;
            this.cellsType = this.originalValues.cellsType;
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
            if (Object.keys(this.seatIds).length === 0) {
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
                    if (level.back_seats > 0) {
                        for (let index = level.back_seats; index >= 1; index--) {
                            const cellId = level.id + '' + index;
                            if (this.cellsType[cellId] === undefined || this.cellsType[cellId] !== 'aisle') {
                                this.seatIds[cellId] = level.id + seatIndex;
                                seatIndex++;
                            }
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
                upper_back_seats: this.upperBackSeats,
                lower_back_seats: this.lowerBackSeats,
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
