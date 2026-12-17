<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcement</title>
    <script src="https://kit.fontawesome.com/328b2b4f87.js" crossorigin="anonymous"></script>
    <!-- BS5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="p-4">
    @include("navbar")
    <h1>Announcements</h1>
    <h4>Klik card untuk mengetik</h4>
    <hr>
    <div class= "row" id="ann-holder"></div>
</body>
<script>
    const fetchAnnouncement = () => {
        $.ajax({
            url: "/api/v1/announcement",
            beforeSend: function( xhr ) {
                Swal.showLoading()
            }
        })
        .done(function(body){
            Swal.close()
            const data = body.data

            data.forEach((dt, idx) => {
                $('#ann-holder').append(`
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <section class="card p-2 text-start mb-3" style="border-top: 3px solid blue">
                            <div>
                                <h6>${dt.created_by}</h6>
                                <p>${dt.created_at}</p>
                            </div>
                            <h3>${dt.title}</h3>
                            <p>${dt.description}</p>
                            <hr>
                            <div class="d-flex justify-content-between align-items-center">
                                <p style="font-size: 12px" class="mb-0"><i class="fa-solid fa-rotate-right"></i> ${dt.updated_at}</p>
                                <div class="d-flex gap-1">
                                    <button type="button" class="btn btn-primary"><i class="fa-solid fa-pen"></i></button>
                                    <button type="button" class="btn btn-danger"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </div>
                        </section>
                    </div>
                `)
            })
        })
    }
    fetchAnnouncement()
    // $.ajax({
    //     url: "/api/announcement",
    //     method: 'POST',
    //     content_type: 'application/json'
    //     data: JSON.stringify({
    //         title: $(#)
    //     })
    // })
</script>
</html>