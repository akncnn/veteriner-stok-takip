<x-app-layout>
    <div class="max-w-2xl mx-auto">
        <div class="mb-8 flex items-center gap-4">
            
            <h1 class="text-2xl font-black text-slate-800">Yeni İlaç Ekle</h1>
        </div>

        <div class="bg-white rounded-[2.5rem] p-8 shadow-xl shadow-emerald-100 border border-emerald-50">
            @if ($errors->any())
                <div class="mb-4 p-4 bg-rose-50 border border-rose-200 text-rose-600 rounded-2xl text-sm font-bold">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('medicines.store') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">İlaç Adı</label>
                    <input type="text" name="name" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 font-medium text-slate-700" placeholder="Örn: Tekno-C 100ml">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Alış Fiyatı (₺)</label>
                        <input type="number" step="0.01" name="purchase_price" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 font-medium text-slate-700">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Stok Miktarı</label>
                        <input type="number" name="stock_quantity" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 font-medium text-slate-700">
                    </div>
                    <div>
                        <label for="critical_stock" class="block text-sm font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Kritik Stok Sınırı</label>
                        <input type="number" name="critical_stock" id="critical_stock" value="{{ old('critical_stock', 10) }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 font-medium text-slate-700" required>
                    </div>
                    <div>
                        <label for="sales_type" class="block text-sm font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Satış Türü</label>
                        <select name="sales_type" id="sales_type" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 font-medium text-slate-700" required>
                            <option value="perakende" {{ old('sales_type') == 'perakende' ? 'selected' : '' }}>Perakende (%30 Kâr)</option>
                            <option value="spot" {{ old('sales_type') == 'spot' ? 'selected' : '' }}>Spot (%10 Kâr)</option>
                        </select>
                    </div>
                    <div>
                        <div>
                            <label class="block text-sm font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Perakende Satış Fiyatı (₺)</label>
                            <input type="number" step="0.01" name="retail_sale_price" value="{{ old('retail_sale_price', $medicine->retail_sale_price ?? '') }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 font-medium text-slate-700" required>
                        </div>
                        <div>
                            <label class="block text-sm font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Spot Satış Fiyatı (₺)</label>
                            <input type="number" step="0.01" name="spot_sale_price" value="{{ old('spot_sale_price', $medicine->spot_sale_price ?? '') }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 font-medium text-slate-700" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Son Kullanma Tarihi</label>
                        <input type="date" name="expiry_date" value="{{ old('expiry_date', $medicine->expiry_date ?? '') }}" 
                            class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 font-medium text-slate-700">
                    </div>
                </div>

                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white py-5 rounded-2xl font-black text-lg shadow-lg shadow-emerald-100 transition-all active:scale-[0.98] mt-4">
                    İlacı Sisteme Kaydet
                </button>
            </form>
        </div>
    </div>
</x-app-layout>