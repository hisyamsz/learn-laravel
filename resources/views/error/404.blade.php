<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
   <div>
     <h1>Error 404</h1>
    @if ($exception->getMessage())
        <div>
            Detail {{  $exception->getMessage() }}
        </div>
        @else
        <p>Alamat URL yang kamu tuju tidak tersedia di dalam sistem kami.</p>
    @endif
    <a href="{{ url('/uji-nilai') }}">&laquo; Kembali ke HalamanHome</a>
   </div>
</body>

</html>