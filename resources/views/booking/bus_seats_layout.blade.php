<style>
    * {
        -webkit-box-sizing: border-box;
        -moz-box-sizing: border-box;
        box-sizing: border-box;
    }
    .wrapper {
        width: 1130px;
        margin: 0 auto;
    }
    .row {
        margin-left: -15px;
        margin-right: -15px;
    }
    .row:after {
        content: '';
        display: block;
        clear: both;
    }
    .col-md-12, .col-md-4 {
        float: left;
        position: relative;
        min-height: 1px;
        padding-left: 15px;
        padding-right: 15px;
    }
    .col-md-12 {
        width: 100%;
    }
    .col-md-4 {
        width: 33.33333333%;
    }
    h4 {
        margin: 10px 0 5px;
    }
    .mb-10 {
        margin-bottom: 10px;
    }
    .bus-seat-layout .columns-wrapper {
        margin-bottom: 20px;
    }
    .bus-seat-layout .back-seats-wrapper {
        display: flex;
        border: 1px solid #333;
        border-bottom: 0;
        border-right: 0;
    }
    .bus-seat-layout .back-seats-wrapper .cell-item {
        flex: 1 1 0;
        border-right: 1px solid #333;
    }
    .bus-seat-layout .cells-wrapper:first-child .cell-item {
        border-top: 1px solid #333;
    }
    .bus-seat-layout .cells-wrapper {
        display: flex;
        border-left: 1px solid #333;
    }
    .bus-seat-layout .cell-item {
        flex: 1 1 0;
        height: 40px;
        border: 1px solid #333;
        border-top: 0;
        border-left: 0;
        padding: 5px;
    }
    .bus-seat-layout .cell-item.selected {
        background-color: #C09853 !important;
    }
    .bus-seat-layout .cell-item.aisle {
        background-color: #3c763d;
        color: #fff;
    }
    .bus-seat-layout .cell-item.non-seat {
        background-color: #9e9e9e;
        color: #fff;
    }

    .bus-seat-layout .back-seats-wrapper .cell-item {
        flex: 1 1 0;
        border-right: 1px solid #333;
        border-bottom: 0;
    }

    .bus-seat-layout.view .has-back-seat .cells-wrapper:first-child .cell-item.aisle {
        border-top: 1px solid #333 !important;
    }
    .bus-seat-layout.view .cell-item {
        height: auto;
        min-height: 50px;
        position: relative;
    }
    .bus-seat-layout.view .cell-item.aisle {
        width: 80px;
        border-bottom: 0;
        border-top: 0;
        flex: 0 0 auto;
        background-color: #fff;
    }
    .bus-seat-layout.view .cell-item.non-seat svg {
        width: 100%;
        height: 100%;
        position: absolute;
        top: 0;
        left: 0;
    }
    .bus-seat-layout.view .cell-item.non-seat svg line {
        stroke: rgb(255, 0, 0);
        stroke-width: 1;
    }
</style>
<div class="wrapper">
    <div class="row">
        <div class="col-md-12">
            <div class="mb-10">
                Thứ: ________________ Ngày: ____________________ Giờ: __________ Số xe: ___________ Tài xế: _______________________
            </div>
            <div class="mb-10">
                CA TRỰC: ____________________________________ NV: __________________________ TỔNG KHÁCH: _________________
            </div>
        </div>
    </div>
    @include('booking.seats_layout', ['layout_config' => $bus_type->layout_config, 'booked_seats' => null])
    <div class="row">
        <div class="col-md-12">
            <div class="mb-10">
                FROM: ____________________&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;TO: ____________________
            </div>
            <div>
                Khởi hành: _________________
            </div>
        </div>
    </div>
</div>


