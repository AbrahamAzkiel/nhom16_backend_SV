Schema::create('events', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->timestamp('start_time');
    $table->timestamp('end_time');
    $table->string('location')->nullable();
    $table->text('description')->nullable();
    $table->boolean('status')->default(true);
    $table->timestamps();
});