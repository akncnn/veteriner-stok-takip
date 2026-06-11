<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Satış Fişi - #{{ $sale->id }}</title>
    @vite(['resources/css/app.css'])
    <style>
        /* Sadece yazıcıda geçerli olacak özel CSS kuralları */
        @media print {
            body { background-color: white; margin: 0; padding: 0; }
            .no-print { display: none !important; }
        }
    </style>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MCIgaGVpZ2h0PSI0MCIgdmlld0JveD0iMCAwIDgwIDgwIj48ZyBmaWxsPSJub25lIj48cGF0aCBmaWxsPSIjMDU5NjY5IiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik00MCAyMnY0NGwyNi04VjMzLjg2N0w0Ny44NjQgMzh6IiBjbGlwLXJ1bGU9ImV2ZW5vZGQiLz48cGF0aCBmaWxsPSIjMDQ3ODU3IiBkPSJtNjYgMThsLTI2IDRsNy44NjQgMTZMNzIgMzIuNXoiLz48cGF0aCBmaWxsPSIjMGFhNDc1IiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik00MCAyMnY0NGwtMjYtOFYzMy44NjdMMzIuMTM2IDM4eiIgY2xpcC1ydWxlPSJldmVub2RkIi8+PHBhdGggZmlsbD0iIzA1OTY2OSIgZD0ibTE0IDE4bDI2IDRsLTcuODY0IDE2TDggMzIuNXoiLz48cGF0aCBmaWxsPSIjYTdmM2QwIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Im0xNCAxOGwyNiA0bDI2LTRsLTI2LTR6IiBjbGlwLXJ1bGU9ImV2ZW5vZGQiLz48L2c+PC9zdmc+">
</head>
<body class="bg-white text-slate-800 font-sans antialiased p-8 max-w-3xl mx-auto">

    <div class="flex justify-between items-start border-b-2 border-slate-200 pb-6 mb-6">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tighter uppercase">ASLAN OBA</h1>
            <p class="text-sm font-bold text-emerald-600 tracking-[0.2em] uppercase mt-1">VETERİNER KLİNİĞİ</p>
            <p class="text-xs text-slate-500 mt-2">Satış / Bilgi Fişi</p>
        </div>
        <div class="text-right">
            <p class="text-sm font-bold">Fiş No: <span class="text-slate-500">#{{ str_pad($sale->id, 6, '0', STR_PAD_LEFT) }}</span></p>
            <p class="text-sm font-bold">Tarih: <span class="text-slate-500">{{ $sale->created_at->format('d.m.Y H:i') }}</span></p>
            @if($sale->customer_name)
                <p class="text-sm font-bold mt-2">Müşteri: <span class="text-slate-600">{{ $sale->customer_name }}</span></p>
            @endif
        </div>
    </div>

    <table class="w-full text-left mb-8 border-collapse">
        <thead>
            <tr class="border-b border-slate-300 text-sm">
                <th class="py-3 font-bold uppercase tracking-wider text-slate-500">İlaç Adı</th>
                <th class="py-3 font-bold uppercase tracking-wider text-slate-500 text-center">Miktar</th>
                <th class="py-3 font-bold uppercase tracking-wider text-slate-500 text-right">Birim Satış</th>
                <th class="py-3 font-bold uppercase tracking-wider text-slate-500 text-right">Toplam Tutar</th>
            </tr>
        </thead>
        <tbody>
            <tr class="border-b border-slate-100">
                <td class="py-3 font-semibold">{{ $sale->medicine->name }}</td>
                <td class="py-3 text-center">{{ $sale->quantity }}</td>
                <td class="py-3 text-right">₺{{ number_format($sale->sale_price, 2) }}</td>
                <td class="py-3 text-right font-bold">₺{{ number_format($sale->quantity * $sale->sale_price, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="flex justify-end">
        <div class="w-1/2 md:w-1/3">
            <div class="flex justify-between py-3 text-lg border-t border-slate-200 mt-2">
                <span class="font-black text-slate-800">GENEL TOPLAM:</span>
                <span class="font-black text-emerald-600">₺{{ number_format($sale->quantity * $sale->sale_price, 2) }}</span>
            </div>
        </div>
    </div>

    <div class="mt-8 text-xs text-slate-400">
        <p>İşlemi Yapan: {{ $sale->user->name ?? 'Sistem' }}</p>
    </div>

    <div class="mt-12 text-center no-print flex justify-center gap-4">
        <button onclick="window.print()" class="px-6 py-3 bg-emerald-600 text-white rounded-lg font-bold shadow-lg hover:bg-emerald-700 transition">
            🖨️ Yazdır / PDF İndir
        </button>
        <button onclick="window.close()" class="px-6 py-3 bg-slate-200 text-slate-700 rounded-lg font-bold hover:bg-slate-300 transition">
            Kapat
        </button>
    </div>

    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500); // Tailwind'in yüklenmesi için yarım saniye bekler
        }
    </script>
</body>
</html>