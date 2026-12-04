<x-layout>
    @include('partials._item-detail', [
        'item' => $product,
        'relatedItems' => $relatedProducts ?? collect(),
        'sectionName' => 'Foods',
        'indexUrl' => '/products',
        'showRoute' => 'products.show',
        'sizeLabel' => 'Pack Size',
        'cartAddUrl' => route('cart.add', $product),
    ])
</x-layout>
