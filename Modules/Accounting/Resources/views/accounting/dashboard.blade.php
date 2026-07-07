@extends('layouts.app')

@section('title', __('accounting::lang.accounting'))


@section('css')
    <link rel="stylesheet" href="{{ Module::asset('accounting:css/dashboard.css') }}?v={{ $asset_v }}">
@endsection

@section('content')
<section class="content accounting-dashboard">
        <div class="dashboard-header">
            <div>
                <h1 class="dashboard-title">@lang('accounting::lang.accounting')</h1>
                <div class="dashboard-subtitle">@lang('business.dashboard')</div>
            </div>

            <button type="button" class="btn btn-primary" id="dashboard_date_filter">
                <span><i class="fa fa-calendar"></i> {{ __('messages.filter_by_date') }}</span>
                <i class="fa fa-caret-down"></i>
            </button>
        </div>

        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <h2 class="dashboard-card-title">{{ __('accounting::lang.chart_of_account_overview') }}</h2>
            </div>
            <div class="dashboard-card-body">
                <div class="overview-grid">
                    <div class="overview-table-wrap table-responsive">
                        <table class="table overview-table">
                            <thead>
                                <tr>
                                    <th>@lang('accounting::lang.account_type')</th>
                                    <th class="amount-cell">@lang('accounting::lang.current_balance')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($account_types as $k => $v)
                                    @php
                                        $bal = 0;
                                        foreach($coa_overview as $overview) {
                                            if($overview->account_primary_type==$k && !empty($overview->balance)) {
                                                $bal = (float)$overview->balance;
                                            }
                                        }
                                    @endphp
                                    <tr>
                                        <td>
                                            {{$v['label']}}
                                            @if($bal < 0)
                                                {{ (in_array($v['label'], ['Asset', 'Expenses']) ? ' (CR)' : ' (DR)') }}
                                            @endif
                                        </td>
                                        <td class="amount-cell">@format_currency(abs($bal))</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="chart-panel">
                        {!! $coa_overview_chart->container() !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="chart-grid">
            @foreach($all_charts as $key => $chart)
                <div class="dashboard-card chart-card">
                    <div class="dashboard-card-header">
                        <h2 class="dashboard-card-title">{{ __('accounting::lang.' . $key) }}</h2>
                    </div>
                    <div class="dashboard-card-body">
                        {!! $chart->container() !!}
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@stop

@section('javascript')
{!! $coa_overview_chart->script() !!}
@foreach($all_charts as $key => $chart)
{!! $chart->script() !!}
@endforeach

<script type="text/javascript">
    $(document).ready(function() {
        dateRangeSettings.startDate = moment('{{$start_date}}', 'YYYY-MM-DD');
        dateRangeSettings.endDate = moment('{{$end_date}}', 'YYYY-MM-DD');
        $('#dashboard_date_filter').daterangepicker(dateRangeSettings, function(start, end) {
            $('#dashboard_date_filter span').html(
                start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format)
            );

            var start = $('#dashboard_date_filter')
                    .data('daterangepicker')
                    .startDate.format('YYYY-MM-DD');

            var end = $('#dashboard_date_filter')
                    .data('daterangepicker')
                    .endDate.format('YYYY-MM-DD');
            var url = "{{action([\Modules\Accounting\Http\Controllers\AccountingController::class, 'dashboard'])}}?start_date=" + start + '&end_date=' + end;

            window.location.href = url;
        });
    });
</script>
@stop
