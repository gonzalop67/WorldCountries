<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>World Countries</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('datatables/css/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('sweetalert2/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('toastr/toastr.min.css') }}">
    <style>
        table tbody td: {
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="text-center mt-3">
            <h4>World Countries</h4>
            <hr>
        </div>
        <div class="row" style="margin-top: 45px">
            <div class="col-md-8">
                <div class="card shadow mb-3">
                    <div class="card-header">
                        <h5 class="card-title">Countries</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-condensed table-sm" id="countries">
                                <thead>
                                    <th><input type="checkbox" name="main_checkbox" id=""></th>
                                    <th>Country name</th>
                                    <th>Capital city</th>
                                    <th class="text-right">
                                        <button class="bnt btn-sm btn-danger d-none"
                                            id="multipleDeleteBtn">Delete</button>
                                    </th>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow mb-3">
                    <div class="card-header">
                        <h5 class="card-title">Form</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('store') }}" method="POST" id="store_country_form">
                            @csrf
                            <div class="form-group">
                                <label for="name">Country name</label>
                                <input type="text" id="name" name="country_name" class="form-control"
                                    placeholder="Enter country name">
                                <span class="text-danger error-text country_name_error"></span>
                            </div>
                            <div class="form-group">
                                <label for="capital">Capital city</label>
                                <input type="text" id="capital" name="capital_city" class="form-control"
                                    placeholder="Enter capital city">
                                <span class="text-danger error-text capital_city_error"></span>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-block btn-success">SAVE</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('modal-form')

    <script src="{{ asset('jquery/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('datatables/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('toastr/toastr.min.js') }}"></script>
    <script>
        toastr.options.preventDuplicates = true;
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Store new Country name and capital city form
        $('form#store_country_form').submit(function(e) {
            e.preventDefault();
            let form = this;
            let formdata = new FormData(form);

            $.ajax({
                url: $(form).attr('action'),
                method: $(form).attr('method'),
                data: formdata,
                processData: false,
                dataType: "json",
                contentType: false,
                beforeSend: function() {
                    $(form).find('span.error-text').text('');
                },
                success: function(data) {
                    if (data.status == 1) {
                        toastr.success(data.message);
                        $(form)[0].reset();
                        table.ajax.reload(null, false);
                    }
                },
                error: function(data) {
                    $.each(data.responseJSON.errors, function(prefix, val) {
                        $(form).find('span.' + prefix + '_error').text(val[0]);
                    });
                }
            });
        });

        // DISPLAY SAVED COUNTRIES
        let table = $('table#countries').DataTable({
            processing: true,
            info: true,
            serverSide: true,
            responsive: true, // Enable responsiveness
            autoWidth: false, // Prevent fixed column with issue
            pageLength: 10,
            aLengthMenu: [
                [5, 10, 25, 50, -1],
                [5, 10, 25, 50, 'All']
            ],
            ajax: "{{ route('get-countries') }}",
            columns: [{
                    data: 'checkbox',
                    name: 'checkbox',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'country_name',
                    name: 'country_name'
                },
                {
                    data: 'capital_city',
                    name: 'capital_city'
                },
                {
                    data: 'actions',
                    name: 'actions',
                    orderable: false,
                    searchable: false
                }
            ]
        }).on('draw', function() {
            $('input[type="checkbox"][name="country_checkbox"]').each(function() {
                this.checked = false;
            });
            $('input[type="checkbox"][name="country_checked"]').prop('checked', false);
            $('button#multipleDeleteBtn').text('Delete').addClass('d-none');
        });

        // EDIT SELECTED COUNTRY
        let modal = $('#modal-form');

        $(document).on('click', 'button#editCountryBtn', function() {
            let id = $(this).data('id');
            // alert(id);
            let url = "{{ route('get-country') }}";
            modal.find('form')[0].reset();
            modal.find('span.error-text').text('');

            $.get(url, {
                    id: id
                },
                function(result) {
                    modal.find('input[name="country_id"]').val(result.data.id);
                    modal.find('input[name="country_name"]').val(result.data.country_name);
                    modal.find('input[name="capital_city"]').val(result.data.capital_city);
                    modal.modal('show');
                },
                "json"
            );
        });

        // UPDATE SELECTED COUNTRY DATA
        $('form#update_country_form').submit(function(e) {
            e.preventDefault();
            // alert('Submit now...');
            let form = this;
            let formdata = new FormData(form);

            $.ajax({
                url: $(form).attr('action'),
                method: $(form).attr('method'),
                data: formdata,
                processData: false,
                dataType: "json",
                contentType: false,
                beforeSend: function() {
                    $(form).find('span.error-text').text('');
                },
                success: function(data) {
                    // console.log(data);
                    if (data.status == 1) {
                        toastr.success(data.message);
                        modal.modal('hide');
                        table.ajax.reload(null, false);
                    }
                },
                error: function(data) {
                    $.each(data.responseJSON.errors, function(prefix, val) {
                        $(form).find('span.' + prefix + '_error').text(val[0]);
                    });
                }
            });
        });

        // DELETE SELECTED COUNTRY FROM LIST
        $(document).on('click', 'button#deleteCountryBtn', function() {
            let id = $(this).data('id');
            // alert(id);
            let url = "{{ route('delete') }}"

            swal.fire({
                title: 'Are you sure?',
                html: 'You want to delete selected country.',
                showCancelButton: true,
                showCloseButton: true,
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#556ee6',
                cancelButtonColor: '#d33',
                width: 300,
                allowOutsideClick: false
            }).then(function(result) {
                // alert('Yes, delete now!');
                if (result.value) {
                    $.post(url, {
                            id: id
                        },
                        function(result) {
                            if (result.status == 1) {
                                table.ajax.reload(null, false);
                                toastr.success(result.message);
                            } else {
                                toastr.error(result.message);
                            }
                        },
                        "json"
                    );
                }
            });
        });

        $(document).on('click', 'input[type="checkbox"][name="main_checkbox"]', function() {
            if (this.checked) {
                $('input[type="checkbox"][name="country_checkbox"]').each(function() {
                    this.checked = true;
                });
            } else {
                $('input[type="checkbox"][name="country_checkbox"]').each(function() {
                    this.checked = false;
                });
            }
            toggleBtnState();
        });

        $(document).on('change', 'input[type="checkbox"][name="country_checkbox"]', function() {
            if ($('input[type="checkbox"][name="country_checkbox"]').length == $(
                    'input[type="checkbox"][name="country_checkbox"]:checked').length) {
                $('input[type="checkbox"][name="main_checkbox"]').prop('checked', true);
            } else {
                $('input[type="checkbox"][name="main_checkbox"]').prop('checked', false);
            }
            toggleBtnState();
        });

        function toggleBtnState() {
            let selectedItems = $('input[type="checkbox"][name="country_checkbox"]:checked').length;

            if (selectedItems > 0) {
                $('button#multipleDeleteBtn').text('Delete (' + selectedItems + ')').removeClass('d-none');
            } else {
                $('button#multipleDeleteBtn').addClass('d-none');
            }
        }

        $(document).on('click', 'button#multipleDeleteBtn', function() {
            let selectedCountries = [];
            $('input[type="checkbox"][name="country_checkbox"]:checked').each(function() {
                selectedCountries.push($(this).data('id'));
            });
            // alert(selectedCountries);
            let url = '{{ route('delete-multiple') }}';

            if (selectedCountries.length > 0) {
                swal.fire({
                    title: 'Are you sure?',
                    html: 'You want to delete selected <b>' + selectedCountries.length + '</b> Countries.',
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: 'Yes, delete',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#556ee6',
                    cancelButtonColor: '#d33',
                    width: 300,
                    allowOutsideClick: false
                }).then(function(result) {
                    if (result.value) {
                        $.post(url, {
                                countries_ids: selectedCountries
                            },
                            function(result) {
                                if (result.status == 1) {
                                    table.ajax.reload(null, false);
                                    toastr.success(result.message);
                                } else {
                                    toastr.error(result.message);
                                }
                            },
                            "json"
                        );
                    }
                });
            }
        });
    </script>
</body>

</html>
