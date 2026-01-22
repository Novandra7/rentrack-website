<?php

namespace App\Listeners;

use App\Events\NewNotificationEvent;
use App\Models\NotificationLogs;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\AndroidConfig;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\MessageData;
use Kreait\Firebase\Messaging\Notification;

class SendFCMNotification
{
    /**
     * Create the event listener.
     */
    public function __construct() {}

    /**
     * Handle the event.
     */

    public function handle(NewNotificationEvent $event)
    {
        DB::beginTransaction();
        try {
            $notification = NotificationLogs::create([
                'title'   => $event->title,
                'body'    => $event->body,
                'sent_at' => now()->timezone('Asia/Makassar'),
                'payload' => ['rentalId' => $event->rentalId]
            ]);

            $factory = (new Factory)->withServiceAccount(storage_path('app/firebase/rentrack-a321d-firebase-adminsdk-fbsvc-1d3e002633.json'));
            $messaging = $factory->createMessaging();

            $androidConfig = AndroidConfig::new()->withMessagePriority('high');

            $messageData = MessageData::fromArray([
                'id'      => (string) $notification->id,
                'title'   => $event->title,
                'body'    => $event->body,
                'sent_at' => now()->timezone('Asia/Makassar')->toDateTimeString(),
                'payload' => json_encode(['rentalId' => $event->rentalId]),
            ]);

            $message = CloudMessage::new()
                ->withData($messageData)
                ->withAndroidConfig($androidConfig);

            $report = $messaging->sendMulticast($message, $event->fcmToken);

            DB::commit();

            return response()->json([
                'success'        => true,
                'message'        => 'Notifikasi berhasil dikirim',
                'success_count'  => $report->successes()->count(),
                'failure_count'  => $report->failures()->count(),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
