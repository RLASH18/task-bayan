<?php

use App\Livewire\Forms\MessageForm;
use App\Repositories\Contracts\ConversationRepositoryInterface;
use App\Repositories\Contracts\MessageRepositoryInterface;
use App\Services\MessagingService;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

new #[Title('Messages')] class extends Component {
    public MessageForm $form;

    #[Url(as: 'conversation')]
    public ?int $activeConversationId = null;

    public string $searchQuery = '';

    public function mount(?int $conversation = null)
    {
        if ($conversation) {
            $this->activeConversationId = $conversation;
        }

        // If no conversation specified, auto-select the first conversation if available
        if (! $this->activeConversationId) {
            $first = $this->conversations->first();
            if ($first) {
                $this->activeConversationId = $first->id;
            }
        }

        if ($this->activeConversationId) {
            $this->markActiveAsRead();
        }
    }

    #[Computed]
    public function conversations()
    {
        $all = app(ConversationRepositoryInterface::class)->getForUser(auth()->id());

        if (empty($this->searchQuery)) {
            return $all;
        }

        $query = strtolower($this->searchQuery);
        return $all->filter(function ($conv) use ($query) {
            $partner = $conv->getOtherParticipant(auth()->id());
            $partnerName = strtolower($partner->name ?? '');
            $taskTitle = strtolower($conv->task->title ?? '');

            return str_contains($partnerName, $query) || str_contains($taskTitle, $query);
        })->values();
    }

    #[Computed]
    public function activeConversation()
    {
        if (! $this->activeConversationId) {
            return null;
        }

        $conv = app(ConversationRepositoryInterface::class)->find($this->activeConversationId);

        if (! $conv || ! app(ConversationRepositoryInterface::class)->isParticipant($this->activeConversationId, auth()->id())) {
            return null;
        }

        return $conv;
    }

    #[Computed]
    public function partner()
    {
        return $this->activeConversation?->getOtherParticipant(auth()->id());
    }

    #[Computed]
    public function messages()
    {
        if (! $this->activeConversationId) {
            return collect();
        }

        return app(MessageRepositoryInterface::class)->getForConversation($this->activeConversationId);
    }

    public function selectConversation(int $id)
    {
        if (! app(ConversationRepositoryInterface::class)->isParticipant($id, auth()->id())) {
            return;
        }

        $this->activeConversationId = $id;
        $this->markActiveAsRead();
        $this->dispatch('scroll-chat-bottom');
    }

    public function sendMessage()
    {
        if (! $this->activeConversationId) {
            return;
        }

        $this->form->conversation_id = $this->activeConversationId;
        $this->form->validate();

        app(MessagingService::class)->sendMessage(
            conversationId: $this->form->conversation_id,
            senderId: auth()->id(),
            content: trim($this->form->message),
            attachmentUrl: $this->form->attachment_url
        );

        $this->form->resetForm();
        $this->resetErrorBag();
        unset($this->messages);
        unset($this->conversations);

        $this->dispatch('scroll-chat-bottom');
    }

    protected function markActiveAsRead()
    {
        if ($this->activeConversationId) {
            app(MessageRepositoryInterface::class)->markAsRead($this->activeConversationId, auth()->id());
        }
    }

    public function getListeners()
    {
        if (! $this->activeConversationId) {
            return [];
        }

        return [
            "echo-private:chat.{$this->activeConversationId},MessageSent" => 'onMessageReceived',
        ];
    }

    public function onMessageReceived($event)
    {
        unset($this->messages);
        unset($this->conversations);
        $this->markActiveAsRead();
        $this->dispatch('scroll-chat-bottom');
    }
}; ?>

