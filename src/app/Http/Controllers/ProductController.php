<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\UpdateRequest;
use App\Models\Product;
use App\Models\Season;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /* idを取得し詳細情報を表示 */
    public function detail($productId)
    {
        $product = Product::with('seasons')->findOrFail($productId);

        $seasons = Season::all();

        return view('detail', compact('product', 'seasons'));
    }

    /*編集する際のメソッド*/
    public function update(UpdateRequest $request, $productId)
    {
        $product = Product::findOrFail($productId);

        $validated = $request->validated();

        // 画像差し替え
        if ($request->hasFile('image')) {
            if ($product->image && file_exists(public_path($product->image))) {
                @unlink(public_path($product->image));
            }
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('fruits-img'), $filename);
            $product->image = 'fruits-img/' . $filename;
        }

        $seasonIds = $validated['seasons'] ?? [];
        unset($validated['seasons']);

        $product->update($validated);

        $product->seasons()->sync($seasonIds);

        return redirect()->route('index')->with('success', '変更を保存しました。');
    }

    /** 商品を削除する */
    public function destroy($productId)
    {
        $product = Product::findOrFail($productId);

        if ($product->image && file_exists(public_path($product->image))) {
            @unlink(public_path($product->image));
        }

        $product->delete();

        return redirect()->route('index')->with('success', '商品を削除しました。');
    }
}
