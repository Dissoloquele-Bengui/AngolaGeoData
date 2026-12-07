@extends('layouts.app')

@section('title', 'Notificações')

@section('content')

<x-actions.page-actions
    title="Notificações"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Notificações'],
    ]"
/>

<x-card.basic title="As minhas notificações" icon="bx bx-bell" :subtitle="$unreadCount . ' por ler'">
    @if($unreadCount > 0)
        <form method="POST" action="{{ route('notifications.read-all') }}" class="mb-3">
            @csrf
            <button type="submit" class="btn btn-sm btn-label-primary">Marcar todas como lidas</button>
        </form>
    @endif

    @if($notifications->isEmpty())
        <p class="text-muted mb-0">Não tens notificações.</p>
    @else
        <ul class="list-unstyled mb-0">
            @foreach($notifications as $n)
                <li class="d-flex justify-content-between align-items-start gap-3 py-2 border-bottom">
                    <div>
                        <div class="{{ $n->read_at ? '' : 'fw-semibold' }}">
                            @if(!empty($n->data['url']))
                                <a href="{{ $n->data['url'] }}">{{ $n->data['title'] ?? 'Notificação' }}</a>
                            @else
                                {{ $n->data['title'] ?? 'Notificação' }}
                            @endif
                        </div>
                        @if(!empty($n->data['body']))<small class="text-muted">{{ $n->data['body'] }}</small>@endif
                    </div>
                    <div class="text-end text-nowrap">
                        <small class="text-muted d-block">{{ $n->created_at?->format('d/m/Y H:i') }}</small>
                        @unless($n->read_at)
                            <form method="POST" action="{{ route('notifications.read', $n->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-link btn-sm p-0">Marcar como lida</button>
                            </form>
                        @endunless
                    </div>
                </li>
            @endforeach
        </ul>
        <div class="mt-3">{{ $notifications->links() }}</div>
    @endif
</x-card.basic>

@endsection
