<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Royalty;

class RoyaltyController extends Controller
{
    public function index()
    {
        // Mock data for dashboard
        $stats = [
            'total_sales' => 1240,
            'total_royalty' => 5450000,
            'pending_payment' => 850000,
            'books_published' => 3
        ];

        $sales_history = [
            ['month' => 'Januari', 'sales' => 120, 'amount' => 600000],
            ['month' => 'Februari', 'sales' => 150, 'amount' => 750000],
            ['month' => 'Maret', 'sales' => 180, 'amount' => 900000],
        ];

        return view('royalty.dashboard', compact('stats', 'sales_history'));
    }
}
