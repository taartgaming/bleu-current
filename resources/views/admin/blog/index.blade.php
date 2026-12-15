<x-admin-layout title="Blog posts">
    <x-slot:breadcrumb>
        <span class="font-bold text-copy-strong">Blog posts</span>
    </x-slot:breadcrumb>

    <x-slot:actions>
        <a href="{{ route('blog.index') }}" class="text-sm text-copy hover:text-copy-strong">View blog</a>
        <a href="{{ route('admin.categories.index') }}" class="text-sm text-copy hover:text-copy-strong">Categories</a>
        <a href="{{ route('admin.blog.create') }}"
           class="inline-flex h-9 items-center rounded-full bg-ocean-bright px-6 text-sm font-bold text-white transition hover:bg-ocean">
            New post
        </a>
    </x-slot:actions>

    <h1 class="text-[28px] font-bold text-ocean-deep">Blog posts</h1>

    <div class="mt-6 overflow-hidden rounded-[14px] border border-line bg-white">
        @if ($posts->isEmpty())
            <p class="p-10 text-center text-sm text-muted">
                No posts yet. <a href="{{ route('admin.blog.create') }}" class="font-bold text-ocean">Write the first one →</a>
            </p>
        @else
            <table class="w-full text-left text-sm">
                <thead class="border-b border-hairline-soft bg-canvas text-xs uppercase text-muted">
                    <tr>
                        <th class="px-6 py-3 font-bold">Title</th>
                        <th class="hidden px-6 py-3 font-bold md:table-cell">Category</th>
                        <th class="px-6 py-3 font-bold">Status</th>
                        <th class="hidden px-6 py-3 font-bold md:table-cell">Publish on</th>
                        <th class="px-6 py-3"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline-soft">
                    @foreach ($posts as $post)
                        @php
                            $state = match (true) {
                                $post->isPublished() => ['Published', 'bg-ocean-bright'],
                                $post->status === \App\Models\BlogPost::STATUS_PUBLISHED => ['Scheduled', 'bg-ocean'],
                                default => ['Draft', 'bg-warning'],
                            };
                        @endphp
                        <tr>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.blog.edit', $post) }}" class="font-bold text-copy-strong hover:text-ocean">
                                    {{ $post->title }}
                                </a>
                                @if ($post->is_featured)
                                    <span class="ml-2 rounded-full bg-ocean-mist px-2 py-0.5 text-[11px] font-bold text-ocean">Featured</span>
                                @endif
                            </td>
                            <td class="hidden px-6 py-4 md:table-cell">{{ $post->category->name }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-2 text-copy-strong">
                                    <span class="h-2 w-2 rounded-full {{ $state[1] }}"></span>{{ $state[0] }}
                                </span>
                            </td>
                            <td class="hidden px-6 py-4 text-muted md:table-cell">
                                {{ $post->published_at?->format('j M Y, H:i') ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-4">
                                    <a href="{{ route('admin.blog.preview', $post) }}" class="text-copy hover:text-copy-strong">Preview</a>
                                    <a href="{{ route('admin.blog.edit', $post) }}" class="font-bold text-ocean">Edit</a>
                                    <form method="POST" action="{{ route('admin.blog.destroy', $post) }}"
                                          data-confirm-title="Delete this post?"
                                          data-confirm="“{{ $post->title }}” will be deleted. This cannot be undone.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-danger hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    @if ($posts->hasPages())
        <div class="mt-6">{{ $posts->links() }}</div>
    @endif
</x-admin-layout>
