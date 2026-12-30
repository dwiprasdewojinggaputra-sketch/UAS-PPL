<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Course;
use Livewire\Component;
use Livewire\WithPagination;

class CourseCatalog extends Component
{
    use WithPagination;

    public string $search = '';
    public string $selectedCategory = '';
    public string $selectedLevel = '';
    public string $priceFilter = '';
    public string $sortBy = 'terbaru';

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedCategory' => ['except' => ''],
        'selectedLevel' => ['except' => ''],
        'priceFilter' => ['except' => ''],
        'sortBy' => ['except' => 'terbaru'],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedCategory(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedLevel(): void
    {
        $this->resetPage();
    }

    public function updatingPriceFilter(): void
    {
        $this->resetPage();
    }

    public function updatingSortBy(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'selectedCategory', 'selectedLevel', 'priceFilter', 'sortBy']);
        $this->resetPage();
    }

    public function render()
    {
        $query = Course::query()
            ->with(['category', 'teacher'])
            ->where('is_published', true);

        if (!empty($this->search)) {
            $search = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', $search)
                  ->orWhere('short_description', 'like', $search)
                  ->orWhereHas('teacher', function ($tQuery) use ($search) {
                      $tQuery->where('name', 'like', $search);
                  });
            });
        }

        if (!empty($this->selectedCategory)) {
            $query->where('category_id', $this->selectedCategory);
        }

        if (!empty($this->selectedLevel)) {
            $query->where('level', $this->selectedLevel);
        }

        if ($this->priceFilter === 'gratis') {
            $query->where('price', 0);
        } elseif ($this->priceFilter === 'berbayar') {
            $query->where('price', '>', 0);
        }

        switch ($this->sortBy) {
            case 'terpopuler':
                $query->orderByDesc('is_popular')->orderByDesc('id');
                break;
            case 'harga-terendah':
                $query->orderBy('price', 'asc');
                break;
            case 'harga-tertinggi':
                $query->orderByDesc('price');
                break;
            case 'terbaru':
            default:
                $query->latest();
                break;
        }

        $courses = $query->paginate(9);
        $categories = Category::withCount('courses')->get();

        return view('livewire.course-catalog', [
            'courses' => $courses,
            'categories' => $categories,
        ]);
    }
}
