<?php

namespace App\Console\Commands;

use App\Models\LoanRepaymentEntry;
use App\Models\NotificationLog;
use App\Services\NotificationDispatchService;
use Illuminate\Console\Command;

class SendEasyPaymentRemindersCommand extends Command
{
    protected $signature = 'winwin:send-ep-reminders';

    protected $description = 'Queue SMS/Email reminders for Easy Payment instalments due in 3 days or overdue by >= 7 days without duplicating alerts sent within 5 days.';

    public function handle(NotificationDispatchService $notifier): int
    {
        $dueIn3Days = now()->addDays(3)->toDateString();
        $overdueBy7Days = now()->subDays(7)->toDateString();

        $entries = LoanRepaymentEntry::query()
            ->whereIn('status', ['Pending', 'Partial'])
            ->whereHas('schedule', fn ($q) => $q->where('status', 'Active'))
            ->where(function ($q) use ($dueIn3Days, $overdueBy7Days): void {
                $q->whereDate('due_date', '=', $dueIn3Days)
                    ->orWhereDate('due_date', '<=', $overdueBy7Days);
            })
            ->with(['schedule.project', 'schedule.reservation', 'schedule.customer'])
            ->get();

        $queuedCount = 0;
        $processedSchedules = [];

        foreach ($entries as $entry) {
            $schedule = $entry->schedule;
            if (! $schedule || in_array($schedule->id, $processedSchedules, true)) {
                continue;
            }
            $processedSchedules[] = $schedule->id;

            $recentAlertExists = NotificationLog::query()
                ->where('event_type', 'ep_reminder')
                ->where('notifiable_type', $schedule::class)
                ->where('notifiable_id', $schedule->id)
                ->where('created_at', '>=', now()->subDays(5))
                ->exists();

            if ($recentAlertExists) {
                continue;
            }

            $customer = $schedule->customer;
            $reservation = $schedule->reservation;
            $name = $customer?->full_name ?? $reservation?->customer_name ?? 'Valued Customer';
            $phone = $customer?->phone_primary ?? $reservation?->customer_phone;
            $email = $customer?->email ?? $reservation?->customer_email;
            $amount = number_format((float) $entry->scheduled_rental, 2);
            $dueDate = $entry->due_date?->format('d M Y') ?? '';

            $placeholders = [
                'customer_name' => $name,
                'amount' => $amount,
                'due_date' => $dueDate,
                'project_name' => $schedule->project?->name ?? 'Win Win Land Project',
                'lot_no' => $schedule->loan_number ?? '',
                'balance' => number_format((float) $schedule->outstanding_balance, 2),
            ];

            $smsLog = $notifier->sendSmsFromTemplate(
                eventType: 'ep_reminder',
                templateKey: 'sms_template_ep_reminder',
                defaultTemplate: 'Dear {customer_name}, your Easy Payment instalment of Rs. {amount} ({lot_no}) is due on {due_date}. Balance: Rs. {balance}. - Win Win Solutions',
                recipientPhone: $phone,
                recipientName: $name,
                placeholders: $placeholders,
                notifiable: $schedule,
                toggleKey: 'notify_on_ep_reminder'
            );

            if ($smsLog) {
                $queuedCount++;
            } elseif ($email && app(\App\Services\SystemSettingsService::class)->getBool('notify_on_ep_reminder', true)) {
                $notifier->dispatch(
                    'email',
                    'ep_reminder',
                    $email,
                    $name,
                    "Easy Payment Reminder - {$schedule->loan_number}",
                    $notifier->renderTemplate('Dear {customer_name}, your instalment of Rs. {amount} is due on {due_date}. Balance: Rs. {balance}.', $placeholders),
                    $schedule
                );
                $queuedCount++;
            }
        }

        $this->info("Queued {$queuedCount} EP reminder notification(s).");

        return self::SUCCESS;
    }
}
