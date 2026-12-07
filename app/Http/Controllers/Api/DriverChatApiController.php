<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DriverChatApiController extends Controller
{
    /**
     * Fetch chat messages between driver and admin.
     */
    public function messages(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'after_id' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $driver = Driver::where('email', $request->email)->first();
        if (!$driver) {
            return response()->json([
                'success' => false,
                'message' => 'Driver not found.',
            ], 404);
        }

        $query = ChatMessage::where('driver_id', $driver->id)
            ->orderBy('id', 'asc');

        if ($request->filled('after_id')) {
            $query->where('id', '>', (int) $request->after_id);
        } else {
            // Initial load: last 100 messages
            $total = ChatMessage::where('driver_id', $driver->id)->count();
            if ($total > 100) {
                $query->skip($total - 100)->take(100);
            }
        }

        $messages = $query->get()->map(fn (ChatMessage $msg) => $this->formatMessage($msg));

        $unreadCount = ChatMessage::where('driver_id', $driver->id)
            ->where('sender_type', 'admin')
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'data' => [
                'messages' => $messages,
                'unread_count' => $unreadCount,
            ],
        ]);
    }

    /**
     * Send a chat message from driver to admin.
     */
    public function send(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'message' => 'required|string|max:2000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $driver = Driver::where('email', $request->email)->first();
        if (!$driver) {
            return response()->json([
                'success' => false,
                'message' => 'Driver not found.',
            ], 404);
        }

        $text = trim($request->message);
        if ($text === '') {
            return response()->json([
                'success' => false,
                'message' => 'Pesan tidak boleh kosong.',
            ], 422);
        }

        $chatMessage = ChatMessage::create([
            'driver_id' => $driver->id,
            'sender_type' => 'driver',
            'message' => $text,
            'is_read' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Message sent.',
            'data' => $this->formatMessage($chatMessage),
        ], 201);
    }

    /**
     * Mark all admin messages as read by this driver.
     */
    public function markRead(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $driver = Driver::where('email', $request->email)->first();
        if (!$driver) {
            return response()->json([
                'success' => false,
                'message' => 'Driver not found.',
            ], 404);
        }

        ChatMessage::where('driver_id', $driver->id)
            ->where('sender_type', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Messages marked as read.',
        ]);
    }

    /**
     * Server-Sent Events (SSE) stream for real-time chat updates to driver app.
     */
    public function stream(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'after_id' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
            ], 422);
        }

        $driver = Driver::where('email', $request->email)->first();
        if (!$driver) {
            return response()->json([
                'success' => false,
                'message' => 'Driver not found.',
            ], 404);
        }

        $lastId = (int) $request->input('after_id', 0);

        return new StreamedResponse(function () use ($driver, $lastId) {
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

                $newMessages = ChatMessage::where('driver_id', $driver->id)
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

    private function formatMessage(ChatMessage $msg): array
    {
        return [
            'id' => $msg->id,
            'driver_id' => $msg->driver_id,
            'sender_type' => $msg->sender_type,
            'message' => $msg->message,
            'is_read' => (bool) $msg->is_read,
            'created_at' => $msg->created_at?->toIso8601String(),
        ];
    }
}
