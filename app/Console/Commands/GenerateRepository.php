<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Str;

class GenerateRepository extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:repo {name} {methods?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new repository and interface';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $methodsInput = $this->argument('methods');

        // Memastikan nama repository berakhiran 'Repository'
        if (!Str::endsWith($name, 'Repository')) {
            $this->error('Repository name must end with "Repository".');
            return;
        }

        // Pisahkan nama folder dari nama Repository
        $folderName = Str::before($name, 'Repository');
        $interfaceName = "{$folderName}RepositoryInterface";

        // Buat folder untuk repository di dalam app/Repositories/
        $directory = app_path("Repositories/{$folderName}");
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        // Pisahkan methods berdasarkan koma
        $methods = $methodsInput ? explode(',', $methodsInput) : [];

        // Template untuk interface
        $interfaceContent = "<?php\n\nnamespace App\Repositories\\{$folderName};\n\ninterface {$interfaceName}\n{\n";
        foreach ($methods as $method) {
            $method = trim($method); // Hapus spasi di awal dan akhir
            $interfaceContent .= "    public function {$method}();\n";
        }
        $interfaceContent .= "}\n";

        // Template untuk repository
        $repositoryContent = "<?php\n\nnamespace App\Repositories\\{$folderName};\n\nuse App\Models\\{$folderName};\n\nclass {$name} implements {$interfaceName}\n{\n";
        foreach ($methods as $method) {
            $method = trim($method); // Hapus spasi di awal dan akhir
            $repositoryContent .= "    public function {$method}()\n    {\n        // Implement {$method} method\n    }\n\n";
        }
        $repositoryContent .= "}\n";

        // Buat file interface dan repository
        File::put("{$directory}/{$interfaceName}.php", $interfaceContent);
        File::put("{$directory}/{$name}.php", $repositoryContent);

        $this->info("{$name} and {$interfaceName} created successfully in {$directory}");
    }
}