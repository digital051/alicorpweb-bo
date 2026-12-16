
<div class="container">

    <form class="form-signin" method='post' enctype="multipart/form-data" action="">
        <h2 class="form-signin-heading">Login</h2>
        <label for="inputEmail" class="sr-only">Usuario</label>
        <input type="text" id="user" name='user' class="form-control" placeholder="Email address" required="" autofocus="">
        <label for="inputPassword" class="sr-only">Password</label>
        <input type="password" name='pass' id="inputPassword" class="form-control" placeholder="Password" required="">

        <input class="btn btn-lg btn-primary btn-block" name="login"  value='Entrar' type="submit" />
        <?php if(isset($rpt)): ?>
            <?php echo $rpt; ?>
        <?php endif; ?>
    </form>

</div>