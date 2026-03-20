<?php

namespace App\Services;

use App\Models\ShopSetting;

class PromptPayService
{
    public function generatePayload(float $amount): string
    {
        $promptpayNumber = ShopSetting::get('promptpay_number', '');
        $promptpayNumber = preg_replace('/[^0-9]/', '', $promptpayNumber);

        if (strlen($promptpayNumber) === 10) {
            $promptpayNumber = '0066' . substr($promptpayNumber, 1);
        } elseif (strlen($promptpayNumber) === 13) {
            // National ID - keep as is
        }

        $data = [
            '00' => '01', // Payload Format Indicator
            '01' => '12', // Static QR (12 for dynamic not reusable)
            '29' => $this->buildMerchantInfo($promptpayNumber),
            '53' => '764', // THB
            '54' => number_format($amount, 2, '.', ''),
            '58' => 'TH',
            '62' => $this->buildAdditionalData(),
        ];

        $payload = '';
        foreach ($data as $id => $value) {
            $payload .= $id . str_pad(strlen($value), 2, '0', STR_PAD_LEFT) . $value;
        }

        // Add CRC
        $payload .= '6304';
        $crc = $this->crc16($payload);
        $payload .= strtoupper(dechex($crc));

        return $payload;
    }

    protected function buildMerchantInfo(string $number): string
    {
        $aid = '00' . '16' . 'A000000677010111';

        if (strlen($number) === 13) {
            // National ID
            $ref = '01' . str_pad(strlen($number), 2, '0', STR_PAD_LEFT) . $number;
        } else {
            // Phone number
            $ref = '01' . str_pad(strlen($number), 2, '0', STR_PAD_LEFT) . $number;
        }

        return $aid . $ref;
    }

    protected function buildAdditionalData(): string
    {
        $ref = '07' . str_pad(strlen('CafePOS'), 2, '0', STR_PAD_LEFT) . 'CafePOS';
        return $ref;
    }

    protected function crc16(string $data): int
    {
        $crc = 0xFFFF;
        for ($i = 0; $i < strlen($data); $i++) {
            $crc ^= ord($data[$i]) << 8;
            for ($j = 0; $j < 8; $j++) {
                if ($crc & 0x8000) {
                    $crc = ($crc << 1) ^ 0x1021;
                } else {
                    $crc <<= 1;
                }
                $crc &= 0xFFFF;
            }
        }
        return $crc;
    }

    public function generateQrBase64(float $amount): string
    {
        $payload = $this->generatePayload($amount);

        // Use simple QR code generation via Google Chart API as fallback
        // In production, use simplesoftwareio/simple-qrcode
        $url = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($payload);

        return $url;
    }
}
