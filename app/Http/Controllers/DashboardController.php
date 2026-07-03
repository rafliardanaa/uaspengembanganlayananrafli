<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik
        $totalUsers = User::count();
        $totalCategories = Category::count();
        $totalProducts = Product::count();
        $totalSuppliers = Supplier::count();
        $totalTransactions = Transaction::count();

        // Data terbaru
        $categories = Category::latest()->take(5)->get();
        $products = Product::with(['category', 'supplier'])
                            ->latest()
                            ->take(5)
                            ->get();

        $suppliers = Supplier::latest()
                            ->take(5)
                            ->get();

        $transactions = Transaction::with('product')
                                ->latest()
                                ->take(5)
                                ->get();

        return view('dashboard', compact(
            'totalUsers',
            'totalCategories',
            'totalProducts',
            'totalSuppliers',
            'totalTransactions',
            'categories',
            'products',
            'suppliers',
            'transactions'
        ));
    }
}