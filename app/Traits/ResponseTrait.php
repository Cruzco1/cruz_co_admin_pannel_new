<?php

namespace App\Traits;

trait ResponseTrait
{
    // ======= Success Response ===========
    public function successResponse($result, $message)
    {
        if (is_null($result)) {
            $response = [
                'status_code' => 200, 
                'message' => $message,
            ];
            return response()->json($response, 200);
        } else {
            $response = [
                'status_code' => 200,
                'message' => $message,
                'data'    => $result,
            ];
            return response()->json($response, 200);
        }
    }

    // ======== Not Found Response =======
    public function notFound($message)
    {
        $response = [
            'status_code' => 404,
            'message' => $message,
        ];
        return response()->json($response, 404);
    }

    // ======= Unauthorized Response ========
    public function unAuthorized($message)
    {
        $response = [
            'status_code' => 401,
            'message' => $message,
        ];
        return response()->json($response, 401);
    }

    // ====== Forbidden Response ==========
    public function forbidden($message)
    {
        $response = [
            'status_code' => 403,
            'message' => $message,
        ];
        return response()->json($response, 403);
    }

    // ========= Validation Failed Response ===========
    protected function failedValidationError($message)
    {
        $response = [
            'status_code' => 422,
            'message' => $message,
        ];
        return response()->json($response, 422);

    }

    // ========== Server Error =============
    public function serverError($message)
    {
        $response = [
            'status_code' => 500,
            'message' => $message,
        ];
        return response()->json($response, 500);
    }

    // ========= Email Send Successfully ===========
    public function emailSend($message)
    {
        $response = [
            'status_code' => 200,
            'message' => $message,
        ];
        return response()->json($response, 200);
    }
    // =========== Email Not Send ==============
    public function emailNotSend($message)
    {
        $response = [
            'status_code' => 500,
            'message' => $message,
        ];
        return response()->json($response, 500);
    }

    // =========== Status True ==============
    public function responseTrue($message)
    {
        $response = [
        'status' => true,
        'status_code' => 200,
        'message' => $message,
        ];
        return response()->json($response, 200);
    }
    // =========== Status True ==============
    public function responseFalse($message)
    {
        $response = [
        'status' => false,
        'status_code' => 200,
        'message' => $message,
        ];
        return response()->json($response, 200);
    }

    public function swalSuccess($message, $route = null, $title = 'Success!')
    {
        if (request()->wantsJson()) {
            return $this->successResponse(null, $message);
        }

        $redirect = $route ? redirect($route) : redirect()->back();

        return $redirect->with([
            'toast' => [
                'type' => 'success',
                'title' => $title,
                'message' => $message,
                'redirect' => $route // Add this for JavaScript handling
            ]
        ]);
    }

    /**
     * SweetAlert Error Response (for web)
     */
    public function swalError($message, $title = 'Error!')
    {
        if (request()->wantsJson()) {
            return $this->serverError($message);
        }

        return redirect()->back()->with([
            'alert' => [
                'type' => 'error',
                'title' => $title,
                'message' => $message,
            ]
        ]);
    }

    /**
     * SweetAlert Response with redirect
     */
    public function swalRedirect($type, $message, $route, $title = null)
    {
        $title = $title ?? ucfirst($type);

        if (request()->wantsJson()) {
            return $this->successResponse(null, $message);
        }

        return redirect()->route($route)->with([
            'alert' => [
                'type' => $type,
                'title' => $title,
                'message' => $message,
            ]
        ]);
    }
    
}
