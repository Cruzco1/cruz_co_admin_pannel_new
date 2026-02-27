<html>
    <head>
        <meta name="viewport" content="width=device-width">
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>HeroBear Email Response</title>
    </head>
    <body>
        <img src="{{asset('images').'/'}}{{\App\Setting::first()->logo??''}}" style='width:100px; height:100px; text-align:center'>
        <br>
        <p>The amount of <b>$ {{$data['amount']}}</b> has been added to your account with an <b>Id : {{$data['trans_id']}}</b> by <b>{{$data['name']}}</b></p>
    </body>
</html>