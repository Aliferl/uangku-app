<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('to_wallet_id')->nullable()->after('wallet_id')->constrained('wallets')->restrictOnDelete();
            $table->foreignId('category_id')->nullable()->change();
        });

        DB::transaction(function () {
            DB::statement('ALTER TABLE transactions DROP CONSTRAINT transactions_type_check');
            DB::statement("ALTER TABLE transactions ADD CONSTRAINT transactions_type_check CHECK (type IN ('income', 'expense', 'transfer'))");
        });
    }

    public function down(): void
    {
        if (DB::table('transactions')->where('type', 'transfer')->exists()) {
            throw new RuntimeException('Hapus atau ubah transaksi transfer sebelum rollback migrasi.');
        }

        DB::statement("ALTER TABLE transactions ADD CONSTRAINT transactions_type_check CHECK (type IN ('income', 'expense'))");

        Schema::table('transactions', function (Blueprint $table) {
            $table->string('type')->change();
            $table->foreignId('category_id')->nullable(false)->change();
            $table->dropConstrainedForeignId('to_wallet_id');
        });
    }
};
