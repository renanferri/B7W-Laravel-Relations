<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AddressController extends Controller
{
    public function index(Request $r)
    {
        $addresses = Address::all();
        return $addresses;
    }

    public function findOne(Request $r)
    {
        $address = Address::find($r->id);
        $address['user'] = $address->user;
        return $address;
    }

    public function create(Request $r)
    {
        $rawData = $r->only(['address']);
        $validator = Validator::make($rawData,[
            'address' => 'string|required'
        ]);

        if ($validator->fails())
            return $validator->errors()->messages();

        $address = Address::create($rawData);

        return $address;
    }
}
