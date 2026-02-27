<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(config('cmi.table_name', 'cmi_transactions'), function (Blueprint $table) {
            $table->id();
            $table->string('oid')->index();
            $table->decimal('amount', 12, 2)->nullable();
            $table->string('currency', 10)->nullable();
            $table->enum('status', ['pending', 'approved', 'declined', 'error'])->default('pending')->index();
            $table->string('proc_return_code', 10)->nullable();
            $table->string('auth_code', 50)->nullable();
            $table->string('trans_id', 100)->nullable();
            $table->text('hash_params')->nullable();
            $table->string('client_ip', 45)->nullable();
            $table->string('card_brand', 50)->nullable();
            $table->string('masked_pan', 30)->nullable();
            $table->json('raw_request')->nullable();
            $table->json('raw_response')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('cmi.table_name', 'cmi_transactions'));
    }
};
