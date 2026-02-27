<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\UserOrderPrice;
use App\Services\admin\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{

    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    // ======= User List =======
    public function index()
    {
        $users = $this->userService->getAllUsersWithOrderStats();
        return view('admin.user.index', compact('users'));
    }

    // ======= Inactive List =======
    public function inactive()
    {
        $users = $this->userService->getInactiveUser();
        return view('admin.user.index', compact('users'));
    }


    // ===== = Change Block Status =====
    public function change_block_status(User $user)
    {
        if ($user->is_verified)
            $user->is_verified = 0;
        else
            $user->is_verified = 1;

        $user->save();
        return redirect()->back();
    }


    // ========== User Profile =======
    public function profile()
    {
        $admin = auth()->user();
        return view('admin.profile')->with('admin', $admin);
    }

    public function edit(User $user)
    {
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        try {
            DB::beginTransaction();
            $user = $this->userService->updateUser($request , $user);
            DB::commit();

            return redirect()->route('admin.user.index')->with('alert', [
                'type' => 'success',
                'message' => 'User updated successfully',
            ]);
        } catch (\Exception $ex) {
            DB::rollBack();
            return redirect()->back()->with('alert', [
                'type' => 'error',
                'message' => 'User update failed: ' . $ex->getMessage(),
            ]);
        }
    }

    // ========= Update Profile ========
    public function profile_update(Request $request)
    {
        try {
            DB::beginTransaction();
            $admin = $this->userService->updateAdminProfile($request);
            DB::commit();

            return redirect()->route('admin.profile')->with('alert', [
                'type' => 'success',
                'message' => 'Profile updated successfully',
            ]);
        } catch (\Exception $ex) {
            DB::rollBack();
            return redirect()->back()->with('alert', [
                'type' => 'error',
                'message' => 'Profile update failed: ' . $ex->getMessage(),
            ]);
        }
    }



    public function pending_price()
    {
        $users = User::whereHas('user_order_price', function ($query) {
            $query->where('status', 'unpaid');
        })
            ->where('type', 'user')
            ->select('users.*')
            ->addSelect([
                'pending_total' => DB::table('user_order_prices')
                    ->selectRaw('SUM(price)')
                    ->whereColumn('user_order_prices.user_id', 'users.id')
                    ->where('status', 'unpaid')
            ])
            ->with('user_order_price') // Optional: eager load if needed
            ->get();

        return view('admin.user_pending_amount.index', compact('users'));
    }

   public function destroy(User $user)
    {
        try {
            DB::beginTransaction();
            $this->userService->deleteUser($user);
            DB::commit();

            return redirect()->route('admin.user.index')->with('alert', [
                'type' => 'success',
                'message' => 'User deleted successfully',
            ]);
        } catch (\Exception $ex) {
            DB::rollBack();
            return redirect()->back()->with('alert', [
                'type' => 'error',
                'message' => 'User deletion failed: ' . $ex->getMessage(),
            ]);
        }
    }
}
