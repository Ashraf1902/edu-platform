<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller as BaseController;
use App\Models\Teacher;
use Illuminate\Support\Facades\Auth;

abstract class TeacherBaseController extends BaseController
{
    protected function teacher(): Teacher
    {
        $teacher = Auth::user()->teacherProfile;

        abort_unless($teacher, 403, 'حسابك غير مرتبط بملف معلم.');

        return $teacher;
    }

    protected function teacherCourseIds()
    {
        return $this->teacher()->courses()->pluck('id');
    }
}
