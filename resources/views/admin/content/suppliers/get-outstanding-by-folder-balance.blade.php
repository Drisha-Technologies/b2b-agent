@extends('admin.layouts.main')
@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                Supplier Outstanding by
                                Folder Balance </div>
                            <div class="d-flex flex-wrap gap-1 project-list-main">
                                {{-- <button onclick="add();" class="btn btn-primary me-2"><i
                                        class="ri-add-line me-1 fw-medium align-middle"></i>New Supplier</button> --}}
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ Route('postOutstandingByFolderBalance') }}" method="post" id="add_banner"
                                enctype="multipart/form-data" novalidate="">
                                @csrf
                                <div class="row gy-2 align-items-center">
                                    <div class="col-md-6">
                                        <label for="basicInput">Date Range</label>
                                        <input type="text" class="form-control flatpickr-input" name="report_dateRange"
                                            id="report_dateRange" placeholder="Date Range" readonly="readonly">

                                    </div>
                                    <div class="col-md-3">
                                        <label for="basicInput">Selection</label>
                                        <select class="form-select" name="selection">
                                            <option value="">Selection</option>
                                            <option value="">PO Date</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" name="quotes"
                                                id="quotes">
                                            <label class="form-check-label" for="quotes">Include Quotes</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="basicInput">Folder No.</label>
                                        <select name="report_folder_no[]" id="folder_no" class="form-select"
                                            multiple="multiple">
                                        </select>

                                    </div>
                                    <div class="col-md-4">
                                        <label for="basicInput">Doc No.</label>
                                        <input type="text" class="form-control" name="report_doc_no"
                                            placeholder="Doc No.">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="basicInput"></label>
                                        <input type="text" class="form-control" name="report_order_no" placeholder="">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="basicInput">Supplier</label>
                                        <select name="supplier[]" class="form-select" id="suppliers" multiple="multiple">
                                            <option value="">Select Supplier</option>
                                            @foreach ($suppliers as $s)
                                                <option value="{{ $s->id }}">{{ $s->name . '(' . $s->code . ')' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="basicInput">Customers</label>
                                        <select name="customer[]" class="form-select" id="customers" multiple="multiple">
                                            @foreach ($subagentList as $c)
                                                <option value="{{ $c->id }}">
                                                    {{ $c->first_name . $c->last_name . '(' . $c->sub_agent_code . ')' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="basicInput">Branch</label>
                                        <select name="branch[]" class="form-select" id="branch" multiple="multiple">
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="basicInput">Status</label>
                                        <select name="status" id="status" class="form-select">
                                            <option value="">All</option>
                                        </select>
                                    </div>
                                    <div class="col-12 text-end">
                                        <button type="reset"
                                            class="btn btn-warning mr-1 waves-effect waves-float waves-light">Clear</button>
                                        <button type="submit"
                                            class="btn btn-primary mr-1 waves-effect waves-float waves-light">OK</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div id="report">

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('select[name="report_folder_no"]').select2({
                placeholder: 'Folder Name',
            });
            $('#suppliers').select2({
                placeholder: 'Select Suppliers'
            });
            $('#folder_no').select2({
                placeholder: 'Folder Name',
                ajax: {
                    url: '/get-folder',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            search: params.term
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: $.map(data.folders, function(folder_id) {
                                return {
                                    id: folder_id,
                                    text: folder_id
                                };
                            })
                        };
                    }
                }
            });
            $('#branch').select2({
                placeholder: 'Select Branch'
            });
            $('#report_dateRange').flatpickr({
                mode: 'range',
                dateFormat: 'Y-m-d',
            });
            $('#balanceDue_dateRange').flatpickr({
                mode: 'range',
                dateFormat: 'Y-m-d',
            });
            $('#customers').select2({
                placeholder: 'Select Customers',
            });
        })
    </script>
    <script>
        $(function() {
            $("#add_banner").on("submit", function(e) {
                var formData = new FormData(this);
                $('#report').html('');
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
                            $('#report').html(data.html);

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
