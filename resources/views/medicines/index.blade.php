<x-app-layout>
    <div x-data="salesSystem()" class="space-y-6">
        {{-- Veri Kaynağı --}}
        <div id="medicine-data" data-medicines='@json($medicines)' class="hidden"></div>

        {{-- Başlık ve Arama --}}
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Stok & Satış</h1>
            <div class="flex w-full md:w-auto gap-2">
                <div class="relative flex-1">
                    <input
                        type="text"
                        x-model="searchTerm"
                        placeholder="İlaç ara..."
                        class="w-full pl-10 pr-4 py-2 rounded-2xl border-none shadow-sm focus:ring-2 focus:ring-emerald-500 bg-white">
                    <span class="absolute left-3 top-2.5 opacity-30 text-lg">🔍</span>
                </div>
                <a href="{{ route('medicines.create') }}" class="bg-emerald-500 text-white p-2 rounded-2xl shadow-lg shadow-emerald-100 px-4 font-bold flex items-center justify-center">+ Ekle</a>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            {{-- SOL: Satış Sepeti --}}
            <div class="w-full lg:w-96 order-1 lg:order-2">
                <div class="bg-white rounded-[2rem] border-2 border-emerald-100 shadow-xl shadow-emerald-50 p-6 sticky top-10">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-black text-slate-800">Satış Sepeti</h3>
                        <span class="bg-emerald-500 text-white w-6 h-6 flex items-center justify-center rounded-full text-xs font-bold" x-text="cart.length"></span>
                    </div>

                    <div class="space-y-4 max-h-[50vh] overflow-y-auto mb-6 pr-2">
                        <template x-for="(item, index) in cart" :key="index">
                            <div class="p-4 bg-slate-50 rounded-2xl relative border border-slate-100">
                                <button @click="removeFromCart(index)" class="absolute top-2 right-2 text-rose-400 hover:text-rose-600">✕</button>
                                <p class="font-bold text-slate-800 text-sm mb-3" x-text="item.name"></p>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="text-[9px] uppercase font-black text-slate-400 mb-1 block">Miktar</label>
                                        <input type="number" x-model.number="item.quantity" :max="item.maxStock" min="1"
                                            class="w-full bg-white border-none shadow-sm rounded-lg p-2 text-sm focus:ring-emerald-500">
                                    </div>
                                    <div>
                                        <label class="text-[9px] uppercase font-black text-emerald-500 mb-1 block">Kâr %</label>
                                        <input type="number" x-model.number="item.profitMargin"
                                            class="w-full bg-emerald-50 border-none shadow-sm rounded-lg p-2 text-sm focus:ring-emerald-500">
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <label class="text-[9px] uppercase font-black text-indigo-400 mb-1 block">Manuel Fiyat (₺)</label>
                                    <input type="number" step="0.01" x-model.number="item.manualPrice" placeholder="Elinle fiyat gir..."
                                        class="w-full bg-indigo-50 border-none shadow-sm rounded-lg p-2 text-sm focus:ring-indigo-500">
                                </div>

                                <div class="mt-4 pt-2 border-t border-slate-200 flex justify-between items-center italic">
                                    <span class="text-[10px] text-slate-400 uppercase">Birim Satış:</span>
                                    <span class="text-xs font-bold text-slate-700" x-text="formatCurrency(calculateUnitPrice(item))"></span>
                                </div>
                            </div>
                        </template>
                        <div x-show="cart.length === 0" class="text-center py-10 opacity-30 font-medium italic">Sepet şu an boş.</div>
                    </div>

                    <div class="border-t border-slate-100 pt-6 space-y-4">
                        <input type="text" x-model="customerName" placeholder="Alıcı İsmi (Opsiyonel)" class="w-full border-none bg-slate-50 rounded-xl p-3 text-sm">
                        <div class="flex justify-between items-center px-2">
                            <span class="text-slate-400 font-bold uppercase text-xs">Genel Toplam</span>
                            <span class="text-2xl font-black text-emerald-600" x-text="formatCurrency(totalCartPrice())"></span>
                        </div>
                        <button @click="completeSale()" :disabled="cart.length === 0 || loading"
                            class="w-full bg-emerald-500 hover:bg-emerald-600 disabled:opacity-50 text-white py-4 rounded-2xl font-black text-lg shadow-lg shadow-emerald-100 transition active:scale-95">
                            <span x-show="!loading">Satışı Onayla ✓</span>
                            <span x-show="loading">İşleniyor...</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- SAĞ: İlaç Listesi --}}
            <div class="flex-1 space-y-4 order-2 lg:order-1">
               {{-- 2. Mobil Görünümü (Kart Yapısı) --}}
                <div class="grid grid-cols-1 gap-4 md:hidden">
                    <template x-for="medicine in filteredMedicines" :key="medicine.id">
                        <div class="bg-white p-5 rounded-[2rem] border border-slate-100 shadow-sm flex flex-col space-y-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-black text-slate-800 text-lg" x-text="medicine.name"></h3>
                                    <p class="text-slate-400 text-xs font-bold" x-text="'₺' + parseFloat(medicine.purchase_price).toFixed(2) + ' / Alış'"></p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase"
                                    :class="medicine.stock_quantity <= medicine.critical_stock ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600'"
                                    x-text="'Stok: ' + medicine.stock_quantity"></span>
                            </div>
                            {{-- MOBİL İÇİN SKT GÖRÜNÜMÜ --}}
                            <div class="mt-3 pt-3 border-t border-slate-100 flex justify-between items-center">
                                <span class="text-xs font-black text-slate-400 uppercase tracking-widest">SKT</span>
                                <div class="text-right">
                                    <template x-if="medicine.expiry_date">
                                        <div class="flex flex-col items-end">
                                            <span class="text-sm font-bold"
                                                :class="(isExpired(medicine.expiry_date) || isExpiringSoon(medicine.expiry_date)) ? 'text-rose-600' : 'text-slate-700'"
                                                x-text="formatDate(medicine.expiry_date)">
                                            </span>
                                            <template x-if="isExpired(medicine.expiry_date)">
                                                <span class="text-[10px] font-black text-rose-500 uppercase tracking-tighter">⚠️ TARİHİ GEÇMİŞ</span>
                                            </template>
                                            <template x-if="isExpiringSoon(medicine.expiry_date) && !isExpired(medicine.expiry_date)">
                                                <span class="text-[10px] font-black text-rose-500 uppercase tracking-tighter">⏳ SON 30 GÜN</span>
                                            </template>
                                        </div>
                                    </template>
                                    <template x-if="!medicine.expiry_date">
                                        <span class="text-slate-300 text-xs italic">Belirtilmedi</span>
                                    </template>
                                </div>
                            </div>
                            
                            {{-- Buton Grubu: Sağa Yaslı --}}
                            <div class="flex justify-end items-center gap-4">
                                {{-- Düzenle Butonu --}}
                                <a :href="'/medicines/' + medicine.id + '/edit'" 
                                class="p-2.5 bg-slate-50 text-slate-400 hover:text-emerald-600 rounded-xl transition-all active:scale-90">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                
                                {{-- İnceltilmiş ve Sağa Alınmış Sepete Ekle Butonu --}}
                                <button @click="
                                            const sPrice = medicine.sales_type === 'perakende' ? medicine.retail_sale_price : medicine.spot_sale_price;
                                            addToCart(medicine.id, medicine.name, medicine.purchase_price, medicine.stock_quantity, null, sPrice)
                                        "
                                        class="px-6 py-2.5 bg-emerald-500 text-white rounded-xl font-black text-xs shadow-lg shadow-emerald-100 active:scale-95 transition-all">
                                    SEPETE EKLE
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- MASAÜSTÜ GÖRÜNÜM (Tablo Yapısı) --}}
                <div class="hidden md:block bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50 text-slate-400 text-[10px] uppercase font-bold tracking-widest">
                            <tr>
                                <th class="px-6 py-4">İlaç Bilgisi</th>
                                <th class="px-6 py-4">Stok Durumu</th>
                                <th class="px-6 py-4">Birim Alış</th>
                                <th class="px-6 py-4">Son Kullanma Tarihi</th>
                                <th class="px-6 py-4 text-center">İşlem</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <template x-for="medicine in filteredMedicines" :key="medicine.id">
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="px-6 py-4">
                                        <p class="font-bold text-slate-800" x-text="medicine.name"></p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold"
                                            :class="medicine.stock_quantity <= medicine.critical_stock ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600'"
                                            x-text="medicine.stock_quantity + ' Adet'"></span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600 font-medium" x-text="'₺' + parseFloat(medicine.purchase_price).toFixed(2)"></td>
                                    <td class="px-6 py-4">
                                        <template x-if="medicine.expiry_date">
                                            <div class="flex flex-col">
                                                <span class="text-sm font-bold"
                                                    :class="(isExpired(medicine.expiry_date) || isExpiringSoon(medicine.expiry_date)) ? 'text-rose-600' : 'text-slate-700'"
                                                    x-text="formatDate(medicine.expiry_date)">
                                                </span>
                                                
                                                <template x-if="isExpired(medicine.expiry_date)">
                                                    <span class="text-[10px] font-black text-rose-500 uppercase tracking-tighter">⚠️ TARİHİ GEÇMİŞ</span>
                                                </template>
                                                
                                                <template x-if="isExpiringSoon(medicine.expiry_date) && !isExpired(medicine.expiry_date)">
                                                    <span class="text-[10px] font-black text-rose-500 uppercase tracking-tighter">⏳ SON 30 GÜN!</span>
                                                </template>
                                            </div>
                                        </template>
                                        
                                        <template x-if="!medicine.expiry_date">
                                            <span class="text-slate-300 text-xs italic">Belirtilmedi</span>
                                        </template>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a :href="'/medicines/' + medicine.id + '/edit'" 
                                               class="p-2.5 bg-slate-50 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl transition-all active:scale-90"
                                               title="Düzenle">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            <button @click="
                                                        const sPrice = medicine.sales_type === 'perakende' ? medicine.retail_sale_price : medicine.spot_sale_price;
                                                        addToCart(medicine.id, medicine.name, medicine.purchase_price, medicine.stock_quantity, null, sPrice)
                                                    "
                                                    class="px-4 py-2 bg-emerald-50 text-emerald-600 rounded-xl font-bold text-xs hover:bg-emerald-500 hover:text-white transition-all active:scale-95 shadow-sm">
                                                Sepete Ekle
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Sayfa Başına Dön Butonu --}}
            <button @click="window.scrollTo({top: 0, behavior: 'smooth'})"
                class="md:hidden fixed bottom-24 right-6 w-14 h-14 bg-slate-800 text-white rounded-full shadow-2xl flex items-center justify-center z-[60] active:scale-90 transition-all opacity-90">
                <span class="text-2xl">↑</span>
            </button>
        </div>
    </div>

    {{-- Script Kısmı --}}
    <script>
        function salesSystem() {
            const medicineDataElement = document.getElementById('medicine-data');
            const initialMedicines = medicineDataElement ? JSON.parse(medicineDataElement.dataset.medicines) : [];

            return {
                allMedicines: initialMedicines,
                searchTerm: '',
                cart: [],
                customerName: '',
                loading: false,

                get filteredMedicines() {
                    if (this.searchTerm.trim() === '') return this.allMedicines;
                    const term = this.searchTerm.toLowerCase();
                    return this.allMedicines.filter(m => m.name.toLowerCase().includes(term));
                },

                addToCart(id, name, purchasePrice, maxStock, profitMargin, manualPrice = null) {
                    const existingItem = this.cart.find(i => i.id === id);
                    
                    if (existingItem) {
                        if (existingItem.quantity < maxStock) {
                            existingItem.quantity++;
                        } else {
                            alert('Stok yetersiz!');
                        }
                    } else {
                        this.cart.push({
                            id: id,
                            name: name,
                            purchasePrice: parseFloat(purchasePrice),
                            maxStock: parseInt(maxStock),
                            quantity: 1,
                            profitMargin: profitMargin, // Artık null gelecek (Kutu boş kalacak)
                            manualPrice: manualPrice    // Fiyat direkt bu kutuya yazılacak
                        });
                    }
                },

                removeFromCart(index) { this.cart.splice(index, 1); },

                calculateUnitPrice(item) {
                    // 1. Öncelik: Eğer sistemden gelen veya elle yazılan bir Manuel Fiyat varsa onu kullan
                    if (item.manualPrice !== null && item.manualPrice !== '' && item.manualPrice !== undefined) {
                        return parseFloat(item.manualPrice);
                    }
                    
                    // 2. Öncelik: Eğer manuel fiyat silinip % Kâr girildiyse, alış fiyatı üzerinden hesapla
                    if (item.profitMargin !== null && item.profitMargin !== '') {
                        return item.purchasePrice * (1 + (parseFloat(item.profitMargin) / 100));
                    }
                    
                    // İkisi de boşsa alış fiyatını göster (Zararına satış)
                    return item.purchasePrice;
                },

                // Tarihi Gün.Ay.Yıl formatına çevirir
                formatDate(dateString) {
                    if (!dateString) return '';
                    const parts = dateString.split('-');
                    if(parts.length === 3) return `${parts[2]}.${parts[1]}.${parts[0]}`;
                    return dateString;
                },

                // Tarihi geçmiş mi kontrolü
                isExpired(dateString) {
                    if (!dateString) return false;
                    const today = new Date();
                    today.setHours(0,0,0,0);
                    return new Date(dateString) < today;
                },

                // Son 30 gün kaldı mı kontrolü
                isExpiringSoon(dateString) {
                    if (!dateString) return false;
                    const expiry = new Date(dateString);
                    const today = new Date();
                    today.setHours(0,0,0,0);
                    
                    const diffTime = expiry - today;
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    
                    return diffDays >= 0 && diffDays <= 30;
                },

                totalCartPrice() {
                    return this.cart.reduce((sum, item) => sum + (this.calculateUnitPrice(item) * item.quantity), 0);
                },

                formatCurrency(value) {
                    return new Intl.NumberFormat('tr-TR', { style: 'currency', currency: 'TRY' }).format(value);
                },

                async completeSale() {
                    if (this.cart.length === 0) return;
                    this.loading = true;
                    try {
                        const response = await fetch('/sales/bulk', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                customer_name: this.customerName,
                                cart: this.cart.map(item => ({
                                    id: item.id,
                                    quantity: item.quantity,
                                    salePrice: this.calculateUnitPrice(item),
                                    profitMargin: item.profitMargin,
                                    profitAmount: (this.calculateUnitPrice(item) - item.purchasePrice) * item.quantity
                                }))
                            })
                        });

                        if (response.ok) {
                            alert('Satış başarıyla tamamlandı!');
                            window.location.href = '/dashboard';
                        } else {
                            const errorData = await response.json();
                            alert('Hata: ' + (errorData.message || 'Satış yapılamadı'));
                        }
                    } catch (error) {
                        alert('Bir hata oluştu!');
                    } finally {
                        this.loading = false;
                    }
                }
            }
        }
    </script>
</x-app-layout>