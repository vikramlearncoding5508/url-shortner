@extends('layouts.app')

@section('title', trans('cruds.short_url.title'))


@section('content')
<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">@lang('cruds.short_url.title')</h4>
        @if(!auth()->user()->is_super_admin)
            <a data-bs-toggle="modal" data-bs-target="#addShortUrlModal" class="btn btn-primary btn-sm">@lang('cruds.global.generate_url')</a>

            @include('short-urls.partials.short_url_modal')
        @endif
    </div>

    <!-- Card -->
    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>@lang('cruds.short_url.fields.short_url')</th>
                        <th>@lang('cruds.short_url.fields.original_url')</th>
                        <th>@lang('cruds.short_url.fields.hits')</th>
                        @if(auth()->user()->is_super_admin)
                            <th>@lang('cruds.short_url.fields.client_name')</th>
                        @elseif(auth()->user()->is_admin)
                            <th>@lang('cruds.short_url.fields.user_name')</th>
                        @endif
                        <th>@lang('cruds.short_url.fields.created_at')</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($shortUrls as $shortUrl)
                        <tr>
                            <td>{{ $loop->iteration + ($shortUrls->currentPage() - 1) * $shortUrls->perPage() }}</td>
                            <td>{{ $shortUrl->short_url }}</td>
                            <td>{{ $shortUrl->original_url }}</td>
                            <td>{{ $shortUrl->total_hits_count }}</td>

                            @if(auth()->user()->is_super_admin)
                                <td>{{ $shortUrl->client_name }}</td>
                            @elseif(auth()->user()->is_admin)
                                <td>{{ $shortUrl->user_name }}</td>
                            @endif

                            <td>{{ $shortUrl->created_at }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                No Short Urls found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="d-flex justify-content-end">
                {{ $shortUrls->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

    {{-- Invite Short URL Modal --}}
    @include('short-urls.partials.short_url_modal')
</div>
@endsection

@section('_scripts')
    <script>
        $(document).on('submit','#short_url_form', function(e) {
            e.preventDefault();

            $('.validation-error-block').remove();
            
            var formData = new FormData(this);

            $('.loader-div').show();

            $.ajax({
                type: 'POST',
                url: "{{route('short-urls.store')}}",
                data: formData,
                dataType: 'json',
                processData: false, // Prevent jQuery from processing the data
                contentType: false, // Prevent jQuery from setting content type
                success: function (response) {
                    if(response.success) {
                        $('#short_url_form')[0].reset();
                        $('#addShortUrlModal').modal('hide');
                        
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
            $('#addShortUrlModal').modal('hide');
            $('.validation-error-block').remove();
            $('#short_url_form')[0].reset();
        });
    </script>
@endsection
