<?php

namespace App\Services\Api\User;

use App\Helper\ConnectedStripeAccount;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserCard;

class CardService extends Controller {

    public function executesAddStripeCard($request)
    {
        $user = User::find(auth()->user()->id);
        $user->stripe_customer_id = $request->customer_id;
        $user->save();
        
        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
        $paymentMethod = $stripe->paymentMethods->retrieve($request->payment_method_id);
        
        // Save Card information into cards table
        $card = new UserCard();
        $card->user_id = $user->id;
        $card->payment_id = $paymentMethod->id;
        $card->card_no = $paymentMethod->card->last4;
        $card->customer_account = $paymentMethod->card->brand;
        $card->exp_month = $paymentMethod->card->exp_month;
        $card->exp_year = $paymentMethod->card->exp_year;
        $card->payment_type = $paymentMethod->card->brand;
        $card->payment_icon = asset(getCardImage($paymentMethod->card->brand));
        $card->save();

        $all_userCard = UserCard::where('user_id', $user->id)->get();
        return $this->successResponse($all_userCard, 'User cards.');
    }

    public function executesUpdateDefaultCard($id)
    {
        $userCard = UserCard::find($id);
        if($userCard){
            $userCard->default_card = 1;
            $userCard->save();

            return $this->successResponse(null, 'User card updated successfuly.');

        }
    }

    public function executesDeleteCard($id)
    {
        $userCard = UserCard::find($id);
        if($userCard){
            $userCard->delete();
            return $this->successResponse(null, 'User card deleted successfuly.');
        }
    }

    public function executesCardList()
    {
        $user_cards =  UserCard::where('user_id',auth()->user()->id)->get();
        return $this->successResponse($user_cards, 'User card deleted successfuly.');
    }

    public function executesGetDefaultCard()
    {
        $default_card =   UserCard::where('user_id' , auth()->user()->id)->where('default_card'  ,1)->first();
        if($default_card)
        {
            return $this->successResponse($default_card, 'User default card.');
        }
        return $this->successResponse(null, 'Default card Not found.');
    }
}