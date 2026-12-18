<?php

namespace App\Http\Controllers;

use App\Models\AppRatings;
use App\Rules\NoBadWords;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'value' => 'required|integer|min:1|max:5',
            'comment' => ['nullable', 'text', 'max:500', new NoBadWords],
        ]);

        $userId = auth()->user()->id; 

        
        $existing = AppRatings::where('user_id', $userId)->first();

        if ($existing) {
           
            $existing->update([
                'value' => $request->value,
                'comment' => $request->comment,
            ]);

            return back()->with('success', 'تم تحديث تقييمك بنجاح ');
        }

       
        AppRatings::create([
            'user_id' => $userId,
            'value' => $request->value,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'تم إضافة تقييمك بنجاح ');
    }
}
