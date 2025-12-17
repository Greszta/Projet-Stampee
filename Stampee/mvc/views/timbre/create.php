{{ include('layouts/header.php', {title:'Catalogue'})}}
<div class="conteneur-erreur">
                        {% if errors.nom is defined %}
                            <span class="error">{{ errors.nom }}</span>
                        {% endif %}
                        {% if errors.pays_origine_id is defined %}
                            <span class="error">{{ errors.pays_origine_id }}</span>
                        {% endif %}
                        {% if errors.etat_id is defined %}
                            <span class="error">{{ errors.etat_id }}</span>
                        {% endif %}
                        {% if errors.certifie_id is defined %}
                            <span class="error">{{ errors.certifie_id }}</span>
                        {% endif %}
                </div>   
<div class="contenu">
            <form method="post">
                <h2>Nouveau Timbre</h2>
                <label>Nom
                    <input class="form-input" type="text" name="nom" value="{{ timbre.nom }}">
                </label>
                <label>Couleur
                    <input class="form-input" type="text" name="couleur" value="{{ timbre.couleur }}">
                </label>
                <label>Tirage
                    <input class="form-input" type="text" name="tirage" value="{{ timbre.tirage }}">
                </label>
                <label>Dimensions
                    <input class="form-input" type="text" name="dimensions" value="{{ timbre.dimensions }}">
                </label>
                <label>Pays
                    <select name="pays_origine_id">
                        <option value="">Select</option>
                        {% for pays in pays %}
                            <option value="{{ pays.id }}" {% if pays.id == timbre.pays_origine_id %} selected {% endif %}>{{ pays.pays }}</option>
                        {% endfor %}
                    </select>
                </label>
                <label>Etat
                    <select name="etat_id">
                        <option value="">Select</option>
                        {% for etat in etats %}
                            <option value="{{ etat.id }}" {% if etat.id == timbre.etat_id %} selected {% endif %}>{{ etat.etat }}</option>
                        {% endfor %}
                    </select>
                </label>
                <label>Certifié
                    <select name="certifie_id">
                        <option value="">Select</option>
                        {% for certifie in certifies %}
                            <option value="{{ certifie.id }}" {% if certifie.id == timbre.certifie_id %} selected {% endif %}>{{ certifie.certifie }}</option>
                        {% endfor %}
                    </select>
                </label>
                <input type="submit" class="btn" value="Save">
            </form>
        </div>
{{ include('layouts/footer.php')}}