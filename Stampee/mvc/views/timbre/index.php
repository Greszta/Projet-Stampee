{{ include('layouts/header.php', {title:'Catalogue'})}}
<div>
    <div class="catalogue-titre">
        <h2>Mes Timbres</h2>
    </div>
    <div class="grille">
    {% for timbre in timbres %}
    <div class="carte">
        {% if timbre.image_principale %}
    <img src="{{ base }}/{{ timbre.image_principale }}" alt="{{ timbre.nom }}">
        {% endif %}
    <a href="{{base}}/timbre/show?id={{ timbre.id }}">{{ timbre.nom }}</a>
    </div>
    {% endfor %}
    </div>
    <div class="boutons">
        <a class="btn" href="{{base}}/timbre/create">Ajouter un timbre</a>
    </div>
</div>
{{ include('layouts/footer.php')}}