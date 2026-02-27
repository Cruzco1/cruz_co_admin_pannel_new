<html>
    <head>
        <meta name="viewport" content="width=device-width">
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>HeroBear Email Response</title>
    </head>
    <body>
        <img src="{{asset('images').'/'}}{{\App\Setting::first()->logo??''}}" style='width:100px; height:100px; text-align:center'>
        <br>
        <h1>Congrats!!!<br> Your Account is active now.</h1>
        <br>
        <h2>Login Credientials Are:</h2>
        <p>Your Email is {{$data['email']}}</p>
        <p>Your new password is {{$data['password']}}</p>
    </body>
</html>