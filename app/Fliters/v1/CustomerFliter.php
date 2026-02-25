<?php

namespace App\Fliters\V1;

use Illuminate\Http\Request;
use  App\Fliters\ApiFliter;


// $request->input('name');     // get a form field
// $request->get('email');      // same thing
// $request->all();             // get all input data
// $request->query('page');     // get query string ?page=1
// $request->file('photo');     // get uploaded file
// $request->method();          // GET, POST, PUT, etc.
// $request->url();             // current URL
// $request->has('name');       // check if field exists
// $request->user();            // authenticated user


// $request->query($parm) → string if $parm points to a single value
// $request->query($parm) → array if $parm points to a group of values (like filters[price])




class CustomerFliter extends ApiFliter
{
    protected $safeParms = [
        'name' => ['eq'],
        'type' => ['eq'],
        'email' => ['eq', 'like'],
        'address' => ['eq', 'like'],
        'city' => ['eq', 'like'],
        'state' => ['eq', 'like'],
        'postalCode' => ['eq', 'gt', 'lt',],
    ];


    protected $coloumnMap = [
        'name' => 'name',
        'type' => 'type',
        'email' => 'email',
        'address' => 'address',
        'city' => 'city',
        'state' => 'state',
        'postalCode' => 'postal_code',
    ];

    protected $operatorMap = [
        'eq' => '=',
        'like' => 'LIKE',
        'gt' => '>',
        'lt' => '<',
    ];

    public function transform(Request $request)
    {
        $eloQuery = [];

        foreach ($this->safeParms as $parm => $operators) {
            $query = $request->query($parm);

            if (!isset($query)) {
                continue;
            }
            $column = $this->coloumnMap[$parm] ?? $parm;

            foreach ($operators as $operator) {
                if (isset($query[$operator])) {
                    $eloQuery[] = [$column, $this->operatorMap[$operator], $query[$operator]];
                }
            }
        }


        return $eloQuery;
    }
}
