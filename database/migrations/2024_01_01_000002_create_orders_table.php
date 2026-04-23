<?php
// database/migrations/2024_01_01_000002_create_orders_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained('menus')->restrictOnDelete();
            $table->string('customer_name', 150);
            $table->string('customer_contact', 100)->nullable();
            $table->decimal('quantity', 10, 2);       // kg
            $table->decimal('unit_price', 8, 2);       // price at time of order
            $table->decimal('total_cost', 10, 2);      // quantity × unit_price
            $table->enum('status', ['Pending','Processing','Completed'])->default('Pending');
            $table->text('notes')->nullable();
            $table->date('order_date')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('orders'); }
};
