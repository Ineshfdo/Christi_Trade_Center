<x-layout>
    @include('partials._item-detail', [
        'item' => $perfume,
        'relatedItems' => $relatedPerfumes ?? collect(),
        'sectionName' => 'Perfumes',
        'indexUrl' => route('perfumes.index'),
        'showRoute' => 'perfumes.show',
        'sizeLabel' => 'Volume',
        'cartAddUrl' => route('cart.add-item', ['type' => 'perfume', 'id' => $perfume->id]),
    ])
</x-layout>
