<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InvoiceController extends Controller
{
    public function index(Request $r)
    {
        $invoices = Invoice::all();
        return $invoices;
    }

    public function create(Request $r)
    {
        $rawData = $r->only(['description', 'value', 'address_id', 'user_id']);
        $validator = Validator::make($rawData,[
            'value' => 'integer|required',
            'address_id' => 'integer|required',
            'user_id' => 'integer|required'
        ]);

        if ($validator->fails())
            return $validator->errors()->messages();

        $invoice = Invoice::create($rawData);

        return $invoice;
    }

    public function findOne(Request $r)
    {
        $invoice = Invoice::find($r->id);
        $invoice['address'] = $invoice->address;
        $invoice['user'] = $invoice->user;
        return $invoice;
    }
}
