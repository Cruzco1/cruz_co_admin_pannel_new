<?php

namespace App\Services\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;


class UserService extends Controller
{
    /**
     * Create a new class instance.
     */


    // ======== Get All User ============
    public function getAllUsersWithOrderStats()
    {
        $users = User::where('type', 'user')->get();

        foreach ($users as $user) {
            $user['cancel_orders'] = $user->order()->where('status', 'canceled')->count();
            $user['total_orders'] = $user->order()->count();
            $user['active_orders'] = $user->order()->where('status', '!=', 'canceled')->count();
        }

        return $users;
    }


    // ======== Update Profile ============u
    public function updateUser(Request $request, User $user)
    {
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->middle_name = $request->middle_name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->date_of_birth = $request->date_of_birth;

        if ($request->has('password') && !empty($request->password)) {
            $user->password = bcrypt($request->password);
        }

        if ($request->hasFile('image')) {
            $imagePath = uploadFile($request->file('image'), 'user');
            $user->image = $imagePath;
        }

        $user->save();

        return redirect()->route('admin.user.index')->with('success', 'User updated successfully');
    }

    public function getInactiveUser()
    {
        $users = User::where('type', 'user')->where('status', 0)->get();
        return $users;
    }

    public function deleteUser(User $user)
    {
        if ($user->type !== 'user') {
            return response()->json(['error' => 'Only users can be deleted'], 403);
        }

        // Delete user orders and related data
        $user->order()->delete();
        $user->delete();

        return response()->json(['message' => 'User deleted successfully'], 200);
    }
}
