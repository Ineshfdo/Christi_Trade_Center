<?php

namespace App\Services;

class XprinterXpH400bLabelPrinter
{
    private const DOTS_PER_MM = 8; // 203 DPI on Xprinter XP-H400B

    /**
     * Build TSPL2 label commands calibrated for Xprinter XP-H400B (203 DPI thermal transfer).
     *
     * @param  array<string, mixed>  $label
     */
    public function buildTsplPayload(array $label, int $widthMm = 50, int $heightMm = 40, int $qty = 1): string
    {
        $qty = max(1, min(500, $qty));
        $wDots = $widthMm * self::DOTS_PER_MM;

        $code = $this->cleanAscii((string) ($label['code'] ?? '000000'));
        $name = strtoupper($this->cleanAscii((string) ($label['name'] ?? 'PRODUCT')));
        $mfd = $this->cleanAscii((string) ($label['mf_date'] ?? ''));
        $exp = $this->cleanAscii((string) ($label['exp_date'] ?? ''));
        $batch = $this->cleanAscii((string) ($label['batch_no'] ?? ''));
        $volume = strtoupper($this->cleanAscii((string) ($label['volume'] ?? '')));
        $ingred = strtoupper($this->cleanAscii((string) ($label['ingred'] ?? 'SEE ON PACK')));
        $price = number_format((float) ($label['price'] ?? 0), 2, '.', '');
        $regNo = $this->cleanAscii((string) ($label['reg_no'] ?? '26/3259'));
        $shopName = strtoupper($this->cleanAscii((string) ($label['shop_name'] ?? 'CHRISTI TRADE CENTER')));
        $shopAddr = strtoupper($this->cleanAscii((string) ($label['shop_address'] ?? 'BANDKADA JUNCTION,KATUNERIYA')));
        $shopPhone = $this->cleanAscii((string) ($label['shop_phone'] ?? '031-22 52 606'));

        $lines = [
            "SIZE {$widthMm} mm,{$heightMm} mm",
            'GAP 2 mm,0 mm',
            'DIRECTION 1,0',
            'REFERENCE 0,0',
            'CLS',
            sprintf('TEXT %d,12,"2",0,1,1,2,"%s"', intdiv($wDots, 2), substr($name, 0, 28)),
            sprintf('TEXT 16,42,"1",0,1,1,"MFD : %s"', $mfd ?: '-'),
            sprintf('TEXT 16,60,"1",0,1,1,"EXP : %s"', $exp ?: '-'),
            sprintf('TEXT 16,78,"1",0,1,1,"B.No: %s"', $batch ?: '-'),
            sprintf('TEXT 16,96,"1",0,1,1,"VOL : %s"', $volume ?: '-'),
            sprintf('TEXT 16,114,"1",0,1,1,"Ingred: %s"', substr($ingred, 0, 22)),
            sprintf('BOX 14,136,%d,168,2', $wDots - 14),
            sprintf('TEXT %d,144,"2",0,1,1,2,"MRP : %s"', intdiv($wDots, 2), $price),
            sprintf('TEXT %d,176,"1",0,1,1,2,"%s"', intdiv($wDots, 2), $shopName),
            sprintf('TEXT %d,192,"1",0,1,1,2,"%s"', intdiv($wDots, 2), $shopAddr),
            sprintf('TEXT %d,208,"1",0,1,1,2,"TP:%s Reg:%s"', intdiv($wDots, 2), $shopPhone, $regNo),
            sprintf('BARCODE 24,226,"128",48,0,0,2,2,"%s"', $code !== '' ? $code : '000000'),
            "PRINT 1,{$qty}",
            '',
        ];

        return implode("\r\n", $lines);
    }

    private function cleanAscii(string $text): string
    {
        $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
        $clean = (string) preg_replace('/[^\x20-\x7E]/', '', $ascii !== false ? $ascii : $text);

        return str_replace('"', "'", trim($clean));
    }
}
