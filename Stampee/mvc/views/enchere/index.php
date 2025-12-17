{{ include('layouts/header.php', {title:'Catalogue'})}}

<main>
    <div class="catalogue-titre">
        <h2>Catalogue des enchères</h2>
    </div>
      <div class="contenu-principal-filtre">
        <div class="filtre">
          <h1>Filtres <span class="fleche-deroulant">&#9663;</span></h1>
          <div class="conteniteur-filtre">
            <h2>Condition</h2>
            <ul>
              <li><input type="checkbox" />Neuf</li>
              <li><input type="checkbox" />Bon</li>
              <li><input type="checkbox" />Usagé</li>
            </ul>
          </div>
          <div class="conteniteur-filtre">
            <h2>Pays / Région</h2>
            <ul>
              <li><input type="checkbox" />Canada</li>
              <li><input type="checkbox" />Étas-Unis</li>
              <li><input type="checkbox" />Australie</li>
              <li><input type="checkbox" />France</li>
              <li><input type="checkbox" />Angleterre</li>
            </ul>
          </div>
          <div class="conteniteur-filtre">
            <h2>Type d'étampe</h2>
            <ul>
              <li><input type="checkbox" />Militaire</li>
              <li><input type="checkbox" />Poste</li>
              <li><input type="checkbox" />Colis</li>
              <li><input type="checkbox" />Journaux</li>
              <li><input type="checkbox" />Pas specifié</li>
            </ul>
          </div>
          <div class="conteniteur-filtre">
            <h2>Periode</h2>
            <ul>
              <li><input type="checkbox" />Avant -1900</li>
              <li><input type="checkbox" />1901-1950</li>
              <li><input type="checkbox" />1951-1985</li>
              <li><input type="checkbox" />1986 - maintenant</li>
            </ul>
          </div>
        </div>
        <divx class="contenu-droite-filtre">
            <div class="grille">
                {% for enchere in encheres %}
            <div class="carte-filtre">
                {% if enchere.image_principale %}
            <img src="{{ base }}/{{ enchere.image_principale }}" alt="{{ enchere.timbre.nom }}">
                {% endif %}
            <div class="contenu-carte">
            <p><a href="{{base}}/enchere/show?id={{ enchere.id }}">{{ enchere.timbre.nom }}</a></p>
            <p class="prix">{{ enchere.prix_actuel }} $</p>
                </div>
            </div>
    {% endfor %}
        </div>
        <div class="pages">
            <button>Précedent</button>
            <span>1</span>
            <span class="actif">2</span>
            <span>3</span>
            <span>4</span>
            <span>5</span>
            <span>...</span>
            <button>Suivant</button>
          </div>
      </div>
    </main>
{{ include('layouts/footer.php')}}
