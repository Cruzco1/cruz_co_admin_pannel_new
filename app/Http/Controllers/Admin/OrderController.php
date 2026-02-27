<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OrderHistoryRequest;
use App\Http\Requests\AssignDriverRequest;
use App\Models\Order;
use App\Services\admin\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }


    public function add_prod(Request $request)
    {
        try {
            DB::beginTransaction();

            $this->orderService->addProduct($request);

            DB::commit();

            return redirect()->back()->with('alert', [
                'type' => 'success',
                'message' => 'Product Replaced successfully',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->back()->with('alert', [
                'type' => 'danger',
                'message' => 'Error replacing product: ' . $e->getMessage(),
            ]);
        }
    }

    public function delete_item($id)
    {
        try {
            DB::beginTransaction();

            $this->orderService->deleteItem($id);

            DB::commit();

            return redirect()->back()->with('alert', [
                'type' => 'success',
                'message' => 'Item Deleted successfully',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->back()->with('alert', [
                'type' => 'danger',
                'message' => 'Error deleting item: ' . $e->getMessage(),
            ]);
        }
    }

    public function delete($id)
    {
        try {
            DB::beginTransaction();

            $this->orderService->cancelOrder($id);

            DB::commit();

            return redirect()->route('admin.all_orders')->with('alert', [
                'type' => 'success',
                'message' => 'Order Cancelled successfully',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->route('admin.all_orders')->with('alert', [
                'type' => 'danger',
                'message' => 'Error cancelling order: ' . $e->getMessage(),
            ]);
        }
    }

    public function ongoing_orders()
    {
        $orders = $this->orderService->getOngoingOrders();
        return view('admin.order.ongoing_orders', ['orders' => $orders]);
    }

    public function order_detail($id)
    {
        $data = $this->orderService->getOrderDetail($id);
        return view('admin.order.order_detail', $data);
    }
    public function order_driver_detail($id)
    {
        $data = $this->orderService->getOrderDriverDetail($id);
        return view('admin.order.order_driver_detail', $data);
    }

    public function all_orders()
    {
        $data = $this->orderService->getAllOrders();
        return view('admin.order.all_orders', $data);
    }

    public function complete_orders()
    {
        $orders = $this->orderService->getCompleteOrders();
        return view('admin.order.complete_orders', ['orders' => $orders]);
    }


    public function order_history(OrderHistoryRequest $request)
    {
        $data = $this->orderService->getOrderHistory($request->from, $request->till);

        return view('admin.order.order_history', [
            'orders' => $data['orders'],
            'completedOrders' => $data['completedOrders'],
            'cancelledOrders' => $data['cancelledOrders'],
            'from' => $request->from,
            'till' => $request->till
        ]);
    }

    public function completed_order($order)
    {
        $this->orderService->completeOrder($order);

        return redirect()->route('admin.all_orders')->with('alert', [
            'type' => 'success',
            'message' => 'Order Successfully Completed',
        ]);
    }

    public function pending_orders()
    {
        $orders = $this->orderService->getOrdersByStatus('pending');
        return view('admin.order.pending_orders', compact('orders'));
    }

    public function cancel_orders()
    {
        $orders = $this->orderService->getOrdersByStatus('cancelled');
        return view('admin.order.cancel_orders', compact('orders'));
    }

    public function prepaire_orders()
    {
        $orders = $this->orderService->getOrdersByStatus('prepairing');
        return view('admin.order.prepaire_orders', compact('orders'));
    }

    public function schedule_orders()
    {
        $orders = $this->orderService->getScheduledOrders();
        return view('admin.order.schedule_orders', compact('orders'));
    }


    public function show_order($order_no)
    {
        $response = $this->orderService->showOrder($order_no);
        return response()->json($response);
    }

    public function status($id)
    {
        $response = $this->orderService->toggleProductStatus($id);
        return response()->json($response);
    }

    public function prepaire_order($id)
    {
        $response = $this->orderService->prepareOrder($id);

        if ($response['status']) {
            return redirect()->route('restaurant.all_orders')->with('alert', [
                'type' => 'success',
                'message' => $response['message'],
            ]);
        } else {
            return redirect()->route('restaurant.all_orders')->with('alert', [
                'type' => 'error',
                'message' => $response['message'],
            ]);
        }
    }

    public function deliver_order(Order $order)
    {
        $response = $this->orderService->deliverOrder($order);

        return redirect()->route('admin.all_orders')->with('alert', [
            'type' => 'danger',
            'message' => $response['message'],
        ]);
    }


    public function show_order_page($id)
    {
        $data = $this->orderService->getOrderDetails($id);

        return view('admin.order.show', [
            'order' => $data['order'],
            'subtotal' => $data['subtotal'],
            'order_addon_id' => $data['order_addon_id'],
            'addonTitle' => $data['addonTitle'],
            'product' => $data['product'],
        ]);
    }

    public function refund_order($id)
    {
        $response = $this->orderService->refundOrder($id);
        $data = $response->getData(true); // Convert JsonResponse to array

        if ($data['status_code'] === 200) {
            return redirect()->route('admin.all_orders')->with('alert', [
                'type' => 'success',
                'message' => $data['message'],
            ]);
        }else{
            return redirect()->route('admin.all_orders')->with('alert', [
                'type' => 'success',
                'message' => $data['message'],
            ]);
        } 
        
    }

}
