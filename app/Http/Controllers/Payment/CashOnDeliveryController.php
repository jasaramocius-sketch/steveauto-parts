<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\PAAPIController;
use App\Models\CombinedOrder;

class CashOnDeliveryController extends Controller
{
    public function pay(){
        $combined_order = CombinedOrder::findOrFail(session('combined_order_id'));

        foreach ($combined_order->orders as $key => $order) {
            PAAPIController::postOrderToPAAPI($order);
        }

        flash(translate("Your order has been placed successfully"))->success();
        return redirect()->route('order_confirmed');
    }
}
