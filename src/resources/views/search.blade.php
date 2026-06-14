<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>mogitate</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/index.css') }}" />
</head>

<body>
    <header class="header">
        <div class="header__logo">
            mogitate
        </div>
    </header>

    <main>
        <div class="product-list">
            <div class="product-list__title">
                <div class="product-list__title-text">
                    検索結果
                </div>
                <a href="/products/register" class="product-list__register-link">
                    + 商品を追加
                </a>
            </div>
            <div class="product-list__main">

                {{-- 商品検索とソート --}}
                <form method="GET" action="{{ request()->routeIs('search') ? route('search') : route('index') }}"
                    class="product-list__search" id="searchSortForm">

                    <input type="text" name="keyword" class="product-list__search-box" placeholder="商品名で検索"
                        value="{{ request('keyword') }}" />
                    <button type="submit" class="product-list__search-button">検索</button>

                    <label for="sort" class="product-list__sort-label">価格順で表示</label>
                    <select name="sort" id="sort" class="product-list__sort-select" onchange="this.form.submit()">
                        <option value="">価格で並べ替え</option>
                        <option value="asc" {{ request('sort') === 'asc' ? 'selected' : '' }}>安い順</option>
                        <option value="desc" {{ request('sort') === 'desc' ? 'selected' : '' }}>高い順</option>
                    </select>
                    @if(request('sort') === 'asc' || request('sort') === 'desc')
                        <div class="sort-badge" role="status" aria-live="polite">
                            <span class="sort-badge__text">
                                {{ request('sort') === 'asc' ? '安い順に表示' : '高い順に表示' }}
                            </span>
                            <a href="{{ route('index') }}" class="sort-badge__close" aria-label="一覧に戻る">×</a>
                        </div>
                    @endif
                </form>

                {{-- 商品リスト --}}
                <div class="product-list__items">
                    @if($products->count())
                        @foreach ($products as $product)
                            <a href="{{ route('detail', ['productId' => $product->id]) }}" class="product-list__item-link">
                                <div class="product-list__item">
                                    <img src="{{ $product->image ? asset($product->image) : asset('fruits-img/default.png') }}"
                                        alt="{{ $product->name }}" class="product-list__item-card">
                                    <div class="product-list__item-content">
                                        <p class="name">{{ $product->name }}</p>
                                        <p class="price">¥{{ number_format($product->price) }}</p>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    @else
                        <p>商品が見つかりませんでした。</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- ページネーション --}}
        @php
            $p = $products;
            $current = $p->currentPage();
            $last = $p->lastPage();
            $window = 1;
            $start = max(1, $current - $window);
            $end = min($last, $current + $window);
        @endphp

        <div class="product-list__pagination">
            <nav class="simple-pagination" aria-label="Pagination">
                {{-- 前へ --}}
                <a class="page-btn prev {{ $p->onFirstPage() ? 'disabled' : '' }}"
                    href="{{ $p->onFirstPage() ? '#' : $p->previousPageUrl() }}"
                    aria-disabled="{{ $p->onFirstPage() ? 'true' : 'false' }}">
                    ‹
                </a>

                {{-- 必要な分だけのページ番号 --}}
                @for ($i = $start; $i <= $end; $i++)
                    <a class="page-btn number {{ $i === $current ? 'active' : '' }}" href="{{ $p->url($i) }}">
                        {{ $i }}
                    </a>
                @endfor

                {{-- 次へ --}}
                <a class="page-btn next {{ $current === $last ? 'disabled' : '' }}"
                    href="{{ $current === $last ? '#' : $p->nextPageUrl() }}"
                    aria-disabled="{{ $current === $last ? 'true' : 'false' }}">
                    ›
                </a>
            </nav>
        </div>
    </main>
</body>

</html>
</main>
</body>

</html>