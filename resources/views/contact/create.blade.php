@vite([
    'resources/css/app.css',
    'resources/js/app.js',
])

<x-app-layout>

    <h1 class="contact_title"> Contact page</h1>

    <form class="contact_form" action="{{route('contact.store')}}" method="post">
        @csrf

        <div>
            <label class="contact_label" for="name"> Company name </label>
            <input class="contact_input" type="text" name="name" id="name" value="{{old('name')}}">
            @error('name')
            <span class="contact_error text-red-500">{{$message}}</span>
            @enderror
        </div>

        <div>
            <label class="contact_label" for="email"> Email </label>
            <input class="contact_input" type="email" name="email" id="email" value="{{old('email')}}">
            @error('email')
            <span class="contact_error text-red-500">{{$message}}</span>
            @enderror
        </div>

        <div>
            <label class="contact_label" for="subject"> Subject </label>
            <select class="contact_input" name="subject" id="subject">
                <option value="">Select a subject</option>
                <option
                    value="Question about donation" {{ old('subject') == 'Question about donation' ? 'selected' : '' }}>
                    Question
                    about donation
                </option>
                <option value="Technical problem" {{ old('subject') == 'Technical problem' ? 'selected' : '' }}>
                    Technical problem
                </option>
                <option value="Other" {{ old('subject') == 'Other' ? 'selected' : '' }}>Other</option>
            </select>
            @error('subject')
            <span class="contact_error text-red-500">{{$message}}</span>
            @enderror
        </div>

        <div>
            <label class="contact_label" for="message"> Message </label>
            <textarea class="contact_textarea" name="message" id="message">{{old('message')}}</textarea>
            @error('message')
            <span class="contact_error text-red-500">{{$message}}</span>
            @enderror
        </div>
        <input class="contact_save" type="submit" value="save">

    </form>
</x-app-layout>


{{--    <?php--}}

{{--    use PHPMailer\PHPMailer\PHPMailer;--}}
{{--    use PHPMailer\PHPMailer\Exception;--}}

{{--    require 'settings.php';--}}
{{--    require 'vendor/autoload.php';--}}

{{--    $mail = new PHPMailer(true);--}}

{{--    if ($_SERVER['REQUEST_METHOD'] === 'POST') {--}}


{{--        $firstName = $_POST['name'];--}}
{{--        $lastName = $_POST['lastname'];--}}
{{--        $email = $_POST['email'];--}}
{{--        $question = $_POST['question'];--}}


{{--        try {--}}
{{--            $mail->isSMTP();--}}
{{--            $mail->Host = 'smtp.gmail.com';--}}
{{--            $mail->SMTPAuth = true;--}}
{{--            $mail->Username = 'davenagesser12@gmail.com';--}}
{{--            $mail->Password = 'goqf uitz ayoc qwqa';--}}
{{--            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;--}}
{{--            $mail->Port = 587;--}}

{{--            $mail->setFrom('davenagesser12@gmail.com', 'Nieuwe vraag');--}}
{{--            $mail->addAddress('cle2mail123@gmail.com');--}}

{{--            $mail->isHTML(true);--}}
{{--            $mail->CharSet = 'UTF-8';--}}
{{--            $mail->Encoding = 'base64';--}}
{{--            $mail->Subject = 'Confirmation of your partnership application';--}}
{{--            $mail->Body = "<h1>Nieuwe vraag</h1>--}}
{{--                       <p><strong>{$firstName} {$lastName}</strong></p>--}}
{{--                       <p>{$email}</p>--}}
{{--                       <p>{$question}</p>--}}
{{--";--}}
{{--            $succesMessage = '';--}}
{{--            $mail->send();--}}
{{--            $succesMessage = 'De mail is succesvol verzonden!!!';--}}
{{--        } catch (Exception $e) {--}}
{{--            echo "Fout: {$mail->ErrorInfo}";--}}
{{--        }--}}
{{--    }--}}

{{--    ?>--}}

