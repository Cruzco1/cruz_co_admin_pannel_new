@extends('layouts.app')
@section('title', 'Dashboard ')
@section('dashboard_nav', 'active')

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Dashboard</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">Home</li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <section class="content">
        <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="row">

                <!-- ./col -->
                <div class="col-lg-4 col-6">
                    <a href="#">
                        <div class="info-box">
                            <span class="info-box-icon bg-gradient-success elevation-1"><i
                                    class="fas fa-building"></i></span>

                            <div class="info-box-content text-dark">
                                <span class="info-box-text">Total Users</span>
                                <span class="info-box-number">
                                    {{ $food_store  }}
                                </span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                    </a>
                </div>
                <!-- ./col -->
                <div class="col-lg-4 col-6">
                    <a href="#">
                        <div class="info-box">
                            <span class="info-box-icon bg-gradient-warning elevation-1">
                                <i class="text-white fas fa-taxi"></i></span>

                            <div class="info-box-content text-dark">
                                <span class="info-box-text">Total Drivers</span>
                                <span class="info-box-number">
                                    {{ number_format(\App\Models\Driver::count()) }}
                                </span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-12">

                    <div class="info-box">
                        <span class="info-box-icon bg-info elevation-1"><i class="fas fa-shopping-cart"></i></span>

                        <div class="info-box-content text-dark">
                            <span class="info-box-text">Total Orders</span>
                            <span class="info-box-number">
                                {{ \App\Models\Order::count() }}
                            </span>
                        </div>
                        <!-- /.info-box-content -->
                    </div>

                </div>
                <div class="col-lg-4 col-6">
                    <div class="info-box">
                        <span class="info-box-icon bg-gradient-info elevation-1">
                            <i class="text-white fas fa-money-bill-alt"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">Admin Earnings</span>
                            <span class="info-box-number">
                                {{ env('CURRENCY') }} {{ number_format($total_admin_earning,2) }}
                            </span>
                        </div>
                        <!-- /.info-box-content -->
                    </div>
                </div>
                
                <div class="col-lg-4 col-6">
                    <div class="info-box">
                        <span class="info-box-icon bg-gradient-info elevation-1">
                            <i class="text-white fas fa-money-bill-alt"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">Driver Earnings</span>
                            <span class="info-box-number">
                                {{ env('CURRENCY') }} {{ 0.00 }}
                            </span>
                        </div>
                        <!-- /.info-box-content -->
                    </div>
                </div>


                <!-- ./col -->
            </div>
            <div class="row">
                <div class="col">
                    <form action="{{ url('/admin') }}?days=document.getElementById('days').value;" method="get"
                        id="filter">
                        <select name="days" id="days" class="p-2 rounded mb-3 border-secondary"
                            onchange="document.getElementById('filter').submit();">
                            <option value="7" @if ($days == 7) selected @endif>Weekly</option>
                            <option value="14" @if ($days == 14) selected @endif>14 Days</option>
                            <option value="30" @if ($days == 30) selected @endif>30 Days</option>
                        </select>
                    </form>
                    <div class="row">

                        <div class="col-md-4">
                            <div class="card rounded-0">
                                <div class="card-body">
                                    <h6>Admin Earning</h6>
                                    <h3 class="font-weight-bold d-inline">{{ env('CURRENCY') }}
                                        {{ number_format($orders->sum('service_fee'),2) }}</h3>
                                    <small class="text-danger"> prev {{ $days }}
                                        days</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card rounded-0">
                                <div class="card-body">
                                    <h6>Driver Earning</h6>
                                    <h3 class="font-weight-bold d-inline">{{ env('CURRENCY') }}
                                        {{ number_format($orders->sum('total') ,2) }}</h3>
                                    <small class="text-danger"> prev {{ $days }}
                                        days</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card rounded-0">
                                <div class="card-body">
                                    <h6>New Customer</h6>
                                    <h3 class="font-weight-bold d-inline"> {{ $users }} </h3>
                                    <small class="text-danger"> prev {{ $days }}
                                        days</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <button id="sale" class="btn active" onclick="adminEarning()">Admin Earning</button>
                            <span class="p-2 rounded float-right border"> {{ $days }} @if ($days)
                                    Days
                                @else
                                    All
                                @endif
                            </span>
                            <div class="chart mt-2">
                                <canvas id="areaChart"
                                    style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <button id="sale1" class="btn active" onclick="storeEarning()">Driver Earning</button>
                            <span class="p-2 rounded float-right border"> {{ $days }} @if ($days)
                                    Days
                                @else
                                    All
                                @endif
                            </span>
                            <div class="chart mt-2">
                                <canvas id="areaChart2"
                                    style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h6><b>Average Customer by day</b></h6>
                            <div id="container" style="height: 266px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.container-fluid -->
    </section>

