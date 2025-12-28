@extends('layouts.app')

@section('title', trans('cruds.member.title'))


@section('content')
<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">@lang('cruds.member.title')</h4>
        <a data-bs-toggle="modal" data-bs-target="#addMemberModal" class="btn btn-primary btn-sm">@lang('cruds.global.invite')</a>
    </div>

    <!-- Card -->
    <div class="card shadow-sm border-0">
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
                            <td>{{ $loop->iteration + ($members->currentPage() - 1) * $members->perPage() }}</td>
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

            <!-- Pagination -->
            <div class="d-flex justify-content-end">
                {{ $members->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

    {{-- Invite Member Modal --}}
    @include('members.partials.invite_member_modal')
</div>
@endsection

@section('_scripts')
    <script>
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
                    if(response.success) {
                        $('#invite_member_form')[0].reset();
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
            $('#addMemberModal').modal('hide');
            $('#invite_member_form')[0].reset();
        });
    </script>
@endsection
