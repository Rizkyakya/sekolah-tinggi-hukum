@extends('layouts.admin')

@php
    $isEdit = $item !== null;
    $pageAction = $isEdit ? 'Ubah' : 'Tambah';
    $titleField = $config['titleField'];
    $statusField = $config['statusField'];
    $initialTitle = old($titleField, $item?->{$titleField} ?? '');
    $initialSlug = old('slug', $item?->slug ?? '');
    $initialStatus = (string) old($statusField, $isEdit ? ($item->{$statusField} ? '1' : '0') : '1');
@endphp

@section('title', "{$pageAction} {$config['singular']} — Panel Admin")
@section('page_title', "Form {$config['singular']}")

@section('content')
    <div class="flex flex-col gap-gutter-lg max-w-4xl">
        <div class="flex flex-col gap-gutter-xs">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs font-label text-label-md font-semibold text-on-surface-variant">
                <a href="{{ route('admin.crud.index', $module) }}" class="hover:text-primary">Kelola {{ $config['label'] }}</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <span class="text-on-surface">{{ $pageAction }} Data</span>
            </nav>
            <h1 class="font-display text-headline-lg-mobile md:text-headline-lg font-bold text-on-surface">{{ $pageAction }} {{ $config['singular'] }}</h1>
            <div class="w-16 h-1 bg-secondary rounded-full"></div>
        </div>

        @if ($errors->any())
            <div role="alert" class="bg-error-container border border-error rounded-lg p-gutter-md text-on-error-container flex items-start gap-gutter-sm">
                <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">error</span>
                <div class="flex flex-col gap-1 font-body text-body-sm">
                    @foreach ($errors->all() as $error)
                        <span>{{ $error }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        <form method="POST"
              action="{{ $isEdit ? route('admin.crud.update', ['module' => $module, 'id' => $item->id]) : route('admin.crud.store', $module) }}"
              x-data="{
                  title: @js($initialTitle),
                  slug: @js($initialSlug),
                  slugEdited: @js($isEdit || $initialSlug !== ''),
                  status: @js($initialStatus),
                  updateSlug() {
                      if (!this.slugEdited) {
                          this.slug = this.title
                              .toLowerCase()
                              .trim()
                              .replace(/[^a-z0-9\s-]/g, '')
                              .replace(/\s+/g, '-')
                              .replace(/-+/g, '-');
                      }
                  }
              }"
              class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg md:p-gutter-xl shadow-sm flex flex-col gap-gutter-lg">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                @foreach ($config['fields'] as $field)
                    @php
                        $fieldName = $field['name'];
                        $rawValue = $item?->{$fieldName} ?? ($field['default'] ?? '');
                        if ($field['type'] === 'datetime-local' && $rawValue instanceof \Carbon\CarbonInterface) {
                            $rawValue = $rawValue->format('Y-m-d\TH:i');
                        }
                        $fieldValue = old($fieldName, $rawValue);
                        $isTitleField = $fieldName === $titleField;
                    @endphp

                    <div class="{{ ($field['full'] ?? false) ? 'md:col-span-2' : '' }} flex flex-col gap-gutter-xs">
                        <label for="field-{{ $fieldName }}" class="font-label text-label-lg font-semibold text-on-surface">
                            {{ $field['label'] }}
                            @if (in_array('required', $field['rules'], true))
                                <span class="text-error">*</span>
                            @endif
                        </label>

                        @if ($field['type'] === 'textarea')
                            <textarea id="field-{{ $fieldName }}"
                                      name="{{ $fieldName }}"
                                      rows="{{ $field['rows'] ?? 5 }}"
                                      class="w-full px-3.5 py-2.5 rounded border border-outline bg-surface-container-lowest text-on-surface font-body text-body-md focus:outline-none focus:border-primary">{{ $fieldValue }}</textarea>
                        @else
                            <input id="field-{{ $fieldName }}"
                                   type="{{ $field['type'] }}"
                                   name="{{ $fieldName }}"
                                   @if ($isTitleField)
                                       x-model="title"
                                       @input="updateSlug()"
                                   @else
                                       value="{{ $fieldValue }}"
                                   @endif
                                   class="w-full px-3.5 py-2.5 rounded border border-outline bg-surface-container-lowest text-on-surface font-body text-body-md focus:outline-none focus:border-primary">
                        @endif
                    </div>

                    @if ($isTitleField)
                        <!-- Slug URL -->
                        <div class="flex flex-col gap-gutter-xs">
                            <label for="field-slug" class="font-label text-label-lg font-semibold text-on-surface">Slug URL</label>
                            <input id="field-slug"
                                   type="text"
                                   name="slug"
                                   x-model="slug"
                                   @input="slugEdited = slug.trim() !== ''"
                                   placeholder="otomatis-dari-judul"
                                   class="w-full px-3.5 py-2.5 rounded border border-outline bg-surface-container-low text-on-surface font-body text-body-sm focus:outline-none focus:border-primary">
                        </div>

                        <!-- Status Select + Live Badge -->
                        <div class="flex flex-col gap-gutter-xs">
                            <div class="flex items-center justify-between gap-gutter-xs">
                                <label for="field-status" class="font-label text-label-lg font-semibold text-on-surface">Status</label>
                                <span role="status"
                                      class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-sm font-semibold"
                                      :class="status === '1' ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container'"
                                      x-text="status === '1' ? '{{ $config['statusLabels'][0] }}' : '{{ $config['statusLabels'][1] }}'">
                                </span>
                            </div>
                            <select id="field-status"
                                    name="{{ $statusField }}"
                                    x-model="status"
                                    class="w-full px-3.5 py-2.5 rounded border border-outline bg-surface-container-lowest text-on-surface font-body text-body-md focus:outline-none focus:border-primary">
                                <option value="1">{{ $config['statusLabels'][0] }}</option>
                                <option value="0">{{ $config['statusLabels'][1] }}</option>
                            </select>
                        </div>
                    @endif
                @endforeach
            </div>

            <div class="pt-gutter-md border-t border-outline-variant flex flex-wrap items-center justify-end gap-gutter-sm">
                <a href="{{ route('admin.crud.index', $module) }}"
                   class="px-gutter-lg py-2.5 rounded border border-outline bg-surface-container-lowest text-on-surface font-label text-label-lg font-semibold hover:bg-surface-container-low">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-gutter-xs px-gutter-xl py-2.5 rounded bg-primary text-on-primary font-label text-label-lg font-semibold hover:bg-primary-hover transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>
@endsection
