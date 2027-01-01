<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AIConversation;
use App\Models\User;
use App\Services\AI\LibraryAIService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class AIChatController extends Controller
{
    public function __construct(
        private LibraryAIService $libraryAI
    ) {}

    /**
     * Display the AI workspace.
     */
    public function index(Request $request): View
    {
        $user = $this->authorizedUser($request);

        return view('ai.index', [
            'conversations' => $this->getConversations($user),
            'activeConversation' => null,
            'messages' => collect(),
            'availableSections' => $this->availableSections($user),
        ]);
    }

    /**
     * Display a specific conversation owned by the current user.
     */
    public function show(
        Request $request,
        int $conversation
    ): View {
        $user = $this->authorizedUser($request);

        // A user can never open another user's conversation.
        $activeConversation = $user->aiConversations()
            ->whereKey($conversation)
            ->firstOrFail();

        $sections = $this->availableSections($user);

        $messages = $this->visibleMessages(
            $activeConversation,
            $sections
        );

        return view('ai.index', [
            'conversations' => $this->getConversations($user),
            'activeConversation' => $activeConversation,
            'messages' => $messages,
            'availableSections' => $sections,
        ]);
    }

    /**
     * Create a new conversation and send its first message.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $this->authorizedUser($request);

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:4000'],
        ]);

        $message = trim($validated['message']);

        $conversation = $user->aiConversations()->create([
            'title' => Str::limit($message, 65),
            'locale' => app()->getLocale(),
            'last_message_at' => now(),
        ]);

        return $this->sendMessage(
            $user,
            $conversation,
            $message
        );
    }

    /**
     * Send a message inside an existing conversation.
     */
    public function storeMessage(
        Request $request,
        int $conversation
    ): RedirectResponse {
        $user = $this->authorizedUser($request);

        $activeConversation = $user->aiConversations()
            ->whereKey($conversation)
            ->firstOrFail();

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:4000'],
        ]);

        return $this->sendMessage(
            $user,
            $activeConversation,
            trim($validated['message'])
        );
    }

    /**
     * Delete a conversation and its messages.
     */
    public function destroy(
        Request $request,
        int $conversation
    ): RedirectResponse {
        $user = $this->authorizedUser($request);

        $activeConversation = $user->aiConversations()
            ->whereKey($conversation)
            ->firstOrFail();

        $activeConversation->delete();

        return redirect()
            ->route('admin.ai.index')
            ->with('success', __('app.ai_deleted'));
    }

    /**
     * Generate and store the assistant response.
     */
    private function sendMessage(
        User $user,
        AIConversation $conversation,
        string $message
    ): RedirectResponse {
        $sections = $this->availableSections($user);

        // Load previous messages before saving the new question.
        $history = $this->visibleMessages(
            $conversation,
            $sections
        )
            ->take(-8)
            ->map(fn($item) => [
                'role' => $item->role,
                'content' => $item->content,
            ])
            ->values()
            ->all();

        // Save the user's question first.
        $conversation->messages()->create([
            'role' => 'user',
            'content' => $message,
        ]);

        $conversation->forceFill([
            'last_message_at' => now(),
        ])->save();

        try {
            $answer = $this->libraryAI->answer(
                $user,
                $message,
                $history
            );

            // Store the generated response.
            $conversation->messages()->create([
                'role' => 'assistant',
                'content' => $answer,
                'metadata' => [
                    'model' => config(
                        'ollama.model',
                        'qwen2.5:3b'
                    ),
                    'available_sections' => $sections,
                    'answered_at' => now()->toIso8601String(),
                ],
            ]);

            $conversation->forceFill([
                'last_message_at' => now(),
            ])->save();

            return redirect()->route(
                'admin.ai.show',
                $conversation->getKey()
            );
        } catch (Throwable $exception) {
            // Keep the user's question for retrying.
            Log::error('Library AI response failed.', [
                'user_id' => $user->id,
                'conversation_id' => $conversation->id,
                'error' => $exception->getMessage(),
            ]);

            return redirect()
                ->route(
                    'admin.ai.show',
                    $conversation->getKey()
                )
                ->with('ai_error', __('app.ai_error'));
        }
    }

    /**
     * Ensure that only authorized staff can use the assistant.
     */
    private function authorizedUser(Request $request): User
    {
        $user = $request->user();

        abort_unless(
            $user instanceof User
                && $user->is_active
                && $user->isStaff(),
            403,
            __('app.forbidden')
        );

        $hasAnyPermission = $user->isAdmin()
            || $user->hasPermission('books')
            || $user->hasPermission('categories')
            || $user->hasPermission('orders');

        abort_unless(
            $hasAnyPermission,
            403,
            __('app.forbidden')
        );

        return $user;
    }

    /**
     * Determine which data sections the current user can access.
     */
    private function availableSections(User $user): array
    {
        $sections = [];

        if ($user->hasPermission('books')) {
            $sections[] = 'books';
        }

        if ($user->hasPermission('categories')) {
            $sections[] = 'categories';
        }

        if ($user->hasPermission('orders')) {
            $sections[] = 'orders';
        }

        if ($user->isAdmin()) {
            $sections[] = 'users';
        }

        return $sections;
    }

    /**
     * Get the current user's conversations.
     */
    private function getConversations(User $user): Collection
    {
        return $user->aiConversations()
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->limit(30)
            ->get();
    }

    /**
     * Hide old AI answers if the user's permissions have changed.
     */
    private function visibleMessages(
        AIConversation $conversation,
        array $sections
    ): Collection {
        return $conversation->messages()
            ->orderBy('id')
            ->get()
            ->filter(function ($message) use ($sections) {
                if ($message->role !== 'assistant') {
                    return true;
                }

                return data_get(
                    $message->metadata,
                    'available_sections'
                ) === $sections;
            })
            ->values();
    }
    /**
     * Retry the last unanswered user message.
     */
    public function retry(
        Request $request,
        int $conversation
    ): RedirectResponse {

        $user = $this->authorizedUser($request);

        $activeConversation = $user->aiConversations()
            ->whereKey($conversation)
            ->firstOrFail();

        // Get the latest message.
        $lastMessage = $activeConversation->messages()
            ->latest('id')
            ->first();

        // Retry is allowed only if the last message belongs to the user.
        abort_unless(
            $lastMessage && $lastMessage->role === 'user',
            409,
            'There is no unanswered message to retry.'
        );

        $sections = $this->availableSections($user);

        // Load previous conversation history.
        $history = $activeConversation->messages()
            ->where('id', '<', $lastMessage->id)
            ->orderByDesc('id')
            ->limit(8)
            ->get()
            ->reverse()
            ->filter(function ($item) use ($sections) {

                if ($item->role === 'user') {
                    return true;
                }

                return $item->role === 'assistant'
                    && data_get(
                        $item->metadata,
                        'available_sections'
                    ) === $sections;
            })
            ->map(fn($item) => [
                'role' => $item->role,
                'content' => $item->content,
            ])
            ->values()
            ->all();

        try {

            $answer = $this->libraryAI->answer(
                $user,
                $lastMessage->content,
                $history
            );

            $activeConversation->messages()->create([
                'role' => 'assistant',
                'content' => $answer,
                'metadata' => [
                    'model' => config(
                        'ollama.model',
                        'qwen2.5:3b'
                    ),
                    'available_sections' => $sections,
                    'retried' => true,
                    'answered_at' => now()->toIso8601String(),
                ],
            ]);

            $activeConversation->update([
                'last_message_at' => now(),
            ]);

            return redirect()->route(
                'admin.ai.show',
                $activeConversation->id
            );
        } catch (Throwable $exception) {

            Log::error('Library AI retry failed.', [
                'conversation_id' => $activeConversation->id,
                'user_id' => $user->id,
                'error' => $exception->getMessage(),
            ]);

            return redirect()
                ->route(
                    'admin.ai.show',
                    $activeConversation->id
                )
                ->with('ai_error', __('app.ai_error'));
        }
    }
}
