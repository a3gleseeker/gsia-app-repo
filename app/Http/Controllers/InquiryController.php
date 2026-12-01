<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Inquiry;



class InquiryController extends Controller
{
    public function store(Request $req, Property $property){

        $val = $req->validate([
            'name'    => ['required', 'string', 'max:64'],
            'email'   => ['nullable', 'email', 'max:64'],
            'phone'   => ['required', 'string', 'max:25', 'regex:/^[0-9+\-\s()]{7,25}$/'],
            'message' => ['nullable', 'string', 'max:2000'],
        ], ['phone.regex' => 'Please enter a valid phone number.']);

        $inquiry = Inquiry::create([
            'property_id' => $property->id,
            'property_name' => $property->name,
            'name' =>  $val['name'],
            'email' =>  $val['email'] ?? null,
            'phone' => $val['phone'],
            'message' => $val['message'] ?? null,
            'status' => 'pending',
        ]);

        
        return redirect()
            ->route('properties.show', $property)
            ->with('success', "Inquiry sent! Please wait for an email or message response.");
        
    }
}
