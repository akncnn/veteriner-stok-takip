<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center p-4 bg-slate-50">
        <div class="w-full max-w-md space-y-8 bg-white p-8 rounded-[2.5rem] shadow-xl shadow-emerald-100 border border-emerald-50">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-emerald-100 rounded-3xl mb-4">
                    <span class="text-4xl">
                        <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 80 80"><g fill="none"><path fill="#059669" fill-rule="evenodd" d="M40 22v44l26-8V33.867L47.864 38z" clip-rule="evenodd"/><path fill="#047857" d="m66 18l-26 4l7.864 16L72 32.5z"/><path fill="#0aa475" fill-rule="evenodd" d="M40 22v44l-26-8V33.867L32.136 38z" clip-rule="evenodd"/><path fill="#059669" d="m14 18l26 4l-7.864 16L8 32.5z"/><path fill="#a7f3d0" fill-rule="evenodd" d="m14 18l26 4l26-4l-26-4z" clip-rule="evenodd"/></g></svg>
                    </span>
                </div>
                <h2 class="text-3xl font-black text-slate-800 tracking-tight">Aslan Oba İlaç Dünyası</h2>
                <p class="text-slate-400 mt-2 font-medium">Stok Yönetimine Hoş Geldiniz</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">E-Posta Adresi</label>
                    <input type="email" name="email" required autofocus class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 font-medium text-slate-700">
                </div>

                <div>
                    <div class="flex justify-between ml-1 mb-2">
                        <label class="text-xs font-black text-slate-400 uppercase tracking-widest">Şifre</label>
                        <!-- @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700">Unuttun mu?</a>
                        @endif -->
                    </div>
                    <input type="password" name="password" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 font-medium text-slate-700">
                </div>

                <div class="flex items-center ml-1">
                    <input type="checkbox" name="remember" class="rounded-lg border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span class="ml-3 text-sm font-bold text-slate-500">Oturumu açık tut</span>
                </div>

                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white py-5 rounded-2xl font-black text-lg shadow-lg shadow-emerald-100 transition-all active:scale-[0.98]">
                    Giriş Yap
                </button>
            </form>
            @if (session('error'))
                <div class="mb-4 font-bold text-sm text-rose-600 bg-rose-50 p-3 rounded-xl border border-rose-100">
                    {{ session('error') }}
                </div>
            @endif
            <div class="text-center pt-4">
                <p class="text-slate-400 text-sm font-medium">
                    Henüz hesabınız yok mu? 
                    <a href="{{ route('register') }}" class="text-emerald-600 font-black"> Kaydol</a>
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>