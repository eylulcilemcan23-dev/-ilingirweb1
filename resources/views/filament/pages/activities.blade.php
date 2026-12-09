<div class="divide-y divide-gray-200 dark:divide-gray-700">
    @forelse($activities as $activity)
        <div class="grid gap-1 py-3 text-sm sm:grid-cols-2">
            <p class="font-semibold">{{ $activity->action }} · {{ $activity->subject }}</p>
            <p class="text-gray-600 dark:text-gray-300 sm:text-right">{{ $activity->user?->name ?? 'Silinmiş hesap' }} · {{ $activity->created_at->format('d.m.Y H:i') }}</p>
        </div>
    @empty
        <p class="py-3 text-sm text-gray-600 dark:text-gray-300">Henüz yönetici işlemi kaydedilmedi.</p>
    @endforelse
</div>
