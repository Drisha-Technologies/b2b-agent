@extends('admin.layouts.main')
@section('styles')
@endsection
@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                Create Employee
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row align-items-start">
                                <div class="col-lg-12">
                                    <form class="form" action="{{ Route('employee-update') }}" method="post"
                                        id="common_form_university" enctype="multipart/form-data" novalidate>
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $emp->id }}">
                                        <div class="row">
                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Name</label>
                                                    <input type="text" class="form-control" name="name"
                                                        placeholder="Employee Name" required value="{{ $emp->name }}">
                                                    <p class="badge bg-danger error-text name_error"></p>

                                                </div>
                                            </div>
                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Email</label>
                                                    <input type="email" class="form-control" name="email"
                                                        placeholder="Email" required value="{{ $emp->email }}">
                                                    <p class="badge bg-danger error-text email_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label"> Phone</label>
                                                    <input type="text" class="form-control" name="phone"
                                                        placeholder="Phone Number" required value="{{ $emp->phone }}">
                                                    <p class="badge bg-danger error-text phone_error"></p>
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-12">
                                             <label class="form-label"> Username</label>
                                            <div class="form-group mb-3">
                                                <input readonly required class="form-control" class="form-control" type="text" placeholder="Username" value="{{ $emp->username }}" name="username">
                                                <span class="badge bg-danger error-text username_error"></span>
                                            </div>
                                        </div>

                                             

                                            <div class="col-md-6 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Present Address</label>
                                                    <textarea class="form-control" id="current_address" name="current_address" placeholder="Present Address" required>{{ $emp->current_address }}</textarea>
                                                    <p class="badge bg-danger error-text current_address_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Permanent Address</label>
                                                    <textarea class="form-control" id="permanent_address" name="permanent_address" placeholder="Permanent Address" required>{{ $emp->permanent_address }}</textarea>
                                                    <div class="d-flex align-items-center mt-3">
                                                        <label for="sameAsCurrent" class="form-label mb-0">Same as Present
                                                            Address</label>
                                                        <input type="checkbox" class="form-check d-inline ms-2"
                                                            id="sameAsCurrent">
                                                    </div>
                                                    <p class="badge bg-danger error-text permanent_address_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Joining Date</label>
                                                    <div class="input-group">
                                                        <div class="input-group-text text-muted"> <i
                                                                class="ri-calendar-line"></i> </div>
                                                        <input type="text" class="form-control" id="date"
                                                            name="joining_date" placeholder="Joining Date" required
                                                            value="{{ $emp->joining_date }}">
                                                    </div>
                                                    <p class="badge bg-danger error-text joining_date_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Photo <small class="text-danger">(accepted
                                                            file:
                                                            Image) (less than 1
                                                            MB)</small></label>
                                                    <input type="file" class="form-control" name="photo"
                                                        accept="image/png, image/jpeg, image/webp">
                                                    <span class="text-success fw-bold">Current: <img
                                                            src="/{{ $emp->photo }}" class="rounded img-fluid"
                                                            style="max-width: 100px;"
                                                            alt=""></span>
                                                    <p class="badge bg-danger error-text photo_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">ID Number</label>
                                                    <input type="text" class="form-control" name="id_number"
                                                        placeholder="ID Number" required value="{{ $emp->id_number }}">
                                                    <p class="badge bg-danger error-text id_number_error"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">ID Proof <small
                                                            class="text-danger">(accepted
                                                            file: Image) (less than 1MB)</small></label>
                                                    <input type="file" accept="image/png, image/jpeg, image/webp"
                                                        class="form-control" name="id_photo">
                                                    <span class="text-success fw-bold">Current: <img
                                                            src="/{{ $emp->id_photo }}" class="rounded img-fluid"
                                                            style="max-width: 100px;"
                                                            alt=""></span>
                                                    <p class="badge bg-danger error-text id_photo_error"></p>
                                                </div>
                                            </div>


                                            <div class="col-12 text-end">
                                                <button type="reset" class="btn btn-secondary">Reset</button>
                                                <button type="submit"
                                                    class="btn btn-primary ms-1 waves-effect waves-float waves-light">Submit</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        flatpickr("#date", {
            dateFormat: "d-m-Y",
        });
    </script>
    <script>
        $('#sameAsCurrent').on('click', function() {
            if ($(this).is(':checked')) {
                $('#permanent_address').attr('readonly', true).val($('#current_address').val());
                $('#current_address').on('change', function() {
                    $('#permanent_address').attr('readonly', true).val($('#current_address').val());
                })
            } else {
                $('#permanent_address').val('').attr('disabled', false);
            }
        })
    </script>
    <script>
        $(function() {
            $("#common_form_university").on("submit", function(e) {
                var formData = new FormData(this);
                $.ajax({
                    url: this.action,
                    type: 'post',
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function(data) {
                        if (data.status == '200') {
                            Toastify({
                                text: data.message,
                                duration: 1500,
                                style: {
                                    background: "linear-gradient(to right, #00b09b, #96c93d)",
                                }
                            }).showToast();
                            setTimeout(() => {
                                window.location.href = '{{ Route('employee-index') }}';
                            }, 1500);
                        } else {
                            Toastify({
                                text: data.message,
                                duration: 1500,
                                style: {
                                    background: "linear-gradient(111.4deg, rgb(246, 4, 26) 0.4%, rgb(251, 139, 34) 100.2%)",
                                }
                            }).showToast();
                        }
                    },
                    error: function(response) {
                        if (response.status == '422') {
                            let errors = response.responseJSON.errors;
                            $('.error-text').text('');
                            $.each(errors, function(key, value) {
                                $('.' + key + '_error').text(value[0]);
                            });
                        }
                    }
                });
                e.preventDefault();
            });
        });
    </script>
@endsection
