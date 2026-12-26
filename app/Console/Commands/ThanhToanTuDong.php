<?php

namespace App\Console\Commands;

use App\Models\Order\Order;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ThanhToanTuDongCommand extends Command
{
    protected $signature = 'start:mb';

    protected $description = 'Thanh toán tự động qua MB Bank';

    public function handle()
    {
        while (true) {
            $this->info('Lấy danh sách giao dịch mới nhất: ' . now());

            $data = $this->getListMB();

            // Lấy danh sách đơn hàng chưa thanh toán
            $list_orders = Order::where('is_payment', Order::CHO_THANH_TOAN)
                ->where('payment_method', 'mb_bank')
                ->select('id', 'order_code', 'actual_received')
                ->get();

            foreach ($data as $transaction) {
                $orderCode = $this->getOrderCode($transaction['description'] ?? '');
                if (!$orderCode) {
                    continue;
                }
                foreach ($list_orders as $order) {
                    if ( $orderCode == $order->order_code && $order->actual_received == (int) $transaction['creditAmount']) {
                        $order->is_payment = Order::DA_THANH_TOAN;
                        $order->transaction_code = $transaction['refNo'] ?? null;
                        $order->paid_at = now();
                        $order->save();
                        $this->info( 'Thanh toán thành công: ' .  $orderCode . ' - ' . $order->actual_received
                        );
                    }
                }
            }

            sleep(5);
        }
    }

    private function getOrderCode($description)
    {
        preg_match('/DH[0-9]+/', $description, $matches);

        return $matches[0] ?? null;
    }

    private function getListMB()
    {
        $client = new Client();
        $response = $client->request( 'POST', 'https://api-mb.dzfullstack.com/api/transactions',
            [
                'json' => [
                    'USERNAME' => env('MB_USERNAME'),
                    'PASSWORD' => env('MB_PASSWORD'),
                    'DAY_BEGIN' => Carbon::now()->format('d/m/Y'),
                    'DAY_END' => Carbon::now()->format('d/m/Y'),
                    'NUMBER_MB' => env('MB_NUMBER'),
                ],
                'timeout' => 15,
            ]
        );

        $data = json_decode($response->getBody()->getContents(), true);
        return $data['data']['transactionHistoryList'] ?? [];
    }
}
