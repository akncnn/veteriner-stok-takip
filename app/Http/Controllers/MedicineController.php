<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class MedicineController extends Controller
{

    public function index()
    {
        // Sadece is_active değeri true (1) olanları çekiyoruz
        $medicines = Medicine::where('is_active', true)
                            ->orderBy('name', 'asc')
                            ->get();

        return view('medicines.index', compact('medicines'));
    }

    public function create()
    {
        return view('medicines.create');
    }

    
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'name' => 'required|string|max:150',
    //         'stock_quantity' => 'required|integer|min:0',
    //         'critical_stock' => 'required|integer|min:0',
    //         'purchase_price' => 'required|numeric|min:0.01',
    //         'sales_type' => 'required|in:perakende,spot',
    //         'retail_sale_price' => 'required|numeric|min:0',
    //         'spot_sale_price' => 'required|numeric|min:0',
    //     ]);

    //     // Veritabanında (aktif veya pasif) bu isimde bir kayıt var mı?
    //     $existingMedicine = \App\Models\Medicine::where('name', $request->name)->first();

    //     if ($existingMedicine) {
    //         if ($existingMedicine->is_active) {
    //             return back()->withErrors(['name' => 'Bu isimde aktif bir ilaç zaten mevcut.'])->withInput();
    //         }

    //         // SENARYO B: Eski stoğu dikkate alma, formdaki yeni değeri set et
    //         $existingMedicine->update([
    //             'stock_quantity' => $request->stock_quantity, // Formdaki yeni değer direkt yazılır
    //             'purchase_price' => $request->purchase_price,
    //             'is_active' => true,
    //         ]);

    //         return redirect()->route('medicines.index')->with('success', 'İlaç başarıyla sisteme geri kazandırıldı.');
    //     }

    //     // Eğer kayıt hiç yoksa sıfırdan oluştur
    //     \App\Models\Medicine::create([
    //         'name' => $request->name,
    //         'stock_quantity' => $request->stock_quantity,
    //         'critical_stock' => $request->critical_stock,
    //         'purchase_price' => $request->purchase_price,
    //         'sales_type' => $request->sales_type,
    //         'is_active' => true,
    //     ]);

    //     return redirect()->route('medicines.index')->with('success', 'Yeni ilaç başarıyla eklendi.');
    // }
    public function store(Request $request)
    {
        // 1. Doğrulama (Validation)
        // Eğer sales_type formdan gelmiyorsa 'required' hata verir ve sizi aynı sayfaya atar.
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'stock_quantity' => 'required|integer|min:0',
            'critical_stock' => 'required|integer|min:0',
            'purchase_price' => 'required|numeric|min:0.01',
            'sales_type' => 'required|in:perakende,spot',
            'retail_sale_price' => 'required|numeric|min:0',
            'spot_sale_price' => 'required|numeric|min:0',
            'expiry_date' => 'nullable|date',
        ]);

        // Veritabanında (aktif veya pasif) bu isimde bir kayıt var mı?
        $existingMedicine = \App\Models\Medicine::where('name', $request->name)->first();

        if ($existingMedicine) {
            if ($existingMedicine->is_active) {
                return back()->withErrors(['name' => 'Bu isimde aktif bir ilaç zaten mevcut.'])->withInput();
            }

            // SENARYO: Pasif ilacı yeni bilgilerle canlandırıyoruz
            $existingMedicine->update([
                'stock_quantity' => $request->stock_quantity,
                'critical_stock' => $request->critical_stock,
                'purchase_price' => $request->purchase_price,
                'sales_type' => $request->sales_type,
                'retail_sale_price' => $request->retail_sale_price, // EKSİKTİ, EKLENDİ
                'spot_sale_price' => $request->spot_sale_price,     // EKSİKTİ, EKLENDİ
                'is_active' => true,
                'expiry_date' => $request->expiry_date,
            ]);

            return redirect()->route('medicines.index')->with('success', 'İlaç başarıyla sisteme geri kazandırıldı.');
        }

        // SENARYO: Tamamen yeni bir kayıt oluşturuyoruz
        \App\Models\Medicine::create([
            'name' => $request->name,
            'stock_quantity' => $request->stock_quantity,
            'critical_stock' => $request->critical_stock,
            'purchase_price' => $request->purchase_price,
            'sales_type' => $request->sales_type,
            'retail_sale_price' => $request->retail_sale_price, // EKSİKTİ, EKLENDİ
            'spot_sale_price' => $request->spot_sale_price,     // EKSİKTİ, EKLENDİ
            'is_active' => true,
        ]);

        return redirect()->route('medicines.index')->with('success', 'Yeni ilaç başarıyla eklendi.');
    }
    public function sell(Request $request, $id)
    {
        $medicine = \App\Models\Medicine::findOrFail($id);

        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $medicine->stock_quantity,
            'sale_price' => 'required|numeric',
            'profit' => 'required|numeric',
        ]);

        // 1. Stoktan düş 
        $medicine->decrement('stock_quantity', $request->quantity);

        // 2. Satışı kaydet 
        \App\Models\Sale::create([
            'medicine_id' => $id,
            'quantity' => $request->quantity,
            'sale_price' => $request->sale_price,
            'profit' => $request->profit,
            'profit_margin_percentage' => (($request->sale_price - $medicine->purchase_price) / $medicine->purchase_price) * 100
        ]);

        return back()->with('success', 'Satış başarıyla gerçekleştirildi, stok güncellendi.');
    }

    public function bulkStore(Request $request)
    {

        // B. İşlemi Başlat
        DB::beginTransaction();

        try {

            $request->validate([
                'cart' => 'required|array',
                'customer_name' => 'nullable|string|max:255',
            ]);

            if ($request->cart == null || count($request->cart) == 0) {
                throw new \Exception("Sepet boş olamaz.");
            }
            foreach ($request->cart as $item) {
                // 1. İlacı bul ve o anki güncel veritabanı kaydını kilitle (Pessimistic Locking)
                // 'lockForUpdate' başka bir kullanıcının aynı anda bu satırı değiştirmesini engeller.
                $medicine = Medicine::where('id', $item['id'])->lockForUpdate()->first();

                if (!$medicine) {
                    throw new \Exception("İlaç sistemde bulunamadı.");
                }

                // 2. Stok Yeterlilik Kontrolü
                if ($medicine->stock_quantity < $item['quantity']) {
                    throw new \Exception("{$medicine->name} için stok yetersiz! (Mevcut: {$medicine->stock_quantity})");
                }

                // 3. Stoktan Düşme (Atomik İşlem)
                $medicine->decrement('stock_quantity', $item['quantity']);


                Sale::create([
                    'user_id'       => Auth::id(), // Auth Facade'ı kullanmak hatayı bitirir
                    'customer_name' => $request->customer_name,
                    'medicine_id'   => $item['id'],
                    'quantity'      => $item['quantity'],
                    'sale_price'    => $item['salePrice'],
                    'profit'        => round($item['profitAmount'], 2),
                    'profit_margin_percentage' => $item['profitMargin'],
                ]);
            }

            // C. Her şey tamamsa veritabanına kalıcı olarak işle
            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Satış başarıyla tamamlandı. Stoklar güncellendi.'
            ], 200);
        } catch (\Exception $e) {
            // D. HATA ANINDA: Yapılan tüm işlemleri (stok düşüşlerini vs.) geri al
            DB::rollBack();

            // Hatayı log dosyasına yaz (İleride kontrol etmek için)
            Log::error('Satış Hatası: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'İşlem başarısız: ' . $e->getMessage()
            ], 400);
        }
    }
    public function dashboard()
    {
        // Veritabanından özet verileri çekiyoruz
        // $totalSales = \App\Models\Sale::sum('sale_price') ?? 0;
        // YENİ KOD: Sadece bu yılın satışlarını ve kârını toplar
        $currentYear = now()->year;
        
        $totalSales = \App\Models\Sale::whereYear('created_at', $currentYear)
            ->selectRaw('SUM(sale_price * quantity) as total')
            ->value('total') ?? 0;

        $totalProfit = \App\Models\Sale::whereYear('created_at', $currentYear)
            ->sum('profit') ?? 0;
        $totalMedicines = \App\Models\Medicine::where('is_active', true)->count();
        
        $lowStockCount = \App\Models\Medicine::where('is_active', true)
            ->whereColumn('stock_quantity', '<=', 'critical_stock')
            ->count();

        // Son 5 satışı ilacıyla birlikte çekiyoruz
        $recentSales = \App\Models\Sale::with(['medicine', 'user'])->latest()->take(12)->get();

        return view('dashboard', compact(
            'totalSales',
            'totalProfit',
            'totalMedicines',
            'lowStockCount',
            'recentSales'
        ));
    }
    public function allSales()
    {
        $sales = \App\Models\Sale::with(['medicine', 'user'])->latest()->paginate(15);
        
        return view('sales.index', compact('sales'));
    }
    public function edit(Medicine $medicine)
    {
        // Düzenleme formunu ilacın mevcut verileriyle açıyoruz
        return view('medicines.edit', compact('medicine'));
    }

    public function update(Request $request, Medicine $medicine)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150|unique:medicines,name,' . $medicine->id,
            'stock_quantity' => 'required|integer|min:0',
            'critical_stock' => 'required|integer|min:0',
            'purchase_price' => 'required|numeric|min:0.01',
            'sales_type' => 'required|in:perakende,spot',
            'retail_sale_price' => 'required|numeric|min:0',
            'spot_sale_price' => 'required|numeric|min:0',
            'expiry_date' => 'nullable|date',
        ]);

        $medicine->update($validated);

        return redirect()->route('medicines.index')->with('success', 'İlaç bilgileri güncellendi.');
    }
    public function destroy(Medicine $medicine)
    {
        // 1. İlacı pasife çekiyoruz
        $medicine->is_active = false;
        
        // 2. Stoğu sıfırlıyoruz (Böylece kritik stok sayacından da düşer)
        $medicine->stock_quantity = 0;
        
        // Değişiklikleri veritabanına kaydet
        $medicine->save();

        return redirect()->route('medicines.index')->with('success', 'İlaç pasife alındı ve stok sıfırlandı.');
    }

    public function print($id)
    {
        // Satış kaydını, ilişkili olduğu ilaç ve kullanıcı bilgileriyle çekiyoruz
        $sale = \App\Models\Sale::with(['medicine', 'user'])->findOrFail($id);

        return view('sales.print', compact('sale'));
    }
}
