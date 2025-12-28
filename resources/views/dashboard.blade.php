@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Client Table -->
    @if(auth()->user()->is_super_admin)
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">@lang('cruds.client.title')</h5>
                <a data-bs-toggle="modal" data-bs-target="#addClientModal" class="btn btn-primary btn-sm">@lang('cruds.global.invite')</a>
            </div>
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
                                <td>{{ $loop->iteration }}</td>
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

                <div class="">
                    showing {{ $clients->count() > 5 ? 5 : $clients->count() }} out of {{ $totalClientCount }}

                    <a href="{{route('clients.index')}}" class="btn btn-info btn-sm">View All</a>
                </div>
            </div>
        </div>

        @include('clients.partials.invite_client_modal')
    @elseif(auth()->user()->is_admin)
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">@lang('cruds.client.title')</h5>
                <a data-bs-toggle="modal" data-bs-target="#addMemberModal" class="btn btn-primary btn-sm">@lang('cruds.global.invite')</a>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>@lang('cruds.member.fields.name')</th>
                            <th>@lang('cruds.member.fields.email')</th>
                            <th>@lang('cruds.member.fields.role')</th>
                            <th>@lang('cruds.member.fields.total_urls')</th>
                            <th>@lang('cruds.member.fields.total_hits')</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($members as $member)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $member->name }}</td>
                                <td>{{ $member->email }}</td>
                                <td>{{ $member->role }}</td>
                                <td>{{ $member->total_urls_count }}</td>
                                <td>{{ $member->total_hits_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    No members found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="">
                    showing {{ $members->count() > 5 ? 5 : $members->count() }} out of {{ $totalMemberCount }}

                    <a href="{{route('members.index')}}" class="btn btn-info btn-sm">View All</a>
                </div>
            </div>
        </div>
        @include('members.partials.invite_member_modal')
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">@lang('cruds.short_url.title')</h5>
            @if(!auth()->user()->is_super_admin)
                <a data-bs-toggle="modal" data-bs-target="#addShortUrlModal" class="btn btn-primary btn-sm">@lang('cruds.global.generate_url')</a>

                @include('short-urls.partials.short_url_modal')
            @endif
        </div>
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
                            <td>{{ $loop->iteration }}</td>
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
            <div class="">
                showing {{ $shortUrls->count() > 5 ? 5 : $shortUrls->count() }} out of {{ $totalShortUrlCount }}

                <a href="{{route('short-urls.index')}}" class="btn btn-info btn-sm">View All</a>
            </div>
        </div>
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

    $(document).on('submit','#invite_member_form', function(e) {
        e.preventDefault();

        $('.validation-error-block').remove();
        
        var formData = new FormData(this);

        $('.loader-div').show();

        $.ajax({
            type: 'POST',
            url: "{{route('members.store')}}",
            data: formData,
            dataType: 'json',
            processData: false, // Prevent jQuery from processing the data
            contentType: false, // Prevent jQuery from setting content type
            success: function (response) {
                $('#invite_member_form')[0].reset();
                if(response.success) {
                    $('#addMemberModal').modal('hide');
                    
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
                        $(`select[name='${key}']`).after(errorLabelTitle);
                    });
                }
            },
            complete: function(xhr){
                $('.loader-div').hide();
            }
        });
    }); 

    $(document).on('click', '.close-modal', function(e){
        $('.validation-error-block').remove();

        @if(auth()->user()->is_admin)
            $('#addMemberModal').modal('hide');
            $('#invite_member_form')[0].reset();
        @elseif(auth()->user()->is_super_admin)
            $('#addClientModal').modal('hide');
            $('#invite_client_form')[0].reset();
        @endif

        $('#addShortUrlModal').modal('hide');
        $('#short_url_form')[0].reset();
    });
</script>
@endsection
