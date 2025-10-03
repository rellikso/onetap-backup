<?php

namespace App\Services;

use App\Models\AdditionalServices;
use App\Models\Tariffs;
use Illuminate\Http\Request;

class OrderService
{
    public function getOrderInfo($data)
    {
        if (array_key_exists('payment_method', $data) && $data['payment_method'] == 'FREE') {
            $processTrial = true;
        } else {
            $processTrial = false;
        }

        $result = [];
        $result['html'] = '';
        $result['total'] = 0;

        $tariff = Tariffs::with([
            'translations' => [],
            'currency' => function ($query) {
                $query
                    ->with('translations')
                    ->select('id', 'symbol_left', 'symbol_right');
            }
        ])
            ->find($data['tariff_id']);

        $currency = $tariff->currency->translate(app()->getLocale());
        $currency = json_decode(json_encode($currency), true);
        $tariff = $tariff->translate(app()->getLocale());
        $tariff = json_decode(json_encode($tariff), true);
        $tariff['currency'] = $currency;
        unset($tariff['currency_id']);

        if($tariff['discount']) {
            $tariff['amount'] = round($tariff['amount'] - ($tariff['amount'] / 100 * $tariff['discount']));
        }

        $tariffAmount = $processTrial === true ? 0 : (int)$tariff['amount'];

        $result['html'] .= '<div class="create__payment-price__group"><h3>' . __('profile.create.step5a.tariff', ['tariff' => $tariff['name']]) . '</h3><span>' . $tariff['currency']['symbol_left'] . $tariffAmount . $tariff['currency']['symbol_right'] . '</span></div>';
        $result['total'] += $tariffAmount;

        if (array_key_exists('services', $data) && $data['services']) {
            $additionalServices = AdditionalServices::with([
                'translations' => [],
                'currency' => function ($query) {
                    $query
                        ->with('translations')
                        ->select('id', 'symbol_left', 'symbol_right');
                }
            ])
                ->whereIn('id', $data['services'])
                ->where(['enabled' => 1])
                ->orderBy('sort_order', 'asc')
                ->get(['id', 'name', 'price_month', 'price_year', 'price_add_to_site', 'currency_id']);

            $additionalServices = $additionalServices->map(function ($additionalService) use ($result) {
                $currency = $additionalService->currency->translate(app()->getLocale());
                $currency = json_decode(json_encode($currency), true);
                $additionalService = $additionalService->translate(app()->getLocale());
                $additionalService = json_decode(json_encode($additionalService), true);
                $additionalService['currency'] = $currency;
                unset($additionalService['currency_id']);

                return $additionalService;
            })
                ->toArray();

            foreach ($additionalServices as $additionalService) {
                $additionalServicePrice = $processTrial === true ? 0 : ((int)($additionalService['price_month'] ? $additionalService['price_month'] : $additionalService['price_add_to_site']));
                $result['html'] .= '<div class="create__payment-price__group"><h3>' . $additionalService['name'] . '</h3><span>' . $additionalService['currency']['symbol_left'] . $additionalServicePrice . $additionalService['currency']['symbol_right'] . '</span></div>';
                $result['total'] += $additionalServicePrice;
            }
        }

        $result['total'] = $tariff['currency']['symbol_left'] . (int)$result['total'] . $tariff['currency']['symbol_right'];

        return response()->json($result);
    }
}