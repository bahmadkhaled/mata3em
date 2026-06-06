<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <title>{{ $branch->getTranslation('name', $locale) }} — Menu</title>
    <style>
        @page { margin: 48px 40px 56px 40px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111827; margin: 0; }
        .cover { text-align: center; padding-top: 80px; page-break-after: always; }
        .cover img { max-width: 160px; max-height: 160px; margin-bottom: 24px; }
        .cover h1 { font-size: 28px; margin: 0 0 8px; color: {{ $brandColor }}; }
        .cover h2 { font-size: 16px; font-weight: normal; color: #6b7280; margin: 0 0 4px; }
        .cover .menu-title { font-size: 36px; margin-top: 48px; letter-spacing: 2px; }
        .accent-bar { height: 6px; background: {{ $brandColor }}; margin-top: 80px; }
        .category { page-break-inside: avoid; margin-bottom: 24px; }
        .category h3 { font-size: 16px; color: {{ $brandColor }}; border-bottom: 2px solid {{ $brandColor }}; padding-bottom: 4px; margin: 0 0 12px; }
        .items { width: 100%; }
        .item-row { width: 48%; display: inline-block; vertical-align: top; margin-bottom: 14px; padding: 6px; box-sizing: border-box; page-break-inside: avoid; }
        .item-inner { display: table; width: 100%; }
        .item-img { display: table-cell; width: 60px; vertical-align: top; padding-{{ $locale === 'ar' ? 'left' : 'right' }}: 8px; }
        .item-img img { width: 60px; height: 60px; object-fit: cover; border-radius: 4px; }
        .item-body { display: table-cell; vertical-align: top; }
        .item-name { font-weight: bold; font-size: 12px; }
        .item-desc { font-size: 9px; color: #6b7280; margin: 2px 0; }
        .item-price { font-size: 12px; font-weight: bold; color: {{ $brandColor }}; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; font-size: 9px; color: #9ca3af; text-align: center; }
        .powered { text-align: center; font-size: 10px; color: #9ca3af; margin-top: 20px; }
        .rtl { direction: rtl; text-align: right; }
    </style>
</head>
<body class="{{ $locale === 'ar' ? 'rtl' : '' }}">
    <div class="cover">
        @if ($logoUrl)
            <img src="{{ $logoUrl }}" alt="">
        @endif
        <h1>{{ $tenant->name }}</h1>
        <h2>{{ $branch->getTranslation('name', $locale) }}</h2>
        @if ($branch->getTranslation('address', $locale))
            <p style="color:#6b7280;font-size:12px;">{{ $branch->getTranslation('address', $locale) }}</p>
        @endif
        <p class="menu-title">Menu</p>
        <div class="accent-bar"></div>
        @unless($isWhiteLabel)
            <p class="powered" style="margin-top:120px;">Powered by MoviYum</p>
        @endunless
    </div>

    @foreach ($branch->categories as $category)
        <div class="category">
            <h3>{{ $category->getTranslation('name', $locale) }}</h3>
            <div class="items">
                @foreach ($category->menuItems as $item)
                    <div class="item-row">
                        <div class="item-inner">
                            @if (! empty($itemImages[$item->id]))
                                <div class="item-img">
                                    <img src="{{ $itemImages[$item->id] }}" alt="">
                                </div>
                            @endif
                            <div class="item-body">
                                <div class="item-name">{{ $item->getTranslation('name', $locale) }}</div>
                                @if ($item->getTranslation('description', $locale))
                                    <div class="item-desc">{{ $item->getTranslation('description', $locale) }}</div>
                                @endif
                                <div class="item-price">${{ number_format($item->price, 2) }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    @unless($isWhiteLabel)
        <div class="powered">Menu powered by MoviYum</div>
    @endunless
</body>
</html>

