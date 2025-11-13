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
                                Add Bank
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row align-items-start">
                                <div class="col-lg-12">
                                    <form class="form" action="{{ Route('bank-update') }}" method="post"
                                        id="common_form_university" enctype="multipart/form-data" novalidate>
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $bank->id }}">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <div class="form-group"><label>Bank Name</label> <input type="text"
                                                        name="name" value="{{ $bank->name }}" class="form-control"
                                                        required="">
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group"><label>Account Holder </label>
                                                    <input type="text" name="holder_name"
                                                        value="{{ $bank->holder_name }}" class="form-control"
                                                        required="">
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group"><label>Account Number</label> <input type="text"
                                                        name="account_number" value="{{ $bank->account_number }}"
                                                        class="form-control"></div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group"><label>Ifsc Code</label> <input type="text"
                                                        name="ifsc_code" value="{{ $bank->ifsc_code }}"
                                                        class="form-control"></div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group"><label>Branch</label> <input type="text"
                                                        name="branch" value="{{ $bank->branch }}" class="form-control">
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
                                window.location.href = '{{ Route('bank-index') }}';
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
