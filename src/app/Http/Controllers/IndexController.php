<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class IndexController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        // ソート（index 側の UI で選択される想定）
        $sort = $request->input('sort');
        if ($sort === 'asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->orderBy('id', 'asc');
        }

        $products = $query->paginate(6)->withQueryString();

        return view('index', compact('products'));
    }

    // 検索結果は search.blade に表示する
    public function search(Request $request)
    {
        $query = Product::query();

        // キーワード検索
        $keyword = trim((string) $request->input('keyword', ''));
        if ($keyword !== '') {
            $query->where('name', 'like', "%{$keyword}%");
        }

        // ソート（index の select で送られてくる場合に対応）
        $sort = $request->input('sort');
        if ($sort === 'asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->orderBy('id', 'asc');
        }

        // ページネーション（keyword と sort をクエリに保持）
        $products = $query->paginate(6)->withQueryString();

        // search.blade に渡す（必要なら keyword, sort も渡す）
        return view('search', compact('products', 'keyword', 'sort'));
    }
}
