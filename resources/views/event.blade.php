<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://kit.fontawesome.com/328b2b4f87.js" crossorigin="anonymous"></script>
    <!-- BS5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    @include("navbar")
    <div class class="p-4">
        <div class="d-flex justify-content-between">
            <div class="">
                <h1>Events</h1>
                <p>Klik kartu untuk mengedit</p>        
            </div>
            <div class="d-flex gap-2 align-items-center" style="height:50px">
                <select class="form-select align-self-center">
                    <option>Exam</option>
                    <option>Holiday</option>
                    <option>Field Trip</option>
                </select>
                <button class="btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">+ Tambah</button>
            </div>
        </div>
        <hr>
        <div class="row" id="event-holder">
            
        </div>
        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Create event</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <label for="description">Description</label><br>
                    <textarea id="description" class="form-control" rows="4" cols="40" placeholder="insert description"></textarea>
                    <div class="d-flex justify-content-between gap-2">
                        <div class="w-100">
                            <label for="date_start">Event start date</label><br>
                            <input id="date_start" type="date" class="form-control w-100">
                        </div>
                        <div class="w-100">
                            <label for="date_end">Event end date</label><br>
                            <input id="date_end" type="date" class="form-control w-100">
                        </div>
                    </div>
                    <label for="type">Event type</label><br>
                    <select class="form-select" id="type">
                        <option value="holiday">holiday</option>
                        <option value="exam">exam</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="submit-button">Create and save event</button>
                </div>
                </div>
            </div>
        </div>
    </div>
</body>
<script>
    const fetchData = () => {
        $.ajax({
            url:"/api/v1/event",
            beforeSend: function(xhr) {
                Swal.showLoading()
            }
        })
        .done(function(body) {
            Swal.close()

            const items = body.data
            items.forEach(dt => {
                $("#event-holder").append(`
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="card shadow p-4 m-2 w-auto mb-4">
                            <div class="d-flex justify-content-between">
                                <div class="rounded-pill py-2 px-3 text-white text-center text-capitalize bg-${dt.type === 'exam' ? 'danger' : dt.type === 'holiday' ? 
                            'success' : 'warning'}">${dt.type}</div>
                                <p>#1</p>
                            </div>
                            <h3>No title</h3>
                            <p class="text-primary">${dt.date_start} -> ${dt.date_end}</p>
                            <p class="text-secondary">${dt.description}</p>
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p class="mb-0">${dt.created_at}</p>
                                    <p class="mb-0">${dt.updated_at}</p>
                                </div>
                                <div class="d-flex gap-2" style="height:50px">
                                    <button class="btn btn-primary" ><i class="fa-solid fa-pen-to-square"></i></button>
                                    <button class="btn btn-danger"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                `)
            });
        })
    }
    fetchData()

    $(document).on("click","#submit-button",function(){
        createData()
    })

    const createData = () => {
        $.ajax({
        url: "/api/v1/event",
        method: "POST",
        contentType: "application/json",
        data: JSON.stringify({
            id: "1",
            description: $("#description").val(),
            date_start: $("#date_start").val(),
            date_end: $("#date_end").val(),
            type: $("#type").val(),
        }),
        beforeSend: function (xhr) {
            Swal.showLoading();
           
        }
        })
        .done(function (data) {
            Swal.close();
             Swal.fire({
            title: "Good job!",
            text: "Data posted",
            icon: "success"
            });
        });
    }
</script>
</html>