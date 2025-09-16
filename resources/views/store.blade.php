<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    {{-- style bootsrtap css --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>
    <div class="container px-5">
        <div class="container px-5 mt-5">
            <div class="container px-5 mt-5">
                <div class="d-flex justify-content-between">
                    <h1>ajax image</h1>
                    <button type="button" class="btn btn-primary rounded-sm" data-bs-toggle="modal" data-bs-target="#exampleModal">
                    ADD PRODUCT
                    </button>
                </div>
                {{-- table data --}}
                 <table class="table text-center text-capitalize table-bordered mt-3 align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>NAME</th>
                            <th>PHONE</th>
                            <th>IMAGE</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                <tbody>
                    {{-- @foreach ($employ as $value )
                    <tr>
                        
                        <td>{{$value->id}}</td>
                        <td>{{$value->name}}</td>
                        <td>{{$value->phone}}</td>
                        <td> <img style="border-radius: 50px" width="100" height="100" 
                            src="{{ asset('upload/employee/'.$value->image) }}" 
                            alt="{{ $value->name }}">
                        </td>
                        <td>
                            <button class="btn btn-primary" type="button">EDIT</button>
                            <button class="btn btn-danger " type="button">DELETE</button>
                        </td>
                    </tr>
                    @endforeach --}}
                </tbody>
            </table>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header">
            <h1 class="modal-title fs-5" id="exampleModalLabel">Add products</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form id="addemployeeForm" method="POST" class="form-group" enctype="multipart/form-data">
                @csrf
                <ul class="alert alert-warning d-none" id="savedata_error"></ul>
                <label for="">Name</label>
                <input  class="form-control" type="text" name="name" placeholder="enter name">
                <label for="">Phone</label>
                <input  class="form-control" type="text" name="phone" placeholder="enter phone">
                <label for="">image</label>
                <input class="form-control" id="image" name="image" type="file">
                {{-- <img width="100" id="profile" class="mt-3" height="100" src="https://i.pinimg.com/736x/fc/15/c2/fc15c272ac709ac76e60d0898f65c3b6.jpg" alt=""> --}}
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
        </div>
    </div>
    </div>
</body>
    {{-- script Jquery--}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
    //     $(document).ready(function(){
    //     $.ajaxSetup({
    //         headers: {
    //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //         }
    //     });
    //    $(document).on('submit','#addemployeeForm',function(e){
    //     e.preventDefault();
    //     let formData = new FormData($('#addemployeeForm')[0]);
    //     $.ajax({
    //         type: "POST",
    //         url: "/employee",
    //         data: formData,
    //         contentType:false,
    //         processData:false,
    //         success: function (response) {
    //             if(response==400){
    //                 $('#savedata_error').html();
    //                 $('#savedata_error').removeClass('d-none');
    //                 $.each(response.errors,function(key,err_value){
    //                     $('$savedata_error').append('<li>'++data request error++'</li>');
    //                 })
    //             }
    //         }
    //     });
    //    })
    // });
    </script>
    
    <script>
$(document).ready(function(){
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    fetchemployee();
    function fetchemployee(){
        $.ajax({
            type: "GET",
            url: "/fetch-employee",
            // data: {},
            success: function (response) {
                // console.log(response.employee);
                $('tbody').html('');
                $.each(response.data, function (key,item) { //data we got it from
                     $('tbody').append('<tr>\
                        <td>'+item.id+'</td>\
                        <td>'+item.name+'</td>\
                        <td>'+item.phone+'</td>\
                        <td><img style="border-radius: 50px" width="100" height="100" src="/upload/employee/'+item.image+'" alt="'+item.name+'"></td>\
                        <td>\
                            <button class="btn btn-primary" value="'+item.id+'" type="button">EDIT</button>\
                            <button class="btn btn-danger " value="'+item.id+'" type="button">DELETE</button>\
                        </td>\
                    </tr>');
                });
            }
        });
    }
    $(document).on('submit', '#addemployeeForm', function(e){
        e.preventDefault();
        let formData = new FormData(this);
        $.ajax({
            type: "POST",
            url: "/employee",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if(response.status == 400){
                    $('#savedata_error').html('');
                    $('#savedata_error').removeClass('d-none');
                    $.each(response.errors, function(key, err_value){
                        $('#savedata_error').append('<li>'+ err_value +'</li>');
                    });
                } else if(response.status == 200){
                    alert(response.message);
                    $('#addemployeeForm')[0].reset();
                    $('#exampleModal').modal('hide');
                    fetchemployee();
                }
            }
        });
    });
});
    </script>

</html>