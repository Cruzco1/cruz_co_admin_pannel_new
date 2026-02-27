<?php

namespace App\Helper;

use Illuminate\Support\Facades\Storage;
use Google\Client as GoogleClient;
use GuzzleHttp\Client;

class Notification
{
    public static function notification($body, $title, $device_token, $userData, $userId)
    {
       
        $projectId = env('FIREBASE_PROJECT_ID');
        $credentialsFilePath = Storage::path('notification.json');
        $client = new GoogleClient();
        $client->setAuthConfig($credentialsFilePath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
        $client->refreshTokenWithAssertion();
        $token = $client->getAccessToken();
        $access_token = $token['access_token'];
        
        $headers = [
            "Authorization: Bearer $access_token",
            'Content-Type: application/json'
        ];
        $data = [
            "message" => [
                "token" => $device_token,
                "notification" => [
                    "title" => $title, // You must pick one string here
                    "body" => $body, // Default fallback
                ],
                "data" => [
                    "user_data" => (string) $userData,
                    'user_id' => (string) $userId
                ],
            ]
        ];

        $payload = json_encode($data);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_VERBOSE, true);
        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);
        
        if ($err) {
            return response()->json([
                'message' => 'Curl Error: ' . $err
            ], 500);
        } else {
            return response()->json([
                'message' => 'Notification has been sent',
                'response' => json_decode($response, true)
            ]);
        }
    }
    
    
    public static function pickupNotification($body, $title, $device_token, $userData, $userId , $order_id , $restaurant_id)
    {
       
        $projectId = env('FIREBASE_PROJECT_ID');
        $credentialsFilePath = Storage::path('notification.json');
        $client = new GoogleClient();
        $client->setAuthConfig($credentialsFilePath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
        $client->refreshTokenWithAssertion();
        $token = $client->getAccessToken();
        $access_token = $token['access_token'];
        
        $headers = [
            "Authorization: Bearer $access_token",
            'Content-Type: application/json'
        ];
        $data = [
            "message" => [
                "token" => $device_token,
                "notification" => [
                    "title" => $title['en'], // You must pick one string here
                    "body" => $body['en'], // Default fallback
                ],
                "data" => [
                    "order_id" => (string) $order_id,
                    'restaurant_id' => (string) $restaurant_id,
                    'body_multilang' => json_encode($body),
                    'title_multilang' => json_encode($title),
                ],
            ]
        ];
        $payload = json_encode($data);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_VERBOSE, true);
        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);
        
        if ($err) {
            return response()->json([
                'message' => 'Curl Error: ' . $err
            ], 500);
        } else {
            return response()->json([
                'message' => 'Notification has been sent',
                'response' => json_decode($response, true)
            ]);
        }
    }
    
    public static function sendFcmNotification($body, $title, $device_token)
    {
        $projectId = env('FIREBASE_PROJECT_ID');
        $credentialsFilePath = Storage::path('notification.json');
        $client = new GoogleClient();
        $client->setAuthConfig($credentialsFilePath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
        $token = $client->getAccessToken();
        $access_token = $token['access_token'];
        $headers = [
            "Authorization: Bearer $access_token",
            'Content-Type: application/json'
        ];
        $notification = [
            'title' => $title,
            'body' => $body,
        ];
        $data = [
            "message" => [
                "token" => $device_token,
                "notification" => $notification
            ]
        ];
        $payload = json_encode($data);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_VERBOSE, true);
        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        if ($err) {
            return response()->json([
                'message' => 'Curl Error: ' . $err
            ], 500);
        } else {
            return response()->json([
                'message' => 'Notification has been sent',
                'response' => json_decode($response, true)
            ]);
        }
    }
    
    public static function getTravelTime($request , $data)
    {
        $origin = $request->d_lat.','.$request->d_lng;         
        $destination = $data->latitude.','.$data->longitude; 
        $apiKey = env('GOOGLE_API_KEY'); 

        $client = new Client();

        $url = 'https://maps.googleapis.com/maps/api/distancematrix/json';

        $response = $client->request('GET', $url, [
            'query' => [
                'origins' => $origin,
                'destinations' => $destination,
                'mode' => 'driving',
                'units' => 'metric',
                'key' => $apiKey,
            ]
        ]);

        $body = json_decode($response->getBody(), true);
            

        if (
            isset($body['rows'][0]['elements'][0]['status']) &&
            $body['rows'][0]['elements'][0]['status'] === 'OK'
        ) {
            return response()->json([
                'duration' => $body['rows'][0]['elements'][0]['duration']['text'],
                'distance' => $body['rows'][0]['elements'][0]['distance']['text'],
            ]);
        }

        return response()->json(['error' => 'Could not calculate distance'], 400);
    }
}
