@extends('layouts.app')

@section('title', 'Daftar — uangku')

@section('content')
<div class="mx-auto flex min-h-[calc(100vh-8rem)] max-w-5xl items-center py-8">
    <div class="grid w-full overflow-hidden rounded-2xl border" style="background-color: var(--surface); border-color: var(--hairline);">
        <div class="grid md:grid-cols-2">
            <section class="flex flex-col justify-between p-6 sm:p-10 md:p-12" aria-labelledby="register-title">
                <div>
                    <a href="{{ route('login') }}" class="text-lg font-medium tracking-tight" style="color: var(--ink-1);">uangku</a>
                    <p class="mt-10 text-xs font-medium" style="color: var(--ink-3);">Buku kas pribadi</p>
                    <h1 id="register-title" class="mt-2 text-3xl font-medium tracking-tight" style="color: var(--ink-1);">Buat akun baru</h1>
                    <p class="mt-2 max-w-sm text-sm leading-6" style="color: var(--ink-2);">Mulai catat pemasukan, pengeluaran, dan saldo tiap dompet dalam satu tempat.</p>
                </div>

                <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="mb-1 block text-sm font-medium" style="color: var(--ink-2);">Nama</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required autofocus
                            class="ctrl h-11 w-full px-3 text-sm">
                    </div>

                    <div>
                        <label for="email" class="mb-1 block text-sm font-medium" style="color: var(--ink-2);">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required
                            class="ctrl h-11 w-full px-3 text-sm">
                    </div>

                    <div>
                        <label for="password" class="mb-1 block text-sm font-medium" style="color: var(--ink-2);">Password</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" required minlength="6"
                            class="ctrl h-11 w-full px-3 text-sm">
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1 block text-sm font-medium" style="color: var(--ink-2);">Konfirmasi password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required minlength="6"
                            class="ctrl h-11 w-full px-3 text-sm">
                    </div>

                    <button type="submit" class="btn-accent mt-2 h-11 w-full text-sm font-medium">
                        Daftar
                    </button>
                </form>

                <p class="mt-6 text-sm" style="color: var(--ink-2);">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-medium underline decoration-1 underline-offset-4" style="color: var(--accent);">Masuk</a>
                </p>
            </section>

            <aside class="relative hidden min-h-[560px] flex-col justify-between overflow-hidden p-10 md:flex" style="background-color: var(--raised);" aria-label="Struktur buku kas awal">
                <div class="absolute inset-x-10 top-10 h-px" style="background-color: var(--hairline);"></div>
                <div class="relative mt-10">
                    <p class="text-xs font-medium" style="color: var(--ink-3);">Siap dipakai</p>
                    <p class="mt-3 text-3xl font-medium tracking-tight" style="color: var(--ink-1);">Dompet dan kategori langsung tersedia</p>
                    <p class="mt-2 text-sm leading-6" style="color: var(--ink-2);">Akun baru langsung mendapat dompet awal dan kategori pemasukan maupun pengeluaran.</p>
                </div>

                <div class="relative space-y-3 rounded-xl border p-5" style="background-color: var(--surface); border-color: var(--hairline);">
                    <div class="flex items-center justify-between text-xs" style="color: var(--ink-3);">
                        <span>Contoh dompet</span>
                        <span class="font-mono-num">Rupiah</span>
                    </div>

                    <div class="space-y-2 pt-1">
                        <div class="flex items-center justify-between rounded-lg border px-3 py-2 text-sm" style="border-color: var(--hairline);">
                            <span class="inline-flex items-center gap-2" style="color: var(--ink-1);">
                                <span class="h-1.5 w-1.5 rounded-full" style="background-color: #16a34a;"></span>
                                Cash
                            </span>
                            <span class="font-mono-num text-xs" style="color: var(--ink-2);">Rp 0</span>
                        </div>
                        <div class="flex items-center justify-between rounded-lg border px-3 py-2 text-sm" style="border-color: var(--hairline);">
                            <span class="inline-flex items-center gap-2" style="color: var(--ink-1);">
                                <span class="h-1.5 w-1.5 rounded-full" style="background-color: #2563eb;"></span>
                                Rekening Bank
                            </span>
                            <span class="font-mono-num text-xs" style="color: var(--ink-3);">Opsional</span>
                        </div>
                        <div class="flex items-center justify-between rounded-lg border px-3 py-2 text-sm" style="border-color: var(--hairline);">
                            <span class="inline-flex items-center gap-2" style="color: var(--ink-1);">
                                <span class="h-1.5 w-1.5 rounded-full" style="background-color: #d97706;"></span>
                                E-Wallet
                            </span>
                            <span class="font-mono-num text-xs" style="color: var(--ink-3);">Opsional</span>
                        </div>
                    </div>
                </div>

                <p class="relative text-xs" style="color: var(--ink-3);">Semua catatan hanya dapat diakses oleh akun Anda</p>
            </aside>
        </div>
    </div>
</div>
@endsection
