
<form action="{jurl 'test~default:logincheck'}" method="post">
    <div class="input-group mb-3">
        <input type="email" class="form-control" placeholder="Email">
        <div class="input-group-text">
            <span class="bi bi-envelope"></span>
        </div>
    </div>
    <div class="input-group mb-3">
        <input type="password" class="form-control" placeholder="Password">
        <div class="input-group-text">
            <span class="bi bi-lock"></span>
        </div>
    </div>
    <div class="row">
        <div class="col-8">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="remember">
                <label class="form-check-label" for="remember">
                    Remember Me
                </label>
            </div>
        </div>

        <div class="col-4">
            <button type="submit" class="btn btn-primary w-100">Sign In</button>
        </div>
    </div>
</form>

<p class="mb-1">
    <a href="{jurl 'test~default:forgotpassword'}">I forgot my password</a>
</p>
<p class="mb-0">
    <a href="{jurl 'test~default:register'}" class="text-center">Register a new membership</a>
</p>
