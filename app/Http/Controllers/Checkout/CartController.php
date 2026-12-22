<?php

namespace App\Http\Controllers\Checkout;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;
use Iluminate\Support\Facades\Validator;
use App\Models\Menu;
use App\Models\MenuOption;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Tables;
use App\Middleware\VerifyTableCode;


class CartController extends Controller
{
    protected int $cartTTL = 1200; // 20 menit dalam detik

    protected function getTableCodeOrAbort(): string
    {
        $code = session('current_table_code');
        if (!$code) abort(403, 'Kode meja tidak ditemukan.');
        if (!preg_match('/^TBL[A-Z0-9]{6}$/', $code)) abort(403, 'Kode meja tidak valid.');
        return $code;
    }

    protected function getCartKey(): string
    {
        return 'cart:' . $this->getTableCodeOrAbort();
    }

    protected function ensureTableExists(): Tables
    {
        $table = Tables::where('code', $this->getTableCodeOrAbort())->first();
        if (! $table || $table->status !== 'available') {
            abort(403, 'Meja tidak ditemukan / sudah tidak tersedia.');
        }
        return $table;
    }

    protected function readCart(): array
    {
        $data = Redis::get($this->getCartKey());
        return $data ? json_decode($data, true) : ['customer_name' => null, 'note' => null, 'items' => []];
    }

    protected function writeCart(array $cart): void
    {
        $key = $this->getCartKey();
        $ttl = Redis::ttl($key) > 0 ? Redis::ttl($key) : $this->cartTTL;
        Redis::setex($key, $ttl, json_encode($cart));
    }

    protected function resolveExtraPrice(int $menuId, ?string $optionName): int
    {
        if (!$optionName) return 0;
        return MenuOption::where('menu_id', $menuId)->where('name', $optionName)->value('extra_price') ?? 0;
    }

    protected function normalizeItem(int $menuId, int $qty, ?string $optionName): array
    {
        $menu = Menu::findOrFail($menuId);
        $extra = $this->resolveExtraPrice($menuId, $optionName);

        return [
            'menu_id' => $menu->id,
            'quantity' => $qty,
            'options' => [
                'name' => $optionName,
                'extra_price' => $extra,
            ]
        ];
    }

    // === API Methods ===

    public function getCart()
    {
        $this->ensureTableExists();
        $cart = $this->readCart();
        $items = collect($cart['items'])->map(function ($item) {
            $menu = Menu::find($item['menu_id']);
            if (!$menu) return null;
            $qty = (int) ($item['quantity'] ?? 1);
            $extra = $this->resolveExtraPrice($menu->id, $item['options']['name'] ?? null);
            return [
                'menu_id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'quantity' => $qty,
                'option_name' => $item['options']['name'] ?? null,
                'extra_price' => $extra,
                'subtotal' => ($menu->price + $extra) * $qty,
            ];
        })->filter()->values();

        return response()->json([
            'success' => true,
            'message' => 'Cart retrieved',
            'customer_name' => $cart['customer_name'],
            'note' => $cart['note'],
            'items' => $items
        ]);
    }

    public function getCartCount()
    {
        $this->ensureTableExists();

        $cart = $this->readCart();

        // Kalau cart belum ada sama sekali di Redis / DB
        if ($cart === null || !isset($cart['items'])) {
            return response()->json([
                'success' => false,
                'message' => 'Cart tidak ditemukan'
            ], 404); // 404 = Not Found
        }

        $count = array_sum(array_map(fn($i) => (int) $i['quantity'], $cart['items']));

        return response()->json([
            'success' => true,
            'count'   => $count
        ], 200);
    }


    public function addToCart(Request $request)
    {
        $this->ensureTableExists();

        $data = $request->validate([
            'menu_id' => ['required','integer','exists:menus,id'],
            'quantity' => ['required','integer','min:1'],
            'options.name' => ['nullable','string','max:100'],
        ]);

        $optionName = $data['options']['name'] ?? null;
        if ($optionName && !MenuOption::where('menu_id', $data['menu_id'])->where('name', $optionName)->exists()) {
            return response()->json(['success'=>false,'message'=>'Option invalid'], 422);
        }

        $cart = $this->readCart();
        $cart['items'][] = $this->normalizeItem($data['menu_id'], $data['quantity'], $optionName);
        $this->writeCart($cart);

        return response()->json(['success'=>true,'message'=>'Item ditambahkan ke keranjang']);
    }
    

