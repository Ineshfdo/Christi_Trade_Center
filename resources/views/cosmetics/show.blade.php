<x-layout>
    @include('partials._item-detail', [
        'item' => $cosmetic,
        'relatedItems' => $relatedCosmetics ?? collect(),
        'sectionName' => 'Cosmetics',
        'indexUrl' => route('cosmetics.index'),
        'showRoute' => 'cosmetics.show',
        'sizeLabel' => 'Size',
        'cartAddUrl' => route('cart.add-item', ['type' => 'cosmetic', 'id' => $cosmetic->id]),
    ])
</x-layout>
