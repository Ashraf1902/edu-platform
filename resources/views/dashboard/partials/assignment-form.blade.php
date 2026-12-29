<form method="POST" action="{{ route('dashboard.assignments.submit', $assignment) }}" enctype="multipart/form-data" class="auth-form">
    @csrf
    <label>الملف (PDF, Word, أو صورة — حتى 10 ميجابايت)
        <input type="file" name="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
    </label>
    <label>ملاحظات (اختياري)
        <textarea name="notes" rows="4" placeholder="اكتب أي ملاحظات حول حلك...">{{ old('notes', $submission->notes ?? '') }}</textarea>
    </label>
    <button type="submit" class="btn btn-primary btn-lg">تسليم الواجب</button>
</form>