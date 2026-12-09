<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/ourMission.css') }}">

    <main>
        <section id="sec1">
            <div id="ourMission">
                <div class="missionText">
                    <h1>Who we are</h1>
                    <p>
                        We are Blue Current, an organization dedicated to cleaner oceans and a plastic-free future.
                        Our ocean is one of the most important parts of our planet,
                        but it is increasingly threatened by plastic pollution.
                    </p>
                    <p>
                        We believe a cleaner ocean starts with action.
                        Through innovation, awareness and collaboration, we want to bring about positive change.
                        Together with people who share the same passion, we work toward a future
                        in which people and nature can live in harmony.
                    </p>
                </div>
                <div class="media">
                    <img src="{{ asset('images/turtleSwimmingVideo.png') }}" alt="An educational video about our mission and why we care as Blue Current">
                </div>
            </div>
        </section>

        <section id="sec2">
            <div id="whyWeCare">
                <div class="media">
                    <img src="{{ asset('images/blueOcean.jpg') }}" alt="The blue ocean under a sky with white clouds">
                </div>
                <div class="whyCard">
                    <h1>What we do</h1>
                    <p>
                        At Blue Current, we work to combat plastic pollution in oceans and rivers.
                        We want to tackle not only the plastic that is already in the water,
                        but also prevent new plastic from entering our oceans.
                    </p>
                    <p>
                        We do this by raising awareness of the problem, supporting solutions
                        and inspiring people to handle plastic more consciously.
                    </p>
                </div>
            </div>
        </section>

        <section id="extra-text">
            <div class="extraBlock" id="extra1">
                <h1>Where we are</h1>
                <p>
                    Blue Current is based in the Netherlands, but our mission knows no borders.
                    Plastic pollution is a global problem that affects oceans, rivers
                    and ecosystems all over the world.
                </p>
                <p>
                    From local waters to the largest oceans: we believe change has to start everywhere.
                    By working together with people, organizations and communities,
                    we want to contribute to cleaner waters worldwide.
                </p>
            </div>

            <div class="extraBlock" id="extra2">
                <h1>Why we do this</h1>
                <p>
                    The ocean is indispensable for life on Earth. It is home to millions of marine animals,
                    plays an important role in our climate and is essential to the balance of our planet.
                </p>
                <p>
                    Yet plastic ends up in our oceans every day.
                    This threatens marine life, damages ecosystems and affects future generations.
                </p>
                <p>We believe this has to change.</p>
                <p>
                    At Blue Current, we believe we are not powerless in the face of this problem.
                    With the right effort, collaboration and innovative ideas, we can truly make a difference.
                </p>
            </div>

            <div class="extraBlock" id="extra3">
                <h1>How you can help</h1>
                <p>
                    A cleaner ocean starts with all of us.
                    You don't have to be a scientist or an environmental expert to make a difference.
                    Every small action can contribute to a bigger result.
                </p>
                <ul class="helpList">
                    <li>Choose reusable products more often and avoid single-use plastic.</li>
                    <li>Join local beach, river or cleanup events.</li>
                    <li>Share our mission and inform others about plastic pollution.</li>
                    <li>Help us by staying involved and supporting our initiatives.</li>
                    <li>Bring your ideas, knowledge or organization together with Blue Current.</li>
                </ul>
            </div>
        </section>

        <section id="sec3">
            <div id="pillars">
                <div id="reduce">
                    <img src="{{ asset('images/trash.jpg') }}" alt="A trash can">
                    <h1>Reduce plastic pollution</h1>
                    <p>Keep plastic out of our oceans and coastal environments.</p>
                </div>

                <div id="restore">
                    <img src="{{ asset('images/coral.jpg') }}" alt="A coral piece">
                    <h1>Restore marine habitats</h1>
                    <p>Bring ocean ecosystems back to life.</p>
                </div>

                <div id="inspire">
                    <img src="{{ asset('images/planet.jpg') }}" alt="Earth globe">
                    <h1>Inspire action</h1>
                    <p>Empower people and communities to make a difference.</p>
                </div>
            </div>
        </section>

        <section id="sec4">
            <div id="joinUs">
                <h1>Be part of our mission</h1>
                <p>Together, we can create cleaner oceans and a healthier planet.</p>
                <a id="donateButton" href="{{ url('/donate') }}">Donate Today &rarr;</a>
            </div>
        </section>
    </main>
</x-app-layout>