    public function updateItemQty(Request $request)
    {
        $this->ensureTableExists();

        $data = $request->validate([
            'menu_id' => ['required', 'integer', 'exists:menus,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'options.name' => ['nullable', 'string', 'max:100'],
            'option_name' => ['nullable', 'string', 'max:100'],
        ]);

        // Ambil nama option dari salah satu key
        $optionName = $data['options']['name'] ?? $data['option_name'] ?? null;

        $cart = $this->readCart();

        foreach ($cart['items'] as $index => $item) {
            if ($item['menu_id'] == $data['menu_id'] && 
                (($item['options']['name'] ?? null) === $optionName)) {

                // rebuild item dengan qty baru
                $cart['items'][$index] = $this->normalizeItem(
                    $data['menu_id'],
                    $data['quantity'],
                    $optionName
                );
                break;
            }
        }

        $this->writeCart($cart);

        return response()->json([
            'success' => true,
            'message' => 'Quantity berhasil diperbarui',
        ]);
    }


    public function updateCustomer(Request $request)
    {
        $this->ensureTableExists();

        $data = $request->validate([
            'customer_name' => ['required','string','max:100'],
            'note' => ['nullable','string','max:500'],
        ]);

        // bersihkan tag HTML
        $name  = strip_tags($data['customer_name']);
        $note  = isset($data['note']) ? strip_tags($data['note']) : null;

        // regex filter: hanya izinkan huruf, angka, spasi, dan tanda baca dasar
        $name = preg_replace('/[^a-zA-Z0-9\s\p{L}\p{M}\.\,\-\_]/u', '', $name);
        if ($note !== null) {
            $note = preg_replace('/[^a-zA-Z0-9\s\p{L}\p{M}\.\,\-\_\!\?]/u', '', $note);
        }

        $cart = $this->readCart();
        $cart['customer_name'] = $name;
        $cart['note'] = $note;
        $this->writeCart($cart);

        return response()->json([
            'success' => true,
            'message' => 'Data customer diperbarui'
        ]);
    }


    public function updateItem(Request $request)
    {
        $this->ensureTableExists();

        $data = $request->validate([
            'menu_id' => ['required','integer','exists:menus,id'],
            'option_name' => ['nullable','string','max:100'],
            'quantity' => ['required','integer','min:0'],
        ]);

        $cart = $this->readCart();
        if(empty($cart['items'])) return response()->json(['success'=>false,'message'=>'Cart is empty'],400);

        $found = false;
        foreach ($cart['items'] as $idx=>$item) {
            if((int)$item['menu_id']==$data['menu_id'] && ($item['options']['name']??null)==($data['option_name']??null)){
                $found = true;
                if((int)$data['quantity']==0){
                    unset($cart['items'][$idx]);
                } else {
                    $cart['items'][$idx] = $this->normalizeItem($data['menu_id'], $data['quantity'], $data['option_name']??null);
                }
                break;
            }
        }

        if(!$found) return response()->json(['success'=>false,'message'=>'Item not found'],404);

        $cart['items'] = array_values($cart['items']);
        if(empty($cart['items'])) Redis::del($this->getCartKey());

        $this->writeCart($cart);
        return response()->json(['success'=>true,'message'=>'Item updated']);
    }

    public function removeItem(Request $request)
    {
        $this->ensureTableExists();

        $data = $request->validate([
            'menu_id'=>['required','integer','exists:menus,id'],
            'option_name'=>['nullable','string','max:100']
        ]);

        $cart = $this->readCart();
        if(empty($cart['items'])) return response()->json(['success'=>false,'message'=>'Cart is empty'],400);

        $before = count($cart['items']);
        $cart['items'] = array_values(array_filter($cart['items'], fn($item)=>
            !((int)$item['menu_id']==$data['menu_id'] && ($item['options']['name']??null)==($data['option_name']??null))
        ));

        if(count($cart['items'])==$before) return response()->json(['success'=>false,'message'=>'Item not found'],404);
        if(empty($cart['items'])) Redis::del($this->getCartKey());

        $this->writeCart($cart);
        return response()->json(['success'=>true,'message'=>'Item dihapus']);
    }

    public function checkout(Request $request)
    {
        $table = $this->ensureTableExists();
        $cart = $this->readCart();

        if(empty($cart['items'])) return response()->json(['success'=>false,'message'=>'Cart is empty'],400);
        if(empty($cart['customer_name'])) return response()->json(['success'=>false,'message'=>'Customer name is required'],422);

        $total = 0;
        foreach($cart['items'] as $item){
            $menu = Menu::find($item['menu_id']);
            if(!$menu) continue;
            $extra = $this->resolveExtraPrice($menu->id, $item['options']['name']??null);
            $total += ($menu->price+$extra)*(int)$item['quantity'];
        }

        if($total<=0) return response()->json(['success'=>false,'message'=>'Invalid order total'],422);

        $order = Order::create([
            'customer_name'=>$cart['customer_name'],
            'note'=>$cart['note']??null,
            'total_price'=>$total,
            'table_id'=>$table->id
        ]);

        foreach($cart['items'] as $item){
            $menu = Menu::find($item['menu_id']);
            if(!$menu) continue;
            $extra = $this->resolveExtraPrice($menu->id, $item['options']['name']??null);

            OrderItem::create([
                'order_id'=>$order->id,
                'menu_id'=>$menu->id,
                'status'=>'processing',
                'quantity'=>(int)$item['quantity'],
                'options'=>json_encode([
                    'name'=>$item['options']['name']??null,
                    'extra_price'=>$extra
                ])
            ]);
        }

        Redis::del($this->getCartKey());
        return response()->json(['success'=>true,'message'=>'Order sukses','order_id'=>$order->id]);
    }
}
