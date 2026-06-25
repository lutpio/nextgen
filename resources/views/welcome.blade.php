<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous">
</head>

<body>
    <section class="vh-100 gradient-form" style="background-color: #eee;">
        <div class="container py-5 h-100">
            <div
                class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-xl-10">
                    <div class="card rounded-3 text-black">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="card-body p-md-5 mx-md-4">
                                    <div class="text-center">
                                        <img src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-login-form/lotus.webp"
                                            style="width: 185px;"
                                            alt="logo">
                                        <h4 class="mt-1 mb-5 pb-1">We are The
                                            Lotus Team</h4>
                                    </div>

                                    <form>
                                        <p>Please login to your account</p>

                                        <div class="mb-3">
                                            <label for="exampleInputEmail1"
                                                class="form-label">Email
                                                address</label>
                                            <input type="email"
                                                class="form-control"
                                                id="exampleInputEmail1"
                                                aria-describedby="emailHelp">
                                            <div id="emailHelp"
                                                class="form-text">We'll never
                                                share your email with anyone
                                                else.</div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="exampleInputPassword1"
                                                class="form-label">Password</label>
                                            <input type="password"
                                                class="form-control"
                                                id="exampleInputPassword1">
                                        </div>

                                        <div class="text-center pt-1 mb-5 pb-1">
                                            <button class="btn btn-primary mb-3"
                                                type="button">Log
                                                in</button>
                                            {{-- <a class="text-muted"
                                                href="#!">Forgot
                                                password?</a> --}}
                                        </div>

                                        {{-- <div
                                            class="d-flex align-items-center justify-content-center pb-4">
                                            <p class="mb-0 me-2">Don't have an
                                                account?</p>
                                            <button type="button"
                                                data-mdb-button-init
                                                data-mdb-ripple-init
                                                class="btn btn-outline-danger">Create
                                                new</button>
                                        </div> --}}

                                    </form>

                                </div>
                            </div>
                            <div class="col-lg-6 d-flex align-items-center ">
                                <img src="assets/img/undraw_mathematics_0j2b.png"
                                    class="img-fluid d-none d-lg-block"
                                    alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
