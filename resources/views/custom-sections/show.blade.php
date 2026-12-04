<x-layout>
    @include('partials._item-detail', [
        'item' => $customProduct,
        'relatedItems' => $relatedItems ?? collect(),
        'sectionName' => $section->name,
        'indexUrl' => route('custom-sections.index', $section->slug),
        'showRoute' => 'custom-sections.show',
        'sectionSlug' => $section->slug,
        'sizeLabel' => 'Size / Weight',
        'cartAddUrl' => route('cart.add-item', ['type' => 'custom', 'id' => $customProduct->id]),
    ])
</x-layout>
