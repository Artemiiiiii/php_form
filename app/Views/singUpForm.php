        <form method="POST" action="../../public/check_sing_up.php">
            <div class="name_field">
                <label for="username">Name</label>
                <input type="text" value="<?=$username?>"  id="username" name="username" placeholder="Your name..">
            </div>
            <div class="email_field">
                <label for="email">Email</label>
                <input type="email" value="<?=$email?>"  id="email" name="email" placeholder="Your Email..">
            </div>
            <div class="password_field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Your password..">
            </div>
            <div class="error_message"><?=$valid?></div>
            <div class="submit_field">
                <input type="submit" value="Submit">
            </div>
        </form>