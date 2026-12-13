public function up(): void
{
    Schema::create('lapangan', function (Blueprint $table) {
        $table->id();
        $table->string('nama_lapangan', 100);
        $table->string('jenis_olahraga', 50);
        $table->enum('jenis_permukaan', ['Rumput Sintetis','Rumput Alami','Vinyl','Parket','Semen','Karpet']);
        $table->decimal('panjang', 5, 2);
        $table->decimal('lebar', 5, 2);
        $table->enum('status_fisik', ['Baik','Perlu Perbaikan','Rusak','Dalam Perawatan'])->default('Baik');
        $table->text('keterangan')->nullable();
        $table->timestamps();
    });
}