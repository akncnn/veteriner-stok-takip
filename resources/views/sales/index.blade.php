<x-app-layout>
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-black text-slate-800">Tüm Satış Geçmişi</h1>
            <a href="{{ route('dashboard') }}" class="text-slate-400 text-sm hover:text-slate-600 font-bold">← Geri Dön</a>
        </div>

        <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50/50 text-slate-400 text-[10px] uppercase font-bold">
                        <tr>
                            <th class="px-6 py-4">Tarih</th>
                            <th class="px-6 py-4">Müşteri/İlaç</th>
                            <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Miktar</th>
                            <th class="px-6 py-4 text-right">Tutar / Kâr</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($sales as $sale)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-6 py-4">
                                <p class="text-slate-800 font-medium text-sm">{{ $sale->created_at->format('H:i') }}</p>
                                <p class="text-slate-400 text-[10px]">{{ $sale->created_at->format('d.m.Y') }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-slate-900 font-bold text-sm">{{ $sale->medicine->name }}</p>
                                <p class="text-slate-400 text-xs italic">{{ $sale->customer_name ?? 'Genel Satış' }}</p>
                            </td>
                            <td class="px-4 py-3 text-sm">{{ $sale->quantity }} Adet</td>
                            <td class="px-6 py-4 text-right">
                                <p class="text-slate-900 font-black text-sm">₺{{ number_format($sale->sale_price, 2) }}</p>
                                <p class="text-[10px] font-bold {{ $sale->profit >= 0 ? 'text-emerald-500' : 'text-rose-500' }}">
                                    {{ $sale->profit >= 0 ? '+' : '' }}{{ number_format($sale->profit, 2) }} ₺
                                </p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                {{-- Yazdır Butonu --}}
                                <a href="{{ route('sales.print', $sale->id) }}" target="_blank" 
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 text-slate-600 hover:bg-emerald-500 hover:text-white rounded-xl text-xs font-bold transition-all active:scale-95">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                    </svg>
                                    Yazdır
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="p-6 bg-slate-50 pagination-emerald">
                {{ $sales->links() }}
            </div>
        </div>
    </div>
</x-app-layout>