<?php

namespace App\Http\Controllers;

use App\Services\EducationCatalogService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EducationController extends Controller
{
    public function __construct(
        private readonly EducationCatalogService $catalog
    ) {}

    public function index(Request $request): View
    {
        $initialQuery = trim((string) $request->query('q', ''));
        $initialCategory = trim((string) $request->query('kategori', 'semua'));

        $categories = $this->catalog->categories();
        $validCategoryIds = array_column($categories, 'id');
        if (! in_array($initialCategory, $validCategoryIds, true)) {
            $initialCategory = 'semua';
        }

        return view('pages.edukasi.index', [
            'categories' => $categories,
            'modules' => $this->catalog->modules(),
            'learningPath' => $this->catalog->learningPath(),
            'simulators' => $this->catalog->simulators(),
            'checklist' => $this->catalog->readinessChecklist(),
            'faqs' => $this->catalog->faqs(),
            'initialQuery' => $initialQuery,
            'initialCategory' => $initialCategory,
        ]);
    }

    public function show(string $slug): View
    {
        $module = $this->catalog->findModuleBySlug($slug);

        abort_if($module === null, 404);

        return view('pages.edukasi.show', [
            'module' => $module,
            'relatedModules' => $this->catalog->relatedModules(
                $module['slug'],
                $module['category'],
                3
            ),
        ]);
    }

    public function wargaIndex(Request $request): View
    {
        $initialQuery = trim((string) $request->query('q', ''));
        $initialCategory = trim((string) $request->query('kategori', 'semua'));

        $categories = $this->catalog->categories();
        $validCategoryIds = array_column($categories, 'id');
        if (! in_array($initialCategory, $validCategoryIds, true)) {
            $initialCategory = 'semua';
        }

        return view('pages.warga.edukasi', [
            'categories' => $categories,
            'modules' => $this->catalog->modules(),
            'initialQuery' => $initialQuery,
            'initialCategory' => $initialCategory,
        ]);
    }

    public function wargaShow(string $slug): View
    {
        $module = $this->catalog->findModuleBySlug($slug);

        abort_if($module === null, 404);

        return view('pages.warga.edukasi-show', [
            'module' => $module,
            'relatedModules' => $this->catalog->relatedModules(
                $module['slug'],
                $module['category'],
                3
            ),
        ]);
    }
}
