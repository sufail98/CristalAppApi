<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;

class DiaryCreated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $diaryId;
    public string $diaryTitle;
    public int $standardId;
    public int $divisionId;

    /**
     * Create a new event instance.
     */
    public function __construct(
        int $diaryId,
        string $diaryTitle,
        int $standardId,
        int $divisionId
    ) {
        $this->diaryId = $diaryId;
        $this->diaryTitle = $diaryTitle;
        $this->standardId = $standardId;
        $this->divisionId = $divisionId;

        // ✅ Debug log (remove later if not needed)
        \Log::info('✅ DiaryCreated Event Triggered', [
            'diaryId' => $diaryId,
            'channel' => "class-room.$standardId.$divisionId"
        ]);
    }

    /**
     * Channel the event should broadcast on.
     */
    public function broadcastOn(): Channel
    {
        return new Channel(
            'class-room.' . $this->standardId . '.' . $this->divisionId
        );
    }

    /**
     * Custom event name.
     */
    public function broadcastAs(): string
    {
        return 'new-diary';
    }

    /**
     * Data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'diaryId'     => $this->diaryId,
            'diaryTitle'  => $this->diaryTitle,
            'standardId'  => $this->standardId,
            'divisionId'  => $this->divisionId,
        ];
    }
}
