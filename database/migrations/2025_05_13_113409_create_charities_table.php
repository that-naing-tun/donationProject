<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('charities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('approved_by')->constrained('users')->ondelete('cascade');
            $table->foreignId('status_id')->default(1)->constrained('statuses')->cascadeOnDelete();
            $table->string('name',100);
            $table->text('purpose');
            $table->tinyInteger('board_member');
            $table->date('established_date');
            $table->string('website_link',200)->nullable();
            $table->string('company_email',50)->unique();
            $table->string('company_phone',50);
            $table->string('company_address',100);
            $table->text('remark')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('charities');
    }
};
