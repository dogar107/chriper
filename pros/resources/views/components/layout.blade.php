<Doctotype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title . ' - Chirper' : 'Chirper' }}</title>
</head>
<body style="margin: 0; font-family: Arial, sans-serif;">



<nav style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background-color: #000000; color: #ffffff;">
<h1>Chirper</h1>
<button style="    float: right;
    position: relative;
    margin-right: -82%; border:none; background-color: #007bff; color: #ffffff;width:60px;height:29px;">Signup</button>
<button style="border:none; background-color: #007bff; color: #ffffff;width:60px;height:29px;">Login</button>
</nav>

<main >
{{$slot}}
</main>

<footer style="text-align: center; padding: 1rem; background-color: #000000; color: #ffffff; margin-top: 2rem; min-height:100vh;">
<p>&copy; 2024 Chirper. All rights reserved.</p>
</footer>
</body>
</html>