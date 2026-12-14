{{-- Blog categories: list on the left, create / edit panel on the right (same layout as admin-new-post). --}}
@php
    $isNew = ! $category->exists;
    $input = 'block w-full rounded-[10px] border-hairline text-sm text-copy-strong focus:border-ocean-bright focus:ring-ocean-bright';
    $label = 'block text-[13px] font-bold text-copy-strong';
    $selectedIllustration = old('illustration', $category->illustration ?? 'beach');
@endphp

<x-admin-layout title="Categories">
    <x-slot:breadcrumb>
        <a href="{{ route('admin.blog.index') }}" class="hover:text-copy-strong">Blog posts</a>
        <span class="mx-1 text-[#C4C4C4]">/</span>
        <span class="font-bold text-copy-strong">Categories</span>
    </x-slot:breadcrumb>

    <x-slot:actions>
        <a href="{{ route('blog.index') }}" class="text-sm text-copy hover:text-copy-strong">View blog</a>
        <a href="{{ route('admin.blog.create') }}"
           class="inline-flex h-9 items-center rounded-full bg-ocean-bright px-6 text-sm font-bold text-white transition hover:bg-ocean">
            New post
        </a>
    </x-slot:actions>

    <h1 class="text-[28px] font-bold text-ocean-deep">Categories</h1>

    @if ($errors->any())
        <div class="mt-4 rounded-[10px] border border-danger/30 bg-danger/5 px-4 py-3 text-sm text-danger" role="alert">
            <p class="font-bold">{{ $errors->has('category') ? 'The category was not deleted:' : 'The category was not saved:' }}</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mt-6 grid items-start gap-6 xl:grid-cols-[minmax(0,761px)_337px]">
        {{-- List --}}
        <section class="overflow-hidden rounded-[14px] border border-line bg-white">
            @if ($categories->isEmpty())
                <p class="p-10 text-center text-sm text-muted">No categories yet. Create the first one on the right.</p>
            @else
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-hairline-soft bg-canvas text-xs uppercase text-muted">
                        <tr>
                            <th class="px-6 py-3 font-bold">Name</th>
                            <th class="px-6 py-3 font-bold">Posts</th>
                            <th class="px-6 py-3"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-hairline-soft">
                        @foreach ($categories as $item)
                            <tr @class(['bg-ocean-mist/50' => $item->is($category)])>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <img src="{{ $item->thumbnailUrl() }}" alt="" class="hidden h-[46px] w-[70px] shrink-0 rounded-md object-cover sm:block">
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.categories.edit', $item) }}" class="font-bold text-copy-strong hover:text-ocean">{{ $item->name }}</a>
                                            <p class="truncate text-xs text-muted">/blog/category/{{ $item->slug }}</p>
                                            @if ($item->description)
                                                <p class="mt-0.5 line-clamp-1 text-xs text-copy">{{ $item->description }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-copy-strong">{{ $item->posts_count }}</td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-4">
                                        <a href="{{ route('blog.category', $item) }}" target="_blank" class="text-copy hover:text-copy-strong">View</a>
                                        <a href="{{ route('admin.categories.edit', $item) }}" class="font-bold text-ocean">Edit</a>
                                        @if ($item->posts_count === 0)
                                            <form method="POST" enctype="multipart/form-data" action="{{ route('admin.categories.destroy', $item) }}"
                                                  onsubmit="return confirm('Delete “{{ addslashes($item->name) }}”? This cannot be undone.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-danger hover:underline">Delete</button>
                                            </form>
                                        @else
                                            <span class="cursor-not-allowed text-copy/40" title="Move its posts to another category first">Delete</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>

        {{-- Create / edit panel --}}
        <form method="POST" enctype="multipart/form-data" action="{{ $isNew ? route('admin.categories.store') : route('admin.categories.update', $category) }}"
              x-data="{
                  name: @js(old('name', $category->name ?? '')),
                  slug: @js(old('slug', $category->slug ?? '')),
                  slugTouched: @js($category->exists || filled(old('slug'))),
                  thumbUrl: @js($category->thumbnail ? $category->thumbnailUrl() : null),
                  thumbPreview: null,
                  thumbRemoved: false,
                  pickThumb(event) {
                      const file = event.target.files[0];
                      if (! file) return;
                      if (this.thumbPreview) URL.revokeObjectURL(this.thumbPreview);
                      this.thumbPreview = URL.createObjectURL(file);
                      this.thumbRemoved = false;
                  },
                  removeThumb() {
                      if (this.thumbPreview) URL.revokeObjectURL(this.thumbPreview);
                      this.thumbPreview = null;
                      this.thumbRemoved = this.thumbUrl !== null;
                      this.thumbUrl = null;
                      this.$refs.thumbInput.value = '';
                  },
                  slugify(value) {
                      return value.toString().normalize('NFKD').replace(/[̀-ͯ]/g, '').toLowerCase()
                          .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
                  },
              }"
              class="space-y-4">
            @csrf
            @unless ($isNew)
                @method('PUT')
            @endunless

            <section class="rounded-[14px] border border-line bg-white p-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-[15px] font-bold text-copy-strong">{{ $isNew ? 'New category' : 'Edit category' }}</h2>
                    @unless ($isNew)
                        <a href="{{ route('admin.categories.index') }}" class="text-xs text-muted hover:text-copy-strong">Cancel</a>
                    @endunless
                </div>

                <label for="name" class="{{ $label }} mt-4">Name</label>
                <input id="name" name="name" type="text" required maxlength="255" x-model="name"
                       @input="if (! slugTouched) slug = slugify(name)"
                       class="{{ $input }} mt-2 h-[41px]" placeholder="e.g. Impact report">

                <label for="slug" class="{{ $label }} mt-4">Link</label>
                <div class="mt-2 flex items-center overflow-hidden rounded-[10px] border border-hairline focus-within:border-ocean-bright focus-within:ring-1 focus-within:ring-ocean-bright">
                    <span class="shrink-0 bg-canvas px-3 py-2.5 text-xs text-muted">/blog/category/</span>
                    <input id="slug" name="slug" type="text" maxlength="255" x-model="slug" @input="slugTouched = true"
                           class="min-w-0 flex-1 border-0 py-2.5 pl-2 text-xs text-copy-strong focus:ring-0" placeholder="impact-report">
                </div>
                <p class="mt-1 text-xs text-muted">Filled in from the name. Changing it breaks old links.</p>

                <label for="description" class="{{ $label }} mt-4">Description</label>
                <textarea id="description" name="description" rows="3" maxlength="255"
                          class="{{ $input }} mt-2 resize-none leading-[22px]"
                          placeholder="Shown at the top of the category page">{{ old('description', $category->description) }}</textarea>

                <p class="{{ $label }} mt-4">Thumbnail</p>
                <div class="relative mt-2 aspect-[176/116] overflow-hidden rounded-[10px] bg-ocean-mist" x-show="thumbPreview || thumbUrl">
                    <img :src="thumbPreview || thumbUrl" alt="" class="h-full w-full object-cover">
                </div>
                <div class="mt-2 flex gap-2">
                    <label class="inline-flex h-8 cursor-pointer items-center rounded-full border border-hairline bg-white px-4 text-[13px] text-copy-strong hover:bg-canvas">
                        <span x-text="(thumbPreview || thumbUrl) ? 'Replace' : 'Upload thumbnail'"></span>
                        <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp" class="sr-only"
                               x-ref="thumbInput" @change="pickThumb($event)">
                    </label>
                    <button type="button" x-show="thumbPreview || thumbUrl" @click="removeThumb()"
                            class="inline-flex h-8 items-center rounded-full border border-hairline bg-white px-4 text-[13px] text-danger hover:bg-canvas">
                        Remove
                    </button>
                </div>
                <input type="hidden" name="remove_thumbnail" :value="thumbRemoved ? 1 : 0">
                <p class="mt-1 text-xs text-muted">JPG, PNG or WebP, max 10 MB. Shown in the category header (about 3 : 2).</p>

                <fieldset class="mt-3" x-show="! (thumbPreview || thumbUrl)">
                    <legend class="text-xs text-muted">No photo? Pick an illustration:</legend>
                    <div class="mt-2 grid grid-cols-2 gap-2">
                        @foreach (\App\Models\BlogPost::ILLUSTRATIONS as $illustration)
                            <label class="cursor-pointer">
                                <input type="radio" name="illustration" value="{{ $illustration }}" class="peer sr-only"
                                       @checked($selectedIllustration === $illustration)>
                                <span class="block overflow-hidden rounded-[10px] border-2 border-transparent transition peer-checked:border-ocean-bright peer-focus-visible:ring-2 peer-focus-visible:ring-ocean-bright">
                                    <img src="{{ \App\Models\BlogPost::illustrationUrl($illustration, 'thumb') }}" alt="" class="aspect-[176/116] w-full object-cover">
                                </span>
                                <span class="mt-1 block text-center text-xs text-copy">{{ ucfirst($illustration) }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <button type="submit"
                        class="mt-5 inline-flex h-9 w-full items-center justify-center rounded-full bg-ocean-bright text-sm font-bold text-white transition hover:bg-ocean">
                    {{ $isNew ? 'Create category' : 'Save category' }}
                </button>
            </section>

            <aside class="rounded-[14px] bg-ocean-mist p-4">
                <p class="flex items-center gap-2 text-sm font-bold text-ocean-deep">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-ocean-bright text-[13px] text-white">i</span>
                    Good to know
                </p>
                <p class="mt-2 text-[13px] leading-5 text-copy">A category with posts cannot be deleted. Move its posts to another category first.</p>
            </aside>
        </form>
    </div>
</x-admin-layout>
