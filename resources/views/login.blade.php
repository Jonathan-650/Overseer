<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- BS5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<body class="p-4">
    <div class="d-flex justify-content-center">
        <div class="card shadow p-4 m-2" style="width:400px">
            <h1>Login</h1>
            <hr>
            <label for="login">Username or email</label><br>
            <input id="login" type="text" class="form-control w-100 mb-2" placeholder="insert username or email">
            <label for="password">Password</label><br>
            <input id="password" type="password" class="form-control w-100 mb-4" placeholder="insert password">
            <button type="button" class="btn btn-primary w-100" id="login-button">Login</button>
        </div>
    </div>
</body>
<script>
    $(document).on("click","#login-button",function(){
        login()
    })

    const login = () => {
        $.ajax({
        url: "/api/v1/auth/login",
        method: "POST",
        contentType: "application/json",
        data: JSON.stringify({
            login: $("#login").val(),
            password: $("#password").val(),
        }),
        beforeSend: function (xhr) {
            Swal.showLoading();
        }
        })
        .done(function (body) {
            Swal.close();
            localStorage.setItem("token", body.data.token)
            localStorage.setItem("username", body.data.user.username ?? body.data.user.name)
            Swal.fire({
                title: "Good job!",
                text: `Welcome, ${body.data.user.name}`,
                icon: "success"
                }).then(() => {
                    window.location.href = "/event"
            });
        })
        .fail(function (xhr) {
            Swal.close();
            const body = xhr.responseJSON
            const errors = body.errors ? Object.values(body.errors).flat().join("\n") : body.message
            Swal.fire({
                title: "Login failed",
                text: errors,
                icon: "error"
            });
        });
    }
</script>
</html>