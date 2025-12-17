{{ include('layouts/header.php', {title:'Catalogue'})}}

    <div class="conteniteur">
        <div class="contenu">
    <a href="{{base}}/timbres" class="bouton">X</a>
            {% for image in images %}
                {% if image.type == 'principale' %}
                <img src="{{base}}/{{ image.image_url }}" alt="Image" width="200">
                {% endif %}
            {% endfor %}
            <h1>{{ timbre.nom }}</h1>
            <p><strong>Pays: </strong>{{ pays }}</p>
            <p><strong>État: </strong>{{ etat }}</p>
            <p><strong>Couleur: </strong>{{ timbre.couleur }}</p>
            <p><strong>Certifié: </strong>{{ certifie }}</p>
            <p><strong>Dimensions: </strong>{{ timbre.dimensions }}</p>
            <p><strong>Tirage: </strong>{{ timbre.tirage}} exemplaires</p>
            
        </div>
        <div>
            <form action="{{base}}/timbre/delete" method="post">
                            <input type="hidden" name="id" value="{{ timbre.id }}">
                            <input type="submit" value="Suprimer" class="btn rouge">
                    </form>
        </div>
    </div>

{{ include('layouts/footer.php')}}