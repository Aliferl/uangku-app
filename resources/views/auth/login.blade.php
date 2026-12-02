@extends('layouts.app')

@section('title', 'Masuk — uangku')

@section('content')
<div class="mx-auto flex min-h-[calc(100vh-8rem)] max-w-5xl items-center py-8">
    <div class="grid w-full overflow-hidden rounded-2xl border" style="background-color: var(--surface); border-color: var(--hairline);">
        <div class="grid md:grid-cols-2">
            <section class="flex flex-col justify-between p-6 sm:p-10 md:p-12" aria-labelledby="login-title">
                <div>
                    <a href="{{ route('login') }}" class="text-lg font-medium tracking-tight" style="color: var(--ink-1);">uangku</a>
                    <p class="mt-12 text-xs font-medium" style="color: var(--ink-3);">BUKU KAS PRIBADI</p>
                    <h1 id="login-title" class="mt-3 text-3xl font-medium tracking-tight" style="color: var(--ink-1);">Catat arus uang dengan tenang</h1>
                    <p class="mt-3 max-w-sm text-sm leading-6" style="color: var(--ink-2);">Masuk untuk melihat saldo dompet serta catatan pemasukan dan pengeluaran.</p>
                </div>

                <form method="POST" action="{{ route('login.store') }}" class="mt-10 space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium" style="color: var(--ink-2);">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus
                            class="ctrl h-11 w-full px-3 text-sm">
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium" style="color: var(--ink-2);">Password</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                            class="ctrl h-11 w-full px-3 text-sm">
                    </div>

                    <label class="flex items-center gap-2 text-sm" style="color: var(--ink-2);">
                        <input type="checkbox" name="remember" value="1" class="rounded border-slate-400 accent-emerald-700">
                        Ingat saya
                    </label>

                    <button type="submit" class="btn-accent h-11 w-full text-sm font-medium">
                        Masuk
                    </button>
                </form>

                <p class="mt-6 text-sm" style="color: var(--ink-2);">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-medium underline decoration-1 underline-offset-4" style="color: var(--accent);">Daftar</a>
                </p>
            </section>

            <aside class="relative hidden min-h-[560px] flex-col justify-between overflow-hidden p-10 md:flex" style="background-color: var(--raised);" aria-label="Contoh ringkasan buku kas">
                <div class="absolute inset-x-10 top-10 h-px" style="background-color: var(--hairline);"></div>
                <div class="relative mt-10">
                    <p class="text-xs" style="color: var(--ink-3);">PENCATATAN KEUANGAN</p>
                    <p class="mt-4 text-3xl font-medium tracking-tight" style="color: var(--ink-1);">Uang masuk dan keluar, tertata</p>
                    <p class="mt-2 text-sm" style="color: var(--ink-2);">Kelola catatan per dompet dalam satu buku kas.</p>
                </div>

                <div class="relative rounded-xl border p-5" style="background-color: var(--surface); border-color: var(--hairline);">
                    <div class="flex items-center justify-between text-xs" style="color: var(--ink-3);">
                        <span>Jenis catatan</span>
                        <span class="font-mono-num">Uangku</span>
                    </div>
                    <div class="mt-7 flex h-36 items-end gap-3" aria-hidden="true">
                        <div class="flex flex-1 flex-col justify-end gap-1">
                            <div class="h-10 rounded-t bg-emerald-700/80"></div><div class="h-6 rounded-t bg-rose-700/50"></div>
                        </div>
                        <div class="flex flex-1 flex-col justify-end gap-1">
                            <div class="h-16 rounded-t bg-emerald-700/80"></div><div class="h-9 rounded-t bg-rose-700/50"></div>
                        </div>
                        <div class="flex flex-1 flex-col justify-end gap-1">
                            <div class="h-12 rounded-t bg-emerald-700/80"></div><div class="h-7 rounded-t bg-rose-700/50"></div>
                        </div>
                        <div class="flex flex-1 flex-col justify-end gap-1">
                            <div class="h-24 rounded-t bg-emerald-700/80"></div><div class="h-12 rounded-t bg-rose-700/50"></div>
                        </div>
                        <div class="flex flex-1 flex-col justify-end gap-1">
                            <div class="h-20 rounded-t bg-emerald-700/80"></div><div class="h-10 rounded-t bg-rose-700/50"></div>
                        </div>
                        <div class="flex flex-1 flex-col justify-end gap-1">
                            <div class="h-28 rounded-t bg-emerald-700/80"></div><div class="h-14 rounded-t bg-rose-700/50"></div>
                        </div>
                    </div>
                    <div class="mt-5 flex flex-wrap gap-x-5 gap-y-2 text-xs" style="color: var(--ink-2);">
                        <span class="inline-flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-emerald-700"></span>Pemasukan</span>
                        <span class="inline-flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-rose-700"></span>Pengeluaran</span>
                    </div>
                </div>

                <p class="relative text-xs" style="color: var(--ink-3);">Setiap pemasukan dan pengeluaran tercatat pada dompetnya</p>
            </aside>
        </div>
    </div>
</div>
@endsection
