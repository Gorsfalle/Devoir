<!DOCTYPE html>
<html>
<head>

<title>Ecole primaire</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">

<div class="container">

<a class="navbar-brand" href="/">🏫</a>

<ul class="navbar-nav me-auto">

<li class="nav-item">
<a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Accueil</a>
</li>

<li class="nav-item">
<a class="nav-link {{ request()->is('presentation') ? 'active' : '' }}" href="/presentation">Présentation</a>
</li>

<li class="nav-item">
<a class="nav-link {{ request()->is('resultat') ? 'active' : '' }}" href="/resultat">Résultat</a>
</li>

<li class="nav-item">
<a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="/contact">Contact</a>
</li>

</ul>

<form class="d-flex">

<input class="form-control me-2" type="search" placeholder="Search">

<button class="btn btn-outline-success">
Rechercher
</button>

</form>

</div>

</nav>

<div class="container mt-4">

<img src="https://img.freepik.com/free-photo/school-supplies_23-2148108425.jpg"
class="img-fluid mb-4">

@yield('content')

</div>

<footer class="bg-light text-center p-3 mt-5">

<p>Téléphone : 060000000</p>

<p>Adresse : Rue Mouawidin, Hay Saada, Fes</p>

<p>© copyright 2023</p>

</footer>

</body>
</html>