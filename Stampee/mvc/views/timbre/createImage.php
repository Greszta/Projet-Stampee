{{ include('layouts/header.php', {title:'Ajout Image'})}}

<div>
<h2>Ajouter des images pour le timbre {{ timbre.nom }}</h2>
<form  method="POST" enctype="multipart/form-data">
<input type="hidden" name="timbre_id" value="{{ timbre.id }}">

<label>Image principale</label>
<input type="file" name="image_principale" accept="image/*" required>

<label>Images supplémentaires</label>
<input type="file" name="images_supplementaires[]" accept="image/*" multiple>

<button type="submit">Ajouter les images</button>
</form>
</div>
{{ include('layouts/footer.php')}}