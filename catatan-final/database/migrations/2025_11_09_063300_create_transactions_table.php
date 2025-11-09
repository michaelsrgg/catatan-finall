public function up()
{
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->decimal('amount', 15, 2);
        $table->enum('type', ['pemasukan', 'pengeluaran']);
        $table->string('cover')->nullable();
        $table->timestamps();
    });
}
