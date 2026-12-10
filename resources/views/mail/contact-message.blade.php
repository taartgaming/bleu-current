<x-app-layout>


    <div class="bg-slate-100 p-10 font-sans">
        <div class="mx-auto max-w-xl rounded-xl bg-white">

            <div class="bg-sky-800 p-8 text-center">
                <h1 class="text-2xl font-bold text-white">
                    Thank you for contacting us!
                </h1>
            </div>

            <div class="p-8 text-slate-700">
                <p class="mb-4">Dear {{ $name }},</p>

                <p class="mb-6">
                    We have successfully received your message
                    and will get back to you as soon as possible.
                </p>

                <h2 class="mb-4 text-lg font-bold text-sky-800">
                    Your submitted details:
                </h2>

                <div class="rounded-lg bg-slate-100 p-5">
                    <p><strong>Subject:</strong> {{ $subject }}</p>
                    <p><strong>Your message:</strong> {{ $contactMessage }}</p>
                </div>

                <p class="mt-6">
                    Kind regards,<br>
                    The BlueCurrent Team
                </p>
            </div>

        </div>
    </div>


</x-app-layout>





