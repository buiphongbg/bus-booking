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
    .seat-item {
        border: 1px solid #ddd;
        min-height: 50px;
        padding: 5px;
        position: relative;
    }
    .flex-row-seats {
        display: flex;
        flex-flow: row wrap;
    }
    .flex-row-seats .seat-item {
        flex: 1;
    }
    h4 {
        margin: 10px 0 5px;
    }
    .mb-10 {
        margin-bottom: 10px;
    }
    .seat-item.disabled svg {
        width: 100%;
        height: 100%;
        position: absolute;
        top: 0;
        left: 0;
    }
    .seat-item.disabled svg line {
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
    @foreach($seats_layout as $floor => $seat_layouts)
        @php $seat_index = $seat_layouts['total'] @endphp
        <h4>Tầng {{ $seat_layouts['floor_index'] == 'up' ? ' trên ' : ' dưới ' }} {{ $floor }}</h4>
        <div class="row mb-10">
            @foreach($seat_layouts['columns'] as $column)
                <div class="col-md-12">
                    @for($row = 1; $row <= $column[1]; $row++)
                        <div class="row">
                            @if($column[0] == 3)
                                @php $wrapper = '<div class="col-md-4">'; $end_wrapper = '</div>'; @endphp
                            @else
                                @php $wrapper = ''; $end_wrapper = '' @endphp
                                <div class="col-md-12">
                                    <div class="flex-row-seats">
                                        @endif
                                        @for($seat = 1; $seat <= $column[0]; $seat++)
                                            @if(in_array($seat_index, $seat_layouts['disable']))
                                                {!! $wrapper !!}
                                                <div class="seat-item disabled">
                                                    <svg>
                                                        <line x1="0" y1="100%" x2="100%" y2="0" />
                                                        <line x1="0" y1="0" x2="100%" y2="100%" />
                                                    </svg>
                                                </div>
                                                {!! $end_wrapper !!}
                                            @else
                                                {!! $wrapper !!}
                                                @php
                                                    $cssClass = 'available';
                                                @endphp
                                                <div class="seat-item {{ $cssClass }}" data-id="{{ $floor . $seat_index }}">
                                                    {{ $seat_index }}
                                                </div>
                                                {!! $end_wrapper !!}
                                            @endif
                                            @php $seat_index-- @endphp
                                        @endfor
                                        @if($column[0] != 3)
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endfor
                </div>
            @endforeach
        </div>
    @endforeach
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


