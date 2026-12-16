@props(['node', 'selected'])

<div class="space-y-1">
    <button
        type="button"
        wire:click="selectUnit({{ $node['id'] }})"
        class="w-full rounded-lg border px-3 py-2 text-left text-sm {{ (int) $selected === (int) $node['id'] ? 'border-brand bg-brand text-white shadow-sm' : 'border-slate-200/80 bg-white text-slate-800 hover:border-brand/30 hover:bg-brand-soft/50' }}"
    >
        <span class="block text-[11px] uppercase tracking-wide {{ (int) $selected === (int) $node['id'] ? 'text-white/80' : 'text-slate-500' }}">{{ $node['type'] }}</span>
        {{ $node['name'] }}
    </button>
    @if ($node['children'] !== [])
        <div class="ml-3 space-y-1 border-l border-slate-200 pl-3">
            @foreach ($node['children'] as $child)
                <x-org-branch :node="$child" :selected="$selected" />
            @endforeach
        </div>
    @endif
</div>
