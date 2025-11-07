<html>
 <head>
 <meta charset="UTF-8">
 <title>{{ $bb->title }} :: Объявления</title>
 . . .
 </head>
50 Часть I. Основы Laravel на практическом примере
 <body>
 <div class="container">
 <h1 class="my-3 text-center">Объявления</h1>
 <h2>{{ $bb->title }}</h2>
 <p>{{ $bb->content }}</p>
 <p>{{ $bb->price }} руб.</p>
 <p><a href="/">На перечень объявлений</a></p>
 </div>
 <script . . . ></script>
 </body>
</html>
