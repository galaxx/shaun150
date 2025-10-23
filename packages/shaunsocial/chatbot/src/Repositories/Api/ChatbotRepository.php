<?php

namespace Packages\ShaunSocial\Chatbot\Repositories\Api;

use Packages\ShaunSocial\Chatbot\Http\Resources\ChatbotProviderResource;
use Packages\ShaunSocial\Chatbot\Models\ChatbotHistory;
use Packages\ShaunSocial\Chatbot\Models\ChatbotProvider;
use Packages\ShaunSocial\Chatbot\Providers\ChatbotProviderFactory;
use Packages\ShaunSocial\Core\Models\User;
use Packages\ShaunSocial\Core\Models\UserActionLog;

class ChatbotRepository
{
    protected ChatbotProviderFactory $providerFactory;

    public function __construct(ChatbotProviderFactory $providerFactory)
    {
        $this->providerFactory = $providerFactory;
    }

    /**
     * Send a message to the active chatbot provider and persist history.
     * Returns ['message' => array]
     */
    public function send_message(User $user, string $message)
    {
        $provider = ChatbotProvider::getDefault();

        $chatbotProvider = $this->providerFactory->getProvider($provider->key);
        $config = $provider->getConfig();

        // Build context from latest 10 messages for current user
        $historyRecords = ChatbotHistory::query()
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->limit(10)
            ->get()
            ->reverse()
            ->values();

        $contextMessages = [];
        foreach ($historyRecords as $item) {
            $rows = json_decode($item->data, true);
            if (is_array($rows)) {
                foreach ($rows as $row) {
                    if (isset($row['role'], $row['content'])) {
                        $contextMessages[] = [
                            'role' => $row['role'],
                            'content' => (string) $row['content']
                        ];
                    }
                }
            }
        }

        $result = $chatbotProvider->sendMessage($message, $config, ['messages' => $contextMessages]);

        if (! $result['status']) {
            return $result;
        }

        // Persist to history and log action
        ChatbotHistory::create([
            'user_id' => $user->id,
            'data' => json_encode([
                [
                    'role' => 'user',
                    'content' => $message
                ],
                [
                    'role' => 'assistant',
                    'content' => $result['data']['response'] ?? ''
                ]
            ])
        ]);

        UserActionLog::create([
            'user_id' => $user->id,
            'type' => 'send_message_chatbot'
        ]);

        return [
            'status' => true,
            'message' => $result['data'] ?? []
        ];
    }

    /**
     * Get merged history messages for a user with pagination meta.
     * Returns ['message' => array, 'has_next_page' => bool]
     */
    public function get_history(User $user, int $page = 1)
    {
        $builder = ChatbotHistory::where('user_id', $user->id)->orderBy('id', 'DESC');
        $histories = ChatbotHistory::getCachePagination('chat_bot_history_'.$user->id, $builder, $page);
        $historiesNextPage = ChatbotHistory::getCachePagination('chat_bot_history_'.$user->id, $builder, $page + 1);

        $data = [];
        foreach ($histories as $item) {
            $rows = json_decode($item->data, true);
            if (is_array($rows)) {
                foreach ($rows as $row) {
                    $data[] = array_reverse($row);
                }
            }
        }

        return [
            'items' => $data,
            'has_next_page' => count($historiesNextPage) > 0,
        ];
    }

    /**
     * Get current provider with minimal info.
     */
    public function get_provider()
    {
        $provider = ChatbotProvider::getDefault();
        
        return new ChatbotProviderResource($provider);
    }

    /**
     * Clear all history for a specific user.
     */
    public function clear_history(User $user)
    {
        $history = ChatbotHistory::where('user_id', $user->id)->first();
        if ($history) {
            $history->delete();
            ChatbotHistory::where('user_id', $user->id)->delete();
        }
    }
}
