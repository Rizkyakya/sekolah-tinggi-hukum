@extends('layouts.admin')

@section('title', 'Kelola ' . $config['label'] . ' — Panel Admin')
@section('page_title', 'Kelola ' . $config['label'])

@section('content')
    <div x-data="{ deleteUrl: '', deleteName: '', showModal: false }" class="flex flex-col gap-gutter-lg">
        <!-- Page Title & Primary Action -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <h1 class="font-display text-headline-lg-mobile md:text-headline-lg font-bold text-on-surface">Daftar {{ $config['label'] }}</h1>
                <div class="w-16 h-1 bg-secondary rounded-full"></div>
                <p class="font-body text-body-sm text-on-surface-variant">{{ $config['subtitle'] }}</p>
            </div>
            <a href="{{ route('admin.crud.create', $module) }}"
               class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-150 self-start sm:self-auto">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                <span class="font-label text-label-lg font-semibold">Tambah Data</span>
            </a>
        </div>

        <!-- Flash Success Alert Banner -->
        @if (session('success'))
            <div role="status" class="bg-success-container border border-success rounded-lg p-gutter-md flex items-center gap-gutter-sm text-on-success-container">
                <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">check_circle</span>
                <span class="font-label text-label-md font-semibold">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Status Filter Tabs -->
        <div class="flex flex-wrap items-center gap-gutter-xs" role="group" aria-label="Filter status">
            <a href="{{ route('admin.crud.index', ['module' => $module, 'status' => 'all']) }}"
               class="px-3.5 py-1.5 rounded-full font-label text-label-md font-semibold transition-colors {{ $statusFilter === 'all' ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low' }}">
                Semua ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.crud.index', ['module' => $module, 'status' => 'active']) }}"
               class="px-3.5 py-1.5 rounded-full font-label text-label-md font-semibold transition-colors {{ $statusFilter === 'active' ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low' }}">
                {{ $config['statusLabels'][0] }} ({{ $counts['active'] }})
            </a>
            <a href="{{ route('admin.crud.index', ['module' => $module, 'status' => 'inactive']) }}"
               class="px-3.5 py-1.5 rounded-full font-label text-label-md font-semibold transition-colors {{ $statusFilter === 'inactive' ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low' }}">
                {{ $config['statusLabels'][1] }} ({{ $counts['inactive'] }})
            </a>
        </div>

        <!-- Responsive Table Container -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded-lg shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[680px]">
                    <thead>
                        <tr class="bg-surface border-b border-outline-variant">
                            <th class="px-gutter-lg py-3 font-label text-label-md font-semibold text-on-surface-variant">Judul / Nama</th>
                            <th class="px-gutter-lg py-3 font-label text-label-md font-semibold text-on-surface-variant">Slug</th>
                            <th class="px-gutter-lg py-3 font-label text-label-md font-semibold text-on-surface-variant">Diperbarui</th>
                            <th class="px-gutter-lg py-3 font-label text-label-md font-semibold text-on-surface-variant">Status</th>
                            <th class="px-gutter-lg py-3 font-label text-label-md font-semibold text-on-surface-variant text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @php
                            $titleField = $config['titleField'];
                            $statusField = $config['statusField'];
                        @endphp
                        @forelse ($items as $item)
                            @php
                                $isActive = (bool) $item->{$statusField};
                                $itemTitle = $item->{$titleField};
                            @endphp
                            <tr class="hover:bg-surface/60">
                                <td class="px-gutter-lg py-4 font-title text-title-md font-semibold text-on-surface">
                                    {{ $itemTitle }}
                                </td>
                                <td class="px-gutter-lg py-4 font-body text-body-sm text-on-surface-variant">
                                    {{ $item->slug }}
                                </td>
                                <td class="px-gutter-lg py-4 font-body text-body-sm text-on-surface-variant tabular-nums">
                                    {{ $item->updated_at?->format('d M Y, H:i') ?? '-' }}
                                </td>
                                <td class="px-gutter-lg py-4">
                                    @if ($isActive)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm font-semibold">
                                            {{ $config['statusLabels'][0] }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm font-semibold">
                                            {{ $config['statusLabels'][1] }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-gutter-lg py-4 text-right">
                                    <div class="inline-flex items-center justify-end gap-gutter-xs">
                                        <a href="{{ route('admin.crud.edit', ['module' => $module, 'id' => $item->id]) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded border border-outline bg-surface-container-lowest text-on-surface font-label text-label-sm font-semibold hover:bg-surface-container-low">
                                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">edit</span>
                                            <span>Ubah</span>
                                        </a>
                                        <button type="button"
                                                @click="deleteUrl = '{{ route('admin.crud.destroy', ['module' => $module, 'id' => $item->id]) }}'; deleteName = @js($itemTitle); showModal = true"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded border border-error text-error bg-surface-container-lowest font-label text-label-sm font-semibold hover:bg-error-container cursor-pointer">
                                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">delete</span>
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">
                                    Belum ada data {{ strtolower($config['label']) }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($items->hasPages())
            <div>
                {{ $items->links() }}
            </div>
        @endif

        <!-- Alpine.js Delete Confirmation Modal -->
        <div x-show="showModal"
             x-cloak
             role="dialog"
             aria-modal="true"
             aria-labelledby="delete-modal-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-page-margin bg-primary/60">
            <div @click.outside="showModal = false"
                 class="w-full max-w-md bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-xl shadow-lg flex flex-col gap-gutter-lg">
                <div class="flex items-start gap-gutter-md">
                    <div class="w-10 h-10 rounded-full bg-error-container text-error flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">warning</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <h2 id="delete-modal-title" class="font-headline text-title-lg font-bold text-on-surface">Konfirmasi Penghapusan</h2>
                        <p class="font-body text-body-sm text-on-surface-variant">
                            Apakah Anda yakin ingin menghapus <strong class="text-on-surface" x-text="deleteName"></strong>? Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-gutter-sm">
                    <button type="button"
                            @click="showModal = false"
                            class="px-gutter-lg py-2 rounded border border-outline bg-surface-container-lowest text-on-surface font-label text-label-md font-semibold hover:bg-surface-container-low cursor-pointer">
                        Batal
                    </button>
                    <form :action="deleteUrl" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-gutter-lg py-2 rounded bg-error text-on-error font-label text-label-md font-semibold hover:opacity-90 cursor-pointer">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
