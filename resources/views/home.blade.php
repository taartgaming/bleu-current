@vite([
    'resources/css/app.css',
    'resources/js/app.js',
])

<body>
<main>

    <div class="intro-container">
        <h1 class="title"> Together for a healthier Ocean </h1>
        <div class="intro-text-button">
            <p class="intro"> We're working to protect life, restore marine habitats and inspire lasting change</p>
            <a href="/" class="home-button-to-donate"> Donate </a>
        </div>
        <div class="home-button-to-our-mission">
            <a href="/" class="read-more-button"> Read more</a>
        </div>
    </div>


    <div class="information-website">
        <div class="date-foundation">
            <p class="amount"> Oct 2026</p>
            <p class="information-value"> Founded in</p>
        </div>
        <hr>
        <div class="total-removed-trash">
            <p class="amount"> 56.1M</p>
            <p class="information-value">Trash removed out the oceans</p>
        </div>
        <hr>
        <div class="total-investors">
            <p class="amount"> 50.605</p>
            <p class="information-value"> Investors</p>
        </div>
    </div>

    <div class="who-are-we">
        <div class="who-are-we-info">
            <h2 class="who-are-we-title"> Who are we?</h2>
            <p class="who-are-we-text"> At BlueCurrent, we believe that a healthy ocean is essential
                for a healthy planet. We are dedicated to protecting marine
                life, restoring ocean ecosystems and raising awareness about
                the challenges our oceans face. Through action, education and collaboration, we aim to create
                a future where people and marine life can thrive together
            </p>
        </div>
        <div class="who-are-we-image">
            <img
                src="{{ asset('images / home - who - are - we . png') }}"
                alt="Photo of bluecurrent that are cleaning the ocean">
        </div>
    </div>

    <div class="what-do-we-do">
        <div class="what-do-we-do-image">
            <img
                src="{{ asset('images / home - what - we -do.png') }}"
                alt="Trash that are removing from the water">
        </div>

        <div class="what-do-we-do-info">
            <h2 class="what-do-we-do-title"> What do we do?</h2>
            <p class="what-do-we-do-text"> At BlueCurrent, we take action to make a real difference for our
                oceans. We work to remove harmful waste from marine environments,
                protect vulnerable marine species and restore damaged habitats.
                Through clean-up initiatives, awareness campaigns and collaboration
                with others, we aim to reduce ocean pollution and create a cleaner,
                healthier ocean for future generations</p>
        </div>
    </div>

    <div class="background-home">
        <p class="donation-text"> Every Donation brings us one step closer to cleaner oceans and a plastic free future.
            Together we can make a real difference</p>
        <button class="button-to-donation"> Donate now -></button>


        <div class="partnerships">
            <p> Our partnerships </p>
            <div class="partnership-container">
                <img src="">
                <img src="">
                <img src="">
                <img src="">
                <img src="">
                <img src="">
            </div>
        </div>

        <div class="get-involved">
            <div class="donate-to-our-cause">
                <h3> Donate to our cause </h3>
                <p> Every contribution empowers us to continue our innovative cleanup efforts. Together,
                    we can create a cleaner future for our oceans! </p>
                <div class="links-to-donate-to-our-cause">
                    <a href="/" class="button-to-donation-to-our-cause"> Donate </a>
                    <a href="/" class="button-to-learn-more"> Learn more</a>
                </div>
            </div>

            <div class="partner-with-us">
                <h3>Partner with us</h3>
                <p> Does your company, organization or foundation want to be part of the scale-up?
                    Get in touch with us and let's explore how we can work together to make a real impact on ocean
                    conservation
                </p>
                <div class="links-to-partner-with-us">
                    <a href="/" class="button-to-be-partner"> Partner with us </a>
                    <a href="/" class="button-to-contact-us"> Contact us </a>
                </div>
            </div>

            <div class="join-the-crew">
                <h3> Join the crew </h3>
                <p> We are always looking for new bright people to join the mission . Be part of a driven group of
                    experts .
                    Who see the “impossible” as temporary </p>
                <div class="links-to-join-the-crew">
                    <a href="/" class="button-to-join-the-crew"> See job openings </a>
                </div>
            </div>
        </div>
    </div>
</main>
</body>





