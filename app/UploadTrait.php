<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

trait UploadTrait
{
    /**
     * رفع ملف إلى مجلد public/uploads.
     *
     * @param UploadedFile $file
     * @param string|null $filename
     * @return string
     */
    public function uploadFile(UploadedFile $file, string $filename = null)
    {
        // تأكد من وجود المجلد
        $folderPath = public_path('uploads');
        if (!File::exists($folderPath)) {
            File::makeDirectory($folderPath, 0755, true);
        }

        // إذا لم يتم تحديد اسم الملف، استخدم الاسم الأصلي مع إضافة timestamp لتفادي تكرار الأسماء
        $name = $filename ?? time().'_'.$file->getClientOriginalName();

        // تحديد مسار الملف الكامل
        $filePath = $folderPath . '/' . $name;

        // نقل الملف إلى المجلد
        $file->move($folderPath, $name);

        // إرجاع المسار النسبي للوصول إليه من الويب
        return 'uploads/' . $name;
    }
}


