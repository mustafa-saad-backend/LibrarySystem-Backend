<?php

namespace App\Console\Commands;

use App\Models\OrderItem;
use App\Notifications\ReturnReminderNotification;
use Illuminate\Console\Command;

class SendReturnRemindersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-return-reminders-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'send-return-reminders-command';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // جلب الكتب التي حالتها 'sent' (مع المستعير) وموعد إرجاعها غداً (باقي يوم واحد)
        $items = OrderItem::with(['order.user'])
            ->whereDate('return_date', now()->addDay()->toDateString())
            ->whereHas('order', function ($query) {
                $query->where('status', 'sent');
            })
            ->get();

        foreach ($items as $item) {
            if ($item->order && $item->order->user) {
                $item->order->user->notify(new ReturnReminderNotification($item));
            }
        }

        $this->info(__('app.notification_return_reminder', ['count' => $items->count()]));
    }
}
