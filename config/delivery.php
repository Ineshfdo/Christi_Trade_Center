<?php

return [
    'shop_name' => 'Christi Trade Center',
    'shop_address' => 'Bandkada Junction, Katuneriya, Wennappuwa',
    'shop_lat' => (float) env('SHOP_LAT', 7.37112),
    'shop_lng' => (float) env('SHOP_LNG', 79.83184),

    // Pricing in LKR
    'base_fee' => (float) env('DELIVERY_BASE_FEE', 200),
    'base_distance_km' => (float) env('DELIVERY_BASE_DISTANCE_KM', 3),
    'mid_tier_limit_km' => (float) env('DELIVERY_MID_TIER_LIMIT_KM', 15),
    'mid_tier_per_km' => (float) env('DELIVERY_MID_TIER_PER_KM', 40),
    'long_tier_per_km' => (float) env('DELIVERY_LONG_TIER_PER_KM', 30),
    'min_fee' => (float) env('DELIVERY_MIN_FEE', 200),
    'max_fee' => (float) env('DELIVERY_MAX_FEE', 2500),
    'fallback_fee' => (float) env('DELIVERY_FALLBACK_FEE', 350),
];
