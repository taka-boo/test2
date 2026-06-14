<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>mogitate</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/detail.css') }}" />
</head>

<body>
    <header class="header">
        <div class="header__logo">
            mogitate
        </div>
    </header>

    <main>
        <div class="detail-wrap">
            <!-- 左：画像プレビューとファイル選択 -->
            <div class="left">
                <img id="preview" src="{{ $product->image ? asset($product->image) : asset('fruits-img/default.png') }}"
                    alt="{{ $product->name }}" class="card-img">
                <form id="imageForm" action="#" method="post" enctype="multipart/form-data" style="margin-top:8px;">
                    @csrf
                    <label class="file-label">
                        画像を差し替える（任意）
                        <input id="imageInput" type="file" name="image" accept="image/*" style="display:none;">
                    </label>
                    <div id="imageError" class="error" style="display:none;"></div>
                </form>
            </div>

            <!-- 右：編集フォーム -->
            <div class="right">
                <form action="{{ route('update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-row">
                        <label class="field">商品名</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
                        @error('name') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-row">
                        <label class="field">値段（円）</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0" required>
                        @error('price') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-row">
                        <label class="field">季節</label>
                        @php
                            $selectedIds = old('seasons', $product->seasons->pluck('id')->toArray() ?? []);
                        @endphp
                        <div class="form-row">
                            <label class="field">季節</label>
                            <div class="season-list">
                                @foreach($seasons as $season)
                                    <label>
                                        <input type="checkbox" name="seasons[]" value="{{ $season->id }}" {{ in_array($season->id, $selectedIds) ? 'checked' : '' }}>
                                        {{ $season->name }}
                                    </label>
                                @endforeach
                            </div>
                            @error('seasons') <div class="error">{{ $message }}</div> @enderror
                        </div>
                        @error('season') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-row">
                        <label class="field">商品説明</label>
                        <textarea name="description" rows="6">{{ old('description', $product->description) }}</textarea>
                        @error('description') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="actions">
                        <a href="{{ route('index') }}" class="btn btn-back">戻る</a>
                        <button type="submit" class="btn btn-save">変更を保存</button>
                </form>

                <form action="{{ route('destroy', $product->id) }}" method="POST"
                    onsubmit="return confirm('本当に削除しますか？');" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete" title="削除">🗑️</button>
                </form>
            </div>

            <!-- バリデーションでファイル入力のエラーがある場合に表示 -->
            @error('image') <div class="error" style="margin-top:10px;">{{ $message }}</div> @enderror
        </div>

    </main>
</body>

</html>