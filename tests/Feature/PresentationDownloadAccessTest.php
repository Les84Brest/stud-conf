<?php

namespace Tests\Feature;

use App\Models\Conference;
use App\Models\Event;
use App\Models\Presentation;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PresentationDownloadAccessTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_admin_can_download_presentation(): void
    {
        $presentation = $this->createPresentation();

        $response = $this->actingAs(User::factory()->admin()->create())
            ->get('/presentations/' . $presentation->id . '/download');

        $response->assertOk();
    }

    public function test_expert_can_download_presentation(): void
    {
        $presentation = $this->createPresentation();

        $response = $this->actingAs(User::factory()->expert()->create())
            ->get('/presentations/' . $presentation->id . '/download');

        $response->assertOk();
    }

    public function test_observer_cannot_download_presentation(): void
    {
        $presentation = $this->createPresentation();

        $response = $this->actingAs(User::factory()->observer()->create())
            ->get('/presentations/' . $presentation->id . '/download');

        $response->assertForbidden();
    }

    protected function createPresentation(): Presentation
    {
        $conference = Conference::create([
            'title' => 'Тестовая конференция',
            'slug' => 'test-conference',
        ]);

        $event = Event::create([
            'conference_id' => $conference->id,
            'title' => 'Тестовое событие',
            'slug' => 'test-event',
            'type' => Event::TYPE_SECTION,
        ]);

        $path = 'presentations/test.pdf';
        Storage::disk('public')->put($path, 'file-content');

        return Presentation::create([
            'event_id' => $event->id,
            'title' => 'Тестовый доклад',
            'abstract' => 'Описание',
            'status' => Presentation::STATUS_SUBMITTED,
            'file_path' => $path,
            'submitted_at' => now(),
        ]);
    }
}
