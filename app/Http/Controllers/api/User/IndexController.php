<?php

namespace App\Http\Controllers\api\User;

use App\Models\User;
use App\Models\Address;
use App\Models\Product;
use App\Models\Category;
use App\Models\AddOnTitle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Api\User\IndexService;
use App\Http\Requests\Api\User\NewAddressRequest;
use App\Http\Requests\Api\Auth\UserProfileRequest;
use App\Http\Requests\Api\User\UpdateAddressRequest;

class IndexController extends Controller
{
    protected $indexService;

    public function __construct(IndexService $indexService)
    {
        $this->indexService = $indexService;
    }


    public function getProfile()
    {
        try {
            DB::beginTransaction();
            $getUser = User::find(auth()->user()->id);
            return $this->successResponse($getUser, 'User profile');
            DB::commit();

        } catch (\Exception $e) {
            DB::rollback();
            return $this->serverError($e->getMessage());
        }
    }

    public function updateProfile(UserProfileRequest $request)
    {
        DB::beginTransaction();
        try {
            $response = $this->indexService->updateUserProfile($request);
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

    public function addAddress(NewAddressRequest $request)
    {
        DB::beginTransaction();
        try {
            $response = $this->indexService->addUserAddress($request);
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

    public function updateAddress(UpdateAddressRequest $request)
    {
        DB::beginTransaction();
        try {
            $response = $this->indexService->updateUserAddress($request);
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

    public function getAddress()
    {
        $userAddresses = Address::where('user_id', auth()->user()->id)->get();
        return $this->successResponse($userAddresses, 'User address.');
    }

    public function deleteAddress($id)
    {
        $userAddresses = Address::where('id', $id)->delete();
        return $this->successResponse(null, 'User address deleted successfully.');
    }

    public function homeData(Request $request)
    {
        $request->validate([
            'lat' => 'required',
            'lng' => 'required',
        ]);

        DB::beginTransaction();
        try {
            $response = $this->indexService->getHomeData($request);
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

     public function notificationList()
    {
        DB::beginTransaction();
        try {
            DB::commit();
            return $this->indexService->executesNotificationList();
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'code' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    public function vehicleList()
    {
        DB::beginTransaction();
        try {
            DB::commit();
            return $this->indexService->executesVehicleList();
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'code' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function seenNotification(NotificationRequest $request)
    {
        DB::beginTransaction();
        try {
            DB::commit();
            return $this->indexService->executesSeenNotification($request);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'code' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function checkUserExist(Request $request)
    {
        $request->validate([
            'phone' => 'required',
        ]);

        DB::beginTransaction();
        try {
            DB::commit();
            return $this->indexService->executesCheckUserExist($request);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'code' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function categoryList()
    {
        DB::beginTransaction();
        try {
            DB::commit();
            return $this->indexService->executesCategoryList();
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
