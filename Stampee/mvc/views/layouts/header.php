<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="{{ asset }}css/style.css" />
    <script type="module" src="{{ asset }}js/index.js"></script>
    <title>{{ title }}</title>
  </head>
  <body>
    <header>
      <nav class="nav">
        <div class="logo">
          <a href="{{base}}/encheres">
            <img src="{{ asset }}img/logo/logo-1.png" alt="logo du site stampee" />
          </a>
        </div>

        <div class="nav-gauche">
          <ul class="nav-principal">
            <li class="menu-deroulant">
              <a href="{{base}}/encheres">Enchères</a>
            </li>
            <li><a href="#">Actualités</a></li>
          </ul>
          <div class="nav-mobile">
            <a href="#">Connexion / Inscription</a>
          </div>
        </div>
        <div class="nav-droite">
            {%if guest %}
            <a href="{{base}}/user/create">Inscription</a>
            <a href="{{base}}/login">Login</a>
            {% else %}
            <ul>
              <li class="menu-deroulant">
                <a href="#">Mon Compte</a>
            <ul>
                <li><a href="{{base}}/timbres">Mes timbres</a></li>
                <li><a href="{{base}}/logout">Logout</a></li>
              </ul>  
          </li>
        </ul>
            {% endif %}
        </div>
      </nav>
    </header>
    <main>