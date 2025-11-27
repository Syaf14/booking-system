<script>

    @if(session()->has('sweetAlertCall') || $errors->any())
        @if($errors->any())
            Swal.fire("", "Error in proceeding. Please check your info" , "error");
        @else
            @switch(session('sweetAlertCall'))
                @case('successCipta')
                    Swal.fire('','Successfully created!','success');
                    @break
                @case('successSimpan')
                    Swal.fire('','Successfully saved!','success');
                    @break
                @case('successHantar')
                    Swal.fire('','Successfully send!','success');
                    @break
                @case('successKemaskini')
                    Swal.fire('','Successfully saved!','success');
                    @break
                @case('successHapus')
                    Swal.fire('','Successfully deleted!','success');
                    @break
                @case('successBatal')
                    Swal.fire('','Successfull Canceled!','success');
                    @break
                @case('successCustom')
                    Swal.fire('',"{!!session('successCustom')!!}",'success');
                    @break
                @case('failedCustom')
                    Swal.fire('',"{!!session('failedCustom')!!}",'error');
                    @break
                @case('warningCustom')
                    Swal.fire('',"{!!session('warningCustom')!!}",'warning');
                    @break
                @case('notifCancelError')
                    Swal.fire('','Cannot Delete Notification, please empty inventory','error');
                    @break
                @default
                    Swal.fire("RALAT", "Sila Hubungi Bahagian Sokongan IT : eswisadmin@doe.gov.my", "error");
                    @break
            @endswitch
        @endif
    @endif

    function pastiHapusForm(form_id) {
        // make sure button ada type="button"

        // Contoh Code di Blade
        // <form id="delete1" class="d-none" method="post" action="">
        //     @csrf
        //     @method('delete')
        // </form>
        // <button type="button" form="delete1" class="btn btn-sm btn-outline-danger" onclick="pastiHapusForm('delete1')">
        //     <i class="bi bi-trash"></i>
        // </button>

        Swal.fire({
            title: '',
            text: 'Are you sure you want to delete this data?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
        }).then(function (result) {
            if (result.value) {
                // console.log(form_id);
                document.getElementById(form_id).submit();
            }
        });
    }

</script>
