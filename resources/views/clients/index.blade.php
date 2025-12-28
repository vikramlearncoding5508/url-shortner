@extends('layouts.app')

@section('title', trans('cruds.client.title'))


@section('content')
<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">@lang('cruds.client.title')</h4>
        <a data-bs-toggle="modal" data-bs-target="#addClientModal" class="btn btn-primary btn-sm">@lang('cruds.global.invite')</a>
    </div>

    <!-- Card -->
    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>@lang('cruds.client.fields.name')</th>
                        <th>@lang('cruds.client.fields.email')</th>
                        <th>@lang('cruds.client.fields.users_count')</th>
                        <th>@lang('cruds.client.fields.total_urls')</th>
                        <th>@lang('cruds.client.fields.total_hits')</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($clients as $client)
                        <tr>
                            <td>{{ $loop->iteration + ($clients->currentPage() - 1) * $clients->perPage() }}</td>
                            <td>{{ $client->name }}</td>
                            <td>{{ $client->email }}</td>
                            <td>{{ $client->users_count }}</td>
                            <td>{{ $client->total_urls_count }}</td>
                            <td>{{ $client->total_hits_count }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                No clients found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="d-flex justify-content-end">
                {{ $clients->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

    {{-- Invite Client Modal --}}
    @include('clients.partials.invite_client_modal')
</div>
@endsection

@section('_scripts')
    <script>
        $(document).on('submit','#invite_client_form', function(e) {
            e.preventDefault();

            $('.validation-error-block').remove();
            
            var formData = new FormData(this);

            $('.loader-div').show();

            $.ajax({
                type: 'POST',
                url: "{{route('clients.store')}}",
                data: formData,
                dataType: 'json',
                processData: false, // Prevent jQuery from processing the data
                contentType: false, // Prevent jQuery from setting content type
                success: function (response) {
                    $('#invite_client_form')[0].reset();
                    if(response.success) {
                        $('#addClientModal').modal('hide');
                        
                        window.location.reload();
                    }
                },
                error: function (response) {
                    if(response.status === 400){
                        toasterAlert('error',response.responseJSON.error);
                    } else if(response.status === 500){
                        toasterAlert('error', "{{trans('cruds.global.error_message')}}")
                    } else {
                        let errorLabelTitle = '';
                        $.each(response.responseJSON.errors, function (key, item) {
                            errorLabelTitle = `<span class="validation-error-block">${item[0]}</span>`;
                            $(`input[name='${key}']`).after(errorLabelTitle);
                        });
                    }
                },
                complete: function(xhr){
                    $('.loader-div').hide();
                }
            });
        }); 

        $(document).on('click', '.close-modal', function(e){
            $('#addClientModal').modal('hide');
            $('.validation-error-block').remove();
            $('#invite_client_form')[0].reset();
        });
    </script>
@endsection
