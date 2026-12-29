<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

/**
 * An in-app (database) notice telling an admin that something happened. The
 * payload holds raw keys so the text is translated in the reader's language.
 */
class AdminEventNotification extends Notification
{
    /**
     * @param  array{category: string, event: string, subject: string, name: string, actor: string, url: ?string, record_id?: int, missing?: list<string>, counts?: array<string, int>}  $payload
     */
    public function __construct(public readonly array $payload) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return $this->payload;
    }

    /**
     * Headline for a stored payload, e.g. "Product created: Coffee".
     *
     * @param  array<string, mixed>  $data
     */
    public static function title(array $data): string
    {
        if ($data['subject'] === 'data_check') {
            return __('completeness.summary', ['count' => $data['name']]);
        }

        $name = $data['subject'] === 'report'
            ? __('notifications.reports.'.$data['name'])
            : $data['name'];

        return __('notifications.events.'.$data['event'], [
            'subject' => __('notifications.subjects.'.$data['subject']),
        ]).': '.$name;
    }
}
