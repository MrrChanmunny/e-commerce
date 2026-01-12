<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB; 


class OrderController extends Controller
{
    public function store(Request $request)
    {
        // 1. VALIDATION
        $request->validate([
            'fullName'       => 'required|string|max:255',
            'lastName'       => 'nullable|string|max:255',
            'gmail'          => 'required|email|max:255',
            'phoneNumber'    => 'nullable|string|max:50',
            'telegramUser'   => 'nullable|string|max:255',
            'shippingCompany'=> 'nullable|string|max:255',
            'commune'        => 'nullable|string|max:255',
            'phum'           => 'nullable|string|max:255',
            'district'       => 'nullable|string|max:255',
            'province'       => 'nullable|string|max:255',
            'total'          => 'nullable|numeric|min:0',
            'cart'           => 'required|array|min:1',
            'cart.*.name'    => 'required|string|max:255',
            'cart.*.price'   => 'required|numeric|min:0',
            'cart.*.qty'     => 'required|integer|min:1',
            'cart.*.image'   => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {
            // 2. CREATE ORDER
            $order = Order::create([
                'last_name' => $request->lastName,
                'full_name' => $request->fullName,
                'phone'     => $request->phoneNumber,
                'telegram'  => $request->telegramUser,
                'gmail'     => $request->gmail,
                'shipping'  => $request->shippingCompany,
                'commune'   => $request->commune,
                'phum'      => $request->phum,
                'district'  => $request->district,
                'province'  => $request->province, // FIXED typo
                'total'     => $request->total ?? 0,
            ]);

            // 3. CREATE ORDER ITEMS
            $itemText = "";
            foreach ($request->cart as $c) {
                $totalItem = ($c['price'] ?? 0) * ($c['qty'] ?? 1);

                OrderItem::create([
                    'order_id' => $order->id,
                    'name'     => $c['name'] ?? 'N/A',
                    'price'    => $c['price'] ?? 0,
                    'qty'      => $c['qty'] ?? 1,
                    'total'    => $totalItem,
                    'image'    => $c['image'] ?? null,
                ]);

                $itemText .= "📦 *{$c['name']}* | Qty: {$c['qty']} | 💲 " . number_format($totalItem, 2) . "\n";
            }

            DB::commit();

            // 4. SEND TELEGRAM NOTIFICATION
            $botToken = "8386613688:AAH48sI4Ao1VS5bxYKLls5vtfGjNCN7iqto";
            $chatId   = "@send_phone_buyq_bot";

            $message = "
🛒 *New Order Received*
━━━━━━━━━━━━━━━━━━
👤 *Customer*
Last Name: {$request->lastName}
Full Name: {$request->fullName}
📞 Phone: {$request->phoneNumber}
📧 Gmail: {$request->gmail}
💬 Telegram: {$request->telegramUser}

📍 *Address*
Commune: {$request->commune}
Phum: {$request->phum}
District: {$request->district}
Province: {$request->province}

🚚 Shipping: {$request->shippingCompany}

━━━━━━━━━━━━━━━━━━
📦 *Order Items*
{$itemText}
━━━━━━━━━━━━━━━━━━
💰 *Total*: $" . number_format($request->total ?? 0, 2) . "
🆔 Order ID: {$order->id}
";

            $url = "https://api.telegram.org/bot{$botToken}/sendMessage?chat_id={$chatId}&text=" . urlencode($message) . "&parse_mode=Markdown";

            @file_get_contents($url); // suppress warning if Telegram fails

            return response()->json([
                'status'   => 'success',
                'order_id' => $order->id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