@endsection
@section('script')

    <script>
        $(function() {
            /* ChartJS
             * -------
             * Here we will create a few charts using ChartJS
             */

            //--------------
            //- AREA CHART -
            //--------------
            // Get context with jQuery - using jQuery's .get() method.
            var areaChartCanvas = $('#areaChart').get(0).getContext('2d')

               const dayLabels = [
                @for ($i = $days; $i >= 1; $i--)
                    '{{ \Carbon\Carbon::today()->subDays($i)->format('d-m') }}'{{ $i > 1 ? ',' : '' }}
                @endfor
            ];

            const areaChartData = {
                labels: dayLabels,
                datasets: [{
                    label: 'Digital Goods',
                    backgroundColor: '#40B6EE',
                    borderColor: '#40B6EE',
                    pointRadius: false,
                    pointColor: '#40B6EE',
                    pointStrokeColor: '#40B6EE',
                    pointHighlightFill: '#fff',
                    pointHighlightStroke: '#40B6EE',
                    data: [{{ $admin_sales }}] // Make sure it matches $days count
                }]
            };

            var areaChartOptions = {
                maintainAspectRatio: false,
                responsive: true,
                legend: {
                    display: false
                },
                scales: {
                    xAxes: [{
                        gridLines: {
                            display: false,
                        }
                    }],
                    yAxes: [{
                        gridLines: {
                            display: false,
                        }
                    }]
                }
            }

            // This will get the first returned node in the jQuery collection.
            var areaChart = new Chart(areaChartCanvas, {
                type: 'line',
                data: areaChartData,
                options: areaChartOptions
            })

        })

      
        $(function() {
            /* ChartJS
             * -------
             * Here we will create a few charts using ChartJS
             */

            //--------------
            //- AREA CHART -
            //--------------
            // Get context with jQuery - using jQuery's .get() method.
            var areaChartCanvas = $('#areaChart2').get(0).getContext('2d')

               const dayLabels = [
                @for ($i = 1; $i <= $days; $i++)
                    {{ $i }}{{ $i < $days ? ',' : '' }}
                @endfor
            ];

            const areaChartData = {
                labels: dayLabels,
                datasets: [{
                    label: 'Digital Goods',
                    backgroundColor: '#40B6EE',
                    borderColor: '#40B6EE',
                    pointRadius: false,
                    pointColor: '#40B6EE',
                    pointStrokeColor: '#40B6EE',
                    pointHighlightFill: '#fff',
                    pointHighlightStroke: '#40B6EE',
                    data: [{{ $restaurant_sales }}] // Make sure it matches $days count
                }]
            };


            var areaChartOptions = {
                maintainAspectRatio: false,
                responsive: true,
                legend: {
                    display: false
                },
                scales: {
                    xAxes: [{
                        gridLines: {
                            display: false,
                        }
                    }],
                    yAxes: [{
                        gridLines: {
                            display: false,
                        }
                    }]
                }
            }

            // This will get the first returned node in the jQuery collection.
            var areaChart = new Chart(areaChartCanvas, {
                type: 'line',
                data: areaChartData,
                options: areaChartOptions
            })

        })

    </script>
    <script src="https://cdn.anychart.com/releases/8.0.0/js/anychart-base.min.js"></script>
    <script>
        anychart.onDocumentReady(function() {
            var data = {
                header: ["Range", "Users"],
                rows: [
                    @foreach($user_count as $range => $count)
                        ["{{ $range }}", {{ $count }}]{{ !$loop->last ? ',' : '' }}
                    @endforeach
                ]
            };

            var chart = anychart.column();
            chart.data(data);

            var series = chart.getSeries(0);
            series.normal().fill("#40B6EE");
            series.hovered().fill("#A8760C");
            series.selected().fill("#966C0B");

            chart.container("container");
            chart.draw();
        });
    </script>



@endsection
