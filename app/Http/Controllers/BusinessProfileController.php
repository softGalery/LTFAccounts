<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;
use App\Models\BusinessProfile;

class BusinessProfileController extends Controller
{
    public function index()
    {
        return view('admin.pages.businessProfile');
    }

    public function getBusinessProfile()
    {
        $user_id = Auth::id();
        return BusinessProfile::where('user_id', $user_id)->get();
    }

    public function createBusinessProfile(Request $request)
    {
        $request->validate([
            'owner_name'     => 'required|string|max:255',
            'company_name'   => 'required|string|max:255',
            'company_logo'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'company_email'  => 'required|email|max:255',
            'company_phone'  => 'required|string|max:20',
            'company_address'=> 'required|string|max:255',
            'country'        => 'required|string|max:255',
            'currency'       => 'required|string|max:255',
            'business_type'  => 'required|string|max:255',
            'tax_id'         => 'nullable|string|max:255',
            'vat_id'         => 'nullable|string|max:255',
            'website'        => 'nullable|url|max:255',
        ]);
        try {
            $user_id = Auth::id();
            $email = Auth::user()->email;
            $img = $request->file('company_logo');
            $t = time();
            $file_name = $img->getClientOriginalName();
            $img_name = "{$user_id}-{$t}-{$file_name}";
            $img_url = "uploads/businessProfile/{$img_name}";

            // Save image after validation
            $img->move(public_path('uploads/businessProfile/'), $img_name);
            $data = BusinessProfile::create([
                'owner_name' => $request->input('owner_name'),
                'company_name' => $request->input('company_name'),
                'company_logo' => $img_url,
                'company_email' =>  $email,
                'company_phone' => $request->input('company_phone'),
                'company_address' => $request->input('company_address'),
                'country' => $request->input('country'),
                'currency' => $request->input('currency'),
                'business_type' => $request->input('business_type'),
                'tax_id' => $request->input('tax_id'),
                'vat_id' => $request->input('vat_id'),
                'website' => $request->input('website'),
                'user_id' => $user_id
            ]);
            return response()->json([
                'status' => 'success',
                'message' => 'Business profile created successfully.',
                'data' => $data
            ], 201);
        }
        catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create business profile!',
                'data' => $e->getMessage()
            ], 500);
        }
    }
    public function updateBusinessProfile(Request $request)
    {
        
    }

}
