<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FaqController extends Controller
{
    /**
     * Daftar seluruh kategori kendala (KF-07 & KN-06).
     */
    public function categories(Request $request): JsonResponse
    {
        $locale = app()->getLocale();

        $categories = TicketCategory::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get()
            ->map(fn (TicketCategory $c) => $c->toLocalizedArray($locale));

        return response()->json([
            'success' => true,
            'requirement_trace' => ['KF-05', 'KF-07', 'KN-06'],
            'data' => $categories,
        ]);
    }

    /**
     * Daftar artikel basis pengetahuan FAQ (KF-05, KN-03, KN-06).
     */
    public function index(Request $request): JsonResponse
    {
        $locale = app()->getLocale();

        $query = Faq::query()
            ->with('category')
            ->where('is_published', true)
            ->orderBy('id');

        if ($categoryId = $request->query('category_id')) {
            $query->where('ticket_category_id', $categoryId);
        }

        if ($search = trim((string) $request->query('q', ''))) {
            $lower = mb_strtolower($search);
            $query->where(function ($q) use ($lower) {
                $q->whereRaw('LOWER(question_id) LIKE ?', ["%{$lower}%"])
                    ->orWhereRaw('LOWER(question_en) LIKE ?', ["%{$lower}%"])
                    ->orWhereRaw('LOWER(answer_id) LIKE ?', ["%{$lower}%"])
                    ->orWhereRaw('LOWER(answer_en) LIKE ?', ["%{$lower}%"]);
            });
        }

        $faqs = $query->get()->map(fn (Faq $f) => $f->toLocalizedArray($locale));

        return response()->json([
            'success' => true,
            'requirement_trace' => ['KF-05', 'KN-03', 'KN-06'],
            'data' => $faqs,
        ]);
    }

    public function show(Request $request, string $slugOrId): JsonResponse
    {
        $locale = app()->getLocale();

        $faq = Faq::query()
            ->with('category')
            ->where('slug', $slugOrId)
            ->orWhere('id', is_numeric($slugOrId) ? (int) $slugOrId : -1)
            ->firstOrFail();

        $faq->increment('view_count');

        return response()->json([
            'success' => true,
            'data' => $faq->toLocalizedArray($locale),
        ]);
    }

    /**
     * Tabel 2.23: Mengelola FAQ (Diizinkan untuk Petugas L1 [Terbatas] dan Admin L2 [Penuh]).
     */
    public function store(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $locale = app()->getLocale();

        $validated = $request->validate([
            'ticket_category_id' => ['nullable', 'integer', 'exists:ticket_categories,id'],
            'question_id' => ['required', 'string', 'max:255'],
            'question_en' => ['required', 'string', 'max:255'],
            'answer_id' => ['required', 'string'],
            'answer_en' => ['required', 'string'],
            'steps_id' => ['nullable', 'array'],
            'steps_en' => ['nullable', 'array'],
            'keywords_id' => ['required', 'array', 'min:1'],
            'keywords_en' => ['required', 'array', 'min:1'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $slugBase = Str::slug($validated['question_id']);
        $slug = $slugBase.'-'.Str::lower(Str::random(4));

        $faq = Faq::query()->create(array_merge($validated, [
            'slug' => $slug,
            'created_by' => $user->id,
            'is_published' => $validated['is_published'] ?? true,
        ]));

        return response()->json([
            'success' => true,
            'requirement_trace' => ['KF-05', 'KN-03', 'KN-06', 'Tabel-2.23'],
            'message' => $locale === 'en' ? 'FAQ created successfully.' : 'Artikel FAQ berhasil ditambahkan.',
            'data' => $faq->load('category')->toLocalizedArray($locale),
        ], 201);
    }

    /**
     * Tabel 2.23: Mengubah artikel FAQ (Diizinkan untuk Petugas L1 dan Admin L2).
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $locale = app()->getLocale();
        $faq = Faq::query()->findOrFail($id);

        $validated = $request->validate([
            'ticket_category_id' => ['nullable', 'integer', 'exists:ticket_categories,id'],
            'question_id' => ['sometimes', 'required', 'string', 'max:255'],
            'question_en' => ['sometimes', 'required', 'string', 'max:255'],
            'answer_id' => ['sometimes', 'required', 'string'],
            'answer_en' => ['sometimes', 'required', 'string'],
            'steps_id' => ['nullable', 'array'],
            'steps_en' => ['nullable', 'array'],
            'keywords_id' => ['sometimes', 'required', 'array', 'min:1'],
            'keywords_en' => ['sometimes', 'required', 'array', 'min:1'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $faq->update($validated);

        return response()->json([
            'success' => true,
            'message' => $locale === 'en' ? 'FAQ updated successfully.' : 'Artikel FAQ berhasil diperbarui.',
            'data' => $faq->fresh('category')->toLocalizedArray($locale),
        ]);
    }

    /**
     * Tabel 2.23: Menghapus artikel FAQ (Khusus Admin L2 karena Petugas L1 bersifat Terbatas).
     */
    public function destroy(int $id): JsonResponse
    {
        $faq = Faq::query()->findOrFail($id);
        $faq->delete();

        return response()->json([
            'success' => true,
            'message' => app()->getLocale() === 'en' ? 'FAQ deleted.' : 'Artikel FAQ berhasil dihapus.',
        ]);
    }

    /**
     * Tabel 2.23: Menambah/mengubah kategori tiket (Khusus Admin L2).
     */
    public function storeCategory(Request $request): JsonResponse
    {
        $locale = app()->getLocale();

        $validated = $request->validate([
            'name_id' => ['required', 'string', 'max:150'],
            'name_en' => ['required', 'string', 'max:150'],
            'description_id' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'default_priority' => ['required', 'string', 'in:urgent,high,medium,low'],
            'keywords_id' => ['required', 'array', 'min:1'],
            'keywords_en' => ['required', 'array', 'min:1'],
            'sla_first_response_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
        ]);

        $category = TicketCategory::query()->create(array_merge($validated, [
            'slug' => Str::slug($validated['name_id']),
            'is_active' => true,
        ]));

        return response()->json([
            'success' => true,
            'data' => $category->toLocalizedArray($locale),
        ], 201);
    }
}

