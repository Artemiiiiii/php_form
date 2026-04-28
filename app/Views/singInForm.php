<form method="post" action="/singInForm?action=singIn">
    <div class="name-field">
        <label for="username">Name</label>
        <input type="text" value="<?=$singIn->username?>" id="username" name="username" placeholder="Your name..">
    </div>
    <div class="password-field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Your password..">
    </div>
    <div class="error-message"><?=$singIn->valid?></div>
    <div class="submit-field">
        <input type="submit" value="Submit">
    </div>
</form>
