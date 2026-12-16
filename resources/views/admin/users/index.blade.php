{{-- Users: list on the left, edit panel on the right (same layout as the categories page). --}}
@php
    $input = 'block w-full rounded-[10px] border-hairline text-sm text-copy-strong focus:border-ocean-bright focus:ring-ocean-bright';
    $label = 'block text-[13px] font-bold text-copy-strong';
    $filters = array_filter(['search' => $search, 'role' => $role], 'filled');
    $isSelf = $user && $user->is(auth()->user());
    $roleOptions = $roles->mapWithKeys(fn ($item) => [$item->id => ucfirst($item->name)])->all();
@endphp

<x-admin-layout title="Users">
    <x-slot:breadcrumb>
        <span class="font-bold text-copy-strong">Users</span>
    </x-slot:breadcrumb>

    <div class="mx-auto w-full max-w-[1122px]">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <h1 class="text-[28px] font-bold text-ocean-deep">Users</h1>

        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="search" name="search" value="{{ $search }}" placeholder="Search name or email"
                   class="{{ $input }} h-9 w-60">
            <x-select name="role" label="Filter by role" :options="['' => 'All roles'] + $roleOptions" :selected="$role" submit-on-change
                      button-class="h-9 min-w-[140px] rounded-[10px] border border-hairline bg-white px-3 text-sm text-copy-strong" />
            <button type="submit" class="inline-flex h-9 items-center rounded-full border border-hairline bg-white px-4 text-sm text-copy-strong hover:bg-canvas">Search</button>
            @if ($filters)
                <a href="{{ route('admin.users.index') }}" class="text-xs text-muted hover:text-copy-strong">Clear</a>
            @endif
        </form>
    </div>

    @if ($errors->any())
        <div class="mt-4 rounded-[10px] border border-danger/30 bg-danger/5 px-4 py-3 text-sm text-danger" role="alert">
            <p class="font-bold">{{ $errors->has('user') ? 'The user was not deleted:' : 'The user was not saved:' }}</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mt-6 grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_337px]">
        {{-- List --}}
        <section class="overflow-hidden rounded-[14px] border border-line bg-white">
            @if ($users->isEmpty())
                <p class="p-10 text-center text-sm text-muted">{{ $filters ? 'No users match your search.' : 'No users yet.' }}</p>
            @else
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-hairline-soft bg-canvas text-xs uppercase text-muted">
                        <tr>
                            <th class="px-6 py-3 font-bold">User</th>
                            <th class="px-6 py-3 font-bold">Role</th>
                            <th class="hidden px-6 py-3 font-bold md:table-cell">Joined</th>
                            <th class="px-6 py-3"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-hairline-soft">
                        @foreach ($users as $item)
                            <tr @class(['bg-ocean-mist/50' => $user && $item->is($user)])>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $item->avatarUrl() }}" alt="" class="h-10 w-10 shrink-0 rounded-full object-cover">
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.users.edit', [$item, ...$filters]) }}" class="font-bold text-copy-strong hover:text-ocean">{{ $item->name }}</a>
                                            @if ($item->is(auth()->user()))
                                                <span class="ml-1 text-xs text-muted">(you)</span>
                                            @endif
                                            <p class="truncate text-xs text-muted">{{ $item->email }}</p>
                                            @if ($item->business)
                                                <p class="truncate text-xs text-copy">{{ $item->business->name }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($item->isAdmin())
                                        {{-- Admin roles can't be changed, not even your own, so nobody gets locked out. --}}
                                        <span class="inline-flex rounded-full bg-ocean-deep px-2.5 py-0.5 text-xs font-bold text-white"
                                              title="{{ $item->is(auth()->user()) ? 'You cannot take away your own admin role' : 'You cannot change the role of another admin' }}">{{ ucfirst($item->role?->name ?? 'none') }}</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.users.role', [$item, ...$filters]) }}">
                                            @csrf
                                            @method('PATCH')
                                            <x-select name="role_id" :label="'Role of '.$item->name" :options="$roleOptions" :selected="$item->role_id" submit-on-change
                                                      class="inline-block"
                                                      :button-class="'h-7 rounded-full px-3 text-xs font-bold '.($item->isAdmin() ? 'bg-ocean-deep text-white' : 'bg-ocean-mist text-ocean')" />
                                        </form>
                                    @endif
                                </td>
                                <td class="hidden whitespace-nowrap px-6 py-4 text-sm md:table-cell">
                                    @if ($item->created_at)
                                        <x-time-ago :time="$item->created_at" />
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-4">
                                        <a href="{{ route('users.show', $item) }}" target="_blank" class="text-copy hover:text-copy-strong">View</a>
                                        <a href="{{ route('admin.users.edit', [$item, ...$filters]) }}" class="font-bold text-ocean">Edit</a>
                                        @if ($item->is(auth()->user()))
                                            <span class="cursor-not-allowed text-copy/40" title="You cannot delete your own account here">Delete</span>
                                        @else
                                            <form method="POST" action="{{ route('admin.users.destroy', [$item, ...$filters]) }}"
                                                  data-confirm-title="Delete this user?"
                                                  data-confirm="“{{ $item->name }}” and their badges and challenge progress will be deleted. Their donations and blog posts are kept. This cannot be undone.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-danger hover:underline">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if ($users->hasPages())
                    <div class="border-t border-hairline-soft px-6 py-3">
                        {{ $users->links() }}
                    </div>
                @endif
            @endif
        </section>

        {{-- Edit panel --}}
        @if (! $user)
            <section class="rounded-[14px] border border-line bg-white p-4">
                <h2 class="text-[15px] font-bold text-copy-strong">Edit user</h2>
                <p class="mt-2 text-sm text-muted">Pick a user on the left to change their profile, role or picture.</p>
                <p class="mt-4 text-xs text-muted">{{ $users->total() }} {{ Str::plural('user', $users->total()) }}{{ $filters ? ' found' : ' in total' }}.</p>
            </section>
        @else
            <form method="POST" enctype="multipart/form-data" action="{{ route('admin.users.update', [$user, ...$filters]) }}"
                  x-data="{
                      avatarUrl: @js($user->avatar ? $user->avatarUrl() : null),
                      avatarPreview: null,
                      avatarRemoved: false,
                      async pickAvatar(event) {
                          {{-- Same width the server scales avatars to (Admin\UserController). --}}
                          const file = await this.$shrinkInputImage(event.target, 400);
                          if (! file) return;
                          if (this.avatarPreview) URL.revokeObjectURL(this.avatarPreview);
                          this.avatarPreview = URL.createObjectURL(file);
                          this.avatarRemoved = false;
                      },
                      removeAvatar() {
                          if (this.avatarPreview) URL.revokeObjectURL(this.avatarPreview);
                          this.avatarPreview = null;
                          this.avatarRemoved = this.avatarUrl !== null;
                          this.avatarUrl = null;
                          this.$refs.avatarInput.value = '';
                      },
                  }"
                  class="space-y-4">
                @csrf
                @method('PUT')

                <section class="rounded-[14px] border border-line bg-white p-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-[15px] font-bold text-copy-strong">Edit user</h2>
                        <a href="{{ route('admin.users.index', $filters) }}" class="text-xs text-muted hover:text-copy-strong">Cancel</a>
                    </div>

                    {{-- Profile picture --}}
                    <div class="mt-4 flex items-center gap-4">
                        <img :src="avatarPreview || avatarUrl || @js(asset('images/default.png'))" alt=""
                             class="h-16 w-16 shrink-0 rounded-full object-cover">
                        <div class="flex flex-wrap gap-2">
                            <label class="inline-flex h-8 cursor-pointer items-center rounded-full border border-hairline bg-white px-4 text-[13px] text-copy-strong hover:bg-canvas">
                                <span x-text="(avatarPreview || avatarUrl) ? 'Replace' : 'Upload picture'"></span>
                                <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="sr-only"
                                       x-ref="avatarInput" @change="pickAvatar($event)">
                            </label>
                            <button type="button" x-show="avatarPreview || avatarUrl" @click="removeAvatar()"
                                    class="inline-flex h-8 items-center rounded-full border border-hairline bg-white px-4 text-[13px] text-danger hover:bg-canvas">
                                Remove
                            </button>
                        </div>
                    </div>
                    <input type="hidden" name="remove_avatar" :value="avatarRemoved ? 1 : 0">
                    <p class="mt-1 text-xs text-muted">JPG, PNG or WebP. Removed? The default picture is shown.</p>

                    <label for="name" class="{{ $label }} mt-4">Name</label>
                    <input id="name" name="name" type="text" required maxlength="255" value="{{ old('name', $user->name) }}"
                           class="{{ $input }} mt-2 h-[41px]">
                    <p class="mt-1 text-xs text-muted">Profile link: /users/{{ $user->slug }} (changes with the name)</p>

                    <label for="email" class="{{ $label }} mt-4">Email</label>
                    <input id="email" name="email" type="email" required maxlength="255" value="{{ old('email', $user->email) }}"
                           class="{{ $input }} mt-2 h-[41px]">
                    <label class="mt-2 flex items-center gap-2 text-xs text-copy">
                        <input type="hidden" name="email_verified" value="0">
                        <input type="checkbox" name="email_verified" value="1" class="rounded border-hairline text-ocean-bright focus:ring-ocean-bright"
                               @checked(old('email_verified', $user->email_verified_at !== null))>
                        Email verified
                        @if ($user->email_verified_at)
                            <span class="text-muted">({{ $user->email_verified_at->format('j M Y') }})</span>
                        @endif
                    </label>

                    <label for="role_id" class="{{ $label }} mt-4">Role</label>
                    @if ($user->isAdmin())
                        <input type="hidden" name="role_id" value="{{ $user->role_id }}">
                        <p id="role_id" class="mt-2">
                            <span class="inline-flex rounded-full bg-ocean-deep px-2.5 py-0.5 text-xs font-bold text-white">{{ $roleOptions[$user->role_id] ?? 'Admin' }}</span>
                        </p>
                        <p class="mt-1 text-xs text-muted">{{ $isSelf ? 'You cannot take away your own admin role.' : 'You cannot change the role of another admin.' }}</p>
                    @else
                        <x-select id="role_id" name="role_id" :options="$roleOptions" :selected="old('role_id', $user->role_id)" class="mt-2" />
                    @endif

                    <label for="business_id" class="{{ $label }} mt-4">Business</label>
                    <x-select id="business_id" name="business_id" :options="['' => 'No business'] + $businesses->pluck('name', 'id')->all()"
                              :selected="old('business_id', $user->business_id)" class="mt-2" />

                    <button type="submit"
                            class="mt-5 inline-flex h-9 w-full items-center justify-center rounded-full bg-ocean-bright text-sm font-bold text-white transition hover:bg-ocean">
                        Save user
                    </button>
                </section>

                {{-- Read-only profile facts --}}
                <section class="rounded-[14px] border border-line bg-white p-4">
                    <h2 class="text-[15px] font-bold text-copy-strong">Profile</h2>
                    <dl class="mt-3 grid grid-cols-2 gap-y-2 text-[13px]">
                        <dt class="text-muted">Joined</dt>
                        <dd>
                            @if ($user->created_at)
                                <x-time-ago :time="$user->created_at" align="right" />
                            @endif
                        </dd>
                        <dt class="text-muted">Last updated</dt>
                        <dd class="text-right text-copy-strong">{{ $user->updated_at?->diffForHumans() }}</dd>
                        <dt class="text-muted">Badges</dt>
                        <dd class="text-right text-copy-strong">{{ $user->badges_count }}</dd>
                        <dt class="text-muted">Challenges done</dt>
                        <dd class="text-right text-copy-strong">{{ $completedChallenges }}</dd>
                        <dt class="text-muted">Blog posts</dt>
                        <dd class="text-right text-copy-strong">{{ $user->blog_posts_count }}</dd>
                    </dl>
                    <a href="{{ route('users.show', $user) }}" target="_blank"
                       class="mt-4 inline-flex text-[13px] font-bold text-ocean hover:underline">View public profile</a>
                </section>
            </form>
        @endif
    </div>
    </div>
</x-admin-layout>
