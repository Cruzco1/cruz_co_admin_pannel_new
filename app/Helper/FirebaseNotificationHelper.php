<?php
namespace App\Helper;

use Google\Client as GoogleClient;
use App\Models\Notification;
use Illuminate\Support\Facades\Storage;

class FirebaseNotificationHelper{

    public static function sendFcmNotifications($body, $title, $device_token , $order_id = null , $restaurant_id = null)
    {
        $projectId = env('FIREBASE_PROJECT_ID');
        // Firebase credentials file
        $credentialsFilePath = Storage::path('notification.json');
        $client = new GoogleClient();
        $client->setAuthConfig($credentialsFilePath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
        $client->refreshTokenWithAssertion();
        $token = $client->getAccessToken();
        // Get the access token
        $access_token = $token['access_token'];
        // Prepare headers
        $headers = [
            "Authorization: Bearer $access_token",
            'Content-Type: application/json'
        ];
        // Prepare notification data
        $notification = [
            'title' => $title,
            'body' => $body,
        ];
        // Prepare the message payload
        $data = [
            "message" => [
                "token" => $device_token, // Single device token
                "notification" => $notification,
                "data" => [
                    "order_id" => (string) $order_id,
                    'restaurant_id' => (string) $restaurant_id,
                ],
            ]
        ];
        // Convert the payload to JSON
        $payload = json_encode($data);
        // cURL request to send the notification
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
        // Return the result or handle errors
        if ($err) {
            return response()->json([
                'message' => 'Curl Error: ' . $err
            ], 500);
        } else {
            return response()->json([
                'message' => 'Challenge notification has been sent',
                'response' => json_decode($response, true)
            ]);
        }
    }

    public static function notification($body, $title, $device_token, $userData)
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

    public static function saveNotification($user_id = null, $driver_id = null, $type = null, $title = null, $body = null)
    {
        $notification = new Notification();
        $notification->user_id = $user_id;
        $notification->driver_id = $driver_id;
        $notification->type = $type;
        $notification->title = $title;
        $notification->body = $body;
        $notification->save();
    }
}
