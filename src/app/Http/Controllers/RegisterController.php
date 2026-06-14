<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Season;
use App\Http\Requests\StoreRequest;

class RegisterController extends Controller
{
    public function register()
    {
        $seasons = Season::all();
        return view('register', compact('seasons'));
    }

    public function store(StoreRequest $request)
    {
        $validated = $request->validated();

        // 画像アップロード
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('fruits-img'), $filename);
            $validated['image'] = 'fruits-img/' . $filename;
        }

        $seasonIds = $validated['seasons'] ?? [];

        unset($validated['seasons']);

        // 商品作成
        $product = Product::create($validated);

        // 中間テーブルへ保存
        $product->seasons()->sync($seasonIds);

        return redirect()->route('index')->with('success', '商品が正常に登録されました。');
    }
}
