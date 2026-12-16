<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oceanic Coffee Co. · Blue Current</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    {{-- This is pure for the demo, obviously will be organized and dnymically after.  --}}
    <x-profile-styles/>

    <x-skeleton/>
</head>
<body>

<main class="container" aria-busy="true">

    <!-- ============ COMPANY HEADER ============ -->
    <section class="profile">
        {{-- dynamic. company profile picture --}}
        <span class="sk-wrap sk sk--circle"><img loading="lazy" src="{{ asset('images/avatar-oceanic-coffee.png') }}"
                                                 alt="Profile picture of Oceanic Coffee Co." width="120" height="120"
                                                 class="profile__avatar"></span>

        <div class="profile__info">
            <div class="profile__title">
                {{-- dynamic. name --}}
                <h1 class="profile__name sk">Oceanic Coffee Co.</h1>
                {{-- dynamic. only show when the business is a verified partners --}}
                <span class="verified sk sk--pill">
            <svg width="14" height="14" viewBox="0 0 14 14" aria-hidden="true"><circle cx="7" cy="7" r="7"
                                                                                       fill="#01CBE1"/><path
                    d="M4 7.2l2 2 4-4.2" fill="none" stroke="#fff" stroke-width="1.6" stroke-linecap="round"
                    stroke-linejoin="round"/></svg>
            Verified partner
          </span>
            </div>
            {{-- dynamic. other info from the business --}}
            <p class="profile__meta sk">Coffee &amp; hospitality · Amsterdam · Partner since January 2025</p>

            {{-- dynamic. see which badges the business has achieved; if more than 4 completed show the remaining count in a pill. --}}
            <ul class="badges">
                <li class="badge sk sk--circle" title="First donation"><img loading="lazy"
                                                                            src="{{ asset('images/badges/badge-1.png') }}"
                                                                            alt="First donation" width="26" height="26">
                </li>
                <li class="badge sk sk--circle" title="Holiday donor"><img loading="lazy"
                                                                           src="{{ asset('images/badges/badge-2.png') }}"
                                                                           alt="Holiday donor" width="26" height="26">
                </li>
                <li class="badge sk sk--circle" title="Recycler"><img loading="lazy"
                                                                      src="{{ asset('images/badges/badge-3.png') }}"
                                                                      alt="Recycler" width="26" height="26"></li>
                <li class="badge sk sk--circle" title="Top 50"><img loading="lazy"
                                                                    src="{{ asset('images/badges/badge-4.png') }}"
                                                                    alt="Top 50" width="26" height="26"></li>
                <li class="badge badge--more sk sk--pill">+14</li>
            </ul>
        </div>

        <a href="#" class="btn btn--outline profile__action sk sk--pill">Manage partnership</a>
    </section>

    <!-- ============ STATS. ALL DYNAMIC ============ -->
    <section class="stats">
        <div class="stat stat--highlight">
            <p class="stat__label">Total donated</p>
            <p class="stat__value sk">€ 48.500,00</p>
        </div>
        <div class="stat">
            <p class="stat__label">This month</p>
            <p class="stat__value sk">€ 2.150,00</p>
        </div>
        <div class="stat">
            <p class="stat__label">Challenges completed</p>
            <p class="stat__value sk">8</p>
        </div>
        <div class="stat">
            <p class="stat__label">Company ranking</p>
            <p class="stat__value sk">#5</p>
        </div>
    </section>

    <!-- ============ YEAR GOAL. DYNAMIC ============ -->
    <section class="goal">
        <div class="goal__head">
            <h2 class="goal__title">{{ date('Y') }} donation goal</h2>
            <p class="goal__amount sk">€ 48.500 <span>of € 60.000 · 81%</span></p>
        </div>
        {{-- dynamic. width = donated / goal --}}
        <div class="goal__bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="81"
             aria-label="Donation goal progress">
            <div class="goal__fill" style="width: 81%"></div>
        </div>
    </section>

    <div class="challenges">


        <!-- ============ COMPANY CHALLENGES. DYNAMIC ============ -->
        <section>
            <div class="section-head">
                <h2>Company challenges</h2>
                <a href="#" class="link">View all</a>
            </div>

            <table class="table">
                <thead>
                <tr>
                    <th>Challenge</th>
                    <th class="col-amount">Status</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td><span class="sk">Donate € 10.000 in one month</span></td>
                    <td class="col-amount"><span class="status--done sk">Completed</span></td>
                </tr>
                <tr>
                    <td><span class="sk">Sponsor a beach cleanup</span></td>
                    <td class="col-amount"><span class="status--done sk">Completed</span></td>
                </tr>
                <tr>
                    <td><span class="sk">Donate every month in {{ date('Y') }}</span></td>
                    <td class="col-amount"><span class="sk">11/12</span></td>
                </tr>
                <tr>
                    <td><span class="sk">Reach € 50.000 donated</span></td>
                    <td class="col-amount"><span class="sk">97%</span></td>
                </tr>
                </tbody>
            </table>
        </section>

    </div>

</main>

</body>
</html>