<div class="h-[calc(100vh-80px)] sm:h-[calc(100vh-100px)] max-w-7xl mx-auto flex flex-col overflow-hidden bg-white dark:bg-slate-900 rounded-2xl sm:rounded-3xl border border-slate-200 dark:border-slate-800 shadow-xl"
    x-data="{
        scrollToBottom() {
            $nextTick(() => {
                const el = document.getElementById('chat-messages-container');
                if (el) { el.scrollTop = el.scrollHeight; }
            });
        }
    }"
    x-init="scrollToBottom()"
    @scroll-chat-bottom.window="scrollToBottom()">

    <div class="flex-1 flex overflow-hidden">
        {{-- Left Panel: Conversations List --}}
        <div @class([
            'w-full md:w-80 lg:w-96 flex-col border-r border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-950/50 shrink-0',
            'flex' => ! $activeConversationId,
            'hidden md:flex' => $activeConversationId,
        ])>
            {{-- Conversations Header --}}
            <div class="p-4 border-b border-slate-200/80 dark:border-slate-800 space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-black text-slate-900 dark:text-white tracking-tight">
                        {{ __('Messages') }}
                    </h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                        {{ $this->conversations->count() }}
                    </span>
                </div>

                {{-- Search Bar --}}
                <div class="relative">
                    <input type="text" wire:model.live.debounce.200ms="searchQuery"
                        placeholder="{{ __('Search chats or tasks...') }}"
                        class="w-full pl-9 pr-4 py-2 bg-white dark:bg-slate-900 text-xs font-medium text-slate-900 dark:text-white placeholder-slate-400 border border-slate-200 dark:border-slate-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all" />
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>

            {{-- Conversations List Items --}}
            <div class="flex-1 overflow-y-auto custom-scrollbar divide-y divide-slate-100 dark:divide-slate-800/50">
                @forelse ($this->conversations as $conv)
                    @php
                        $partnerUser = $conv->getOtherParticipant(auth()->id());
                        $isSelected = $activeConversationId === $conv->id;
                        $latestMsg = $conv->latestMessage;
                        $unreadCount = $conv->messages->where('sender_id', '!=', auth()->id())->where('is_read', false)->count();
                    @endphp
                    <button type="button" wire:click="selectConversation({{ $conv->id }})"
                        @class([
                            'w-full p-4 text-left flex items-start gap-3 transition-all duration-150 relative group',
                            'bg-white dark:bg-slate-900 border-y-0 border-r-0 border-l-4 border-l-emerald-600 shadow-xs' => $isSelected,
                            'hover:bg-white/80 dark:hover:bg-slate-900/50' => ! $isSelected,
                        ])>
                        {{-- Partner Avatar --}}
                        <div class="relative shrink-0 mt-0.5">
                            <div class="size-11 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-700 text-white font-bold flex items-center justify-center text-sm shadow-sm ring-2 ring-emerald-500/20">
                                {{ $partnerUser?->initials() ?? 'UB' }}
                            </div>
                        </div>

                        {{-- Metadata & Snippet --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-1 mb-0.5">
                                <h3 class="text-xs font-bold text-slate-900 dark:text-white truncate">
                                    {{ $partnerUser?->name ?? __('TaskBayan User') }}
                                </h3>
                                @if ($latestMsg)
                                    <span class="text-[10px] text-slate-400 shrink-0 font-medium">
                                        {{ $latestMsg->created_at->diffForHumans(null, true) }}
                                    </span>
                                @endif
                            </div>

                            @if ($conv->task)
                                <div class="mb-1">
                                    <span class="inline-block truncate max-w-[180px] text-[10px] font-bold text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/50 px-2 py-0.5 rounded-md border border-emerald-200/50 dark:border-emerald-800/50">
                                        📌 {{ $conv->task->title }}
                                    </span>
                                </div>
                            @endif

                            <p class="text-xs truncate {{ $unreadCount > 0 ? 'font-bold text-slate-900 dark:text-white' : 'text-slate-500 dark:text-slate-400' }}">
                                @if ($latestMsg)
                                    {{ $latestMsg->sender_id === auth()->id() ? __('You: ') : '' }}{{ $latestMsg->message }}
                                @else
                                    <span class="italic text-slate-400">{{ __('No messages yet') }}</span>
                                @endif
                            </p>
                        </div>

                        @if ($unreadCount > 0)
                            <span class="shrink-0 size-5 rounded-full bg-emerald-600 text-white font-black text-[10px] flex items-center justify-center shadow-sm">
                                {{ $unreadCount }}
                            </span>
                        @endif
                    </button>
                @empty
                    <div class="p-8 text-center space-y-2">
                        <div class="size-12 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center mx-auto text-slate-400">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        </div>
                        <p class="text-xs font-bold text-slate-700 dark:text-slate-300">{{ __('No conversations found') }}</p>
                        <p class="text-[11px] text-slate-400 max-w-[200px] mx-auto">{{ __('Start a message directly from job details or applicant pages.') }}</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Right Panel: Active Chat Stream --}}
        <div @class([
            'flex-1 flex-col bg-white dark:bg-slate-900 overflow-hidden',
            'flex' => $activeConversationId,
            'hidden md:flex' => ! $activeConversationId,
        ])>
            @if ($this->activeConversation && $this->partner)
                {{-- Active Chat Header --}}
                <div class="p-3.5 sm:p-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between bg-white/90 dark:bg-slate-900/90 backdrop-blur-md shrink-0">
                    <div class="flex items-center gap-3 min-w-0">
                        {{-- Mobile Back Button --}}
                        <button type="button" wire:click="$set('activeConversationId', null)"
                            class="md:hidden p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-500">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>

                        <div class="size-10 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-700 text-white font-bold flex items-center justify-center text-xs shadow-sm ring-2 ring-emerald-500/20 shrink-0">
                            {{ $this->partner->initials() }}
                        </div>

                        <div class="min-w-0">
                            <h3 class="text-sm font-black text-slate-900 dark:text-white truncate">
                                {{ $this->partner->name }}
                            </h3>
                            @if ($this->activeConversation->task)
                                <p class="text-[11px] font-semibold text-emerald-600 dark:text-emerald-400 truncate">
                                    📌 {{ $this->activeConversation->task->title }}
                                </p>
                            @else
                                <p class="text-[11px] font-medium text-slate-400">
                                    {{ ucfirst($this->partner->user_type->value ?? 'user') }}
                                </p>
                            @endif
                        </div>
                    </div>

                    @if ($this->activeConversation->task)
                        <a href="{{ route('tasks.show', $this->activeConversation->task->id) }}" target="_blank"
                            class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 text-slate-700 dark:text-slate-300 font-bold text-xs transition-colors">
                            <span>{{ __('View Task') }}</span>
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                    @endif
                </div>

                {{-- Messages Stream Container --}}
                <div id="chat-messages-container" class="flex-1 p-4 sm:p-6 overflow-y-auto custom-scrollbar space-y-2.5 bg-slate-50/30 dark:bg-slate-950/30">
                    @forelse ($this->messages as $index => $msg)
                        @php
                            $isMe = $msg->sender_id === auth()->id();
                            $nextMsg = $this->messages->get($index + 1);
                            $isLastInGroup = ! $nextMsg || $nextMsg->sender_id !== $msg->sender_id;
                        @endphp
                        <div @class([
                            'group flex items-center gap-2 max-w-[85%] sm:max-w-[75%] relative',
                            'ml-auto flex-row-reverse' => $isMe,
                            'mr-auto' => ! $isMe,
                        ])>
                            @if (! $isMe)
                                @if ($isLastInGroup)
                                    <div class="size-7 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 text-white font-bold flex items-center justify-center text-[10px] shrink-0 shadow-xs self-end mb-0.5" title="{{ $msg->sender?->name }}">
                                        {{ $msg->sender?->initials() ?? 'U' }}
                                    </div>
                                @else
                                    <div class="size-7 shrink-0"></div>
                                @endif
                            @endif

                            {{-- Message Bubble --}}
                            <div @class([
                                'px-3.5 py-2 sm:py-2.5 rounded-2xl shadow-xs text-xs sm:text-sm leading-snug relative',
                                'bg-emerald-600 text-white rounded-br-xs' => $isMe && $isLastInGroup,
                                'bg-emerald-600 text-white' => $isMe && ! $isLastInGroup,
                                'bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 rounded-bl-xs border border-slate-200/80 dark:border-slate-700/80' => ! $isMe && $isLastInGroup,
                                'bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 border border-slate-200/80 dark:border-slate-700/80' => ! $isMe && ! $isLastInGroup,
                            ])>
                                <p class="whitespace-pre-line break-words">{{ $msg->message }}</p>
                            </div>

                            {{-- Messenger-Style Hover Timestamp & Read Status --}}
                            <div @class([
                                'flex items-center gap-1.5 text-[10px] font-semibold text-slate-400 dark:text-slate-500 opacity-0 group-hover:opacity-100 transition-opacity duration-200 shrink-0 select-none px-1',
                                'flex-row-reverse' => $isMe,
                            ])>
                                <span>{{ $msg->created_at->format('g:i a') }}</span>
                                @if ($isMe)
                                    @if ($msg->is_read)
                                        <span class="text-emerald-600 dark:text-emerald-400 font-extrabold text-[11px]" title="{{ __('Seen') }}">✓✓</span>
                                    @else
                                        <span class="text-slate-400 dark:text-slate-500 font-bold text-[11px]" title="{{ __('Sent') }}">✓</span>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="h-full flex flex-col items-center justify-center text-center p-8 space-y-2">
                            <div class="size-12 rounded-2xl bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                            </div>
                            <h4 class="text-sm font-bold text-slate-900 dark:text-white">{{ __('Start the conversation!') }}</h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400 max-w-xs">{{ __('Send a friendly hello to discuss project details, timelines, and requirements.') }}</p>
                        </div>
                    @endforelse
                </div>

                {{-- Send Message Input Form --}}
                <div class="p-3 sm:p-4 border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shrink-0">
                    <form wire:submit.prevent="sendMessage" class="flex items-center gap-2">
                        <input type="text" wire:model="form.message"
                            placeholder="{{ __('Type a message...') }}"
                            class="flex-1 px-4 py-3 bg-slate-50 dark:bg-slate-800 text-xs sm:text-sm text-slate-900 dark:text-white placeholder-slate-400 border border-slate-200 dark:border-slate-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all font-medium" />

                        <button type="submit" wire:loading.attr="disabled"
                            class="px-4 py-3 bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white font-bold text-xs sm:text-sm rounded-xl transition-all shadow-md shadow-emerald-600/20 flex items-center gap-1.5 disabled:opacity-50 shrink-0">
                            <span>{{ __('Send') }}</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9-7-9-7-9 7 9 7zm0 0v-8" />
                            </svg>
                        </button>
                    </form>
                </div>
            @else
                <div class="h-full flex flex-col items-center justify-center text-center p-8 space-y-3">
                    <div class="size-16 rounded-3xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900 dark:text-white">{{ __('Select a Conversation') }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm">
                        {{ __('Choose a contact from the left list to view your chat thread or start messaging.') }}
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>
