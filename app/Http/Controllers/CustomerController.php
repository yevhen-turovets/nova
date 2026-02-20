<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    //
    function testChat(){
        $orders = Order::with(['customer'])->get();

        return view("customers.chat",['orders'=>$orders]);

    }
}
