<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\PAAPIService;
use Exception;
use Illuminate\Http\Request;
use Mpdf\Tag\Q;

 class PAAPIController extends Controller
{
    private PAAPIService $paAPI;

    public function __construct(PAAPIService $paAPI)
    {
        $this->paAPI = $paAPI;
    }

    public static function checkStock($lineCode, $partNumber, $quantity)
    {
        $paAPI = app(PAAPIService::class);
        $response = $paAPI->checkStock($lineCode, partNumber: $partNumber);
        \Log::channel('paapi_order')->info("A2C Check Stock Response: ". json_encode($response));
        if ($response['responseStatus'] == 'Success' ) {
            $instock = intval($response['responseDetail']['instock']);

            if ($instock >= $quantity) {
                return 1;
            } else {
                return 0;
            }

        } elseif ($response['responseStatus'] == 'Failed') {
            return 0;
            $err_description = $response['responseDetail']['err_description'] ?? 'Unknown error';
            return [
                'status' => 'error',
                'message' => $err_description
            ];
        } else {
            return 0;
            return [
                'status' => 'error',
                'message' => 'Error occurred while checking stock.'
            ];
        }


    }


    public function placeOrder($orderHeader, $orderItems)
    {


        $response = $this->paAPI->placeOrder($orderHeader, $orderItems);

        return response()->json($response);
    }

    public function checkOrderStatus(Request $request): \Illuminate\Http\JsonResponse
    {
        $poNumber = $request->input('po_number');

        $response = $this->paAPI->checkOrderStatus($poNumber);

        return response()->json($response);
    }

    public function getInvoiceReport(Request $request): \Illuminate\Http\JsonResponse
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $response = $this->paAPI->getInvoiceReport($startDate, $endDate);

        return response()->json($response);
    }


        public static function postOrderToPAAPI($order)
    {
            // No 'line'/'part' columns in the current schema (only the combined
            // 'part_number' is) — deferred, no-op until they're wired up from a
            // real data source, rather than crashing on checkout completion.
            return;

             foreach ($order->orderDetails as $key => $orderDetail) {
                // echo json_encode($orderDetail); die;
                $product = Product::select('line', 'part', 'unit_price')
                            ->where('id', $orderDetail->product_id)
                            ->first();

                \Log::channel('paapi_order')->info("Placing Order for: ". json_encode($order));
                if ($product != null) {
                    $api = app(PAAPIService::class);
                    $response = $api->checkStock($product->line, $product->part);
                    if ($response['responseStatus'] == 'Success') {
                        try {
                            $instock = intval($response['responseDetail']['instock']);

                        if ($instock >= intval($orderDetail->quantity)) {
                          $orderDetailsData =   PAAPIController::createPAAPIOrderDetailsArray($product->line, $product->part, $orderDetail->quantity,  json_decode($order->shipping_address), $orderDetail->id);

                         $orderResponse = $api->placeOrder($orderDetailsData['orderHeader'], $orderDetailsData['orderItems'] );
                         \Log::channel('paapi_order')->info( "Order Response: " . json_encode($orderResponse));
                         if ($orderResponse['responseStatus'] != 'Success') {
                            return ['status' => 'error', 'message' => 'Error occurred while placing order.'];
                         }

                        } else {
                            echo "item not available in stock"; die;
                        }
                        } catch (Exception $th) {
                            echo json_encode($th->getTrace()); die;
                        }
                    } elseif ($response['responseStatus'] == 'Failed') {
                        $err_description = $response['responseDetail']['err_description'] ?? 'Unknown error';
                        flash(translate($err_description))->warning();
                    } else {
                        flash(translate('Error occurred while checking stock.'))->warning();
                    }

                }
            }
    }

        public static function createPAAPIOrderDetailsArray($lineCode, $partNumber, $quantity, $shipping_address, $id){
        // Extract values from shipping address object with fallbacks
        $country_input = isset($shipping_address->country) && !empty($shipping_address->country) ? $shipping_address->country : "US";

        // Map country names to ISO country codes (PA API expects 2-letter codes)
        $country_codes = [
            'India' => 'IN',
            'United States' => 'US',
            'US' => 'US',
            'USA' => 'US',
            'Canada' => 'CA',
            'United Kingdom' => 'GB',
            'Australia' => 'AU',
        ];

        $country = isset($country_codes[$country_input]) ? $country_codes[$country_input] : (strlen($country_input) == 2 ? $country_input : "US");
        $state = isset($shipping_address->state) && !empty($shipping_address->state) ? $shipping_address->state : "CA";

        $orderHeader = [
            "cust_name" => $shipping_address->name ?? "Customer",
            "order_num" => $id,
            "shipping_details" => [
                "company" => $shipping_address->name ?? "Company",
                "phone" => $shipping_address->phone ?? "0000000000",
                "phone_ext" => $shipping_address->name ?? "Ext",
                "residential" => "Y"
            ],
            "ship_add1" => $shipping_address->address ?? "123 Street",
            "ship_add2" => $shipping_address->address ?? "Apt",
            "ship_city" => $shipping_address->city ?? "City",
            "ship_state" => $state,
            "ship_zip" => $shipping_address->postal_code ?? "12345",
            "ship_country" => $country,
            "ship_meth" => "UPS",
            "status" => getenv('PA_API_ORDER_STATUS')
        ];

        $orderItems = [
            [
                "line_code" => $lineCode,
                "part_num" => $partNumber,
                "quantity" => $quantity,
            ]
        ];

        return [
            'orderHeader' => $orderHeader,
            'orderItems' => $orderItems
        ];
    }

}
