<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center p-4 bg-slate-50">
        <div class="w-full max-w-md space-y-6 bg-white p-8 rounded-[2.5rem] shadow-xl shadow-emerald-100 border border-emerald-50">
            <div class="text-center">
                <h2 class="text-3xl font-black text-slate-800 tracking-tight">Yeni Kayıt</h2>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Ad Soyad</label>
                    <input type="text" name="name" required autofocus class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 font-medium text-slate-700">
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">E-Posta</label>
                    <input type="email" name="email" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 font-medium text-slate-700">
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Şifre</label>
                    <input type="password" name="password" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 font-medium text-slate-700">
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Şifre Tekrar</label>
                    <input type="password" name="password_confirmation" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 font-medium text-slate-700">
                </div>

                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white py-5 rounded-2xl font-black text-lg shadow-lg shadow-emerald-100 transition-all active:scale-[0.98] mt-4">
                    Kayıt Ol
                </button>
            </form>

            <div class="text-center">
                <a href="{{ route('login') }}" class="text-sm font-bold text-slate-400 hover:text-emerald-600">Zaten bir hesabım var</a>
            </div>
        </div>
    </div>
</x-guest-layout>