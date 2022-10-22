@extends('layouts.master')
@section('title', 'Report Agent')
@section('content')
    @inject('routeService', 'App\Services\RouteService')
    <!-- Page Content -->
    <div id="page-content">
        <div id="agent-report-app">
            <!-- Navigation info -->
            <ul id="nav-info" class="clearfix">
                <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
                <li class="active"><a href="">{{ __('Báo cáo tổng thu của nhân viên theo ngày') }}</a></li>
            </ul>
            <!-- END Navigation info -->
            <div class="page-header page-header-top">
                <div class="row">
                    <div class="col-md-6">
                        {{ __('Báo cáo tổng thu của nhân viên theo ngày') }}
                    </div>
                    <div class="col-md-6 text-right">

                    </div>
                </div>
            </div>
            <form method="get" class="form-filter-report">
                @csrf
                <div class="row">
                    <div class="col-md-2 form-group">
                        <label class="control-label">{{ __('Chọn ngày') }}</label>
                        <div class="input-group date input-datepicker" data-date="{{ \Carbon\Carbon::now()->format('d-m-Y') }}" data-date-format="dd-mm-yyyy">
                            <input type="text" name="start_date" class="form-control" value="{{ request('start_date') }}" required autocomplete="off">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="control-label">{{ __('Chọn Location') }}</label>
                        <select name="location_id" class="form-control" data-value="{{ request('location_id') }}" required v-model="locationId">
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}" @if($location->id == request('location_id')) selected @endif>{{ $location->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="control-label">{{ __('Chọn NV') }}</label>
                        <select name="agent_id" class="form-control" data-value="{{ request('agent_id') }}">
                            <option value="">{{ __('Toàn bộ') }}</option>
                            <option v-for="agent in locationAgents" :value="agent.id" :selected="agent.id == {{ request('agent_id', 0) }}">@{{ agent.name }}</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <label class="control-label">&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary">{{ __('Báo cáo') }}</button>
                        </div>
                    </div>
                </div>
            </form>
            <div class="row">
                <div class="col-md-5 col-sm-12">
                    <table class="table table-striped table-bordered">
                        <thead>
                        <tr>
                            <th>{{ __('Report Date') }}</th>
                            <th>{{ __('Agent ID') }}</th>
                            <th>{{ __('Agent Name') }}</th>
                            <th>{{ __('First act') }}</th>
                            <th>{{ __('Last act') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>{{ $summary['report_date'] ?? '' }}</td>
                            @if(!empty($reportData) && $reportData->count() == 1)
                                <td>{{ $summary['agent_id'] ?? '' }}</td>
                                <td>{{ $summary['agent_name'] ?? '' }}</td>
                                <td>{{ !empty($summary['first_act_at']) ? format_date('H:i', $summary['first_act_at']) : '' }}</td>
                                <td>{{ !empty($summary['last_act_at']) ? format_date('H:i', $summary['last_act_at']) : '' }}</td>
                            @else
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            @endif
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <table id="example-datatables" class="table table-striped table-bordered table-hover">
                @php
                    $summaryByAgent = !empty($reportData) && $reportData->count() > 1;
                @endphp
                <thead>
                <tr>
                    @if($summaryByAgent)
                        <th>{{ __('Agent') }}</th>
                    @endif
                    <th>{{ __('Route') }}</th>
                    <th>{{ __('Date order') }}</th>
                    <th>{{ __('Hour') }}</th>
                    <th>{{ __('Bus Type') }}</th>
                    <th>{{ __('Bus #') }}</th>
                    <th>{{ __('Seat #') }}</th>
                    <th>{{ __('Main Route') }}</th>
                    <th class="bg-light-green">{{ __('Tiền mặt') }}</th>
                    <th class="bg-light-green">{{ __('Chuyển khoản') }}</th>
                    <th class="bg-light-green">{{ __('Thu ĐL') }}</th>
                    <th>{{ __('Total') }}</th>
                </tr>
                </thead>
                <tbody>
                    @if(!empty($reportData))
                        <tr>
                            <td colspan="{{ $summaryByAgent ? 8 : 7 }}"></td>
                            <td class="text-right">
                                {{ number_format($reportData->sum(function ($groupAgentData) {
                                        return $groupAgentData->sum(function ($groupBusOrders) {
                                            return $groupBusOrders->sum(function ($items) {
                                                return $items->sum(function ($agentLogs) {
                                                    return $agentLogs->sum(function ($agentLog) {
                                                        return $agentLog->payment_method == 'cash' ?
                                                            ($agentLog->action == 'cancel' ? -1 * $agentLog->price : $agentLog->price) : 0;
                                                    });
                                                });
                                            });
                                        });
                                    }))
                                }}
                            </td>
                            <td class="text-right">
                                {{ number_format($reportData->sum(function ($groupAgentData) {
                                        return $groupAgentData->sum(function ($groupBusOrders) {
                                            return $groupBusOrders->sum(function ($items) {
                                                return $items->sum(function ($agentLogs) {
                                                    return $agentLogs->sum(function ($agentLog) {
                                                        return $agentLog->payment_method == 'transfer' ?
                                                            ($agentLog->action == 'cancel' ? -1 * $agentLog->price : $agentLog->price) : 0;
                                                    });
                                                });
                                            });
                                        });
                                    }))
                                }}
                            </td>
                            <td class="text-right">
                                {{ number_format($reportData->sum(function ($groupAgentData) {
                                        return $groupAgentData->sum(function ($groupBusOrders) {
                                            return $groupBusOrders->sum(function ($items) {
                                                return $items->sum(function ($agentLogs) {
                                                    return $agentLogs->sum(function ($agentLog) {
                                                        return $agentLog->payment_method == 'agency' ?
                                                            ($agentLog->action == 'cancel' ? -1 * $agentLog->price : $agentLog->price) : 0;
                                                    });
                                                });
                                            });
                                        });
                                    }))
                                }}
                            </td>
                            <td class="text-right">
                                {{ number_format($reportData->sum(function ($groupAgentData) {
                                        return $groupAgentData->sum(function ($groupBusOrders) {
                                            return $groupBusOrders->sum(function ($items) {
                                                return $items->sum(function ($agentLogs) {
                                                    return $agentLogs->sum(function ($agentLog) {
                                                        return $agentLog->action == 'cancel' ? -1 * $agentLog->price : $agentLog->price;
                                                    });
                                                });
                                            });
                                        });
                                    }))
                                }}
                            </td>
                        </tr>
                        @foreach($reportData as $agentId => $groupAgentData)
                            @php
                                if($summaryByAgent) {
                                    $totalRows = 1 + $groupAgentData->sum(function ($groupBusOrders) {
                                            return 1 + $groupBusOrders->sum(function ($items) {
                                                return 1 + $items->sum(function ($agentLogs) {
                                                    return 1 + $agentLogs->count();
                                                });
                                            });
                                        });
                                    $agent = $groupAgentData->first()->first()->first()->first()->agent ?? null;
                                }
                            @endphp
                            <tr>
                                @if($summaryByAgent)
                                    <td rowspan="{{ $totalRows }}">{{ $agent->name ?? '' }}</td>
                                @endif
                                <td colspan="7"></td>
                                <td class="text-right">
                                    {{ number_format($groupAgentData->sum(function ($groupBusOrders) {
                                            return $groupBusOrders->sum(function ($items) {
                                                return $items->sum(function ($agentLogs) {
                                                    return $agentLogs->sum(function ($agentLog) {
                                                        return $agentLog->payment_method == 'cash' ?
                                                            ($agentLog->action == 'cancel' ? -1 * $agentLog->price : $agentLog->price) : 0;
                                                    });
                                                });
                                            });
                                        }))
                                    }}
                                </td>
                                <td class="text-right">
                                    {{ number_format($groupAgentData->sum(function ($groupBusOrders) {
                                            return $groupBusOrders->sum(function ($items) {
                                                return $items->sum(function ($agentLogs) {
                                                    return $agentLogs->sum(function ($agentLog) {
                                                        return $agentLog->payment_method == 'transfer' ?
                                                            ($agentLog->action == 'cancel' ? -1 * $agentLog->price : $agentLog->price) : 0;
                                                    });
                                                });
                                            });
                                        }))
                                    }}
                                </td>
                                <td class="text-right">
                                    {{ number_format($groupAgentData->sum(function ($groupBusOrders) {
                                            return $groupBusOrders->sum(function ($items) {
                                                return $items->sum(function ($agentLogs) {
                                                    return $agentLogs->sum(function ($agentLog) {
                                                        return $agentLog->payment_method == 'agency' ?
                                                            ($agentLog->action == 'cancel' ? -1 * $agentLog->price : $agentLog->price) : 0;
                                                    });
                                                });
                                            });
                                        }))
                                    }}
                                </td>
                                <td class="text-right">
                                    {{ number_format($groupAgentData->sum(function ($groupBusOrders) {
                                            return $groupBusOrders->sum(function ($items) {
                                                return $items->sum(function ($agentLogs) {
                                                    return $agentLogs->sum(function ($agentLog) {
                                                        return $agentLog->action == 'cancel' ? -1 * $agentLog->price : $agentLog->price;
                                                    });
                                                });
                                            });
                                        }))
                                    }}
                                </td>
                            </tr>
                            @foreach($groupAgentData as $routeId => $groupBusOrders)
                                @php
                                    $route = $groupBusOrders->first()->first()->first()->bus_order->route
                                @endphp
                                <tr>
                                    <td colspan="7"><strong>{{ $route->name }}</strong></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-right">
                                        {{ number_format($groupBusOrders->sum(function ($items) {
                                                return $items->sum(function ($agentLogs) {
                                                    return $agentLogs->sum(function ($agentLog) {
                                                        return $agentLog->action == 'cancel' ? -1 * $agentLog->price : $agentLog->price;
                                                    });
                                                });
                                            }))
                                        }}
                                    </td>
                                </tr>
                                @foreach($groupBusOrders as $time => $busOrders)
                                    <tr>
                                        <td></td>
                                        <td><strong>{{ date('d/m/Y', $time) }}</strong></td>
                                        <td><strong>{{ date('H:i', $time) }}</strong></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    @foreach($busOrders as $busOrderId => $agentLogs)
                                        @php($busOrder = $agentLogs->first()->bus_order)
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>{{ $busOrder->bus_type->name ?? '' }}</td>
                                            <td class="text-center">{{ $busOrder->bus_index }}</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        @foreach($agentLogs as $index => $agentLog)
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td>
                                                    @switch($agentLog->action)
                                                        @case('confirm_payment')
                                                        @case('book')
                                                        {{ $agentLog->seat_id }}
                                                        @break
                                                        @case('cancel')
                                                        ({{ $agentLog->seat_id }})
                                                        @break
                                                        @case('change_date')
                                                        → {{ $agentLog->seat_id }}
                                                        @break
                                                    @endswitch
                                                </td>
                                                <td>{{ !empty($agentLog->bus_order_detail) ? $routeService->getRouteNameForOrder($agentLog->bus_order_detail) : $routeService->getRouteName($agentLog->route) }}</td>
                                                <td class="text-right">
                                                    {{ empty($agentLog->payment_method) || $agentLog->payment_method == 'cash' ? $agentLog->report_price : '' }}
                                                </td>
                                                <td class="text-right">
                                                    {{ $agentLog->payment_method == 'transfer' ? $agentLog->report_price : '' }}
                                                </td>
                                                <td class="text-right">
                                                    {{ $agentLog->payment_method == 'agency' ? $agentLog->report_price : '' }}
                                                </td>
                                                <td class="text-right"></td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                @endforeach
                            @endforeach
                        @endforeach
                    @endif
                </tbody>
            </table>
            <div class="d-flex justify-content-center">
            </div>
        </div>
    </div>
@stop
@push('scripts')
    <script>
        const AGENTS = JSON.parse(atob('{{ base64_encode(json_encode($agents)) }}'));
    </script>
    <script src="https://unpkg.com/vue@3"></script>
    <script src="{{ asset('js/agent_report.js?v=1.0.0') }}"></script>
@endpush
