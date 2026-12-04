<x-layout>
    @include('partials._item-detail', [
        'item' => $toy,
        'relatedItems' => $relatedToys ?? collect(),
        'sectionName' => 'Toys',
        'indexUrl' => route('toys.index'),
        'showRoute' => 'toys.show',
        'sizeLabel' => 'Age / Size',
        'cartAddUrl' => route('cart.add-item', ['type' => 'toy', 'id' => $toy->id]),
    ])
</x-layout>
