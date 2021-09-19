<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function calculation2(Request $request)
    {


        if ($request->isMethod('get')) {
            $url = 'calculation/';
            return view('calculation2', compact('url'));
        } else {
            // dd($request->all());
            $user_data_record = [];
            foreach ($request->input('dynamic_form') as $form_val) {
                foreach ($form_val as $key => $value) {

                    $user_data_record[$key] = $value['user_data_record'];
                }
            }
            $data = [];

            $max_age_sp = $request->input('max_age_sp');
            $data['max_age_sp'] = $max_age_sp;

            $spare_part_cost = $request->input('spare_part_cost');


            $stock_out_cost = $request->input('stock_out_cost');
            $data['stock_out_cost'] = $stock_out_cost;

            $rate_of_interest_working_capital = $request->input('rate_of_interest_working_capital');
            $data['rate_of_interest_working_capital'] = $rate_of_interest_working_capital;

            $total_spare_in_stock = $request->input('total_spare_in_stock');
            $data['total_spare_count_in_stock'] = $total_spare_in_stock;

            // $no_req_fails = $request->input('no_req_fails');
            $no_req_fails = $total_spare_in_stock;
            $data['no_req_fails'] = $no_req_fails;


            // $total_requirement = $request->input('total_requirement');


            $inventory_carrying_cost_rate = $request->input('inventory_carrying_cost_rate');
            $data['inventory_carrying_cost_rate'] = $inventory_carrying_cost_rate;

            $total_year = $max_age_sp; //10

            $number_of_fail = $user_data_record; //[0, 3, 1, 0, 2, 1, 2, 1, 0, 1]

            $count_array_value = array_count_values($number_of_fail);

            /***:- Step 1 -:***/
            /***:- probability of  failure -:***/
            $probability = array_map(function ($value) use ($user_data_record) {
                $value = $value / count($user_data_record);
                return round($value, 3);
            }, $count_array_value);

            /***:- arranging array in assending order -:***/
            ksort($probability);


            /***:- failure assumption from user data -:***/
            $fail_assumption = [];
            $fail_assumption_no =  $no_req_fails;
            for ($i = 0; $i <= $fail_assumption_no; $i++) {
                $failular_year_assumption = $this->failular_year_assumption1($total_year, $i);
                $fail_assumption[] = $failular_year_assumption;
            }
            /*foreach ($probability as $key => $value) {
                $failular_year_assumption = $this->failular_year_assumption1($total_year, $key);
                $fail_assumption[] = $failular_year_assumption;
            }*/


            $data['probability'] = $probability;
            $data['fail_assumption'] = $fail_assumption;


            /***:- step 2:Future cost of falure/requirement to their present cost -:***/
            for ($in_stock = 0; $in_stock <= $total_spare_in_stock; $in_stock++) {
                $data['total_spare_in_stock'][] = $in_stock;


                $sparePartCost = $spare_part_cost * $in_stock;

                /***:- in stock=0 -:***/
                if ($in_stock == 0) {
                    foreach ($fail_assumption as $req => $value) {
                        $future_cost = $sparePartCost;

                        /***:- instock=0 and fail/requirement=0 -:***/
                        if ($in_stock == 0 && $req == 0) {
                            $future_cost = 0;
                        } else {
                            /***:- stock out cost -:***/
                            foreach ($value as $fail => $assum) {
                                /***:- checking borrowed working capital emty or null -:***/
                                if ($rate_of_interest_working_capital != null || $rate_of_interest_working_capital != '') {
                                    $rate_on_working_capital = (1 + $rate_of_interest_working_capital / 100);
                                    $future_cost += round($stock_out_cost / pow($rate_on_working_capital, $assum), 2);
                                } else {
                                    $future_cost += 0;
                                }
                            }
                        }

                        $data['excluding_inventory_cost'][$in_stock][] = $sparePartCost + $future_cost;
                    }
                } else {
                    /***:- stock greater than zero -:***/
                    foreach ($fail_assumption as $req => $value) {
                        $future_cost = 0;

                        if ($in_stock > $req) {
                            /***:- in stock cost -:***/
                            $future_cost = $sparePartCost;
                        } else {
                            foreach ($value as $fail => $assum) {
                                if ($fail > $in_stock) {
                                    /***:- after stock out cost -:***/

                                    /***:- checking borrowed working capital emty or null -:***/
                                    if ($rate_of_interest_working_capital != null || $rate_of_interest_working_capital != '') {
                                        $rate_on_working_capital = (1 + $rate_of_interest_working_capital / 100);
                                        $future_cost += round($stock_out_cost / pow($rate_on_working_capital, $assum), 2);
                                    } else {
                                        $future_cost += 0;
                                    }
                                } else {
                                    /***:- in stock cost -:***/
                                    $future_cost = $sparePartCost;
                                }
                            }
                        }
                        $data['excluding_inventory_cost'][$in_stock][] = $future_cost;
                    }
                }
            }


            /***:- step 3: present cost of failure derived by probability of failure /requirement -:***/
            $data['excluding_inventory_carrying_cost_with_probability'] = $this->excluding_inventory_cost($data['excluding_inventory_cost'], $probability);


            /***:- Step 4: Inventory carrying cost per year -:***/
            if ($inventory_carrying_cost_rate) {
                $fail_assumption_step_4 = [];

                for ($i = 0; $i <= $fail_assumption_no; $i++) {
                    $failular_year_assumption = $this->failular_year_assumption2($total_year, $i);
                    $fail_assumption_step_4[] = $failular_year_assumption;
                }

                /* foreach ($probability as $key => $value) {
                    $failular_year_assumption = $this->failular_year_assumption2($total_year, $key);
                    $fail_assumption_step_4[] = $failular_year_assumption;
                }*/

                $step4 = $this->step4($total_spare_in_stock, $inventory_carrying_cost_rate, $spare_part_cost, $fail_assumption_step_4);
                $data['including_inventory_carrying_cost_annualy'] = $step4;

                /***:- Inventory carrying cost multiplied of requirement/failure -:***/
                $inv_carry_cost_annualy_probability_cost = [];

                foreach ($step4 as $in_stock => $future_cost) {
                    $prob_cost = 0;
                    foreach ($future_cost as $failure => $cost) {
                        // $prob_cost += $cost * $probability[$failure];
                        $prob_cost += $cost * ($probability[$failure] ?? 0);
                    }
                    $inv_carry_cost_annualy_probability_cost[] = $prob_cost;
                }
                $data['including_inventory_carrying_cost_annualy_with_probability'] = $inv_carry_cost_annualy_probability_cost;
            }


            /***:- computation of total cost -:***/
            /** 
             * present cost of requirement
             */
            $total_computation = [];
            for ($in_stock = 0; $in_stock <= $total_spare_in_stock; $in_stock++) {
                $ex_cost = $data['excluding_inventory_carrying_cost_with_probability'][$in_stock];
                $in_cost = $data['including_inventory_carrying_cost_annualy_with_probability'][$in_stock] ?? 0;
                $total_computation[] = $ex_cost + $in_cost;
            }

            $data['total_computation'] = $total_computation;
            // dd($data);

            session([
                'max_age_sp' => $max_age_sp,
                'user_data_record' => $user_data_record,
                // 'user_data_record' => $request->input('dynamic_form'),
                'spare_part_cost' => $spare_part_cost,
                'no_req_fails' => $no_req_fails,
                'stock_out_cost' => $stock_out_cost,
                'rate_of_interest_working_capital' => $rate_of_interest_working_capital,
                'total_spare_in_stock' => $total_spare_in_stock,

                'inventory_carrying_cost_rate' => $inventory_carrying_cost_rate,
                'probability_failures' => $probability,
                'fail_assumption' => $fail_assumption,

                'cost_of_failure_probability_failure_cost' => $pr_sum_array ?? 0,
                'including_inventory_carrying_cost_annualy_with_probability' => $including_inventory_carrying_cost_annualy_with_probability ?? 0,
                'total_computation' => $total_computation ?? 0
            ]);
            return view('result2', $data);
            // return redirect()->route('result');
        }
    }


    public function excluding_inventory_cost($excluding_inventory_cost, $probability)
    {

        $probability_cost = [];

        foreach ($excluding_inventory_cost as $in_stock => $future_cost) {
            $prob_cost = 0;
            foreach ($future_cost as $failure => $cost) {
                // $prob_cost += $cost * $probability[$failure];
                $prob_cost += $cost * ($probability[$failure] ?? 0);
            }
            $probability_cost[] = $prob_cost;
        }

        return  $probability_cost;
    }



    public function step4($total_spare_in_stock, $inventory_carrying_cost_rate, $spare_part_cost, $fail_assumption)
    {

        $data = [];
        for ($in_stock = 0; $in_stock <= $total_spare_in_stock; $in_stock++) {

            /***:- fail_assumption ker represent the no. of fail/requirement -:***/
            foreach ($fail_assumption as $fail => $value) {

                /***:- in stock = 0 and $fail = 0 -:***/
                if ($in_stock == 0) {
                    $data[$in_stock][] = 0;
                } else {

                    $future_cost = 0;
                    /***:- spare part cost x number of requirement -:***/
                    $sparePartCost = $spare_part_cost * $in_stock;
                    foreach ($value as $key => $assum) {
                        if ($sparePartCost <= 0) {
                            $future_cost += 0;
                        } else {
                            $future_cost += ($sparePartCost * $inventory_carrying_cost_rate * $fail_assumption[$fail][0]) / 100;
                        }
                        $sparePartCost -= $spare_part_cost;
                    }
                    $data[$in_stock][] =   $future_cost;
                }
            }
        }

        return $data;
    }


    public function failular_year_assumption($max_age, $assum_no_fail_spare = 0)
    {

        $assum = $assum_no_fail_spare + 1;
        $failular_year_assumption = [];

        if ($assum_no_fail_spare == 0) {
            $failular_year_assumption = [$max_age];
        } else {
            $i = 0;
            for ($k = 1; $k <= $assum_no_fail_spare; $k++) {
                $age_year = round($max_age / $assum, 2);
                $i += $age_year;
                $failular_year_assumption[] = $i;
            };
        }

        return $failular_year_assumption;
    }


    public function failular_year_assumption1($max_age, $assum_no_fail_spare = 0)
    {

        /***:- total_year/no_failure+1 -:***/
        $assum = $assum_no_fail_spare + 1;
        $failular_year_assumption = [];

        if ($assum_no_fail_spare == 0) {
            $failular_year_assumption[] = 0;
        } else {
            $assumption = 0;
            for ($fail_no = 1; $fail_no <= $assum_no_fail_spare; $fail_no++) {
                $age_year = round($max_age / $assum, 2);
                $assumption += $age_year;
                $failular_year_assumption[$fail_no] = $assumption;
            };
        }
        return $failular_year_assumption;
    }


    public function failular_year_assumption2($max_age, $assum_no_fail_spare = 0)
    {

        /***:- total_year/no_failure+1 -:***/
        $assum = $assum_no_fail_spare + 1;
        $failular_year_assumption = [];

        if ($assum_no_fail_spare == 0) {
            $failular_year_assumption[] = (int)$max_age;
        } else {
            $assumption = 0;
            for ($fail_no = 0; $fail_no <= $assum_no_fail_spare; $fail_no++) {
                $age_year = round($max_age / $assum, 2);
                $assumption += $age_year;
                $failular_year_assumption[$fail_no] = $assumption;
            };
        }
        return $failular_year_assumption;
    }

    public function result2(Request $request)
    {
        return view('result2');
    }

    public function formulaExplaination(Request $request)
    {
        return view('formula-explainationt');
    }
}
