<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\AaSptService;
use Carbon\Carbon;

class PosController extends Controller
{
    // Render Main Menu / POS Input Screen
    public function index()
    {
        return view('pos.menu');
    }

    // Save Order to MySQL (pos_db)
    public function storeOrder(Request $request)
    {
        try {
            $validated = $request->validate([
                'order_type'   => 'required|in:Dine-In,Take Out',
                'table_number' => 'nullable|string',
                'items'        => 'required|array|min:1',
                'items.*.name' => 'nullable|string',
                'items.*.item_name' => 'nullable|string',
                'items.*.quantity'  => 'required|integer|min:1',
                'items.*.price'     => 'required|numeric',
                'subtotal'     => 'required|numeric',
                'discount'     => 'nullable|numeric',
                'total'        => 'required|numeric',
                'cash'         => 'required|numeric',
                'change'       => 'nullable|numeric',
            ]);

            return DB::transaction(function () use ($validated) {
                $lastOrderNumber = Order::max('id');
                $nextNum = $lastOrderNumber ? $lastOrderNumber + 1 : 1;
                $orderNumber = '#' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);

                $order = Order::create([
                    'order_number'  => $orderNumber,
                    'order_type'    => $validated['order_type'],
                    'table_number'  => $validated['table_number'] ?? null,
                    'status'        => 'Pending',
                    'subtotal'      => $validated['subtotal'],
                    'discount'      => $validated['discount'] ?? 0,
                    'total'         => $validated['total'],
                    'cash_tendered' => $validated['cash'],
                    'change_amount' => $validated['change'] ?? ($validated['cash'] - $validated['total']),
                    'arrival_time'  => Carbon::now(),
                ]);

                $menuPrepTimes = [
                    // Desserts
                    'Mais Con Yelo'                      => 120,
                    'Halo-Halo'                          => 124,
                    'Halo-Halo Special (With Ube Ice Cream)' => 160,

                    // Snacks
                    'Siopao'                             => 60,
                    'Tahong Chips'                       => 60,
                    'Empanada'                           => 180,
                    'Hotdog'                             => 360,
                    'BBQ'                                => 750,

                    // Noodle Dishes
                    'Spaghetti'                          => 390,
                    'Chicken Mami'                       => 390,
                    'Palabok'                            => 480,
                    'Pancit'                             => 600,

                    // Silog Dishes
                    'Tapsi'                              => 1020,
                    'Tapsilog'                           => 1110,
                    'Porksi'                             => 1080,
                    'Porksilog'                          => 1350,
                ];

                // Group duplicate items sent in the same request payload
                $consolidatedItems = [];
                foreach ($validated['items'] as $item) {
                    $rawName = trim($item['name'] ?? $item['item_name'] ?? '');
                    if (empty($rawName)) continue;

                    if (!isset($consolidatedItems[$rawName])) {
                        $consolidatedItems[$rawName] = [
                            'quantity' => 0,
                            'price'    => $item['price'],
                        ];
                    }
                    $consolidatedItems[$rawName]['quantity'] += $item['quantity'];
                }

                // Save unique item records per order
                foreach ($consolidatedItems as $itemName => $details) {
                    $prepTime = $menuPrepTimes[$itemName] ?? 180;

                    OrderItem::create([
                        'order_id'          => $order->id,
                        'item_name'         => $itemName,
                        'quantity'          => $details['quantity'],
                        'price'             => $details['price'],
                        'prep_time_seconds' => $prepTime,
                    ]);
                }

                return response()->json([
                    'success'      => true,
                    'order_number' => $orderNumber,
                    'change'       => $order->change_amount,
                    'message' => 'Order saved successfully!'
                ], 200);
            });

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error: ' . implode(', ', \Illuminate\Support\Arr::flatten($e->errors()))
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Server Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function checkout(Request $request)
    {
        return $this->storeOrder($request);
    }

    // Kitchen Live Display View sorted by AA-SPT
    public function kitchenView()
    {
        /*
        * Orders already being prepared should stay visible,
        * but should NOT participate in AA-SPT ranking.
        */
        $preparingOrders = Order::with('items')
            ->where('status', 'In-Preparation')
            ->orderBy('preparation_start_time', 'asc')
            ->get();

        /*
        * Only Pending orders are ranked using AA-SPT.
        */
        $waitingOrders = AaSptService::getPrioritizedOrders(0.5);

        /*
        * Display:
        *
        * 1. In-Preparation orders first
        * 2. Pending orders in AA-SPT priority order
        */
        $pendingOrders = $preparingOrders
            ->concat($waitingOrders)
            ->values();

        return view(
            'pos.kitchen',
            compact('pendingOrders')
        );
    }

    // API Endpoint for AJAX/Polling Live Kitchen Refresh
    public function getLiveQueue()
    {
        $preparingOrders = Order::with('items')
            ->where('status', 'In-Preparation')
            ->orderBy('preparation_start_time', 'asc')
            ->get();

        $waitingOrders = AaSptService::getPrioritizedOrders(0.5);

        $orders = $preparingOrders
            ->concat($waitingOrders)
            ->values();

        return response()->json([
            'success' => true,
            'orders'  => $orders
        ]);
    }

    // Update Status (In-Preparation / Completed)
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:In-Preparation,Completed',
        ]);

        $order = Order::findOrFail($id);
        $newStatus = $validated['status'];

        if ($newStatus === 'In-Preparation') {

            $order->status = 'In-Preparation';

            $order->preparation_start_time =
                $order->preparation_start_time ?? Carbon::now();

            $order->completion_time = null;

        } else {

            $order->status = 'Completed';
            $order->completion_time = Carbon::now();
        }

        $order->save();

        return response()->json([
            'success' => true,
            'status'  => $order->status,
        ]);
    }

    // Analytics Dashboard View
    public function dashboardView()
    {
        $today = Carbon::today();

        $pendingCount = Order::where('status', 'Pending')->count();

        $finishedCount = Order::where('status', 'Completed')
            ->whereDate('completion_time', $today)
            ->count();

        $totalToday = Order::where('status', 'Completed')
            ->whereDate('completion_time', $today)
            ->count();

        $totalMonth = Order::whereNotNull('created_at')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        $completedByDate = Order::where('status', 'Completed')
            ->whereNotNull('completion_time')
            ->whereBetween('completion_time', [
                Carbon::now()->subDays(29)->startOfDay(),
                Carbon::now()->endOfDay(),
            ])
            ->selectRaw('DATE(completion_time) as date, COUNT(*) as total')
            ->groupBy('date')
            ->pluck('total', 'date')
            ->toArray();

        $dailyChart = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->startOfDay();
            $dateKey = $date->format('Y-m-d');
            $dailyChart[] = [
                'label' => $date->format('j'),
                'count' => (int) ($completedByDate[$dateKey] ?? 0),
            ];
        }

        $weeklyChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->startOfDay();
            $dateKey = $date->format('Y-m-d');
            $weeklyChart[] = [
                'label' => $date->shortDayName,
                'count' => (int) ($completedByDate[$dateKey] ?? 0),
            ];
        }

        $todayChart = [
            ['label' => 'AM', 'count' => Order::where('status', 'Completed')->whereDate('created_at', $today)->whereTime('created_at', '>=', '00:00:00')->whereTime('created_at', '<', '12:00:00')->count()],
            ['label' => 'PM', 'count' => Order::where('status', 'Completed')->whereDate('created_at', $today)->whereTime('created_at', '>=', '12:00:00')->count()],
        ];

        // --- Global Top Items (Optional fallback if needed) ---
        $topItems = OrderItem::select('item_name', DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('item_name')
            ->orderBy('total_qty', 'DESC')
            ->limit(5)
            ->get();

        // --- NEW: Grouped Items by Completion Date for the Interactive Calendar ---
        $itemsByDate = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'Completed')
            ->whereNotNull('orders.completion_time')
            ->select(
                DB::raw('DATE(orders.completion_time) as order_date'),
                'order_items.item_name',
                DB::raw('SUM(order_items.quantity) as total_qty')
            )
            ->groupBy('order_date', 'order_items.item_name')
            ->get()
            ->groupBy('order_date');
        // ------------------------------------------------------------------------

        return view('pos.dashboard', compact(
            'pendingCount', 
            'finishedCount', 
            'totalToday', 
            'totalMonth', 
            'dailyChart', 
            'weeklyChart', 
            'todayChart',
            'topItems',
            'itemsByDate' // Added here so the calendar lookup script can access it
        ));
    }
}