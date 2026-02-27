<?php

namespace App\Http\Controllers\api\User;

use App\Http\Controllers\Controller;
use App\Services\Api\User\CardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserCardController extends Controller
{
    protected $cardService;

    public function __construct(CardService $cardService)
    {
        $this->cardService = $cardService;
    }


    public function addStripeCard(Request $request)
    {
        DB::beginTransaction();
        try {
            $response = $this->cardService->executesAddStripeCard($request);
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

    public function setDefaultCard($id)
    {
        DB::beginTransaction();
        try {
            $response = $this->cardService->executesUpdateDefaultCard($id);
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
    
    public function deleteCard($id)
    {
        DB::beginTransaction();
        try {
            $response = $this->cardService->executesDeleteCard($id);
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


    public function cardList()
    {
        DB::beginTransaction();
        try {
            $response = $this->cardService->executesCardList();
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

    public function getDefaultCard()
    {
        DB::beginTransaction();
        try {
            $response = $this->cardService->executesGetDefaultCard();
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
