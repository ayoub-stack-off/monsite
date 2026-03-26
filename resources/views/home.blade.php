<!DOCTYPE html>
<html>
<head>
    <title>Accueil</title>
    <style>
        body {
            background: #FFFC00;
            text-align: center;
            margin-top: 100px;
            font-family: Arial;
        }

        .box {
            background: white;
            padding: 30px;
            width: 350px;
            margin: auto;
            border-radius: 15px;
        }
    </style>
</head>
<body>

<div class="box">
    <h1>Bienvenue {{ $username }} 👻</h1>
    <p>Bienvenue dans la page</p>
</div>

</body>
</html>