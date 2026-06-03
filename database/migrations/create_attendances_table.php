Schema::create('attendances', function (Blueprint $table) {
    $table->id();
    $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
    $table->foreignId('event_id')->constrained()->cascadeOnDelete();
    $table->timestamp('checkin_time')->nullable();
    $table->string('status')->default('success');
    $table->timestamps();

    $table->unique(['student_id', 'event_id']);
});