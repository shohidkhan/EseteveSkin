<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    use ApiResponse;

    public function contactUs(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|email',
            'number' => 'required|numeric',
            'message' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->error($request->errors(), $validator->errors()->first(), 422);
        }

        Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'number' => $request->number,
            'message' => $request->message,
        ]);

        return $this->success('success', 'Message sent successfully', 200);
    }
}
