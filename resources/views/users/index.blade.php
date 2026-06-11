<x-app-layout>
    {{-- Alt menünün (Navigation) üzerine binmemesi için pb-32 ekledik --}}
    <div class="space-y-6 pb-32 md:pb-10">
        
        {{-- Başlık Alanı --}}
        <div class="flex justify-between items-center px-4">
            <div>
                <h1 class="text-2xl font-black text-slate-800 tracking-tight">Kullanıcı Yönetimi</h1>
                <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mt-1">Erişim Kontrol Paneli</p>
            </div>
            <div class="bg-emerald-500 text-white px-4 py-2 rounded-2xl text-[10px] font-black shadow-lg shadow-emerald-100 uppercase">
                {{ $users->count() }} Toplam
            </div>
        </div>

        {{-- Kullanıcı Kartları --}}
        <div class="grid grid-cols-1 gap-4 px-2">
            @forelse($users as $user)
            <div class="bg-white p-5 rounded-[2.5rem] border border-slate-100 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4 group hover:border-emerald-200 transition-all">
                
                {{-- Sol: Avatar ve Bilgiler --}}
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <div class="w-14 h-14 rounded-2xl bg-slate-50 flex items-center justify-center text-emerald-600 font-black text-xl border border-slate-100">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        {{-- Durum Noktası --}}
                        <div class="absolute -bottom-1 -right-1 w-5 h-5 rounded-full border-4 border-white shadow-sm {{ $user->is_active ? 'bg-emerald-500' : 'bg-rose-500' }}"></div>
                    </div>
                    
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <p class="font-black text-slate-800 text-lg leading-tight truncate">
                                {{ $user->name }}
                            </p>
                            @if($user->id === Auth::id())
                                <span class="bg-indigo-50 text-indigo-600 text-[9px] font-black px-2 py-0.5 rounded-lg uppercase border border-indigo-100">Siz</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-2 mt-1">
                            <p class="text-slate-400 text-xs truncate max-w-[150px] sm:max-w-none">{{ $user->email }}</p>
                            <span class="w-1 h-1 bg-slate-200 rounded-full hidden sm:block"></span>
                            <span class="text-[9px] font-black {{ $user->is_active ? 'text-emerald-500' : 'text-rose-500' }} uppercase hidden sm:block">
                                {{ $user->is_active ? 'Erişim Aktif' : 'Onay Bekliyor' }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Sağ: Buton Alanı --}}
                <div class="flex items-center justify-end">
                    @if($user->id !== Auth::id())
                        <form action="{{ route('users.toggle', $user) }}" method="POST" class="w-full sm:w-auto">
                            @csrf
                            <button type="submit" 
                                class="w-full sm:w-auto flex items-center justify-center gap-2 px-6 py-3 rounded-2xl text-[10px] font-black transition-all active:scale-95 shadow-sm
                                {{ $user->is_active 
                                    ? 'bg-rose-50 text-rose-600 border border-rose-100 hover:bg-rose-600 hover:text-white' 
                                    : 'bg-emerald-50 text-emerald-600 border border-emerald-100 hover:bg-emerald-500 hover:text-white' }}">
                                
                                @if($user->is_active)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636" />
                                    </svg>
                                    YETKİYİ KALDIR
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    ONAYLA
                                @endif
                            </button>
                        </form>
                    @else
                        <div class="bg-slate-50 border border-slate-100 text-slate-300 px-6 py-3 rounded-2xl text-[10px] font-black tracking-widest uppercase text-center w-full sm:w-auto">
                            ANA YÖNETİCİ
                        </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-center py-20 bg-white rounded-[3rem] border-2 border-dashed border-slate-100">
                <p class="text-slate-400 font-bold italic">Sistemde henüz başka bir kullanıcı yok.</p>
            </div>
            @endforelse
        </div>
    </div>
</x-app-layout>