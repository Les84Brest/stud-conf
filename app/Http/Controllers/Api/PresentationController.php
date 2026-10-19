<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Presentation;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PresentationController extends Controller
{
    use AuthorizesRequests;

    /**
     * Список докладов для мероприятия с оценками текущего эксперта.
     */
    public function byEvent(Request $request, Event $event): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Не авторизован'], 401);
        }

        // Проверка доступа эксперта к мероприятию
        if ($user->isExpert() && !$event->experts()->where('users.id', $user->id)->exists()) {
            return response()->json(['message' => 'Доступ запрещён'], 403);
        }

        $canEdit = $user->isAdmin() || $event->canBeAssessedBy($user);

        $presentations = Presentation::query()
            ->where('event_id', $event->id)
            ->withCount('assessments')
            ->withAvg('assessments', 'total_score')
            ->with([
                // Оценка текущего эксперта (если есть)
                'assessments' => function ($q) use ($user) {
                    $q->where('expert_id', $user->id);
                },
            ])
            ->orderBy('title')
            ->get()
            ->map(function ($presentation) use ($user, $canEdit) {
                $myAssessment = $presentation->assessments->first();

                return [
                    'id' => $presentation->id,
                    'title' => $presentation->title,
                    'abstract' => $presentation->abstract,
                    'status' => $presentation->status,
                    'submitted_at' => $presentation->submitted_at,
                    'authors' => $presentation->authors,
                    'supervisors' => $presentation->supervisors,
                    'assessments_count' => $presentation->assessments_count,
                    'assessments_avg' => $presentation->assessments_avg
                        ? round((float) $presentation->assessments_avg, 2)
                        : null,
                    'my_assessment' => $myAssessment ? [
                        'id' => $myAssessment->id,
                        'total_score' => $myAssessment->total_score,
                        'criteria_values' => $myAssessment->criteria_values,
                        'comment' => $myAssessment->comment,
                        'saved_at' => $myAssessment->saved_at,
                    ] : null,
                    'can_edit' => $canEdit,
                ];
            });

        return response()->json([
            'data' => $presentations,
            'meta' => [
                'event_is_enabled' => $event->is_enabled, 
                'can_edit' => $canEdit, 
            ],
        ]);
    }

public function show(Request $request, Presentation $presentation): JsonResponse
{
    $user = $request->user();

    $presentation->load([
        'event:id,title,max_score,conference_id,is_enabled',
        'event.criteria' => function ($q) {
            $q->where('is_active', true)->orderBy('sort_order');
        },
    ]);

    // Проверка доступа эксперта к мероприятию
    if ($user->isExpert() && !$presentation->event->experts()->where('users.id', $user->id)->exists()) {
        return response()->json(['message' => 'Доступ запрещён'], 403);
    }

    $myAssessment = $presentation->assessments()
        ->where('expert_id', $user->id)
        ->first();
    
    $canEdit = $user->isAdmin() || $presentation->event->canBeAssessedBy($user);

    return response()->json([
        'data' => [
            'id' => $presentation->id,
            'title' => $presentation->title,
            'abstract' => $presentation->abstract,
            'is_enabled' => $presentation->event->is_enabled,
            'status' => $presentation->status,
            'file_path' => $presentation->file_path,
            'video_link' => $presentation->video_link,
            'submitted_at' => $presentation->submitted_at,
            'event' => [
                'id' => $presentation->event->id,
                'title' => $presentation->event->title,
                'max_score' => $presentation->event->max_score,
                'criteria' => $presentation->event->criteria->map(fn ($c) => [
                    'id' => $c->id,
                    'key' => $c->key,
                    'name' => $c->name,
                    'max_value' => $c->pivot->max_value_override ?? $c->max_value,
                    'description' => $c->description,
                    'sort_order' => $c->sort_order,
                ]),
            ],
            'authors' => $presentation->authors,
            'supervisors' => $presentation->supervisors,
            'can_edit' => $canEdit,
            'my_assessment' => $myAssessment ? [
                'id' => $myAssessment->id,
                'total_score' => $myAssessment->total_score,
                'criteria_values' => $myAssessment->criteria_values,
                'comment' => $myAssessment->comment,
                'saved_at' => $myAssessment->saved_at,
            ] : null,
        ],
    ]);
}

public function download(Presentation $presentation)
{
    if (auth()->guest()) {
        abort(403, 'Доступ запрещён. Требуется авторизация.');
    }

    $this->authorize('download', $presentation);

    if (empty($presentation->file_path)) {
        abort(404);
    }

    $path = $presentation->file_path;

    abort_unless(Storage::disk('local')->exists($path), 404);

    return Storage::disk('local')->download($path, basename($path));
}
}