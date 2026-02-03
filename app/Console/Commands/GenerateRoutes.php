<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

class GenerateRoutes extends Command
{
    protected $signature = 'routes:generate';
    protected $description = 'Generate resource routes for all controllers';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $controllersPath = app_path('Http/Controllers');
        $routesDirectory = base_path('routes');
        $controllerFiles = File::files($controllersPath);
        $routeFiles = File::files($routesDirectory);

        // عرض ملفات الروت المتاحة
        $this->info("Available route files:");
        $routeFilesChoices = [];
        foreach ($routeFiles as $key => $file) {
            $routeFilesChoices[$key] = pathinfo($file, PATHINFO_FILENAME);
            $this->line("[" . ($key + 1) . "] " . $routeFilesChoices[$key] . ".php");
        }

        // طلب اختيار المستخدم لملف الروت
        $fileIndex = $this->ask('Please select the route file number to add resource routes to (e.g., 1)');

        if (!isset($routeFilesChoices[$fileIndex - 1])) {
            $this->error('Invalid selection.');
            return;
        }

        $selectedFile = $routeFilesChoices[$fileIndex - 1];
        $routesFile = $routesDirectory . '/' . $selectedFile . '.php';

        // قراءة محتوى ملف الروت المحدد
        $routesContent = File::get($routesFile);

        foreach ($controllerFiles as $file) {
            $controllerName = pathinfo($file, PATHINFO_FILENAME);
            if (str_contains($controllerName, 'Controller')) {
                $resourceName = strtolower(str_replace('Controller', '', $controllerName));
                $routesContent .= "\nRoute::resource('$resourceName', '$controllerName');";
            }
        }

        // كتابة التعديلات إلى ملف الروت المحدد
        File::put($routesFile, $routesContent);

        $this->info('Routes have been generated in ' . $selectedFile . '.php!');

        // إنشاء ملف routes.blade.php
        $this->generateRoutesView();
    }



}
