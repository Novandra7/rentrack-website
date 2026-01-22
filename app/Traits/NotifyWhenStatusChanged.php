<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Event;
use App\Models\User;
use App\Models\UserNotification;
use App\Events\PushNotification;

trait NotifyWhenStatusChanged
{
    public static function bootNotifyWhenStatusChanged()
    {
        static::created(function (Model $model) {
            $model->checkAndDispatchNotification($model);
        });

        static::updated(function (Model $model) {
            // if ($model->isDirty('status')) {
            //     $model->checkAndDispatchNotification($model);
            // }
            $model->checkAndDispatchNotification($model);
        });
    }

    protected function checkAndDispatchNotification($model)
    {
        $rules = (object) [
            'ms_fuel_type' => [
                (object) [
                    'status' => config('constants.FUEL_DRAFT'),
                    'message' => 'Data Berstatus Draft',
                    'channel' => 'push-notification',
                    'notifyTo' => fn() => User::role('superadmin')
                ],
                (object) [
                    'status' => config('constants.FUEL_SUBMIT'),
                    'message' => 'Data Berstatus Submit',
                    'channel' => 'push-notification',
                    'notifyTo' => fn() => User::role('superadmin')
                ],
                (object) [
                    'status' => config('constants.FUEL_APPROVE'),
                    'message' => 'Data Berstatus Approve',
                    'channel' => 'push-notification',
                    'notifyTo' => fn() => User::permission('add articles')
                ],
                (object) [
                    'status' => config('constants.FUEL_REJECT'),
                    'message' => 'Data Berstatus Reject',
                    'channel' => 'push-notification',
                    'notifyTo' => fn() => User::permission('add articles')
                ],
            ]
        ];

        $tableName = $model->getTable();
        if (!isset($rules->{$tableName})) {
            return;
        }

        $tableRule = $rules->{$tableName};
        $result = collect($tableRule)->first(fn($rule) => $rule->status == $model->status);


        if (!$result || !isset($result->notifyTo)) {
            return;
        }

        $channel = $result->channel;
        $message = $result->message;
        $userQuery = call_user_func($result->notifyTo);

        if (!$userQuery || $userQuery->count() == 0) {
            \Log::warning("Query kosong untuk role atau permission: " . get_class($model));
            return;
        }
        $userQuery->chunk(50, function ($users) use ($model, $channel, $message) {
            $notifications = $users->map(fn($user) => [
                'sender' => null,
                'senderName' => "System",
                'receiver' => $user->id,
                'receiverName' => $user->name,
                'category' => "important",
                'sent_at' => now(),
                'topic' => 'notification',
                'title' => 'Status Updated',
                'isRead' => false,
                'detail' => [
                    'url' => route('app.fuel-type.index'),
                    'refId' => $model->id,
                    'message' => $message,
                ]
            ])->toArray();

            $insertResult = UserNotification::insert($notifications);

            if ($insertResult) {
                $userIds = $users->pluck('id')->toArray();
                if (!empty($userIds)) {
                    broadcast(new PushNotification($channel, $userIds, $message));
                }
            } else {
                \Log::error('Insert ke MongoDB gagal untuk model: ' . get_class($model));
            }
        });
    }
}

