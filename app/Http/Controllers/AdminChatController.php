<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Driver;
use App\Services\OneSignalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminChatController extends Controller
{
    public function __construct(protected OneSignalService $oneSignalService)
    {
    }

    /**
     * Show the Admin Live Chat page.
     */
    public function index(Request $request)
    {
        $drivers = $this->getDriverSummaries();
        $selectedDriverId = $request->query('driver_id');

        if (!$selectedDriverId && $drivers->isNotEmpty()) {
            $selectedDriverId = $drivers->first()['id'];
        }

        return view('admin.chat', [
            'drivers' => $drivers,
            'selectedDriverId' => $selectedDriverId ? (int) $selectedDriverId : null,
        ]);
    }

    /**
     * Return JSON list of drivers with latest message and unread counts.
     */
    public function drivers()
    {
        return response()->json([
            'success' => true,
            'drivers' => $this->getDriverSummaries(),
        ]);
    }

    /**
     * Fetch messages for a specific driver and mark driver's messages as read.
     */
    public function messages(Request $request, Driver $driver)
    {
        $afterId = (int) $request->query('after_id', 0);

        $query = ChatMessage::where('driver_id', $driver->id)
            ->orderBy('id', 'asc');

        if ($afterId > 0) {
            $query->where('id', '>', $afterId);
        } else {
            $total = ChatMessage::where('driver_id', $driver->id)->count();
            if ($total > 150) {
                $query->skip($total - 150)->take(150);
            }
        }

        $messages = $query->get()->map(fn (ChatMessage $msg) => $this->formatMessage($msg));

        // Mark incoming driver messages as read
        ChatMessage::where('driver_id', $driver->id)
            ->where('sender_type', 'driver')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'driver' => [
                'id' => $driver->id,
                'name' => $driver->name,
                'phone' => $driver->phone,
                'email' => $driver->email,
                'vehicle_type' => $driver->vehicle_type,
                'status_online' => (bool) $driver->status_online,
            ],
            'messages' => $messages,
        ]);
    }

    /**
     * Send a message from Admin to Driver and trigger OneSignal notification.
     */
    public function send(Request $request, Driver $driver)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $text = trim($validated['message']);
        if ($text === '') {
            return response()->json([
                'success' => false,
                'message' => 'Pesan tidak boleh kosong.',
            ], 422);
        }

        $chatMessage = ChatMessage::create([
            'driver_id' => $driver->id,
            'user_id' => Auth::id(),
            'sender_type' => 'admin',
            'message' => $text,
            'is_read' => false,
        ]);

        // Send push notification via OneSignal so driver is notified even in background
        if (!empty($driver->onesignal_player_id)) {
            $this->oneSignalService->sendNotification(
                $driver->onesignal_player_id,
                'Pesan Baru dari Admin WiroJek',
                mb_strimwidth($text, 0, 120, '...'),
                [
                    'type' => 'ADMIN_CHAT',
                    'driver_id' => $driver->id,
                    'message_id' => $chatMessage->id,
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => $this->formatMessage($chatMessage),
        ], 201);
    }

    /**
     * Mark all driver messages as read for a given driver.
     */
    public function markRead(Driver $driver)
    {
        ChatMessage::where('driver_id', $driver->id)
            ->where('sender_type', 'driver')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    /**
     * Return total unread count across all drivers (for sidebar badge).
     */
    public function unreadCount()
    {
        $count = ChatMessage::where('sender_type', 'driver')
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'unread_count' => $count,
        ]);
    }

    /**
     * Server-Sent Events (SSE) stream for real-time chat updates in Admin Panel.
     */
    public function stream(Request $request)
    {
        $lastId = (int) $request->query('after_id', 0);

        if ($lastId === 0) {
            $lastId = (int) (ChatMessage::max('id') ?? 0);
        }

        return new StreamedResponse(function () use ($lastId) {
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_write_close();
            }

            while (ob_get_level() > 0) {
                ob_end_flush();
            }

            $currentLastId = $lastId;
            $maxSeconds = 25;

            for ($i = 0; $i < $maxSeconds; $i++) {
                if (connection_aborted()) {
                    break;
                }

                $newMessages = ChatMessage::with('driver:id,name,vehicle_type,status_online')
                    ->where('id', '>', $currentLastId)
                    ->orderBy('id', 'asc')
                    ->get();

                if ($newMessages->isNotEmpty()) {
                    foreach ($newMessages as $msg) {
                        $currentLastId = $msg->id;
                        $payload = json_encode($this->formatMessage($msg));
                        echo "event: message\n";
                        echo "id: {$msg->id}\n";
                        echo "data: {$payload}\n\n";
                    }
                    flush();
                } elseif ($i % 10 === 0) {
                    echo ": heartbeat\n\n";
                    flush();
                }

                sleep(1);
            }

            echo "event: reconnect\n";
            echo "data: " . json_encode(['last_id' => $currentLastId]) . "\n\n";
            flush();
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    private function getDriverSummaries()
    {
        $drivers = Driver::with(['chatMessages' => function ($q) {
            $q->latest('id')->limit(1);
        }])
            ->withCount(['chatMessages as unread_count' => function ($q) {
                $q->where('sender_type', 'driver')->where('is_read', false);
            }])
            ->get()
            ->map(function (Driver $driver) {
                $lastMsg = $driver->chatMessages->first();
                return [
                    'id' => $driver->id,
                    'name' => $driver->name,
                    'phone' => $driver->phone,
                    'email' => $driver->email,
                    'vehicle_type' => $driver->vehicle_type,
                    'status_online' => (bool) $driver->status_online,
                    'unread_count' => (int) $driver->unread_count,
                    'last_message' => $lastMsg?->message,
                    'last_sender_type' => $lastMsg?->sender_type,
                    'last_message_id' => $lastMsg?->id ?? 0,
                    'last_message_at' => $lastMsg?->created_at?->toIso8601String(),
                ];
            })
            ->sortByDesc(function ($item) {
                return [$item['unread_count'] > 0 ? 1 : 0, $item['last_message_id'], $item['status_online'] ? 1 : 0];
            })
            ->values();

        return $drivers;
    }

    private function formatMessage(ChatMessage $msg): array
    {
        return [
            'id' => $msg->id,
            'driver_id' => $msg->driver_id,
            'user_id' => $msg->user_id,
            'sender_type' => $msg->sender_type,
            'message' => $msg->message,
            'is_read' => (bool) $msg->is_read,
            'created_at' => $msg->created_at?->toIso8601String(),
        ];
    }
}
