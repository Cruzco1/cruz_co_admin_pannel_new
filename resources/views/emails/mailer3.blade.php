<html>
    <head>
        <meta name="viewport" content="width=device-width">
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>HeroBear Email Response</title>
    </head>
    <body>
        <img src="{{asset('images').'/'}}{{\App\Setting::first()->logo??''}}" style='width:100px; height:100px; text-align:center'>
        <br>
        <h1>Hello <b>{{$data['name']}}</b></h1>
        <br>
        Your Transaction with the Id:{{$data['trans_id']}} of $ {{$data['amount']}} has been approved.
    </body>
</html>