<?php

$max_age_sp = Session()->has('max_age_sp') ? Session()->get('max_age_sp') : 10;
$user_data_record = Session()->has('user_data_record') ? Session()->get('user_data_record') : [];
$spare_part_cost = Session()->has('spare_part_cost') ? Session()->get('spare_part_cost') : null;
$stock_out_cost = Session()->has('stock_out_cost') ? Session()->get('stock_out_cost') : null;
$rate_of_interest = Session()->has('rate_of_interest') ? Session()->get('rate_of_interest') : null;

$total_spare_in_stock = Session()->has('total_spare_in_stock') ? Session()->get('total_spare_in_stock') : null;
$inventory_carrying_cost_rate = Session()->has('inventory_carrying_cost_rate') ? Session()->get('inventory_carrying_cost_rate') : null;


?>



<!doctype html>
<html lang="en">

<head>
    @include('head')
    <style>
        .btn-info {
            margin: 15px
        }

        * {
            box-sizing: border-box;
        }

        html {
            font: 14px/1.4 Sans-Serif;

        }

        form {
            float: left;
            margin: 20px;
        }

        form>div {
            position: relative;
            overflow: hidden;
        }

        form input,
        form textarea {
            width: 100%;
            border: 2px solid gray;
            background: none;
            position: relative;
            top: 0;
            left: 0;
            z-index: 1;
            padding: 8px 12px;
            outline: 0;
            margin-bottom: 15px;
        }

        form input:valid,
        form textarea:valid {
            background: white;
        }

        form input:focus,
        form textarea:focus {
            border-color: #f06d06;
        }

        form input:focus+label,
        form textarea:focus+label {
            background: #f06d06;
            color: white;
            font-size: 70%;
            padding: 1px 6px;
            z-index: 2;
            text-transform: uppercase;
            margin-right: 40px !important;
        }

        form label {
            transition: background 0.2s, color 0.2s, top 0.2s, bottom 0.2s, right 0.2s, left 0.2s;
            position: absolute;
            color: #999;
            padding: 7px 6px;
            margin-bottom: 16px;
        }

        form textarea {
            display: block;
            resize: vertical;
        }

        form.go-right label {
            top: 2px;
            right: 100%;
            width: 100%;
            margin-right: -104%;
            bottom: 2px;
        }

        form.go-right input:focus+label,
        form.go-right textarea:focus+label {
            right: 0;
            margin-right: 0;
            width: 40%;
            padding-top: 5px;
        }

        @media only screen and (max-width:479px) {
            form {
                width: 100%;
            }

            .tbl-div {
                max-width: 92% !important;
                overflow: scroll;
            }

            form input,
            form textarea {
                width: 94%;
            }

            .text-info p {
                font-size: 15px;
            }
        }
    </style>


</head>

