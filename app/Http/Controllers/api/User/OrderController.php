<?php

namespace App\Http\Controllers\api\User;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Api\User\OrderService;
use App\Http\Requests\Api\User\OrderCostRequest;
use App\Http\Requests\Api\User\PlaceOrderRequest;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function placeOrder(PlaceOrderRequest $request)
    {
        
        DB::beginTransaction();
        try {
            $response = $this->orderService->executesPlaceOrder($request);
            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'code' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function userOrders(Request $request)
    {
        DB::beginTransaction();
        try {
            $response = $this->orderService->executesOrderList($request);
            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'code' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function trackOrder($id)
    {
        DB::beginTransaction();
        try {
            $response = $this->orderService->executesTrackOrder($id);
            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'code' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function searchOrder(Request $request)
    {
        DB::beginTransaction();
        try {
            $response = $this->orderService->executesSearchOrder($request);
            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'code' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

}
