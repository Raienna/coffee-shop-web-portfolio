<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Category;
use App\Models\MenuOption;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Tables;
use App\Middleware\VerifyTableCode;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Ambil query string lama
        $qsSearch   = trim((string) $request->query('search', ''));
        $qsCategory = $request->query('category', '');

        // Redirect ke URL rapi jika ada query string
        if ($qsSearch !== '' || $qsCategory !== '') {
            if ($qsSearch !== '' && $qsCategory !== '') {
                return redirect()->route('user.products.category_search', [
                    'category' => $qsCategory,
                    'search'   => $qsSearch,
                ]);
            } elseif ($qsCategory !== '') {
                return redirect()->route('user.products.category', [
                    'category' => $qsCategory,
                ]);
            } else {
                return redirect()->route('user.products.search', [
                    'search'   => $qsSearch,
                ]);
            }
        }

        // Ambil dari segment URL (jika rapi)
        $search   = (string) $request->route('search', '');
        $category = (string) $request->route('category', '');

        // Sanitasi search
        $search = preg_replace('/[^a-zA-Z0-9\s\p{L}\p{M}\.\,\-\_\!\?]/u', '', $search);
        if (strlen($search) > 50) {
            $search = substr($search, 0, 50);
        }

        // Query dasar
        $query = Menu::with('category')->where('available', true);

        // Filter search
        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        // Filter kategori via UUID
        if ($category !== '') {
            $cat = Category::where('uuid', $category)->first();
            if ($cat) {
                $query->where('category_id', $cat->id);
            } else {
                $query->whereRaw('1=0'); // kategori gak valid → kosongkan hasil
            }
        }

        $menus = $query->orderBy('created_at', 'desc')
                    ->paginate(10)
                    ->withQueryString();

        $categories = Category::select('uuid', 'name')->get();
        $tableCode  = session('current_table_code');

        return view('user.products.index', compact('menus', 'categories', 'tableCode', 'search', 'category'));
    }



}
