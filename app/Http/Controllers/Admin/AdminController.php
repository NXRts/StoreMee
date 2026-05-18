<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class AdminController extends Controller
{
    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $path = base_path('database/data.json');
        $json = json_decode(file_get_contents($path), true);
        $users = collect($json['users'] ?? []);

        $user = $users->firstWhere('email', $request->email);

        if ($user && password_verify($request->password, $user['password'])) {
            session([
                'admin_logged_in' => true,
                'admin_user' => [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email']
                ]
            ]);
            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
        }

        return redirect()->back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_user']);
        return redirect()->route('admin.login')->with('success', 'Berhasil logout.');
    }

    public function dashboard()
    {
        $products = Product::getData();
        $categories = Category::all();

        $totalProducts = $products->count();
        $totalCategories = $categories->count();
        $totalBestSeller = $products->where('is_best_seller', true)->count();
        $totalNewArrival = $products->where('is_new_arrival', true)->count();

        // Calculate total products per category
        $productsPerCategory = $categories->map(function($cat) use ($products) {
            return [
                'name' => $cat->name,
                'count' => $products->where('category_id', $cat->id)->count()
            ];
        });

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalBestSeller',
            'totalNewArrival',
            'productsPerCategory'
        ));
    }
}
