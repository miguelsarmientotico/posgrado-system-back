<?php

namespace App\Services\UtilsService;

use App\Http\Data\AdmissionProcessData;
use App\Models\AdmissionProcess;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

class FileConverterService
{
    public function __construct(
    )
    {}

    public function generateFileLatex(string $data) {
        $filename = (string)Str::uuid7();
        $tempFileName = 'temp/' . $filename;
        $texFileName = $tempFileName.'.tex';
        Storage::disk('public')->put($texFileName, $data);
        $pdfFileName = $tempFileName.'.pdf';
        $tempBasename = pathinfo($tempFileName, PATHINFO_FILENAME);
        $tempDir = storage_path('app/public/temp/');
        $command = "latexmk -pdf -f -jobname={$tempBasename} -output-directory={$tempDir} {$filename}.tex";
        Log::info('Executing LaTeX command', ['command' => $command]);
        $process = Process::fromShellCommandline($command);
        $process->setTimeout(300); // 5 minutos timeout
        $process->run();
        dd($filename);
        if (!$process->isSuccessful()) {
            $errorOutput = $process->getErrorOutput();
            Log::error('LaTeX compilation failed', [
                'error' => $errorOutput,
                'exit_code' => $process->getExitCode()
            ]);

            throw new ProcessFailedException($process);
        }

        // Verificar que el PDF fue creado
        if (!file_exists($pdfFileName)) {
            throw new \Exception('PDF file was not generated');
        }

        Log::info('PDF generated successfully', ['file' => $pdfFileName]);
        dd('fasd');
        return $pdfFileName;
    }

}
