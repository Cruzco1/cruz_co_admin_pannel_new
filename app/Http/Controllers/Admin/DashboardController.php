<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function notifications($id){

        $orders = Order::where('status','prepairing')->whereDate('updated_at',date('Y-m-d'))->groupBy('id')->select('id','ordered_time','updated_at')->get();
        $count = $orders->count();
        $new = false;
        foreach ($orders as $key => $value) {
            // Format the time as "HH:mm"
            $value->time = Carbon::parse($value->ordered_time)->format('H:i');

            // Extract the hour and compare
            $hour = Carbon::parse($value->ordered_time)->hour;
            if ($hour < 10) {
                $new = true;
            }
        }

        return response()->json([
            'status'=>true,
            'orders'=>$orders,
            'count'=>$count,
            'new'=>$new
        ]);
    }

    public function index1(Request $request)
    {
        $orders = DB::table('orders')->get();
        $restaurants = DB::table('restaurants')->get();
        $food_store = DB::table('restaurants')->where('services','food')->count();
        $grocery_store = DB::table('restaurants')->where('services','grocery')->count();

        $res_earnings = null;
        foreach ($restaurants as $key => $value) {
            $res_earnings[$key]['restaurant'] = $value->id;
            $res_earnings[$key]['earning'] = $orders->where('restaurant_id',$value->id)->sum('restaurant_commission');
        }
        $res_latlng = null;
        foreach ($restaurants as $key => $value) {
            $res_latlng[$key]['lat'] = $value->latitude;
            $res_latlng[$key]['lng'] = $value->longitude;
        }

         $orders=Order::select(DB::raw("(COUNT(*)) as count"),DB::raw('SUM(total) as totals'),DB::raw("MONTHNAME(created_at) as monthname"))
       ->whereYear('created_at', date('Y'))
       ->groupBy('monthname')
       ->get();

       $lastYearorders=Order::select(DB::raw("(COUNT(*)) as count"),DB::raw('SUM(total) as totals'),DB::raw("MONTHNAME(created_at) as monthname"))
       ->whereYear('created_at',date('Y', strtotime('-1 year')))
       ->groupBy('monthname')
       ->get();


       $tota=$lastYearorders->pluck('totals')->toArray();
       $lasttotal = implode(', ',$tota);
        $days = $request->days;
       if ($request->days || $request->days != '') {
            $orders = DB::table('orders')->where('created_at', '>', Carbon::now()->subdays($request->days))->get();
            for ($i = 0; $i < 7; $i++) {
                // For getting totals
                $sales[] = Order::where('created_at', '>', Carbon::now()->subdays($request->days))->whereRaw('WEEKDAY(created_at) = ' . $i)->sum('sub_total');
                // For getting counts
                $orderCount[] = Order::where('created_at', '>', Carbon::now()->subdays($request->days))->whereRaw('WEEKDAY(created_at) = ' . $i)->count();
            }
        } else {
            $orders = DB::table('orders')->get();
            for ($i = 0; $i < 7; $i++) {
                // For getting totals
                $sales[] = Order::
                    whereRaw('WEEKDAY(created_at) = ' . $i)->sum('sub_total');

                // For getting counts
                $orderCount[] = Order::
                    whereRaw('WEEKDAY(created_at) = ' . $i)->count();
            }
        }


      
        return view('admin.home',compact('orders','res_earnings','res_latlng','food_store','grocery_store','days', 'sales', 'orderCount'));
    }

    public function index(Request $request)
    {
        $days = $request->days ?? 7 ;

        
        // Get all orders only once if needed
                // Get all orders only once
        $allOrders = DB::table('orders')->get();

        $res_earnings = [];
        $total_admin_earning = 0;
        $total_restaurant_earning = 0;


        // Current Year Orders by Month
        $ordersByMonth = Order::select(
            DB::raw("COUNT(*) as count"),
            DB::raw("SUM(total) as totals"),
            DB::raw("MONTHNAME(created_at) as monthname")
        )
        ->whereYear('created_at', date('Y'))
        ->groupBy('monthname')
        ->get();

        // Last Year Orders by Month
        $lastYearOrders = Order::select(
            DB::raw("COUNT(*) as count"),
            DB::raw("SUM(total) as totals"),
            DB::raw("MONTHNAME(created_at) as monthname")
        )
        ->whereYear('created_at', date('Y', strtotime('-1 year')))
        ->groupBy('monthname')
        ->get();

        $lasttotal = implode(', ', $lastYearOrders->pluck('totals')->toArray());

        // Weekly sales and order counts
        $restaurant_sales = [];
        $admin_sales = [];
        $user_count = [];
        $orderCount = [];
        $food_store = 0;
        $grocery_store = 0;
        $chef_store = 0;
        if ($days && is_numeric($days)) {
            for ($i = 0; $i < $days; $i++) {
                $restaurant_sales[] = Order::where('created_at', '>', Carbon::now()->subDays($days))
                    ->whereRaw('WEEKDAY(created_at) = ?', [$i])
                    ->sum('sub_total');

                $admin_sales[] = Order::where('created_at', '>', Carbon::now()->subDays($days))
                    ->whereRaw('WEEKDAY(created_at) = ?', [$i])
                    ->sum('service_fee');

                $orderCount[] = Order::where('created_at', '>', Carbon::now()->subDays($days))
                    ->whereRaw('WEEKDAY(created_at) = ?', [$i])
                    ->count();

                $user_count[] = User::where('type', 'user')
                       ->where('created_at', '>', Carbon::now()->subDays($days))
                       ->whereRaw('WEEKDAY(created_at) = ?', [$i])
                    ->count();    
            }

            $orders = Order::where('created_at', '>', Carbon::now()->subDays($days))->get();
            $users = User::where('type','user')->where('created_at', '>', Carbon::now()->subDays($days))->count();
        } else {
            for ($i = 0; $i < 7; $i++) {
                $restaurant_sales[] = Order::whereRaw('WEEKDAY(created_at) = ?', [$i])->sum('total');
                $admin_sales[] = Order::whereRaw('WEEKDAY(created_at) = ?', [$i])->sum('service_fee');
                $orderCount[] = Order::whereRaw('WEEKDAY(created_at) = ?', [$i])->count();
                $user_count[] = User::whereRaw('WEEKDAY(created_at) = ?', [$i])->count();
            }
            
            $orders = Order::all();
            $users = User::where('type','user')->where('created_at', '>', Carbon::now()->subDays($days))->count();
        }

        $restaurant_sales = implode(',', $restaurant_sales);
        $admin_sales = implode(',', $admin_sales);
        
        

        $orderCount = implode(',', $orderCount);
        return view('admin.home', compact(
            'orders',
            'res_earnings',
            'user_count',
            'food_store',
            'grocery_store',
            'days',
            'users',
            'orderCount',
            'total_admin_earning',
            'total_restaurant_earning',
            'restaurant_sales',
            'admin_sales',
            'chef_store'

        ));
    }


    public function rejectDriverOrder()
    {
        $rejects = ReasonReject::with('driver')
        ->select('driver_id')
        ->selectRaw('COUNT(*) as reject_count')
        ->groupBy('driver_id')
        ->get();

        return view('admin.driver.reject_order_driver' , compact('rejects'));
    }


    public function rejectOrderList($id)
    {
        $reject_orders = ReasonReject::with('driver' , 'order.user')
        ->where('driver_id' , $id)
        ->get();

        return view('admin.driver.reject_order_list' , compact('reject_orders'));
    }
}
