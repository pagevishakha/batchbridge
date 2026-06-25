<?php

namespace App\Http\Controllers;

use App\Models\Insight;
use Illuminate\Http\Request;

class InsightController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $insights = Insight::when($search, function ($query) use ($search) {

            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");

        })->latest()->get();

        return view('welcome', compact('insights'));
    }
}