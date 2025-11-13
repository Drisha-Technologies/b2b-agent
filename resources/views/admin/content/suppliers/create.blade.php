<div class="modal-body">
    <div class="modal-header">
        <h6 class="modal-title" id="exampleModalLabel1">
            Create Supplier
        </h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
        <form action="{{ Route('suppliers-store') }}" method="post" id="add_banner" enctype="multipart/form-data"
            novalidate>
            @csrf
            <div class="modal-body">
                <div class="row gy-3">
                    <div class="col-md-6">
                        <label for="basicInput">Supplier Code</label>
                        <input type="text" class="form-control" name="code" placeholder="Supplier Code" required>
                        <p class="badge bg-danger error-text code_error"></p>

                    </div>
                    <div class="col-md-6">
                        <label for="basicInput">Supplier Name</label>
                        <input type="text" class="form-control" name="name" placeholder="Supplier Name" required>
                        <p class="badge bg-danger error-text name_error"></p>

                    </div>
                    <div class="col-md-6">
                        <label for="basicInput">Supplier Email</label>
                        <input type="email" class="form-control" name="email" placeholder="Supplier Email" required>
                        <p class="badge bg-danger error-text email_error"></p>

                    </div>
                    <div class="col-md-6">
                        <label for="basicInput">Supplier Phone</label>
                        <input type="tel" class="form-control" name="phone" placeholder="Supplier Phone" required>
                        <p class="badge bg-danger error-text phone_error"></p>

                    </div>
                    <div class="col-md-12">
                        <label for="basicInput">Supplier Address</label>
                        <textarea name="address" class="form-control" id="" cols="30" rows="5" required></textarea>
                        <p class="badge bg-danger error-text address_error"></p>
                    </div>

                    <div class="col-12 text-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit"
                            class="btn btn-primary mr-1 waves-effect waves-float waves-light">Add</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
    $(function() {
        $("#add_banner").on("submit", function(e) {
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
                        $('#lg_modal').modal('hide');
                        Toastify({
                            text: data.message,
                            duration: 1500,
                            style: {
                                background: "linear-gradient(to right, #00b09b, #96c93d)",
                            }
                        }).showToast();
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        $('#lg_modal').modal('hide');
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
<script>
    constructEditor('content')
</script>
