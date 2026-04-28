<form method="POST" action="/singUpForm?action=singUp">
    <div class="name-field">
        <label for="username">Name</label>
        <input type="text" value="<?=$singUp->username?>"  id="username" name="username" placeholder="Your name..">
    </div>
    <div class="email-field">
        <label for="email">Email</label>
        <input type="email" value="<?=$singUp->email?>"  id="email" name="email" placeholder="Your Email..">
    </div>
    <div class="password-field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Your password..">
    </div>
    <div class="error-message"><?=$singUp->valid?></div>
    <div class="submit-field">
        <input type="submit" value="Submit">
    </div>
</form>