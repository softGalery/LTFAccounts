<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;
use App\Models\Expense;
use Illuminate\Support\Facades\File;

class ExpenseController extends Controller
{
    public function index()
    {
        return view('admin.pages.expenses');
    }
    public function getExpenses()
    {
        $user_id = Auth::id();
        return Expense::where('user_id', $user_id)->get();
    }

    public function createExpense(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:cash,bank,accounts_payable',
            'expense_date' => 'required|date',
            'img' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);
        try{
            $user_id = Auth::id();
            $img = $request->file('img');
            $t = time();
            $file_name = $img->getClientOriginalName();
            $img_name = "{$user_id}-{$t}-{$file_name}";
            $img_url= "uploads/expenses/{$img_name}";

            // Save image after validation
            $img->move(public_path('uploads/expenses'), $img_name);

            $amount = floatval($request->input('amount'));
                                
            $expense = Expense::create([
                'name' => $request->input('name'),
                'description' =>$request->input('description'),
                'amount' => $amount,
                'type' => $request->input('type'),
                'expense_date' =>$request->input('expense_date'),
                'img' => $img_url,
                'user_id' => $user_id
            ]);
            return response()->json([
                'status' => 'success',
                'message' => 'Expense add successfully',
                'data' => $expense
            ], 201);

        }
        catch(Exception $e){
            return response()->json([
                'status' => 'failed',
                'message' => 'Failed to create expense'
            ], 500);
        }
    }

    public function deleteExpense(Request $request)
    {
        $user_id = Auth::id();
        $expense_id = $request->input('id');
        $filePath = $request->input('file_path');
        File::delete($filePath);
        return Expense::where('user_id', $user_id)->where('id', $expense_id)->delete();
    }

    public function getExpenseById(Request $request)
    {
        $user_id = Auth::id();
        $expense_id = $request->input('id');
        return Expense::where('id', $expense_id)->where('user_id', $user_id)->first();
    }

    public function updateExpense(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:cash,bank,accounts_payable',
            'expense_date' => 'required|date'
        ]);
            $user_id = Auth::id();
            $expense_id = $request->input('id');
            $amount = floatval($request->input('amount'));
            $filePath = $request->input('file_path');
            
            if ($request->hasFile('img'))
                {
                    $img = $request->file('img');
                    $t = time();
                    $file_name = $img->getClientOriginalName();
                    $img_name = "{$user_id}-{$t}-{$file_name}";
                    $img_url = "uploads/expenses/{$img_name}";

                    // Save image after validation
                    $img->move(public_path('uploads/expenses'), $img_name);

                    // Delete the old image file if it exists
                    
                    File::delete($filePath);

                    // Update the expense with the new image
                    Expense::where('id', $expense_id)->where('user_id', $user_id)->update([
                        'name' => $request->input('name'),
                        'description' => $request->input('description'),
                        'amount' => $amount,
                        'type' => $request->input('type'),
                        'expense_date' => $request->input('expense_date'),
                        'img' => $img_url
                    ]);
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Expense updated successfully'
                    ], 200);
                }
                else {
                    
                    // Update the expense without changing the image
                    Expense::where('id', $expense_id)->where('user_id', $user_id)->update([
                        'name' => $request->input('name'),
                        'description' => $request->input('description'),
                        'amount' => $amount,
                        'type' => $request->input('type'),
                        'expense_date' => $request->input('expense_date')
                    ]);
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Expense updated successfully'
                    ], 200);
                }
    }
}
