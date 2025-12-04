<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="{{ asset }}css/style.css" />
    <title>{{ title }}</title>
  </head>
  <body>
    <header>
      <nav class="nav">
        <div class="logo">
          <img src="{{ asset }}img/logo/logo-1.png" alt="logo du site stampee" />
        </div>

        <div class="nav-gauche">
          <ul class="nav-principal">
            <li class="menu-deroulant">
              <a href="#">Enchères</a>
              <ul>
                <li><a href="#">Enchères en cours</a></li>
                <li><a href="#">Enchères archivées</a></li>
              </ul>
            </li>
            <li class="menu-deroulant">
              <a href="#">Timbres</a>
              <ul>
                <li><a href="#">Catalogue</a></li>
              </ul>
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
            <a href="{{base}}/logout">Logout</a>
            {% endif %}
        </div>
      </nav>
    </header>
    <main>
        {%if guest is empty %}
            Bienvenue {{ session.user_name }}
        {% endif %}