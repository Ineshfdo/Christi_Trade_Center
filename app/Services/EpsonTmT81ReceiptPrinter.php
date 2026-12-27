<?php

namespace App\Services;

use App\Models\PosBill;

class EpsonTmT81ReceiptPrinter
{
    private const WIDTH = 48; // EPSON TM-T81III (M352A) Font A on 80mm roll (72mm printable)

    /**
     * Build raw ESC/POS command payload calibrated for EPSON TM-T81III (M352A).
     */
    public function buildEscPosPayload(PosBill $bill, string $shopName, string $shopAddress, string $shopPhone): string
    {
        $esc = "\x1B";
        $gs = "\x1D";

        $localTime = $bill->created_at?->copy()->timezone('Asia/Colombo');
        $dateTime = $localTime ? $localTime->format('Y-m-d  H:i:s') : '';

        $out = '';
        $out .= $esc . '@';           // Initialize printer
        $out .= $esc . 'a' . "\x00";  // Left align
        $out .= $this->pair('[ Original ]', $dateTime);

        $out .= $esc . 'a' . "\x01";  // Center align
        $out .= $esc . 'E' . "\x01";  // Bold ON
        $out .= $gs . '!' . "\x01";   // Double height
        $out .= $this->cleanText(strtoupper($shopName)) . "\n";
        $out .= $gs . '!' . "\x00";   // Normal size
        $out .= $esc . 'E' . "\x00";  // Bold OFF
        $out .= $this->cleanText($shopAddress) . "\n";
        $out .= 'Tel : ' . $this->cleanText($shopPhone) . "\n";

        $out .= $esc . 'a' . "\x00";  // Left align
        $out .= $this->pair('', 'Invoice No :');
        $out .= $this->pair(
            'Cashier :' . ($bill->cashier?->name ?? 'System Admin'),
            (string) $bill->bill_number
        );
        $out .= str_repeat('-', self::WIDTH) . "\n";

        $out .= "Item Name\n";
        $out .= $this->columns('Selling', 'Qty', 'Retail', 'Total') . "\n";
        $out .= str_repeat('-', self::WIDTH) . "\n";

        foreach (array_values($bill->items ?? []) as $index => $item) {
            $name = ($index + 1) . '. ' . strtoupper($this->cleanText((string) ($item['name'] ?? 'ITEM')));
            $out .= substr($name, 0, self::WIDTH) . "\n";

            $selling = (float) ($item['unit_price'] ?? 0);
            $retail = (float) ($item['catalog_price'] ?? $selling);
            $qty = (float) ($item['quantity'] ?? 0);
            $lineTotal = (float) ($item['line_total'] ?? ($selling * $qty));

            $out .= $this->columns(
                number_format($selling, 2, '.', ''),
                number_format($qty, 1, '.', ''),
                number_format($retail, 2, '.', ''),
                number_format($lineTotal, 2, '.', '')
            ) . "\n";
        }

        $out .= str_repeat('-', self::WIDTH) . "\n";

        $discLeft = 'Discount :' . number_format((float) $bill->discount_amount, 2, '.', '');
        $paidAmount = $bill->amount_tendered !== null ? (float) $bill->amount_tendered : (float) $bill->total_amount;
        $payLabel = $bill->payment_method === 'cash' ? 'Cash Pay' : ($bill->paymentMethodLabel() . ' Pay');
        $changeNum = (float) $bill->change_due;
        $changeText = abs($changeNum) < 0.005 ? '0.0' : number_format($changeNum, 2, '.', '');

        $out .= $this->pair($discLeft, sprintf('Gross Val : %10s', number_format((float) $bill->subtotal, 2, '.', '')));
        $out .= $esc . 'E' . "\x01";  // Bold ON
        $out .= $this->pair('', sprintf('Net Value : %10s', number_format((float) $bill->total_amount, 2, '.', '')));
        $out .= $esc . 'E' . "\x00";  // Bold OFF
        $out .= $this->pair('', sprintf('%s : %10s', $payLabel, number_format($paidAmount, 2, '.', '')));
        $out .= $this->pair('', sprintf('Change : %10s', $changeText));

        $out .= "\n";
        $out .= $esc . 'a' . "\x01";  // Center align
        $out .= "THANK YOU COME AGAIN.. !\n";
        $out .= "\n\n\n";
        $out .= $gs . 'V' . "\x42" . "\x00"; // Feed & partial auto-cut (TM-T81III cutter)

        return $out;
    }

    private function columns(string $selling, string $qty, string $retail, string $total): string
    {
        return sprintf('%8s%11s%7s%11s%11s', '', $selling, $qty, $retail, $total);
    }

    private function pair(string $left, string $right): string
    {
        $l = $this->cleanText($left);
        $r = $this->cleanText($right);
        $space = max(1, self::WIDTH - strlen($l) - strlen($r));

        return substr($l, 0, max(0, self::WIDTH - strlen($r) - 1)) . str_repeat(' ', $space) . $r . "\n";
    }

    private function cleanText(string $text): string
    {
        $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);

        return trim((string) preg_replace('/[^\x20-\x7E]/', '', $ascii !== false ? $ascii : $text));
    }
}
