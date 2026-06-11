<x-app-layout>
    <div class="space-y-8">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-extrabold text-slate-800">Hoş Geldin, {{ explode(' ', Auth::user()->name)[0] }} 👋</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 p-6 rounded-[2rem] shadow-xl shadow-emerald-100 text-white relative overflow-hidden">
                <div class="relative z-10">
                    <p class="text-emerald-100 text-xs font-bold uppercase tracking-wider">Toplam Ciro</p>
                    <h2 class="text-3xl font-black mt-2">₺{{ number_format($totalSales, 2) }}</h2>
                </div>
                <div class="absolute -right-4 -bottom-4 opacity-10 text-8xl">💰</div>
            </div>

            <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm relative overflow-hidden">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Net Kâr</p>
                <h2 class="text-3xl font-black mt-2 text-slate-800">₺{{ number_format($totalProfit, 2) }}</h2>
                <div class="absolute -right-4 -bottom-4 opacity-5 text-8xl text-emerald-600">📈</div>
            </div>

            <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Kayıtlı İlaç</p>
                <h2 class="text-3xl font-black mt-2 text-slate-800">{{ $totalMedicines }} Çeşit</h2>
            </div>

            <div class="bg-rose-50 p-6 rounded-[2rem] border border-rose-100 relative overflow-hidden">
                <p class="text-rose-400 text-xs font-bold uppercase tracking-wider">Kritik Stok</p>
                <h2 class="text-3xl font-black mt-2 text-rose-700">{{ $lowStockCount }} Ürün</h2>
                <div class="absolute -right-4 -bottom-4 opacity-10 text-8xl text-rose-600">⚠️</div>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                <h3 class="font-bold text-slate-800 text-lg">Son İşlemler</h3>
                <a href="{{ route('sales.index') }}" class="text-emerald-600 text-xs font-bold hover:underline">
                    Tümünü Gör →
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50/50 text-slate-400 text-[10px] uppercase font-bold">
                        <tr>
                            <th class="px-6 py-4">Tarih /İşlemi Yapan</th>
                            <th class="px-6 py-4">Müşteri/İlaç</th>
                            <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Miktar</th>
                            <!-- <th class="px-6 py-4 text-center">Yapan</th> -->
                            <th class="px-6 py-4 text-right">Tutar / Kâr</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($recentSales as $sale)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-6 py-4">
                                <p class="text-slate-800 font-medium text-sm">{{ $sale->created_at->format('H:i') }}</p>
                                <p class="text-slate-400 text-[10px]">{{ $sale->created_at->format('d.m.Y') }}</p>
                                <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-[10px] font-bold uppercase">
                                    {{ $sale->user->name }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-slate-900 font-bold text-sm">{{ $sale->medicine->name }}</p>
                                <p class="text-slate-400 text-xs italic">{{ $sale->customer_name ?? 'Genel Satış' }}</p>
                            </td>
                            <td class="px-4 py-3 text-sm">{{ $sale->quantity }} Adet</td>
                            <!-- <td class="px-6 py-4 text-center">
                                
                            </td> -->
                            <td class="px-6 py-4 text-right">
                                <p class="text-slate-900 font-black text-sm">₺{{ number_format($sale->sale_price, 2) }}</p>
                                <p class="text-[10px] font-bold {{ $sale->profit >= 0 ? 'text-emerald-500' : 'text-rose-500' }}">
                                    {{ $sale->profit >= 0 ? '+' : '' }}{{ number_format($sale->profit, 2) }} ₺
                                </p>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

