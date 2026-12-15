{{-- Create / edit a blog post (Figma: admin-new-post). --}}
@php
    $isNew = ! $post->exists;
    $publishedAt = old('published_at', $post->published_at?->format('Y-m-d\TH:i'));
    $isLive = $post->isPublished();
    $isScheduled = $post->status === \App\Models\BlogPost::STATUS_PUBLISHED && $post->published_at?->isFuture();
    $publishWhen = old('publish_when', $post->published_at?->isFuture() ? 'later' : 'now');
    $publishLabels = ['now' => $isLive ? 'Update' : 'Publish now', 'later' => 'Schedule post'];
    $input = 'block w-full rounded-[10px] border-hairline text-sm text-copy-strong focus:border-ocean-bright focus:ring-ocean-bright';
    $label = 'block text-[13px] font-bold text-copy-strong';
    // old('body') is raw input from a failed save, so clean it again before showing it.
    $editorHtml = app(\App\Services\BlogContentSanitizer::class)->clean((string) old('body', $post->body ?? ''));
@endphp

<x-admin-layout :title="$isNew ? 'New post' : 'Edit post'">
    <x-slot:breadcrumb>
        <a href="{{ route('admin.blog.index') }}" class="hover:text-copy-strong">Blog posts</a>
        <span class="mx-1 text-[#C4C4C4]">/</span>
        <span class="font-bold text-copy-strong">{{ $isNew ? 'New post' : 'Edit post' }}</span>
    </x-slot:breadcrumb>

    <x-slot:actions>
        @if ($isNew)
            <span class="cursor-not-allowed text-sm text-copy/50" title="Save the post first to preview it">Preview</span>
        @else
            <a href="{{ route('admin.blog.preview', $post) }}" target="_blank" class="text-sm text-copy hover:text-copy-strong">Preview</a>
        @endif

        <button type="submit" form="post-form" name="intent" value="draft"
                title="{{ $isLive ? 'Takes the post off the blog and keeps it as a draft' : 'Saves your work. Nobody can see it yet.' }}"
                class="ml-3 inline-flex h-[37px] items-center rounded-full border border-hairline bg-white px-4 text-sm text-copy-strong transition hover:bg-canvas">
            {{ $isLive ? 'Move to drafts' : 'Save draft' }}
        </button>
        <button type="submit" form="post-form" name="intent" value="publish"
                x-data="{ labels: @js($publishLabels), mode: @js($publishWhen) }" @publish-mode.window="mode = $event.detail"
                class="inline-flex h-9 min-w-[110px] items-center justify-center rounded-full bg-ocean-bright px-4 text-sm font-bold text-white transition hover:bg-ocean">
            <span x-text="labels[mode]">{{ $publishLabels[$publishWhen] }}</span>
        </button>
    </x-slot:actions>

    <h1 class="text-[28px] font-bold text-ocean-deep">{{ $isNew ? 'New blog post' : 'Edit blog post' }}</h1>

    @if ($errors->any())
        <div class="mt-4 rounded-[10px] border border-danger/30 bg-danger/5 px-4 py-3 text-sm text-danger" role="alert">
            <p class="font-bold">The post was not saved:</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="post-form" method="POST" enctype="multipart/form-data"
          action="{{ $isNew ? route('admin.blog.store') : route('admin.blog.update', $post) }}"
          x-data="blogPostForm(@js([
              'title' => old('title', $post->title ?? ''),
              'slug' => old('slug', $post->slug ?? ''),
              'excerpt' => old('excerpt', $post->excerpt ?? ''),
              'status' => old('status', $post->status),
              'isLive' => $isLive,
              'publishWhen' => $publishWhen,
              'publishedAt' => $publishedAt,
              'featured' => (bool) old('is_featured', $post->is_featured),
              'heroUrl' => $post->hero_image ? $post->coverUrl('preview') : null,
              'illustrationUrl' => \App\Models\BlogPost::illustrationUrl($post->illustration, 'preview'),
              'uploadUrl' => route('admin.blog.images.store'),
              'slugBase' => preg_replace('#^https?://#', '', url('/blog')).'/',
          ]))"
          @submit="syncBody()"
          class="mt-6 grid items-start gap-6 xl:grid-cols-[minmax(0,761px)_337px]">
        @csrf
        @unless ($isNew)
            @method('PUT')
        @endunless

        <div class="space-y-4">
            {{-- Title + hero image --}}
            <section class="rounded-[14px] border border-line bg-white p-6">
                <label for="title" class="{{ $label }}">Title</label>
                <input id="title" name="title" type="text" required maxlength="255" x-model="title" @input="updateSlug()"
                       class="{{ $input }} mt-2 h-[49px] px-4 text-base" placeholder="Give your post a title">

                <p class="mt-3 text-xs text-muted">
                    <span x-text="slugBase"></span><span class="text-copy" x-show="! editingSlug" x-text="slug || 'your-post-title'"></span>
                    <input x-show="editingSlug" x-cloak x-ref="slugInput" type="text" name="slug" x-model="slug"
                           @input="slugTouched = true" @keydown.enter.prevent="editingSlug = false"
                           class="inline-block h-6 w-72 rounded-md border-hairline px-2 py-0 text-xs text-copy focus:border-ocean-bright focus:ring-ocean-bright">
                    <button type="button" class="ml-1 font-bold text-ocean"
                            @click="editingSlug = ! editingSlug; $nextTick(() => editingSlug && $refs.slugInput.focus())"
                            x-text="editingSlug ? 'Done' : 'Edit'"></button>
                </p>

                <p class="{{ $label }} mt-6">Hero image</p>
                <div class="relative mt-2 aspect-[712/200] overflow-hidden rounded-[10px] bg-ocean-mist">
                    <img :src="heroPreview || heroUrl || illustrationUrl" alt="" class="h-full w-full object-cover">

                    <div class="absolute bottom-3 right-3 flex gap-2">
                        <label class="inline-flex h-8 cursor-pointer items-center rounded-full bg-white px-4 text-[13px] text-copy-strong shadow-sm hover:bg-canvas">
                            <span x-text="(heroPreview || heroUrl) ? 'Replace' : 'Upload'"></span>
                            <input type="file" name="hero_image" accept="image/jpeg,image/png,image/webp" class="sr-only"
                                   x-ref="heroInput" @change="pickHero($event)">
                        </label>
                        <button type="button" x-show="heroPreview || heroUrl" @click="removeHero()"
                                class="inline-flex h-8 items-center rounded-full bg-white px-4 text-[13px] text-danger shadow-sm hover:bg-canvas">
                            Remove
                        </button>
                    </div>
                </div>
                <input type="hidden" name="remove_hero_image" :value="heroRemoved ? 1 : 0">
                <p class="mt-2 text-xs text-muted">JPG, PNG or WebP, max 10 MB, at least 1600 × 600 px. Big photos are made smaller automatically. The title is shown on top of this image.</p>

                <div class="mt-4" x-show="! (heroPreview || heroUrl)">
                    <label for="illustration" class="text-xs text-muted">No photo? Pick an illustration:</label>
                    <select id="illustration" name="illustration" x-ref="illustration"
                            @change="illustrationUrl = $event.target.selectedOptions[0].dataset.url"
                            class="ml-2 rounded-md border-hairline py-1 pl-2 pr-8 text-xs text-copy focus:border-ocean-bright focus:ring-ocean-bright">
                        @foreach (\App\Models\BlogPost::ILLUSTRATIONS as $illustration)
                            <option value="{{ $illustration }}" data-url="{{ \App\Models\BlogPost::illustrationUrl($illustration, 'preview') }}"
                                    @selected(old('illustration', $post->illustration) === $illustration)>
                                {{ ucfirst($illustration) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </section>

            {{-- Content editor --}}
            <section class="rounded-[14px] border border-line bg-white p-6">
                <p class="{{ $label }}" id="content-label">Content</p>

                <div class="mt-2 overflow-hidden rounded-[10px] border border-hairline">
                    <div class="flex flex-wrap items-center gap-1 border-b border-hairline bg-canvas px-3 py-2 text-[13px] text-copy" role="toolbar" aria-label="Formatting">
                        @php($tool = 'inline-flex h-7 min-w-8 items-center justify-center rounded-md px-2 hover:bg-white')
                        <button type="button" class="{{ $tool }} font-bold" :class="active.bold && 'bg-ocean-mist text-ocean'" @mousedown.prevent @click="format('bold')" title="Bold">B</button>
                        <button type="button" class="{{ $tool }} italic" :class="active.italic && 'bg-ocean-mist text-ocean'" @mousedown.prevent @click="format('italic')" title="Italic">I</button>
                        <button type="button" class="{{ $tool }} underline" :class="active.underline && 'bg-ocean-mist text-ocean'" @mousedown.prevent @click="format('underline')" title="Underline">U</button>
                        <span class="mx-1 h-5 w-px bg-hairline"></span>
                        <button type="button" class="{{ $tool }} font-bold" :class="active.block === 'h2' && 'bg-ocean-mist text-ocean'" @mousedown.prevent @click="block('h2')" title="Heading">H2</button>
                        <button type="button" class="{{ $tool }} font-bold" :class="active.block === 'h3' && 'bg-ocean-mist text-ocean'" @mousedown.prevent @click="block('h3')" title="Subheading">H3</button>
                        <span class="mx-1 h-5 w-px bg-hairline"></span>
                        <button type="button" class="{{ $tool }} font-bold" :class="active.ul && 'bg-ocean-mist text-ocean'" @mousedown.prevent @click="format('insertUnorderedList')" title="Bulleted list">•≡</button>
                        <button type="button" class="{{ $tool }} font-bold" :class="active.ol && 'bg-ocean-mist text-ocean'" @mousedown.prevent @click="format('insertOrderedList')" title="Numbered list">1≡</button>
                        <span class="mx-1 h-5 w-px bg-hairline"></span>
                        <button type="button" class="{{ $tool }} font-bold" :class="active.block === 'blockquote' && 'bg-ocean-mist text-ocean'" @mousedown.prevent @click="block('blockquote')" title="Quote">❝</button>
                        <button type="button" class="{{ $tool }} font-bold" :class="active.link && 'bg-ocean-mist text-ocean'" @mousedown.prevent @click="link()" title="Link">Link</button>
                        <button type="button" class="{{ $tool }} font-bold" @mousedown.prevent @click="$refs.imageInput.click()" title="Image" :disabled="uploading">
                            <span x-text="uploading ? 'Uploading…' : 'Image'"></span>
                        </button>
                        <input type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" x-ref="imageInput" @change="insertImage($event)">
                        <button type="button" class="{{ $tool }} font-bold" @mousedown.prevent @click="video()" title="YouTube video">▶ Video</button>
                    </div>

                    {{-- Tiptap mounts the editor here (resources/js/blog-editor.js). --}}
                    <div x-ref="editor"></div>
                </div>
                <textarea name="body" x-ref="body" class="hidden">{{ $editorHtml }}</textarea>
                <p class="mt-2 text-xs text-muted">Tip: paste a YouTube link on an empty line and it becomes a video.</p>

                <div class="mt-3 flex justify-between text-xs text-muted">
                    <span x-text="`${words} words · ~${Math.max(1, Math.ceil(words / 200))} min read`"></span>
                    <span>{{ $post->updated_at ? 'Last saved '.$post->updated_at->format('H:i') : 'Not saved yet' }}</span>
                </div>
            </section>
        </div>

        <div class="space-y-4">
            {{-- Publish: two big, plain choices instead of a status dropdown + date box. --}}
            <section class="rounded-[14px] border border-line bg-white p-4">
                <h2 class="text-[15px] font-bold text-copy-strong">Publish</h2>

                {{-- Where the post stands right now, in one sentence. --}}
                <p class="mt-3 flex items-start gap-2 rounded-[10px] bg-canvas px-3 py-2.5 text-[13px] leading-5 text-copy">
                    <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $isLive ? 'bg-ocean-bright' : 'bg-warning' }}"></span>
                    <span>
                        @if ($isLive)
                            <strong class="text-copy-strong">Live on the blog</strong> since {{ $post->published_at->format('j F Y, H:i') }}.
                        @elseif ($isScheduled)
                            <strong class="text-copy-strong">Scheduled.</strong> Appears on {{ $post->published_at->format('l j F Y \a\t H:i') }}.
                        @else
                            <strong class="text-copy-strong">Not on the blog yet.</strong> Only admins can see this draft.
                        @endif
                    </span>
                </p>

                <fieldset class="mt-4">
                    <legend class="{{ $label }}">When should visitors see this post?</legend>
                    <input type="hidden" name="status" value="{{ old('status', $post->status) }}">
                    <input type="hidden" name="published_at" :value="publishedAtValue()">

                    @php($choice = 'flex cursor-pointer items-start gap-3 rounded-[10px] border-2 p-3 transition')
                    <div class="mt-2 space-y-2">
                        <label class="{{ $choice }}" :class="publishWhen === 'now' ? 'border-ocean-bright bg-ocean-mist' : 'border-hairline hover:border-ocean-bright/50'">
                            <input type="radio" name="publish_when" value="now" class="mt-0.5 h-5 w-5 text-ocean-bright focus:ring-ocean-bright"
                                   :checked="publishWhen === 'now'" @change="choosePublishWhen('now')">
                            <span>
                                <span class="block text-sm font-bold text-copy-strong">{{ $isLive ? 'Keep it on the blog' : 'Right now' }}</span>
                                <span class="block text-xs leading-5 text-copy">{{ $isLive ? 'Your changes show up straight away.' : 'The post appears as soon as you click “Publish now”.' }}</span>
                            </span>
                        </label>

                        <label class="{{ $choice }}" :class="publishWhen === 'later' ? 'border-ocean-bright bg-ocean-mist' : 'border-hairline hover:border-ocean-bright/50'">
                            <input type="radio" name="publish_when" value="later" class="mt-0.5 h-5 w-5 text-ocean-bright focus:ring-ocean-bright"
                                   :checked="publishWhen === 'later'" @change="choosePublishWhen('later')">
                            <span>
                                <span class="block text-sm font-bold text-copy-strong">On a later date</span>
                                <span class="block text-xs leading-5 text-copy">Pick a day and time. The post appears by itself.</span>
                            </span>
                        </label>
                    </div>
                </fieldset>

                <div x-show="publishWhen === 'later'" x-cloak class="mt-4 space-y-3">
                    <div class="grid grid-cols-[1fr_110px] gap-2">
                        <div>
                            <label for="publish_date" class="{{ $label }}">Day</label>
                            <input id="publish_date" type="date" x-model="publishDate" class="{{ $input }} mt-2 h-[41px]">
                        </div>
                        <div>
                            <label for="publish_time" class="{{ $label }}">Time</label>
                            <input id="publish_time" type="time" x-model="publishTime" class="{{ $input }} mt-2 h-[41px]">
                        </div>
                    </div>

                    <p x-show="publishDate && ! publishInPast()" class="rounded-[10px] bg-ocean-mist px-3 py-2.5 text-[13px] leading-5 text-ocean-deep">
                        This post will appear on <strong x-text="publishSummary()"></strong>.
                    </p>
                    <p x-show="publishInPast()" class="rounded-[10px] bg-danger/5 px-3 py-2.5 text-[13px] leading-5 text-danger" role="alert">
                        This moment has already passed. Pick a later day, or choose “Right now”.
                    </p>
                </div>

                {{-- The main action sits right under the choice, so nobody has to hunt for it. --}}
                <button type="submit" name="intent" value="publish"
                        class="mt-4 inline-flex h-11 w-full items-center justify-center rounded-full bg-ocean-bright text-[15px] font-bold text-white transition hover:bg-ocean"
                        x-text="publishWhen === 'later' ? 'Schedule post' : @js($publishLabels['now'])">{{ $publishLabels[$publishWhen] }}</button>
                <p class="mt-2 text-center text-xs text-muted">
                    {{ $isLive ? 'Want to take it off the blog? Use “Move to drafts” at the top.' : 'Not ready yet? Use “Save draft” at the top.' }}
                </p>
            </section>

            {{-- Details --}}
            <section class="rounded-[14px] border border-line bg-white p-4">
                <h2 class="text-[15px] font-bold text-copy-strong">Details</h2>

                <div class="mt-4 flex items-baseline justify-between">
                    <label for="blog_category_id" class="{{ $label }}">Category</label>
                    <a href="{{ route('admin.categories.index') }}" target="_blank" class="text-xs font-bold text-ocean">Manage categories</a>
                </div>
                <select id="blog_category_id" name="blog_category_id" required class="{{ $input }} mt-2 h-[41px]">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((int) old('blog_category_id', $post->blog_category_id) === $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <label for="excerpt" class="{{ $label }} mt-4">Excerpt</label>
                <textarea id="excerpt" name="excerpt" rows="3" maxlength="160" x-model="excerpt"
                          class="{{ $input }} mt-2 resize-none leading-[22px]"
                          placeholder="One or two sentences about the post"></textarea>
                <div class="mt-1 flex justify-between text-xs text-muted">
                    <span>Shown on the blog overview</span>
                    <span x-text="`${excerpt.length}/160`"></span>
                </div>

                <label for="author_name" class="{{ $label }} mt-4">Author</label>
                <select id="author_name" name="author_name" class="{{ $input }} mt-2 h-[41px]">
                    @foreach ($authors as $author)
                        <option value="{{ $author }}" @selected(old('author_name', $post->author_name) === $author)>{{ $author }}</option>
                    @endforeach
                </select>

                <div class="mt-4 flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold text-copy-strong" id="featured-label">Featured post</p>
                        <p class="text-xs text-muted">Show at the top of the blog</p>
                    </div>
                    <input type="hidden" name="is_featured" :value="featured ? 1 : 0">
                    <button type="button" role="switch" :aria-checked="featured.toString()" aria-labelledby="featured-label"
                            @click="featured = ! featured"
                            class="relative h-6 w-11 shrink-0 rounded-full transition"
                            :class="featured ? 'bg-ocean-bright' : 'bg-hairline'">
                        <span class="absolute top-[3px] h-[18px] w-[18px] rounded-full bg-white shadow transition-all"
                              :class="featured ? 'left-[23px]' : 'left-[3px]'"></span>
                    </button>
                </div>
            </section>

            {{-- Info note --}}
            <aside class="rounded-[14px] bg-ocean-mist p-4">
                <p class="flex items-center gap-2 text-sm font-bold text-ocean-deep">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-ocean-bright text-[13px] text-white">i</span>
                    Added automatically
                </p>
                <p class="mt-2 text-[13px] leading-5 text-copy">The donate banner and "Keep reading" appear below every post.</p>
            </aside>
        </div>
    </form>
</x-admin-layout>
