<?php

$max_age_sp = Session()->has('max_age_sp') ? Session()->get('max_age_sp') : 10;
$user_data_record = Session()->has('user_data_record') ? Session()->get('user_data_record') : [];
$spare_part_cost = Session()->has('spare_part_cost') ? Session()->get('spare_part_cost') : null;
$stock_out_cost = Session()->has('stock_out_cost') ? Session()->get('stock_out_cost') : null;
$no_req_fails = Session()->has('no_req_fails') ? Session()->get('no_req_fails') : 0;
$rate_of_interest_working_capital = Session()->has('rate_of_interest_working_capital') ?
Session()->get('rate_of_interest_working_capital') : null;

$total_spare_in_stock = Session()->has('total_spare_in_stock') ? Session()->get('total_spare_in_stock') : null;
$fail_assumption = Session()->has('fail_assumption') ? Session()->get('fail_assumption') : 0;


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


            <h4 class="text-info">Details</h4>
            <table class="table table-responsive table-hover">
                <tbody>

                    <tr>
                        <th>Specified span of time under consideration</th>
                        <td>{{ $max_age_sp??0 }}</td>
                    </tr>
                    <tr>
                        <th>Spare part in stock</th>
                        <td>{{$total_spare_count_in_stock??0}}</td>
                    </tr>
                    {{-- <tr>
                        <th>No. of requarment / fails</th>
                        <td> {{$no_req_fails??0}}</td>
                    </tr> --}}
                    <tr>
                        <th>Value/Cost of spare parts</th>
                        <td>{{$spare_part_cost??0}}</td>
                    </tr>
                    <tr>
                        <th>Stock out cost</th>
                        <td> {{$stock_out_cost??0}}</td>
                    </tr>

                    <tr>
                        <th>Rate of interest on working capital </th>
                        <td>{{$rate_of_interest_working_capital??0}}%</td>
                    </tr>

                    <tr>
                        <th>Inventory carrying cost
                            <small>(In percentage, per annum)</small> </th>
                        <td>{{$inventory_carrying_cost_rate??0}}%
                        </td>
                    </tr>

                </tbody>
            </table>
            <hr>


            {{-- @if(isset($probability))
            <h4 class="text-info">Failures probability</h4>
            <table class="table">
                <thead class="thead-light">
                    <tr>
                        <th>Number of failurs</th>
                        <th>Probability</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($probability as $key=>$value)
                    <tr>
                        <td>{{$key}}</td>
            <td>{{round($value,3)}}</td>
            </tr>
            @endforeach
            </tbody>
            </table>
            @endif
            <hr> --}}



            {{-- @if(isset($fail_assumption))
            <h4 class="text-info">Failure Assumptions</h4>
            <table class="table">
                <tbody>
                    @foreach($fail_assumption as $key=>$value)
                    @if ( $key>0)
                    <tr>
                        <td>When {{ $key }} requirement/failure occures in
            {{Session()->has('max_age_sp')?Session()->get('max_age_sp'):''}} years

            </td>
            <td>
                <p>Same occurs on

                    @foreach ($value as $item)
                    <strong>{{ Helper::ordinal($item).',' }}</strong>
                    @endforeach
                    years
                </p>
            </td>
            <td>{{round($value,3)}}</td>
            </tr>
            @endif

            @endforeach
            </tbody>
            </table>
            @endif
            <hr> --}}

            @if(isset($total_computation))
            <h4 class="text-info">Computation of Total Cost</h4>
            <table class="table">
                <thead class="thead-light">
                    <tr>
                        <th>Number of spare in stock</th>
                        <th>Total Cost (Rs.)

                            {{-- <p>
                                <small> --}}
                            Cost of Failure + Inventory Carrying Cost

                            {{-- </small>
                            </p> --}}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($total_computation as $key=>$value)
                    <tr>
                        <td>{{$key}}</td>
                        <td><strong>{{number_format($value,2)}}</strong></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
            <hr>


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