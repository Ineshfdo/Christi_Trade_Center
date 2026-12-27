<?php

return [
    /*
    |--------------------------------------------------------------------------
    | POS Billing Receipt Printer (Bills Only)
    |--------------------------------------------------------------------------
    | Hardware profile for the store thermal receipt printer (not used for labels).
    */
    'bill_printer' => [
        'name' => env('POS_BILL_PRINTER_NAME', 'EPSON TM-T81III'),
        'model' => 'M352A',
        'paper_width_mm' => 80,
        'printable_width_mm' => 72,
        'columns_font_a' => 48,
        'auto_cut' => true,
        'type' => 'Thermal Monochrome (80mm Roll)',
    ],

    /*
    |--------------------------------------------------------------------------
    | POS Label Printer (Print Labels Only)
    |--------------------------------------------------------------------------
    | Hardware profile for Xprinter XP-H400B thermal transfer barcode labels.
    */
    'label_printer' => [
        'name' => env('POS_LABEL_PRINTER_NAME', 'Xprinter XP-H400B'),
        'model' => 'XP-H400B',
        'type' => 'Thermal Transfer Label Printer (TSPL · 203 DPI)',
        'dpi' => 203,
        'default_label_size' => '50x40',
        'sizes' => [
            '50x40' => ['label' => '50mm × 40mm (Standard)', 'width_mm' => 50, 'height_mm' => 40],
            '60x40' => ['label' => '60mm × 40mm', 'width_mm' => 60, 'height_mm' => 40],
            '50x30' => ['label' => '50mm × 30mm', 'width_mm' => 50, 'height_mm' => 30],
        ],
    ],
];
