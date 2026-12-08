<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PAAPIService
{
    private mixed $username;
    private mixed $password;
    private mixed $accountNumber;
    private mixed $client;
    private string $baseUrl;

    public function __construct()
    {
        $this->username = env('PA_API_USERNAME');
        $this->password = env('PA_API_PASSWORD');
        $this->accountNumber = env('PA_API_ACCOUNT_NUMBER');
        $this->client = env('PA_API_CLIENT');
        $this->baseUrl = rtrim(env('PA_API_BASE_URL'), '/');
    }

    /**
     * Send an API request.
     */
    private function sendRequest(string $endpoint, array $payload)
    {
        $url = "$this->baseUrl/$endpoint";


        $response = Http::get($url, ['reqData' => json_encode($payload)]);

        if ($response->successful()) {

            return $response->json();
        }



        return ['error' => $response->body()];
    }

    /**
     * Check stock for a specific line code and part number.
     */
    public function checkStock(string $lineCode, string $partNumber)
    {
        $payload = [
            'userName' => $this->username,
            'userPass' => $this->password,
            'accountNum' => $this->accountNumber,
            'client' => $this->client,
            'line_code' => $lineCode,
            'part_number' => $partNumber,
            'action' => 'checkStock',
        ];

        return $this->sendRequest('orderEntry.psp', $payload);
    }

    /**
     * Place an order.
     */
    public function placeOrder(array $orderHeader, array $orderItems, string $status = 'test')
    {
        $payload = [
            'userName' => $this->username,
            'userPass' => $this->password,
            'accountNum' => $this->accountNumber,
            'client' => $this->client,
            'orderHeader' => $orderHeader,
            'orderItems' => $orderItems,
            'status' => $status,
            'action' => 'enterOrder',
        ];

        return $this->sendRequest('orderEntry.psp', $payload);
    }

    /**
     * Check the status of an order.
     */
    public function checkOrderStatus(string $poNumber, string $status = 'test')
    {
        $payload = [
            'userName' => $this->username,
            'userPass' => $this->password,
            'accountNum' => $this->accountNumber,
            'client' => $this->client,
            'PoNumber' => $poNumber,
            'status' => $status,
            'action' => 'getOrderInformation',
        ];

        return $this->sendRequest('checkOrderStatus.psp', $payload);
    }

    /**
     * Get invoice report for a date range.
     */
    public function getInvoiceReport(string $startDate, string $endDate, string $status = 'test')
    {
        $payload = [
            'userName' => $this->username,
            'userPass' => $this->password,
            'accountNum' => $this->accountNumber,
            'client' => $this->client,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'status' => $status,
            'action' => 'getInvoiceInRange',
        ];

        return $this->sendRequest('invoiceReport.psp', $payload);
    }
}
