<?php

namespace App\Http\Controllers\api\Driver;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Api\Driver\OrderService;
use App\Http\Requests\Api\Driver\UpdateOrderStatus;

class OrderController extends Controller
{
    
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

        // ============= order detail api =================
    public function getOrderDetail(Request $request)
    {
        DB::beginTransaction();
        try {
            $response = $this->orderService->executeOrderDetail($request);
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

        // ============= order update status api =================
    public function updateOrderStatus(UpdateOrderStatus $request)
    {
        DB::beginTransaction();
        try {
            $response = $this->orderService->executeUpdateOrder($request);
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

        // ============= track order api =================
    public function trackOrders($id)
    {
        DB::beginTransaction();
        try {
            $response = $this->orderService->executeTrackOrder($id);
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

       // ============= order history api =================
  public function orderHistory(Request $request)
{
    DB::beginTransaction();
    try {
        $response = $this->orderService->executeOrderHistory($request);
        DB::commit();
        return $response;
    } catch (\Exception $e) {
        DB::rollBack();
        dd('error');
        \Log::error($e->getMessage()); // Log the error for debugging
        return response()->json([
            'status' => false,
            'code' => 500,
            'message' => $e->getMessage(),
        ], 500);
    }
}
       // ============= driver stat api =================
    public function driverStat()
    {
        DB::beginTransaction();
        try {
            $response = $this->orderService->executeDriverStat();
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

       // ============= driver orders api =================
    public function getOrders(Request $request)
    {
        DB::beginTransaction();
        try {
            $response = $this->orderService->executeDriverOrders($request);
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

        // ============= driver active orders api =================
    public function driverActiveOrder(Request $request)
    {
        DB::beginTransaction();
        try {
            $response = $this->orderService->executeDriverActiveOrder($request);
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

        // ============= driver active orders api =================
    public function earningHistory()
    {
        DB::beginTransaction();
        try {
            $response = $this->orderService->executeDriverEarningHistory();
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
