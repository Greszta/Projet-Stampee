{{ include('layouts/header.php', {title:'Login'})}}
    <div class="formulaire">
        <div class="contenu">
        
            {% if errors is defined %}
            <div class="erreur">
                <ul>
                    {% for error in errors %}
                    <li>{{ error }}</li>
                    {% endfor %}
                </ul>
            </div>
            {% endif %}
        
            <form method="post">
                <h2>Login</h2>
                <label>Username
                    <input class="form-input" type="text" name="username" value="{{user.username}}">
                </label>
                <label>Password
                    <input class="form-input" type="password" name="password" >
                </label>
                <input type="submit" class="btn" value="Login">
            </form>
        </div>
    </div>
{{ include('layouts/footer.php')}}