<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\GownDetail;
use App\Support\CartService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BrowseController extends Controller
{
    public function index(Request $request): View
    {
        $query = GownDetail::query()->where('availability_status', true)->with('category');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('size')) {
            $query->where('size', $request->string('size'));
        }

        $gowns = $query->orderBy('name')->paginate(9)->withQueryString();

        return view('customer.browse.index', [
            'gowns' => $gowns,
            'categories' => Category::orderBy('category_name')->get(),
            'sizes' => GownDetail::query()->select('size')->distinct()->orderBy('size')->pluck('size'),
            'cartCount' => CartService::count(),
        ]);
    }
}
