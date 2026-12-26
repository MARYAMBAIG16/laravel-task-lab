<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Lab Task Manager</title>
<style>
body{margin:0;font-family:Arial,sans-serif;background:#f3f5f8;color:#1d2733}
header{background:#17324d;color:#fff;padding:22px}
header h1{margin:0;font-size:24px}header p{margin:6px 0 0;color:#cfdbe6}
main{max-width:900px;margin:26px auto;padding:0 16px}
.card{background:#fff;border:1px solid #d9e0e7;border-radius:8px;padding:18px;margin-bottom:18px}
.top{display:flex;justify-content:space-between;align-items:center}
h2{margin:0 0 14px}
label{display:block;margin:12px 0 5px;font-weight:bold}
input,select{width:100%;box-sizing:border-box;padding:10px;border:1px solid #9fb0bf;border-radius:6px;font-size:15px;background:#fff}
.btn{display:inline-block;padding:9px 14px;border:0;border-radius:6px;background:#0e6b4f;color:#fff;font-size:14px;text-decoration:none;cursor:pointer}
.grey{background:#51606e}.red{background:#a83232}
table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:10px;border-bottom:1px solid #e4e9ee}
td form{display:inline}.actions{margin-top:18px}
.ok{background:#e2f4ea;border-color:#9fd3b6}.err{background:#fbe6e6;border-color:#e0a5a5}
</style>
</head>
<body>
<header><h1>Lab Task Manager</h1><p>Built, tested and deployed by Jenkins</p></header>
<main>
@if (session('message'))<div class="card ok">{{ session('message') }}</div>@endif
@if ($errors->any())<div class="card err">{{ $errors->first() }}</div>@endif
@yield('content')
</main>
</body>
</html>
