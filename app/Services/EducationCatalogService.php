<?php

namespace App\Services;

class EducationCatalogService
{

    public function categories(): array
    {
        return config('education.categories', []);
    }

    public function modules(): array
    {
        return config('education.modules', []);
    }

    public function findModuleBySlug(string $slug): ?array
    {
        $normalized = trim($slug);

        foreach ($this->modules() as $module) {
            if (($module['slug'] ?? '') === $normalized) {
                return $module;
            }
        }

        return null;
    }

    public function relatedModules(string $currentSlug, string $category, int $limit = 3): array
    {
        $sameCategory = [];
        $others = [];

        foreach ($this->modules() as $module) {
            if (($module['slug'] ?? '') === $currentSlug) {
                continue;
            }
            if (($module['category'] ?? '') === $category) {
                $sameCategory[] = $module;
            } else {
                $others[] = $module;
            }
        }

        return array_slice(array_merge($sameCategory, $others), 0, $limit);
    }

    public function learningPath(): array
    {
        return config('education.learning_path', []);
    }

    public function simulators(): array
    {
        return config('education.simulators', []);
    }

    public function readinessChecklist(): array
    {
        return config('education.readiness_checklist', []);
    }

    public function faqs(): array
    {
        return config('education.faqs', []);
    }
}
