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
    <title>Name of company · Blue Current</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    {{-- This is pure for the demo, obviously will be organized after. --}}
  <x-profile-styles />
    <x-skeleton />
</head>

<body>

    <main class="container" aria-busy="true">

        <!-- ============ PROFILE HEADER ============ -->
        <section class="profile">
            <span class="sk-wrap sk sk--circle"><img loading="lazy" src="{{ asset('images/avatar-chicken.svg') }}" alt="Avatar of Peckmind" width="120" height="120"
                class="profile__avatar"></span>

            <div class="profile__info">
                <h1 class="profile__name sk">Peckmind</h1>
                <p class="profile__meta sk">Member since March 2025</p>

                <ul class="badges">
                    <li class="badge sk sk--circle" title="First donation"><img loading="lazy" src="{{ asset('images/badges/badge-1.png') }}"alt="First donation" width="26" height="26"></li>
                    <li class="badge sk sk--circle" title="Holiday donor"><img loading="lazy" src="{{ asset('images/badges/badge-2.png') }}"alt="Holiday donor" width="26" height="26"></li>
                    <li class="badge sk sk--circle" title="Recycler"><img loading="lazy" src="{{ asset('images/badges/badge-3.png') }}"alt="Recycler" width="26" height="26"></li>
                    <li class="badge sk sk--circle" title="Top 50"><img loading="lazy" src="{{ asset('images/badges/badge-4.png') }}" alt="Top 50"width="26" height="26"></li>
                    {{-- badges achieved total - the last 4 achieved if less than 3 are achieved don't show this under. --}}
                    <li class="badge badge--more sk sk--pill">+8</li>
                </ul>
            </div>

            <a href="#" class="btn btn--outline profile__action sk sk--pill">Manage subscription</a>
        </section>

        <!-- ============ STATS ============ -->
        <section class="stats">
            <div class="stat stat--highlight">
                <p class="stat__label">Total donated</p>
                <p class="stat__value sk">€ 1.250,00</p>
            </div>
            <div class="stat">
                <p class="stat__label">Last donation</p>
                <p class="stat__value sk">€ 5,00</p>
            </div>
            <div class="stat">
                <p class="stat__label">Badges</p>
                <p class="stat__value sk">12</p>
            </div>
            <div class="stat">
                <p class="stat__label">Leaderboard</p>
                <p class="stat__value sk">#34</p>
            </div>
        </section>

        <!-- ============ CHALLENGES ============ -->
        <section class="challenges">
            <div class="section-head">
                <h2>Recent completed challenges</h2>
                <a href="#" class="link">View all</a>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>Challenge</th>
                        <th class="col-date">Completed</th>
                        <th class="col-amount">Donated</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="sk">Donate for the first time</span></td>
                        <td class="col-date"><span class="sk">a second ago</span></td>
                        <td class="col-amount"><span class="sk">€ 25,00</span></td>
                    </tr>
                    <tr>
                        <td><span class="sk">Donate a total of €100 or more</span></td>
                        <td class="col-date"><span class="sk">a minute ago</span></td>
                        <td class="col-amount"><span class="sk">€ 100,00</span></td>
                    </tr>
                    <tr>
                        <td><span class="sk">Donate a million</span></td>
                        <td class="col-date"><span class="sk">an hour ago</span></td>
                        <td class="col-amount"><span class="sk">€ 1.000.000,00</span></td>
                    </tr>
                    <tr>
                        <td><span class="sk">Donate on a holiday</span></td>
                        <td class="col-date"><span class="sk">a day ago</span></td>
                        <td class="col-amount"><span class="sk">€ 25,00</span></td>
                    </tr>
                </tbody>
            </table>
        </section>

    </main>
</body>

</html>
