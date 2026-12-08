<form action="{jurl 'test~default:registersave'}" method="post">
    <div class="input-group mb-3">
        <input type="text" class="form-control" placeholder="Full name">
        <div class="input-group-text">
            <span class="bi bi-person"></span>
        </div>
    </div>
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
    <div class="input-group mb-3">
        <input type="password" class="form-control" placeholder="Retype password">
        <div class="input-group-text">
            <span class="bi bi-lock"></span>
        </div>
    </div>
    <div class="row">
        <div class="col-8">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="agreeTerms" name="terms" value="agree">
                <label class="form-check-label" for="agreeTerms">
                    I agree to the <a href="#">terms</a>
                </label>
            </div>
        </div>

        <div class="col-4">
            <button type="submit" class="btn btn-primary w-100">Register</button>
        </div>

    </div>
</form>
<a href="{jurl 'test~default:login'}" class="text-center">I already have a membership</a>

