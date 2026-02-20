<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Auth;
use Ably\AblyRest;
use Illuminate\Support\Facades\Cookie;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;

class BroadcastController extends Controller
{
    public function authenticate(Request $request, AblyRest $ably)
    {
        // Ensure user is authenticated
         
        try {
            $authHeader = $request->header('Authorization');
            $sToken = str_replace('Bearer ', '', $authHeader);
            $token = PersonalAccessToken::findToken($sToken);

            if (!$token || !$token->tokenable) {
                return response()->json(['message' => 'Invalid or expired token'], Response::HTTP_UNAUTHORIZED);
            }
            $userId = $token->tokenable->id;

            $clientId = $userId; // Use authenticated user's ID as client ID

            $user = User::findOrFail($userId);

            $capabilities = [
                'online-users' => ['presence', 'subscribe'],
                'user.' . $user->id => ['subscribe', 'publish'],
                'App.Models.User.' . $user->id => ['subscribe', 'publish']
            ];
            $ordersId = [];
            if ($user->isSeller()) {
                $ordersId = $user->seller->orderClaims->pluck('order_id');
                $capabilities['seller'] = ['subscribe', 'publish'];
            }
            foreach ($ordersId as $orderId) {
                $capabilities['chat.' . $orderId] = ['subscribe', 'publish'];
            }


            // Generate token request
            $tokenParams = [
                'clientId' => (string)$clientId,
                'capability' => $capabilities
            ];

            $tokenRequest = $ably->auth->createTokenRequest($tokenParams);

            return response()->json($tokenRequest);
        } catch (Exception $e) {
            return response()->json($e->getMessage());
        }
    }
}
