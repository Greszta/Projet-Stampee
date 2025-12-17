{{ include('layouts/header.php', {title:'Enchère'})}}
<main>
      <div class="contenu-enchere">
        <div class="vignettes">
            {% for image in images %}
          <img src="{{ base }}/{{ image.image_url }}" alt="{{ timbre.nom }}" />
            {% endfor %}
        </div>
        <div class="conteniteur-enchere">
          <div class="conteneur-enchere">
            <div class="enchere">
                {% for image in images %}
                    {% if image.type == 'principale' %}
              <img src="{{ base }}/{{ image.image_url }}" alt="{{timbre.nom}}" />
                    {% endif %}
                {% endfor %}
            </div>
          </div>
          <div>
            <div>
              <h1>Description</h1>
              <div class="description">
                <span>Voir les photos pour un meilleur aperçu.</span>
                <span
                  >Vous recevez uniquement ce qu'il y a sur les photos.</span
                >
              </div>
            </div>
            <div>
              <h2 class="detail-titre">Détails</h2>
              <div class="detail">
                <div>
                  <h3>Tirage</h3>
                  <p>{{ timbre.tirage }} exemplaires</p>
                  <h3>Certife</h3> 
                  <p>{{ certifie }}</p>
                  <h3>Couleur</h3>
                  <p>{{ timbre.couleur }}</p>
                </div>
                <div>
                  <h3>Origine Géographique</h3>
                  <p>{{ pays }}</p>
                  <h3>Dimensions</h3>
                  <p>{{ timbre.dimensions }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="contenu-droite">
          <h2>{{ timbre.nom }}</h2>
          <p>Condition : <strong>{{ etat }}</strong></p>
          <h3 class="prix">Offre actuelle : {{min}} $</h3>
          <div class="expiration">
            <h4 class="limite">Limite:</h4>
            <div class="jours">
              <p>{{ tempsRestant.jours }}</p>
              <p>Jours</p>
            </div>
            <div class="heures">
              <p>{{ tempsRestant.heures }}</p>
              <p>Heures</p>
            </div>
            <div class="minutes">
              <p>{{ tempsRestant.minutes }}</p>
              <p>Minutes</p>
            </div>
            <div class="secondes">
              <p>{{ tempsRestant.secondes }}</p>
              <p>Secondes</p>
            </div>
          </div>
          <div>
            {% if not guest %}
            <form method="POST" action="{{ base }}/mise/store">
                <input type="hidden" name="enchere_id" value="{{ enchere.id }}">

                <label>Mise minimale : {{ min }} $</label>

                <input class="form-input" type="number" name="montant" step="0.01" min="{{ min }}" required> 
                <button type="submit" class="btn">Placer une mise</button>
            </form>
            {% else %}
            <p>Pour miser <a href="{{base}}/login">Connectez-vous</a> ou <a href="{{base}}/user/create">Inscrivez-vous</a></p>
            {% endif %}
          </div>
        </div>
      </div>
</main>
{{ include('layouts/footer.php')}}