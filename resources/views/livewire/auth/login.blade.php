<div class="min-h-screen flex items-center justify-center bg-slate-950 p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-800">
        <!-- Header -->
        <div class="bg-gradient-to-r from-sky-700 to-blue-600 p-6 text-center text-white">
            <div class="w-16 h-12 bg-white rounded-xl p-1.5 mx-auto flex items-center justify-center shadow mb-3">
                <img src="{{ asset('images/isp.jpg') }}" alt="ISP" onerror="this.style.display='none';" class="max-h-9 w-auto object-contain">
            </div>
            <h1 class="font-extrabold text-lg tracking-tight">ISP ERP BACK-OFFICE</h1>
            <p class="text-xs text-sky-100 mt-0.5">PT. Intan Selaras Pertiwi — Login Administrator</p>
        </div>

        <!-- Form -->
        <form wire:submit="login" class="p-6 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Email Admin</label>
                <input type="email" wire:model="email" placeholder="admin@isp.co.id"
                    class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100">
                @error('email') <span class="text-rose-600 text-[11px] font-semibold mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Password</label>
                <input type="password" wire:model="password" placeholder="••••••••"
                    class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100">
                @error('password') <span class="text-rose-600 text-[11px] font-semibold mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" wire:model="remember" class="rounded accent-sky-600">
                    <span>Ingat saya</span>
                </label>
                <a href="/" class="text-sky-600 font-bold hover:underline">&larr; Kembali ke Portal Order</a>
            </div>

            <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-extrabold py-3 rounded-xl text-sm shadow transition">
                <i class="fa-solid fa-right-to-bracket mr-1.5"></i>Masuk ke Dashboard ERP
            </button>
        </form>
    </div>
</div>
