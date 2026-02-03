<?php


namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class CreateResourceViews extends Command
{
    // تعريف الأمر والتوقيع الخاص به
    protected $signature = 'make:views {model?}'; // يمكنك تمرير اسم الموديل اختياريًا

    // وصف الأمر
    protected $description = 'Create resource views (index, create, edit, show) for a given model or for all models except User';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        // الحصول على الموديل من المستخدم
        $model = $this->argument('model');

        if ($model) {
            // إنشاء الملفات لهذا الموديل
            $this->createViewsForModel($model);
        } else {
            // الحصول على جميع الموديلات من مجلد Models
            $modelsPath = app_path('Models');
            $models = collect(File::files($modelsPath))
                ->map(function ($file) {
                    return pathinfo($file->getFilename(), PATHINFO_FILENAME);
                })
                ->filter(function ($model) {
                    return $model !== 'User'; // استثناء الموديل User
                });

            // إنشاء الملفات لكل موديل باستثناء User
            foreach ($models as $model) {
                $this->createViewsForModel($model);
            }
        }
    }

    // إنشاء ملفات الـ Blade الخاصة بموديل معين
    protected function createViewsForModel($model)
    {
        $modelLower = strtolower($model);
        $viewsPath = resource_path("views/{$modelLower}");

        // إنشاء مجلد العرض إذا لم يكن موجودًا
        if (!File::isDirectory($viewsPath)) {
            File::makeDirectory($viewsPath, 0755, true);
        }

        // أسماء الملفات المطلوبة
        $views = ['index', 'create', 'edit', 'show'];

        // إنشاء ملفات الـ Blade
        foreach ($views as $view) {
            $filePath = "{$viewsPath}/{$view}.blade.php";
            if (!File::exists($filePath)) {
                File::put($filePath, "<!-- {$view} view for {$model} -->");
                $this->info("Created: {$filePath}");
            } else {
                $this->info("File already exists: {$filePath}");
            }
        }
    }
}
