<x-app-layout>
    <div class="max-w-2xl mx-auto space-y-6">
        <div class="flex items-center justify-between px-2">
            <h1 class="text-2xl font-black text-slate-800">İlacı Düzenle</h1>
            <a href="{{ route('medicines.index') }}" class="text-slate-400 hover:text-slate-600 font-bold text-sm">Vazgeç</a>
        </div>

        <form action="{{ route('medicines.update', $medicine) }}" method="POST" class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-emerald-50 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-black text-slate-400 uppercase mb-2 ml-1">İlaç Adı</label>
                <input type="text" name="name" value="{{ old('name', $medicine->name) }}" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 font-medium text-slate-700">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase mb-2 ml-1">Alış Fiyatı (₺)</label>
                    <input type="number" step="0.01" name="purchase_price" value="{{ old('purchase_price', $medicine->purchase_price) }}" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 font-medium text-slate-700">
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase mb-2 ml-1">Stok Miktarı</label>
                    <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $medicine->stock_quantity) }}" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 font-medium text-slate-700">
                </div>
                <div>
                    <label for="critical_stock" class="block text-xs font-black text-slate-400 uppercase mb-2 ml-1">Kritik Stok Sınırı</label>
                    <input type="number" name="critical_stock" id="critical_stock" value="{{ old('critical_stock', $medicine->critical_stock) }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 font-medium text-slate-700" required>
                </div>
                <div>
                    <label for="sales_type" class="block text-sm font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Satış Türü</label>
                    <select name="sales_type" id="sales_type" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 font-medium text-slate-700" required>
                        <option value="perakende" {{ old('sales_type', $medicine->sales_type) == 'perakende' ? 'selected' : '' }}>Perakende (%30 Kâr)</option>
                        <option value="spot" {{ old('sales_type', $medicine->sales_type) == 'spot' ? 'selected' : '' }}>Spot (%10 Kâr)</option>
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

            <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white py-5 rounded-2xl font-black text-lg shadow-lg shadow-emerald-100 transition-all active:scale-[0.98]">
                Değişiklikleri Kaydet
            </button>
        </form>
    </div>
    {{-- Mevcut Düzenleme Formunun Hemen Altına Ekle --}}
    <div class="mt-12 pt-8 border-t border-rose-100">
        <h3 class="text-sm font-black text-rose-500 uppercase mb-4 ml-1"></h3>
        
        <form action="{{ route('medicines.destroy', $medicine) }}" method="POST" 
            onsubmit="return confirm('Bu ilacı pasife almak istediğinize emin misiniz? Geçmiş satış kayıtları etkilenmeyecektir.')">
            @csrf
            @method('DELETE')
            
            <button type="submit" class="w-full bg-rose-50 text-rose-600 py-4 rounded-2xl font-black text-sm border border-rose-100 hover:bg-rose-600 hover:text-white transition-all active:scale-[0.98]">
            İlacı Sistemden Kaldır
            </button>
        </form>
    </div>
</x-app-layout>