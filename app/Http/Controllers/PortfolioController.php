<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PortfolioController extends Controller
{
    public function showCv(Request $request): View
    {
        $locale = $request->query('lang', 'sr');
        abort_unless(in_array($locale, ['sr', 'en'], true), 404);
        App::setLocale($locale);

        return view('cv', [
            'locale' => $locale,
            'cvVersion' => hash_file('sha256', resource_path('documents/cv.pdf')),
        ]);
    }

    public function previewCv(): BinaryFileResponse
    {
        return response()->file(resource_path('documents/cv.pdf'), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Sinisa-Glavas-CV.pdf"',
        ]);
    }

    public function downloadCv(): BinaryFileResponse
    {
        return response()->download(resource_path('documents/cv.pdf'), 'Sinisa-Glavas-CV.pdf');
    }

    public function __invoke(string $locale = 'sr'): View
    {
        App::setLocale($locale);

        return view('portfolio', ['locale' => $locale]);
    }
}
