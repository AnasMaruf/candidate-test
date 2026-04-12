<?php

namespace App\Contracts\Services;

use App\Models\Supplier;
use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

interface LayupImportExportServiceInterface
{
    public function export(Supplier $supplier): BinaryFileResponse;

    public function importTemplate(): BinaryFileResponse;

    public function import(Supplier $supplier, UploadedFile $file, string $strategy, bool $dryRun = false): array;

    public function completePendingImport(Supplier $supplier, string $pendingImportId, array|string $conflictResolutions): array;
}
