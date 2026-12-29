<?php

namespace App\Services;

use App\Enums\NotificationType;
use App\Models\User;
use App\Notifications\AdminEventNotification;
use Illuminate\Support\Facades\Notification;

/**
 * Sends the admin notifications, honouring the per-type switches in Settings.
 */
class AdminNotifier
{
    /** Roles that receive admin notifications. */
    public const ROLES = ['Super Admin', 'Admin'];

    public function isEnabled(NotificationType $type): bool
    {
        $enabled = settings()->notification_types;

        return $enabled === null || in_array($type->value, $enabled, true);
    }

    /**
     * Notify every active admin that the signed-in user did something. Changes
     * made without a user (seeders, console commands) are not announced.
     */
    public function notify(
        NotificationType $type,
        string $event,
        string $subject,
        string $name,
        ?string $url = null,
        array $extra = [],
    ): void {
        $actor = auth()->user();

        if (! $actor instanceof User || ! $this->isEnabled($type)) {
            return;
        }

        $this->send($type, [
            'event' => $event,
            'subject' => $subject,
            'name' => $name,
            'actor' => $actor->name,
            'url' => $url,
        ] + $extra);
    }

    /**
     * Notify the admins even when nobody is signed in (shell and scheduled
     * work). The signed-in user is named as the actor when there is one.
     *
     * @param  array<string, mixed>  $payload
     */
    public function broadcast(NotificationType $type, array $payload): void
    {
        if ($this->isEnabled($type)) {
            $this->send($type, $payload + ['actor' => auth()->user()->name ?? __('completeness.system')]);
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function send(NotificationType $type, array $payload): void
    {
        $admins = User::isActive()
            ->whereHas('roles', fn ($query) => $query->whereIn('name', self::ROLES))
            ->get();

        Notification::send($admins, new AdminEventNotification(['category' => $type->value] + $payload));
    }

    /**
     * Announce that a report was generated.
     *
     * @param  string  $report  The report's route name without ".index".
     */
    public function reportGenerated(string $report): void
    {
        $this->notify(
            NotificationType::Reports,
            'generated',
            'report',
            $report,
            route($report.'.index', absolute: false),
        );
    }
}
