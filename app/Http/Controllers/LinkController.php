<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Models\Donor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LinkController extends Controller
{
    // Показываем список всех ссылок с фильтрами
    public function index(Request $request)
    {
        $query = Link::query()->latest(); // Сортируем по новым сначала

        // Фильтр по типу rel (follow, nofollow, etc)
        if ($request->filled('rel')) {
            $query->where('rel', $request->string('rel'));
        }

        // Фильтр только подозрительные ссылки
        if ($request->boolean('suspicious_only')) {
            $query->where('is_suspicious', true);
        }

        // Поиск по анкору или URL
        if ($request->filled('q')) {
            $searchTerm = '%' . $request->string('q') . '%';
            $query->where(function($whereQuery) use ($searchTerm) {
                $whereQuery->where('anchor', 'like', $searchTerm)
                          ->orWhere('target_url', 'like', $searchTerm)
                          ->orWhere('donor_url', 'like', $searchTerm);
            });
        }

        return $query->paginate(15);
    }

    // Добавляем новую ссылку в базу
public function store(Request $request)
{
    try {
        // Простая валидация вместо сложной
        $data = $request->validate([
            'donor_domain' => 'required|string',
            'donor_url' => 'required|url', 
            'target_url' => 'required|url',
            'anchor' => 'required|string',
            'rel' => 'required|in:follow,nofollow,sponsored,ugc'
        ]);

        // Создаём донора
        $donor = Donor::firstOrCreate(
            ['domain' => strtolower($data['donor_domain'])],
            ['title' => $data['donor_domain']]
        );

        // Создаём ссылку
        $link = $donor->links()->create([
            'donor_url' => $data['donor_url'],
            'target_url' => $data['target_url'],
            'anchor' => $data['anchor'],
            'rel' => $data['rel'],
            'is_suspicious' => false, // временно отключим проверку
            'note' => 'test'
        ]);

        return response()->json([
            'success' => true,
            'link' => $link
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
}

    // Наш детектор подозрительных ссылок!
    protected function checkSuspicious(string $anchor, string $rel): bool
    {
        $anchorLower = Str::lower($anchor);
        $commercialWords = ['купить', 'заказать', 'дёшево', 'цена', 'стоимость'];
        
        // Проверяем, содержит ли анкор коммерческие слова
        $hasCommercial = collect($commercialWords)
            ->contains(fn($word) => Str::contains($anchorLower, $word));

        // Ссылка подозрительная, если есть коммерческие слова И rel="follow"
        return $hasCommercial && $rel === 'follow';
    }
}