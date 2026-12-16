<?php

namespace App\Http\Controllers;

use App\Models\AiRecommendation;
use App\Models\Outfit;
use App\Services\AiStylistService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class StylistController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $itemCount = $user->clothingItems()->count();
        $bodyProfile = $user->bodyProfile;

        return view('user.stylist.index', compact('itemCount', 'bodyProfile'));
    }

    public function generate(Request $request, AiStylistService $aiService)
    {
        $validated = $request->validate([
            'occasion' => ['required', 'string', 'max:100'],
            'style' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:255'],
            'use_body_profile' => ['nullable', 'boolean'],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $wardrobeItems = $user->clothingItems()->with('category')->get();

        if ($wardrobeItems->count() < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Minimal kamu harus memiliki 2 item pakaian di lemari sebelum menggunakan AI Stylist.',
            ], 422);
        }

        $bodyProfile = $request->boolean('use_body_profile') ? $user->bodyProfile : null;

        try {
            $aiResult = $aiService->generateOutfits(
                $wardrobeItems,
                $validated['occasion'],
                $validated['style'],
                $validated['notes'] ?? null,
                $bodyProfile
            );

            // Simpan ke database dalam satu transaksi aman
            $recommendation = DB::transaction(function () use ($user, $validated, $aiResult) {
                $rec = AiRecommendation::create([
                    'user_id' => $user->id,
                    'occasion' => $validated['occasion'],
                    'style' => $validated['style'],
                    'weather_or_notes' => $validated['notes'] ?? null,
                    'body_context_snapshot' => $aiResult['body_context_snapshot'],
                    'ai_model_used' => $aiResult['model_used'],
                ]);

                foreach ($aiResult['outfits'] as $outfitData) {
                    $outfit = $rec->outfits()->create([
                        'title' => $outfitData['title'],
                        'styling_reason' => $outfitData['styling_reason'],
                        'color_harmony_notes' => $outfitData['color_harmony_notes'],
                        'proportion_notes' => $outfitData['proportion_notes'],
                    ]);

                    foreach ($outfitData['items'] as $itemPivot) {
                        $outfit->items()->attach($itemPivot['id'], [
                            'role_in_outfit' => $itemPivot['role'],
                        ]);
                    }
                }

                return $rec->load(['outfits.items.category']);
            });

            return response()->json([
                'success' => true,
                'message' => 'Rekomendasi outfit berhasil diracik oleh AI!',
                'data' => $recommendation,
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function history()
    {
        /** @var User $user */
        $user = Auth::user();

        $recommendations = $user
            ->aiRecommendations()
            ->with(['outfits.items.category'])
            ->latest()
            ->get();

        return view('user.stylist.history', compact('recommendations'));
    }

    public function toggleFavorite(Outfit $outfit)
    {
        if ($outfit->recommendation->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $outfit->update([
            'is_favorite' => !$outfit->is_favorite,
        ]);

        return response()->json([
            'success' => true,
            'is_favorite' => $outfit->is_favorite,
        ]);
    }

    public function destroyHistory(AiRecommendation $recommendation)
    {
        if ($recommendation->user_id !== Auth::id()) {
            abort(403);
        }

        $recommendation->delete();

        return back()->with('success', 'Riwayat rekomendasi berhasil dihapus.');
    }
}
