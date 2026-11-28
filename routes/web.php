<?php

use App\Models\Document;
use App\Models\Nadu;
use App\Services\SithasiService;
use App\Support\CompanyContext;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->get('/test-sithasi/{id}', function ($id) {
    abort_unless(auth()->user()?->role !== 'statement_typing', 404);

    app(CompanyContext::class)->resolve(request());

    $case = Nadu::findOrFail($id);

    $document = app(SithasiService::class)->generate($case);

    return response()->download(
        storage_path('app/'.$document->file_path),
        $document->file_name,
    );
});

Route::middleware('auth')->get('/documents/{documentId}/download', function (string $documentId) {
    $company = app(CompanyContext::class)->resolve(request());

    abort_unless(
        auth()->user()?->role !== 'statement_typing'
            || (string) $company->getKey() === (string) session('statement_company_id'),
        403,
    );

    $document = Document::query()
        ->where('company_id', $company->getKey())
        ->findOrFail($documentId);

    return response()->download(
        storage_path('app/'.$document->file_path),
        $document->file_name,
    );
})->name('documents.download');
