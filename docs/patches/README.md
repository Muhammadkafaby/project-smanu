# Patch Student Enrollment

## Files included
- Migration: create_student_enrollments_table.php
- Model: StudentEnrollment.php
- Service: StudentEnrollmentService.php

## Manual edits needed
- Update `app/Models/Student.php`:
```php
public function enrollments() {
    return $this->hasMany(\App\Models\StudentEnrollment::class);
}

public function activeEnrollment() {
    return $this->enrollments()->whereNull('end_date')->latest('start_date')->first();
}

public function isActiveAt($date) {
    return $this->enrollments()->get()->contains(fn($e) => $e->isActiveAt($date));
}
```

- Update `app/Http/Controllers/StudentController.php`:
```php
use App\Services\StudentEnrollmentService;
use Carbon\Carbon;

public function exit(Student $student, Request $request) {
    $date = Carbon::parse($request->input('end_date'));
    StudentEnrollmentService::exit($student, $date);
    return back()->with('success', 'Siswa ditandai keluar');
}

public function reactivate(Student $student, Request $request) {
    $date = Carbon::parse($request->input('start_date'));
    StudentEnrollmentService::enroll($student, $date);
    return back()->with('success', 'Siswa diaktifkan kembali');
}
```

- Update `routes/web.php`:
```php
Route::post('/students/{student}/exit', [StudentController::class, 'exit'])->name('students.exit');
Route::post('/students/{student}/reactivate', [StudentController::class, 'reactivate'])->name('students.reactivate');
```
