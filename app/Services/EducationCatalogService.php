<?php

namespace App\Services;

class EducationCatalogService
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function categories(): array
    {
        return config('education.categories', []);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function modules(): array
    {
        return config('education.modules', []);
    }

    /**
     * @return array<string, mixed>|null
     */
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

    /**
     * @return array<int, array<string, mixed>>
     */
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

    /**
     * @return array<int, array<string, mixed>>
     */
    public function learningPath(): array
    {
        return config('education.learning_path', []);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function simulators(): array
    {
        return config('education.simulators', []);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function readinessChecklist(): array
    {
        return config('education.readiness_checklist', []);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function faqs(): array
    {
        return config('education.faqs', []);
    }
}
