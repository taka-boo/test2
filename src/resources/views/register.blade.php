<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact Form</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/register.css') }}" />
</head>

<body>
    <header class="header">
        <div class="header__logo">
            mogitate
        </div>
    </header>

    <main>
        <div class="register-container">
            <h1 class="register-title">商品登録</h1>

            <form method="POST" action="{{ route('store') }}" enctype="multipart/form-data" class="register-form">
                @csrf

                {{-- 商品名 --}}
                <div class="form-group">
                    <label for="name">商品名 <span class="required">必須</span></label>
                    <input type="text" id="name" name="name" placeholder="商品名を入力" value="{{ old('name') }}">
                    @error('name')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 値段 --}}
                <div class="form-group">
                    <label for="price">値段 <span class="required">必須</span></label>
                    <input type="number" id="price" name="price" placeholder="値段を入力" value="{{ old('price') }}">
                    @error('price')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 商品画像 --}}
                <div class="form-group">
                    <label for="image">商品画像 <span class="required">必須</span></label>
                    <input type="file" id="image" name="image">
                    @error('image')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 季節 --}}
                <div class="form-group">
                    <label>季節 <span class="required">必須</span></label>
                    <div class="checkbox-group">
                        @php $oldSeasons = old('seasons', []); @endphp
                        @foreach ($seasons as $season)
                            <label>
                                <input type="checkbox" name="seasons[]" value="{{ $season->id }}" {{ is_array($oldSeasons) && in_array($season->id, $oldSeasons) ? 'checked' : '' }}>
                                {{ $season->name }}
                            </label>
                        @endforeach
                    </div>

                    @error('seasons')
                        <p class="error">{{ $message }}</p>
                    @enderror

                    @if ($errors->has('seasons.*'))
                        <p class="error">{{ $errors->first('seasons.*') }}</p>
                    @endif
                </div>


                {{-- 商品説明 --}}
                <div class="form-group">
                    <label for="description">商品説明 <span class="required">必須</span></label>
                    <textarea id="description" name="description" rows="4"
                        placeholder="商品の説明を入力">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- ボタン --}}
                <div class="form-buttons">
                    <a href="{{ route('index') }}" class="btn btn-gray">戻る</a>
                    <button type="submit" class="btn btn-yellow">登録</button>
                </div>
            </form>
        </div>
    </main>

</body>

</html>