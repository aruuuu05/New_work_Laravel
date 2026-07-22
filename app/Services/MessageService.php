<?php

namespace App\Services;

use App\Models\Message;
use App\Models\User;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class MessageService
{
    public function __construct(
        private ChannelService $channels
    ) {
    }

    public function create(User $user, array $data): Message
    {
        $channel = $this->channels->accessible(
            $user,
            $data['channel_id']
        );

        $message = $channel->messages()->create([
            'sender_id' => (string) $user->id,
            'body' => $data['body'],
            'attachment' => $data['attachment'] ?? null,
        ]);

        return $message;
    }

    public function read(User $user, array $data): mixed
    {
        $result = null;

        if (!empty($data['id'])) {
            $message = Message::findOrFail($data['id']);

            $this->channels->accessible(
                $user,
                (string) $message->channel_id
            );

            $result = $message->load('sender');
        } else {
            $this->channels->accessible(
                $user,
                $data['channel_id']
            );

            $result = Message::where(
                'channel_id',
                $data['channel_id']
            )
                ->with('sender')
                ->latest()
                ->limit($data['limit'] ?? 50)
                ->get()
                ->reverse()
                ->values();
        }

        return $result;
    }

    public function update(User $user, array $data): Message
    {
        $message = $this->owned(
            $user,
            $data['id']
        );

        $message->update([
            'body' => $data['body'],
        ]);

        return $message->fresh();
    }

    public function delete(User $user, string $id): void
    {
        $message = $this->owned(
            $user,
            $id
        );

        $message->delete();
    }

    private function owned(User $user, string $id): Message
    {
        $message = Message::findOrFail($id);

        $this->channels->accessible(
            $user,
            (string) $message->channel_id
        );

        if ((string) $message->sender_id !== (string) $user->id) {
            throw new AccessDeniedHttpException(
                'Only the sender can modify this message.'
            );
        }

        return $message;
    }
}