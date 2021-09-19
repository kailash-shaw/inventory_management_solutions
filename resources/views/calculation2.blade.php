<?php

$max_age_sp = Session()->has('max_age_sp') ? Session()->get('max_age_sp') : 0;
$user_data_record = Session()->has('user_data_record') ? Session()->get('user_data_record') : [];
$spare_part_cost = Session()->has('spare_part_cost') ? Session()->get('spare_part_cost') : null;
$stock_out_cost = Session()->has('stock_out_cost') ? Session()->get('stock_out_cost') : null;
$no_req_fails = Session()->has('no_req_fails') ? Session()->get('no_req_fails') : 0;
$rate_of_interest_working_capital = Session()->has('rate_of_interest_working_capital') ?
Session()->get('rate_of_interest_working_capital') : null;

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

        #calculation {
            width: 100%;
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


            <div class="row justify-content-between">
                <div class="col-md-12 col-lg-12">

                    <div class="text-info">
                        <div class="panel panel-default">
                            <div class="panel-heading text-center">
                                <h4 class="text-info">Put the data and get the figure </h4>
                                @if( Session()->has('msg') )
                                <spane class="card-text text-success offset-1">
                                    {{ Session()->get('msg') }}
                                </spane>
                                @endif
                            </div>
                            <div class="panel-body">
                                <form class=" go-right form-horizontal form-validate" method="post"
                                    action="{{ url($url) }}" enctype="multipart/form-data" id="calculation">
                                    @csrf
                                    <div class="row">
                                        <p class="col-sm-4 form-control-label">
                                            Specified span of time under consideration
                                        </p>
                                        <div class="col-sm-4">
                                            <div class="form-group-material">

                                                <input type="number" name="max_age_sp" min="1" class="input-material"
                                                    id="max_age_sp" required
                                                    data-msg-required="Please enter spare part cost."
                                                    data-msg-min="Please max age of spare parts."
                                                    value="{{ $max_age_sp?$max_age_sp:'' }}">
                                                {{-- <label for="max_age_sp" class="label-material">
                                                    Specified span of time under consideration
                                                </label> --}}

                                            </div>
                                        </div>
                                    </div>
                                    <hr>

                                    <div class="line"></div>
                                    <div class="row">

                                        <p class="col-sm-12 form-control-label">Performance during specified
                                            span of time under consideration </p>
                                    </div>


                                    <div class="row" id="dynamic_form">
                                        <p class="col-sm-4 form-control-label"> Details of source/user 1</p>
                                        <div class="col-sm-4">
                                            <div class="form-group-material">
                                                <input type="number" min="0" id="user_data_record"
                                                    name="user_data_record" class="input-material" required value="">
                                                {{-- <label for="user_data_record" class="label-material">
                                                    Data or record of failures
                                                </label> --}}

                                            </div>
                                        </div>
                                        <div class="button-group col-sm-4">
                                            <a href="javascript:void(0)" class="btn btn-primary" id="plus5">Add More</a>
                                            <a href="javascript:void(0)" class="btn btn-danger" id="minus5">Remove</a>
                                        </div>
                                    </div>


                                    <hr>


                                    <div class="line"></div>
                                    <div class="row">
                                        <p class="col-sm-4 form-control-label">Value/Cost of spare parts
                                        </p>
                                        <div class="col-sm-4">
                                            <div class="form-group-material">
                                                <input id="spare_part_cost" type="number" min="0" name="spare_part_cost"
                                                    class="input-material" required step="any"
                                                    data-msg-required="Please enter spare part cost."
                                                    data-msg-min="Please provide spare parts cost."
                                                    value="{{ $spare_part_cost?$spare_part_cost:'' }}">

                                                {{-- <label for="spare_part_cost" class="label-material">
                                                    Spare part cost
                                                </label> --}}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="line"></div>
                                    <div class="row">
                                        <p class="col-sm-4 form-control-label">Stock out cost</p>
                                        <div class="col-sm-4">
                                            <div class="form-group-material">

                                                <input id="stock_out_cost" type="number" min="0" name="stock_out_cost"
                                                    step="any" class="input-material" required
                                                    data-msg-required="Please enter stock out cost."
                                                    data-msg-min="Please provide stock out cost."
                                                    value="{{ $stock_out_cost?$stock_out_cost:'' }}">

                                                {{-- <label for="stock_out_cost" class="label-material">
                                                    Stock out cost
                                                </label> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="line"></div>

                                    <div class="row">
                                        <p class="col-sm-4 form-control-label">
                                            Rate of interest on working capital
                                        </p>
                                        <div class="col-sm-4">
                                            <div class="form-group-material">

                                                <input id="rate_of_interest" type="number" min="0" step="any"
                                                    name="rate_of_interest_working_capital" class="input-material"
                                                    value="{{ $rate_of_interest_working_capital?$rate_of_interest_working_capital:'' }}">
                                                {{-- <label for="rate_of_interest" class="label-material">
                                                    Rate of interest
                                                </label> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="line"></div>
                                    <div class="row">
                                        <p class="col-sm-4 form-control-label">Spare part in stock</p>
                                        <div class="col-sm-4">
                                            <div class="form-group-material">

                                                <input id="total_spare_in_stock" type="number" min="0"
                                                    name="total_spare_in_stock" class="input-material" required
                                                    data-msg-required="Please enter total spare in stock."
                                                    value="{{ $total_spare_in_stock?$total_spare_in_stock:'' }}">

                                                {{-- <label for="total_spare_in_stock" class="label-material">
                                    Total spare in stock
                                </label> --}}

                                            </div>
                                        </div>
                                    </div>

                                    {{-- <div class="row">
                                        <p class="col-sm-4 form-control-label">No of requarment/failures</p>
                                        <div class="col-sm-4">
                                            <div class="form-group-material">

                                                <input id="no_req_fails" type="number" min="0" name="no_req_fails"
                                                    step="any" class="input-material" required
                                                    data-msg-required="Please enter no. of requerments."
                                                    data-msg-min="Please provide stock out cost."
                                                    value="{{ $no_req_fails?$no_req_fails:'' }}">
                            </div>
                        </div>
                    </div> --}}


                    <div class="row">
                        <p class="col-sm-4 form-control-label">Inventory carrying cost
                            <br><small>(In percentage, per annum)</small></p>
                        <div class="col-sm-4">
                            <div class="form-group-material">

                                <input id="inventory_carrying_cost_rate" type="number" min="0" step="any"
                                    name="inventory_carrying_cost_rate" class="input-material"
                                    value="{{ $inventory_carrying_cost_rate?$inventory_carrying_cost_rate:'' }}">
                                {{-- <label for="inventory_carrying_cost_rate" class="label-material">
                                    Rate per annum
                                </label> --}}

                            </div>
                        </div>
                    </div>

                    <div class="line"></div>
                    <div class="form-group row">
                        <div class="col-sm-4 col-sm-offset-4 form-inline">

                            <div class="input-group">

                                <button type="submit" class="btn btn-info  ">Check
                                    Result</button>

                                <button type="reset" class="btn btn-warning rounded-right">Reset</button>


                            </div>



                        </div>
                    </div>
                    </form>
                </div>
                {{-- <div class="panel-footer">Footer</div> --}}
            </div>

        </div>


        </div>
        </div>




        </div>

    </section>



    <!--:- Footer section -:--->
    @include('footer')

    <a href="#" class="scrollup"><i class="fa fa-angle-up fa-2x"></i></a>





    <!-- javascript -->
    <script src="{{ url('inventory') }}/assets/js/jquery-1.9.1.min.js"></script>
    <!-- <script src="assets/js/jquery.easing.js"></script> -->
    <!-- <script src="assets/js/classie.js"></script> -->
    <script src="{{ url('inventory') }}/assets/js/bootstrap.min.js"></script>
    <script src="{{ url('js') }}/dynamic-form.js"></script>
    {{-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"
        integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous">
    </script> --}}

    <script src="{{ url('inventory') }}/assets/js/slippry.min.js"></script>

    <script src="{{ url('inventory') }}/assets/js/custom.js"></script>


    <script>
        $( function () {
            $( document ).on( 'click', 'input[type=number]', function () {
                this.select();
            } );
        } );
    </script>



    <script>
        $( document ).ready( function () {
            var dynamic_form = $( "#dynamic_form" ).dynamicForm( "#dynamic_form", "#plus5", "#minus5", {
                limit: 100,
                formPrefix: "",
                normalizeFullForm: false
            } );

            @if( Session::has( 'user_data_record' ) )
            dynamic_form.inject( [

                @foreach( Session::get( 'user_data_record' ) as $key => $value ) {
                    user_data_record: '{{ $value }}'
                },
                @endforeach


            ] );
            @endif

            $( "#dynamic_form #minus5" ).on( 'click', function () {
                var initDynamicId = $( this ).closest( '#dynamic_form' ).parent().find(
                    "[id^='dynamic_form']" ).length;
                if ( initDynamicId === 2 ) {
                    $( this ).closest( '#dynamic_form' ).next().find( '#minus5' ).hide();
                }
                $( this ).closest( '#dynamic_form' ).remove();
            } );

            /* $( 'form' ).on( 'submit', function ( event ) {
                 var values = {};
                 $.each( $( 'form' ).serializeArray(), function ( i, field ) {
                     values[ field.name ] = field.value;
                 } );
                 console.log( values )
                 event.preventDefault();

                 $( this ).submit();
             } )*/
        } );
    </script>
</body>

</html>