<body>

    @include('header')

    <!-- Section about -->

    <!-- end section about -->

    <div class="row hidden-sm hidden-xs hidden-md"></div>
    <section class="our-services-area bg-gray pt-5 mt-50 hidden-sm hidden-xs hidden-md"></section>


    <section class="our-services-area bg-gray pt-5 mt-50">
        <div class="container">

            {{--{{dd(Session()->get('probability_failures') )}}--}}
            <h1 class="text-info">Details</h1>
            <table class="table table-responsive table-hover">
                <tbody>
                    {{--{{ pr(Session()->get('optimal_sum_array'),0)}}--}}


                    <tr>
                        <th>Specified span of time under consideration</th>
                        <td>{{Session()->has('max_age_sp')?Session()->get('max_age_sp').'year':''}} </td>
                    </tr>
                    <tr>
                        <th>Spare part in stock</th>
                        <td>{{Session()->has('total_spare_in_stock')?Session()->get('total_spare_in_stock'):''}}</td>
                    </tr>
                    <tr>
                        <th>Value/Cost of spare parts</th>
                        <td>{{Session()->has('spare_part_cost')?'Rs.'.Session()->get('spare_part_cost'):''}}</td>
                    </tr>
                    <tr>
                        <th>Stock out cost</th>
                        <td> {{Session()->has('stock_out_cost')?'Rs.'.Session()->get('stock_out_cost'):''}}</td>
                    </tr>
                    <tr>
                        <th>Rate of interest on working capital </th>
                        <td>{{Session()->has('rate_of_interest')?Session()->get('rate_of_interest').'%':''}}</td>
                    </tr>

                    <tr>
                        <th>Inventory carrying cost
                            <small>(In percentage, per annum)</small> </th>
                        <td>{{Session()->has('inventory_carrying_cost_rate')?Session()->get('inventory_carrying_cost_rate').'%':''}}
                        </td>
                    </tr>

                </tbody>
            </table>

            <hr>
            @if(Session()->has('probability_failures'))

            {{--{{dd(Session()->get('probability_failures') )}}--}}
            <h1 class="text-info">Failures probability</h1>
            <table class="table">
                <thead class="thead-light">
                    <tr>
                        <th>Number of failurs</th>
                        <th>Probability</th>
                    </tr>
                </thead>
                <tbody>
                    {{--{{ pr(Session()->get('optimal_sum_array'),0)}}--}}

                    @foreach(Session()->get('probability_failures') as $key=>$value)
                    <tr>
                        <td>{{$key}}</td>
                        <td>{{round($value,3)}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
            <hr>
            @if(Session()->has('cost_of_failure_probability_failure_cost'))

            {{--{{dd(Session()->get('probability_failures') )}}--}}
            <h1 class="text-info">Cost of failure in Rs <small>(Present cost) </small></h1>
            <table class="table table-active table-hover">
                <thead>
                    <tr>
                        <th rowspan="2">Number spare in stock</th>
                        <th colspan="3" class="text-lg-center">FAILURES (Present cost of failure in Rs)</th>
                    </tr>
                    <tr>
                        @foreach(Session()->get('probability_failures') as $key=>$value)
                        <th>{{$key}}</th>
                        @endforeach

                    </tr>

                </thead>
                <tbody>
                    <?php $i = 0;?>
                    @foreach(Session()->get('cost_of_failure_probability_failure_cost') as $key=>$value)

                    <tr>
                        <th>{{$i++}}</th>

                        @foreach($value as $k1=>$v1)
                        @if($k1!=='total')
                        <td>
                            {{round($v1[0],2)}}
                        </td>
                        @endif
                        @endforeach

                    </tr>

                    @endforeach
                </tbody>
            </table>
            <h1 class="text-info">Prensent cost of failure <small>(Derived by probability of failure)</small></h1>
            <table class="table table table-active table-hover">
                <thead>
                    <tr>
                        <th rowspan="2">Number spare in stock</th>
                        <th colspan="4" class="text-lg-center">Total cost of failure</th>

                    </tr>
                    <tr>
                        @foreach(Session()->get('probability_failures') as $key=>$value)
                        <th>{{$key}}</th>

                        @endforeach
                        <th colspan="3">Total</th>
                    </tr>

                </thead>
                <tbody>
                    <?php $i = 0;?>
                    @foreach(Session()->get('cost_of_failure_probability_failure_cost') as $key=>$value)

                    <tr>
                        <th>{{$i++}}</th>
                        @foreach($value as $k1=>$v1)

                        <td>
                            {{ $k1!=='total'?$v1[1]:$v1}}
                            {{--                                    {{ $k1!=='total'?round($v1[1],2):round($v1,2)}}--}}
                        </td>

                        @endforeach

                    </tr>

                    @endforeach
                </tbody>
            </table>
            @endif


            <hr>
            @if(Session()->has('optimal_sum_array'))
            <h1 class="text-info"> Consideration of inventory carrying cost </h1>

            <table class="table table table-active table-hover">
                <thead>
                    <tr>
                        <th rowspan="2">Number spare in stock</th>
                        <th colspan="4" class="text-lg-center"> No of failure in given span of time (
                            {{Session()->has('max_age_sp')?Session()->get('max_age_sp'):''}} Years )</th>

                    </tr>
                    <tr>
                        @foreach(Session()->get('probability_failures') as $key=>$value)
                        <th>{{$key}}</th>

                        @endforeach
                        {{--                        <th colspan="3">Total</th>--}}
                    </tr>

                </thead>
                <tbody>
                    <?php $i = 0; ?>
                    @foreach(Session()->get('optimal_sum_array') as $key=>$value)
                    <?php
                        unset($value['total']);
                        unset($value['string']);
                        ?>
                    <tr>
                        <th>{{$i++}}</th>
                        @foreach($value as $k1=>$v1)

                        <td>{{round($v1,2)}}</td>
                        {{--                                @if($k1=='total')--}}
                        {{--                                    <td>{{$key}}------{{round($value['total'],2)}}</td>--}}
                        {{--                                @else--}}
                        {{--                                    <td>--}}
                        {{--                                        {{$key}}------{{ round($v1,2)}}--}}
                        {{--                                    </td>--}}
                        {{--                                @endif--}}


                        @endforeach

                    </tr>

                    @endforeach
                </tbody>
            </table>



            <hr>

            <h1 class="text-info"> Inventory carrying cost by probability </h1>

            <table class="table table table-active table-hover">
                <thead>
                    <tr>
                        <th rowspan="2">Number spare in stock</th>
                        <th colspan="4" class="text-lg-center"> Multiplying each carrying cost by corresponding
                            probability
                        </th>

                    </tr>
                    <tr>
                        @foreach(Session()->get('probability_failures') as $key=>$value)
                        <th>{{$key}}</th>

                        @endforeach
                        <th colspan="3">Total</th>
                    </tr>

                </thead>
                <tbody>
                    <?php $i = 0; ?>
                    @foreach(Session()->get('optimal_sum_array') as $key=>$value)
                    <tr>
                        <th>{{$i++}}</th>
                        @foreach($value['string'] as $k1=>$v1)
                        <td>{{$v1 }}</td>
                        @endforeach
                        <td>{{$value['total']}}</td>
                    </tr>

                    @endforeach
                </tbody>
            </table>







            {{--                <hr>--}}
            {{--                <h1 class="text-info"> Inventory carrying cost by probability <small>( Multiplying each carrying cost by corresponding probability)</small> </h1>--}}
            {{--                <table class="table">--}}
            {{--                    <thead class="thead-light">--}}
            {{--                    <tr>--}}
            {{--                        <th>Number of spare in stock</th>--}}
            {{--                        <th>Inventory carrying cost (Total)</th>--}}
            {{--                    </tr>--}}
            {{--                    </thead>--}}
            {{--                    <tbody>--}}


            {{--                    @foreach(Session()->get('optimal_sum_array') as $key=>$value)--}}
            {{--                        <tr class="">--}}
            {{--                            <td>{{$key}}</td>--}}
            {{--                            <td>{{$value['total']}}</td>--}}
            {{--                        </tr>--}}
            {{--                    @endforeach--}}
            {{--                    </tbody>--}}
            {{--                </table>--}}
            @endif


            <hr>
            @if(Session()->has('grand_total_arr'))

            <h1 class="text-info">Cost of failure + Inventory carrying cost</h1>
            <table class="table">
                <thead class="thead-light">
                    <tr>
                        <th>Number of spare in stock</th>
                        <th>Cost of failure + Inventory carrying cost (Total)</th>
                    </tr>
                </thead>
                <tbody>
                    {{--{{ pr(Session()->get('optimal_sum_array'),0)}}--}}

                    @foreach(Session()->get('grand_total_arr') as $key=>$value)
                    <tr>
                        <td>{{$key}}</td>
                        <td>{{$value}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif



        </div>
    </section>


    @include('footer')



    <a href="#" class="scrollup"><i class="fa fa-angle-up fa-2x"></i></a>





    <!-- javascript -->
    <script src="{{ url('inventory') }}/assets/js/jquery-1.9.1.min.js"></script>
    <!-- <script src="assets/js/jquery.easing.js"></script> -->
    <!-- <script src="assets/js/classie.js"></script> -->
    {{-- <script src="{{ url('inventory') }}/assets/js/bootstrap.min.js"></script> --}}
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"
        integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous">
    </script>

    <script src="{{ url('inventory') }}/assets/js/slippry.min.js"></script>


</body>

</html>