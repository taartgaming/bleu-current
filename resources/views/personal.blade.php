<!DOCTYPE html>
<html lang="en">
{{-- 
[] Use Universal file for CSS
[] Make page dynamic + user must login
[] Use where needed components instead of having everything in this file
    Nav
    footer
[x] Add skeleton in case of slow internet
[x] Add lazy loading

--}}
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $user->name }} · Blue Current</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    {{-- This is pure for the demo, obviously will be organized after. --}}
  <x-profile-styles />
    <x-skeleton />
</head>

<body>

    <x-app-layout>
    <main class="container" aria-busy="true">

        <!-- ============ PROFILE HEADER ============ -->
        <section class="profile">
            <span class="sk-wrap sk sk--circle"><img loading="lazy" src="{{ $user->avatarUrl() }}" alt="Avatar of {{ $user->name }}" width="120" height="120"
                class="profile__avatar"></span>

            <div class="profile__info">
                <h1 class="profile__name sk">{{ $user->name }}</h1>
                <p class="profile__meta sk">Member since {{ $user->created_at->format('F Y') }}</p>

                @if ($badges->isNotEmpty())
                    <ul class="badges">
                        @foreach ($badges->take(4) as $badge)
                            <li class="badge sk sk--circle" title="{{ $badge->name }}"><img loading="lazy" src="{{ asset($badge->badge_picture) }}" alt="{{ $badge->name }}" width="26" height="26"></li>
                        @endforeach
                        @if ($badges->count() > 4)
                            <li class="badge badge--more sk sk--pill">+{{ $badges->count() - 4 }}</li>
                        @endif
                    </ul>
                @endif
            </div>

            @if ($isOwnProfile)
                <a href="{{ route('profile.edit') }}" class="btn btn--outline profile__action sk sk--pill">Edit profile</a>
            @endif
        </section>

        <!-- ============ STATS ============ -->
        <section class="stats">
            <div class="stat stat--highlight">
                <p class="stat__label">Total donated</p>
                <p class="stat__value sk">€ {{ number_format($totalDonated, 2, ',', '.') }}</p>
            </div>

            <div class="stat">
                <p class="stat__label">Last donation</p>
                @if ($lastDonation)
                    <p class="stat__value sk">€ {{ number_format($lastDonation->amount, 2, ',', '.') }}</p>
                @else
                    <p class="stat__value sk">–</p>
                @endif
            </div>

            <div class="stat">
                <p class="stat__label">Badges</p>
                <p class="stat__value sk">{{ $badges->count() }}</p>
            </div>

            <div class="stat">
                <p class="stat__label">Leaderboard</p>
                @if ($rank)
                    <p class="stat__value sk">#{{ $rank }}</p>
                @else
                    <p class="stat__value sk">–</p>
                @endif
            </div>
        </section>

        <!-- ============ CHALLENGES ============ -->
        <section class="challenges">
            <div class="section-head">
                <h2>Recent completed challenges</h2>
            </div>

            @if ($challenges->isEmpty())
                <p>No completed challenges yet.</p>
            @else
                <table class="table">
                    <thead>
                        <tr>
                            <th>Challenge</th>
                            <th class="col-date">Completed</th>
                            <th class="col-amount">Donated</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($challenges as $challenge)
                            <tr>
                                <td><span class="sk">{{ $challenge->title }}</span></td>
                                <td class="col-date"><span class="sk">{{ $challenge->completed }}</span></td>
                                <td class="col-amount">
                                    @if ($challenge->donated)
                                        <span class="sk">€ {{ number_format($challenge->donated, 2, ',', '.') }}</span>
                                    @else
                                        <span class="sk">–</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>
    </main>
</x-app-layout>
</body>

</html>
