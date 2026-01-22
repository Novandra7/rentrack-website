<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class GenerateModule extends Command
{
    protected $signature = 'dpx:module {module_name}';
    protected $description = 'Generate all necessary files for a module, including model, controller, view, repository, etc.';

    public function handle()
    {
        $moduleName = $this->argument('module_name');
        $moduleSlug = Str::snake($moduleName);
        
        // 1. Generating Model
        $modelCategory = $this->choice(
            'Generating Model, choose model category',
            ['Transaction', 'Master']
        );

        $modelPath = $modelCategory === 'Master' ? 'app/Models/Master/' : 'app/Models/';
        $this->generateModel($moduleName, $modelPath);

        // 2. Generating Controller
        $isApiController = $this->confirm('Generating Controller, is api controller?');
        $controllerPath = $this->generateController($moduleName, $isApiController);

        // 3. Generating Repository
        $interfaceMethods = $this->ask('Generating repository, insert interface method (comma separated)');
        $this->generateRepository($moduleName, $interfaceMethods);

        // Update AppServiceProvider untuk binding
        $this->updateAppServiceProvider($moduleName);
        
        // 4. Generating Routes
        $this->generateRoutes($moduleName, $isApiController);

        // Pertanyaan untuk input folder path, hanya sekali
        $folderPath = $this->ask("Generating view and file javascript, Type folder path to save (Ex : cms/master)");

        // 5. Generating View
        $this->generateView($moduleName, $folderPath);

        // 6. Generating JavaScript
        $this->generateJSFile($moduleName, $folderPath);

        $this->info("Module {$moduleName} generated successfully!");
    }

    protected function generateModel($moduleName, $modelPath)
    {
        $modelFile = "{$modelPath}{$moduleName}.php";
        $modelContent = "<?php\n\nnamespace App\Models;" .
            "\n\nuse Illuminate\Database\Eloquent\Model;\n\n" .
            "class {$moduleName} extends Model\n{" .
            "\n    protected \$table = '" . Str::plural(Str::snake($moduleName)) . "';" .
            "\n}\n";

        File::put($modelFile, $modelContent);
        $this->info("Model created at {$modelFile}");
    }

    protected function generateController($moduleName, $isApiController)
    {
        $versioningApi = false;
        $apiVersion = null;
        $controllerCategory = '';

        if ($isApiController) {
            $versioningApi = $this->confirm('Using versioning api?');
            if ($versioningApi) {
                $apiVersion = $this->ask('Type version api?');
                $controllerCategory = $this->choice('Choose controller category', ['Transaction', 'Master']);
                $controllerPath = "app/Http/Controllers/Api/{$apiVersion}/{$controllerCategory}/{$moduleName}Controller.php";
            } else {
                $controllerCategory = $this->choice('Choose controller category', ['Transaction', 'Master']);
                $controllerPath = "app/Http/Controllers/Api/{$controllerCategory}/{$moduleName}Controller.php";
            }
        } else {
            $controllerCategory = $this->choice('Choose controller category', ['Transaction', 'Master']);
            $controllerPath = "app/Http/Controllers/{$controllerCategory}/{$moduleName}Controller.php";
        }

        // Pastikan direktori tujuan sudah ada
        $directory = dirname($controllerPath);
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        // Konten controller
        $globalVarName = Str::camel($moduleName);
        $controllerContent = "<?php\n\nnamespace App\Http\Controllers" . 
            ($isApiController ? "\\Api" : ""). 
            ($versioningApi ? "\\{$apiVersion}" : "") . "\\{$controllerCategory};\n\n" .
            "use App\Models\\{$moduleName};\n" .
            "use App\Repositories\\{$moduleName}\\{$moduleName}RepositoryInterface;\n" .
            "use Illuminate\Http\Request;\n" .
            "use Illuminate\Support\Facades\Validator;\n" .
            "use App\Http\Controllers\Controller;\n\n" .
            "class {$moduleName}Controller extends Controller\n{\n" .
            "    protected \${$globalVarName}Repository;\n\n" .
            "    public function __construct({$moduleName}RepositoryInterface \${$globalVarName}Repository)\n" .
            "    {\n" .
            "        \$this->{$globalVarName}Repository = \${$globalVarName}Repository;\n" .
            "    }\n\n" .
            "    public function index()\n    {\n        //\n    }\n\n" .
            "    public function create()\n    {\n        //\n    }\n\n" .
            "    public function store(Request \$request)\n    {\n        //\n    }\n\n" .
            "    public function show(\$id)\n    {\n        //\n    }\n\n" .
            "    public function edit(\$id)\n    {\n        //\n    }\n\n" .
            "    public function update(Request \$request, \$id)\n    {\n        //\n    }\n\n" .
            "    public function destroy(\$id)\n    {\n        //\n    }\n" .
            "}\n";

        File::put($controllerPath, $controllerContent);
        $this->info("Controller created at {$controllerPath}");
    }

    protected function generateRepository($moduleName, $interfaceMethods)
    {
        $repositoryDirectory = "app/Repositories/{$moduleName}";
        $interfaceDirectory = "app/Repositories/{$moduleName}";

        // Pastikan direktori untuk Repository sudah ada
        if (!File::exists($repositoryDirectory)) {
            File::makeDirectory($repositoryDirectory, 0755, true);
        }

        // Pastikan direktori untuk Interface sudah ada
        if (!File::exists($interfaceDirectory)) {
            File::makeDirectory($interfaceDirectory, 0755, true);
        }

        // Membuat interface
        $interfaceContent = "<?php\n\nnamespace App\Repositories\\{$moduleName};\n\n" .
                            "interface {$moduleName}RepositoryInterface\n{\n";

        // Menambahkan methods yang dimasukkan oleh user
        $methods = explode(',', $interfaceMethods);
        foreach ($methods as $method) {
            $method = trim($method);
            $interfaceContent .= "    public function {$method}();\n";
        }

        $interfaceContent .= "}\n";

        // Menyimpan file interface
        $interfacePath = "{$interfaceDirectory}/{$moduleName}RepositoryInterface.php";
        File::put($interfacePath, $interfaceContent);
        $this->info("Interface created at {$interfacePath}");

        // Membuat repository
        $repositoryContent = "<?php\n\nnamespace App\Repositories\\{$moduleName};\n\n" .
                            "use App\Repositories\\{$moduleName}\\{$moduleName}RepositoryInterface;\n\n" .
                            "class {$moduleName}Repository implements {$moduleName}RepositoryInterface\n{\n";

        foreach ($methods as $method) {
            $method = trim($method);
            $repositoryContent .= "    public function {$method}()\n    {\n        // Implement {$method} logic here\n    }\n\n";
        }

        $repositoryContent .= "}\n";

        // Menyimpan file repository
        $repositoryPath = "{$repositoryDirectory}/{$moduleName}Repository.php";
        File::put($repositoryPath, $repositoryContent);
        $this->info("Repository created at {$repositoryPath}");
    }

    protected function updateAppServiceProvider($moduleName)
    {
        $providerPath = app_path('Providers/AppServiceProvider.php');
        $interfaceNamespace = "App\\Repositories\\{$moduleName}\\{$moduleName}RepositoryInterface";
        $repositoryNamespace = "App\\Repositories\\{$moduleName}\\{$moduleName}Repository";

        // Periksa apakah file AppServiceProvider ada
        if (!File::exists($providerPath)) {
            $this->error("AppServiceProvider.php not found!");
            return;
        }

        // Baca isi AppServiceProvider
        $providerContent = File::get($providerPath);

        // Cek apakah binding sudah ada
        if (strpos($providerContent, 'public function register()') !== false) {
            // Sisipkan kode binding ke dalam register() jika ditemukan

            // Menambahkan import namespace sebelum deklarasi class AppServiceProvider
            // Cek apakah namespace untuk repository dan interface sudah diimport
            $useInterfacePattern = "use {$interfaceNamespace};";
            $useRepositoryPattern = "use {$repositoryNamespace};";

            if (strpos($providerContent, $useInterfacePattern)) {
                $useInterfacePattern = "";
            } else {
                $useInterfacePattern .= "\n"; 
            }

            if (strpos($providerContent, $useRepositoryPattern)) {
                $useRepositoryPattern = "";
            } else {
                $useRepositoryPattern .= "\n";
            }

            $providerContent = preg_replace(
                '/\nclass AppServiceProvider extends ServiceProvider/',
                "{$useInterfacePattern}{$useRepositoryPattern}\nclass AppServiceProvider extends ServiceProvider",
                $providerContent
            );


            // Membuat kode untuk binding repository dengan interface
            $bindingCode = "\$this->app->bind({$moduleName}RepositoryInterface::class, {$moduleName}Repository::class);";

            // Cek apakah binding repository dengan interface sudah ada atau belum
            if (strpos($providerContent, $bindingCode)) {
                $bindingCode = "";
            } else {
                $bindingCode = "\n        {$bindingCode}";
            }

            // Menambahkan kode binding ke dalam fungsi register
            $providerContent = preg_replace(
                '/public function register\(\): void\s*\{/',
                "public function register(): void\n    {{$bindingCode}",
                $providerContent
            );

            // Simpan kembali file AppServiceProvider.php
            File::put($providerPath, $providerContent);

            $this->info("Binding for {$interfaceNamespace} added to AppServiceProvider.");
        } else {
            $this->error("register() method not found in AppServiceProvider.");
        }
    }

    protected function generateRoutes($moduleName, $isApiController)
    {
        $routeFile = $isApiController ? base_path('routes/api.php') : base_path('routes/web.php');
        $routeMethod = $isApiController ? 'apiResource' : 'resource';

        $routeContent = "\nRoute::{$routeMethod}('{$moduleName}', {$moduleName}Controller::class);";
        File::append($routeFile, $routeContent);

        $this->info("Route added to {$routeFile}");
    }

    protected function generateView($moduleName, $folderPath)
    {
        // Menambahkan folder yang sesuai jika tidak ada
        $viewDirectory = "resources/views/{$folderPath}";
        $viewFileName = Str::snake($moduleName) . ".blade.php"; // Nama file lowercase
        $viewFilePath = "{$viewDirectory}/{$viewFileName}";

        // Membuat folder jika belum ada
        if (!File::exists($viewDirectory)) {
            File::makeDirectory($viewDirectory, 0755, true);
        }

        // Meng-copy isi default dari file master-content.blade.php
        $defaultContent = "";
        $masterContentPath = "resources/views/layouts/master-content.blade.php";
        if (File::exists($masterContentPath)) {
            $defaultContent = File::get($masterContentPath);
        } else {
            $defaultContent = "<!-- Default content for {$moduleName} -->";
        }

        // Menyimpan file view dengan konten default
        File::put($viewFilePath, $defaultContent);
        $this->info("View file created at {$viewFilePath}");
    }

    protected function generateJSFile($moduleName, $folderPath)
    {
        // Menambahkan folder yang sesuai jika tidak ada
        $jsDirectory = "resources/js/app/{$folderPath}";
        $jsFileName = Str::snake($moduleName) . ".js"; // Nama file lowercase
        $jsFilePath = "{$jsDirectory}/{$jsFileName}";

        // Pastikan direktori tujuan sudah ada
        if (!File::exists($jsDirectory)) {
            File::makeDirectory($jsDirectory, 0755, true);
        }

        // Konten file JavaScript
        $jsContent = <<<JS
            import Alpine from 'alpinejs'

            window.Alpine = Alpine;
            Alpine.data('dropdown', () => ({
                open: false,
                title: 'This is a dropdown',
                toggle() {
                    this.open = ! this.open
                }
            }));
            Alpine.start();
            JS;

        // Menulis file JavaScript
        File::put($jsFilePath, $jsContent);
        $this->info("JavaScript file created at {$jsFilePath}");
    }
}